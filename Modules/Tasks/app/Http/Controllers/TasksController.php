<?php

namespace Modules\Tasks\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Modules\Tasks\Services\TaskService;
use Modules\Tasks\Transformers\TaskResource;
use Modules\Tasks\Http\Requests\StoreTaskRequest;
use Modules\Tasks\Http\Requests\UpdateTaskRequest;


/**
 * @OA\Tag(
 *     name="User-Tasks",
 *     description="APIs for user-specific task operations"
 * )
 */

class TasksController extends Controller
{
    public function __construct(private TaskService $taskService) {}


    /**
     * @OA\Get(
     *     path="/user/tasks",
     *     summary="List authenticated user's tasks",
     *     tags={"User-Tasks"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="priority", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="from_date", in="query", @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="to_date", in="query", @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="search", in="query", @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Success", @OA\JsonContent(
     *         @OA\Property(property="success", type="boolean"),
     *         @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Task"))
     *     )),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'from_date', 'to_date', 'search']);
        $tasks = $this->taskService->getAll($filters);
        return ApiResponse::success(data: TaskResource::collection($tasks));
    }

    /**
     * @OA\Post(
     *     path="/user/tasks",
     *     summary="Create a new task for the authenticated user",
     *     tags={"User-Tasks"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/StoreTaskRequest")
     *     ),
     *     @OA\Response(response=201, description="Created", @OA\JsonContent(ref="#/components/schemas/Task")),
     *     @OA\Response(response=422, description="Validation failed")
     * )
     */
    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->create($request->validated());
        return ApiResponse::created(data: new TaskResource($task));
    }

    /**
     * @OA\Get(
     *     path="/user/tasks/{id}",
     *     summary="View a task by ID (must be owned by user)",
     *     tags={"User-Tasks"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Success", @OA\JsonContent(ref="#/components/schemas/Task")),
     *     @OA\Response(response=403, description="Forbidden"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show($id)
    {
        $task = $this->taskService->find($id);
        return ApiResponse::success(data: new TaskResource($task));
    }

    /**
     * @OA\Put(
     *     path="/user/tasks/{id}",
     *     summary="Update a task (must be owned by user)",
     *     tags={"User-Tasks"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/UpdateTaskRequest")
     *     ),
     *     @OA\Response(response=200, description="Updated", @OA\JsonContent(ref="#/components/schemas/Task")),
     *     @OA\Response(response=403, description="Forbidden"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function update(UpdateTaskRequest $request, $id)
    {
        $task = $this->taskService->update($id, $request->validated());
        return ApiResponse::success(data: new TaskResource($task));
    }


    /**
     * @OA\Delete(
     *     path="/user/tasks/{id}",
     *     summary="Delete a task (must be owned by user)",
     *     tags={"User-Tasks"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Deleted"),
     *     @OA\Response(response=403, description="Forbidden"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroy($id)
    {
        $this->taskService->delete($id);
        return ApiResponse::success();
    }

    /**
     * @OA\Patch(
     *     path="/user/tasks/{id}/done",
     *     summary="Mark a task as done (must be owned by user)",
     *     description="Marks the specified task as completed by setting its status to `done`. Only the task owner can perform this action.",
     *     tags={"User-Tasks"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="UUID of the task to mark as done",
     *         @OA\Schema(type="string", format="uuid", example="3fa85f64-5717-4562-b3fc-2c963f66afa6")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Task marked as done successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", ref="#/components/schemas/Task")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden - Task not owned by user"),
     *     @OA\Response(response=404, description="Task not found")
     * )
     */
    public function done($id)
    {
        $this->taskService->done($id);
        return ApiResponse::success();
    }
}
