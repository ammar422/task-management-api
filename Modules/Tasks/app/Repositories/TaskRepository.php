<?php

namespace Modules\Tasks\Repositories;

use Modules\Tasks\Models\Task;

class TaskRepository
{
    public function getAll($filters = [], $user = null)
    {
        $query = Task::query();

        if ($user && $user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['from_date']) && !empty($filters['to_date'])) {
            $query->whereBetween('due_date', [$filters['from_date'], $filters['to_date']]);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', "%{$filters['search']}%")
                    ->orWhere('description', 'like', "%{$filters['search']}%");
            });
        }

        return $query->orderBy('updated_at', 'desc')
            ->paginate(request('per_page') ?? 10);
    }

    public function find($id)
    {
        return Task::findOrFail($id);
    }

    public function create($data)
    {
        return Task::create($data);
    }

    public function update($id, $data)
    {
        return Task::where('id', $id)->update($data);
    }

    public function delete($id)
    {
        return Task::destroy($id);
    }

    public function done($id)
    {
        $task = $this->find($id);
        return $task->update(['status' => 'done']);
    }
}
