<?php

namespace Modules\Users\Http\Controllers;

use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\Users\Services\UserService;
use Modules\Users\Transformers\UserResource;
use Modules\Users\Http\Requests\CreateUserRequest;
use Modules\Users\Http\Requests\UpdateUserRequest;

class UsersController extends Controller
{

    public function __construct(private UserService $userService) {}

    public function index(Request $request)
    {
        $filters = $request->only(['role', 'search']);
        $users =  $this->userService->getAllUsers($filters);
        return ApiResponse::success(data: UserResource::collection($users));
    }

    public function store(CreateUserRequest $request)
    {
        $user =  $this->userService->createUser($request->validated());
        return ApiResponse::created(data: new UserResource($user));
    }

    public function show($user)
    {
        $user = $this->userService->getUserById($user);
        return ApiResponse::success(data: new UserResource($user));
    }

    public function update(UpdateUserRequest $request,  $user)
    {
        $user = $this->userService->updateUser($user, $request->validated());
        return ApiResponse::success(data: new UserResource($user));
    }

    public function destroy($id)
    {
        $this->userService->deleteUser($id, false);
        return ApiResponse::success();
    }

    public function trashed(Request $request)
    {
        $filters = $request->only(['role', 'search']);
        $trashed = $this->userService->getTrashed($filters);
        return ApiResponse::success(data: UserResource::collection($trashed));
    }

    public function restore($id)
    {
        $user = $this->userService->restoreUser($id);
        return ApiResponse::success(data: new UserResource($user));
    }

    public function forceDelete($id)
    {
        $this->userService->deleteUser($id, true);
        return ApiResponse::success();
    }
}
