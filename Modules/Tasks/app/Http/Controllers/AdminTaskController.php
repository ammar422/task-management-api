<?php

namespace Modules\Tasks\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Modules\Tasks\Services\TaskService;
use Modules\Tasks\Transformers\TaskResource;

/**
 * @OA\Tag(
 *     name="Admin-Tasks",
 *     description="APIs for admin to manage all tasks"
 * )
 */

class AdminTaskController extends Controller
{
    public function __construct(private TaskService $taskService) {}


    /**
     * @OA\Get(
     *     path="/admin/tasks",
     *     summary="List all tasks",
     *     tags={"Admin-Tasks"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Success", @OA\JsonContent(
     *         @OA\Property(property="success", type="boolean"),
     *         @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Task"))
     *     ))
     * )
     */
    public function index(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'from_date', 'to_date', 'search']);
        $tasks = $this->taskService->getAll($filters);
        return ApiResponse::success(data: TaskResource::collection($tasks));
    }


    /**
     * @OA\Get(
     *     path="/admin/tasks/{id}",
     *     summary="View a task by ID",
     *     tags={"Admin-Tasks"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Success", @OA\JsonContent(ref="#/components/schemas/Task")),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show($id)
    {
        $task = $this->taskService->find($id);
        return ApiResponse::success(data: new TaskResource($task));
    }



    /**
     * @OA\Delete(
     *     path="/admin/tasks/{id}",
     *     summary="Delete a task by ID",
     *     tags={"Admin-Tasks"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Deleted"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */

    public function destroy($id)
    {
        $this->taskService->delete($id);
        return ApiResponse::success();
    }
}
