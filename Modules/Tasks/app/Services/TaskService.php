<?php

namespace Modules\Tasks\Services;

use App\Http\Helpers\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Modules\Tasks\Repositories\TaskRepository;

class TaskService
{
    public function __construct(private TaskRepository $taskRepository) {}

    public function getAll($filters)
    {
        return $this->taskRepository->getAll($filters, Auth::user());
    }


    public function find($id)
    {
        $task = $this->taskRepository->find($id);
        $this->authorize($task);
        return $task;
    }

    public function create(array $data)
    {
        $data['user_id'] = Auth::id();
        $task = $this->taskRepository->create($data);
        // $this->auditLog->log('create', 'Task', $task->id, $task->toArray());

        // Mail::to($task->user)->send(new TaskNotification($task, 'created'));

        return $task;
    }

    public function update($id, array $data)
    {
        $task = $this->taskRepository->find($id);
        $this->authorize($task);

        $original = $task->toArray();
        $this->taskRepository->update($id, $data);

        // if (($data['status'] ?? null) === 'done') {
        //     Mail::to($task->user)->send(new TaskNotification($task, 'done'));
        // }

        // $this->auditLog->log('update', 'Task', $id, [
        //     'before' => $original,
        //     'after' => $data
        // ]);

        return $this->taskRepository->find($id);
    }

    public function delete($id)
    {
        $task = $this->taskRepository->find($id);
        $this->authorize($task);

        $this->taskRepository->delete($id);
        // $this->auditLog->log('delete', 'Task', $id, $task->toArray());
    }

    private function authorize($task)
    {
        if (Auth::user()->role !== 'admin' && $task->user_id !== Auth::id()) {
            return ApiResponse::forbidden();
        }
    }
}
