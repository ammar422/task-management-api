<?php

namespace Modules\Tasks\Services;

use Modules\Tasks\Jobs\TaskJob;
use App\Http\Helpers\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Modules\Audit\Services\AuditService;
use Modules\Tasks\Repositories\TaskRepository;
use Illuminate\Auth\Access\AuthorizationException;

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
        TaskJob::dispatch('create', $data['user_id'], $task, true);
        return $task;
    }

    public function update($id, array $data)
    {
        $task = $this->taskRepository->find($id);
        $this->authorize($task);
        $this->taskRepository->update($id, $data);
        TaskJob::dispatch('update', auth()->id(), $task, false);
        return $this->taskRepository->find($id);
    }

    public function delete($id)
    {
        $task = $this->taskRepository->find($id);
        $this->authorize($task);

        $this->taskRepository->delete($id);
        TaskJob::dispatch('delete', auth()->id(), $task, false);
    }

    public function done($id)
    {
        $task = $this->taskRepository->find($id);
        $this->authorize($task);
        $this->taskRepository->done($id);
        TaskJob::dispatch('complete task', auth()->id(), $task, true);
        return $this->taskRepository->find($id);
    }


    private function authorize($task)
    {
        if (Auth::user()->role !== 'admin' && $task->user_id !== Auth::id()) {
            throw new AuthorizationException('You are not authorized to update this task.');
        }
    }
}
