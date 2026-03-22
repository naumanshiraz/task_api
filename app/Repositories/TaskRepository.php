<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Pagination\Paginator;

class TaskRepository
{
    public function __construct(private Task $model)
    {
    }

    public function getByProject(int $projectId, array $filters = [])
    {
        $query = $this->model->where('project_id', $projectId);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (isset($filters['search'])) {
            $query->whereFullText(['title', 'description'], $filters['search']);
        }

        if (isset($filters['due_after'])) {
            $query->whereDate('due_date', '>=', $filters['due_after']);
        }

        if (isset($filters['due_before'])) {
            $query->whereDate('due_date', '<=', $filters['due_before']);
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function paginate(int $projectId, array $filters = [], int $perPage = 15)
    {
        return $this->getByProject($projectId, $filters)->paginate($perPage);
    }

    public function findById(int $id)
    {
        return $this->model->find($id);
    }

    public function create(array $data): Task
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Task
    {
        $task = $this->findById($id);
        $task->update($data);
        return $task;
    }

    public function delete(int $id): bool
    {
        return $this->model->find($id)?->delete() ?? false;
    }
}