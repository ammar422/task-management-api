<?php

namespace Modules\Users\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Modules\Users\Services\UserService;
use Modules\Users\Transformers\UserResource;
use Modules\Users\Http\Requests\CreateUserRequest;
use Modules\Users\Http\Requests\UpdateUserRequest;

class UsersController extends Controller
{

    public function __construct(private UserService $userService) {}

    /**
     * @OA\Get(
     *     path="/admin/users",
     *     summary="Get all users (Admin only)",
     *     tags={"Admin-Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="role",
     *         in="query",
     *         description="Filter by role",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search by name",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of users",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean"),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/User"))
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function index(Request $request)
    {
        $filters = $request->only(['role', 'search']);
        $users =  $this->userService->getAllUsers($filters);
        return ApiResponse::success(data: UserResource::collection($users));
    }

    /**
     * @OA\Post(
     *     path="/admin/users",
     *     summary="Create a new user (Admin only)",
     *     tags={"Admin-Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","email","password","role"},
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="secret123"),
     *             @OA\Property(property="role", type="string", example="user")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="User created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/User")
     *     )
     * )
     */
    public function store(CreateUserRequest $request)
    {
        $user =  $this->userService->createUser($request->validated());
        return ApiResponse::created(data: new UserResource($user));
    }


    /**
     * @OA\Get(
     *     path="/admin/users/{id}",
     *     summary="Get a specific user by ID",
     *     tags={"Admin-Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="User data",
     *         @OA\JsonContent(ref="#/components/schemas/User")
     *     ),
     *     @OA\Response(response=404, description="User not found")
     * )
     */
    public function show($user)
    {
        $user = $this->userService->getUserById($user);
        return ApiResponse::success(data: new UserResource($user));
    }


    /**
     * @OA\Put(
     *     path="/admin/users/{id}",
     *     summary="Update a user",
     *     tags={"Admin-Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Updated Name"),
     *             @OA\Property(property="email", type="string", format="email", example="updated@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="newpassword123"),
     *             @OA\Property(property="role", type="string", example="admin")
     *         )
     *     ),
     *     @OA\Response(response=200, description="User updated successfully")
     * )
     */
    public function update(UpdateUserRequest $request,  $user)
    {
        $user = $this->userService->updateUser($user, $request->validated());
        return ApiResponse::success(data: new UserResource($user));
    }


    /**
     * @OA\Delete(
     *     path="/admin/users/{id}",
     *     summary="Soft delete a user",
     *     tags={"Admin-Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="User deleted")
     * )
     */
    public function destroy($id)
    {
        $this->userService->deleteUser($id, false);
        return ApiResponse::success();
    }


    /**
     * @OA\Get(
     *     path="/admin/users/trashed",
     *     summary="List trashed (soft deleted) users",
     *     tags={"Admin-Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="role", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="search", in="query", @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="List of trashed users",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/User"))
     *         )
     *     )
     * )
     */
    public function trashed(Request $request)
    {
        $filters = $request->only(['role', 'search']);
        $trashed = $this->userService->getTrashed($filters);
        return ApiResponse::success(data: UserResource::collection($trashed));
    }


    /**
     * @OA\Post(
     *     path="/admin/users/{id}/restore",
     *     summary="Restore a soft-deleted user",
     *     tags={"Admin-Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="User restored",
     *         @OA\JsonContent(ref="#/components/schemas/User")
     *     )
     * )
     */
    public function restore($id)
    {
        $user = $this->userService->restoreUser($id);
        return ApiResponse::success(data: new UserResource($user));
    }


    /**
     * @OA\Delete(
     *     path="/admin/users/{id}/force",
     *     summary="Permanently delete a user",
     *     tags={"Admin-Users"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="User permanently deleted")
     * )
     */
    public function forceDelete($id)
    {
        $this->userService->deleteUser($id, true);
        return ApiResponse::success();
    }
}
