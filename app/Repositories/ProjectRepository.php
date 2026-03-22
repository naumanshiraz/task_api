<?php

namespace App\Repositories;

use App\Models\Project;

class ProjectRepository
{
    public function __construct(private Project $model)
    {
    }

    public function getByUser(int $userId)
    {
        return $this->model->where('user_id', $userId);
    }

    public function paginateByUser(int $userId, int $perPage = 15)
    {
        return $this->getByUser($userId)->paginate($perPage);
    }

    public function findById(int $id)
    {
        return $this->model->find($id);
    }

    public function create(array $data): Project
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Project
    {
        $project = $this->findById($id);
        $project->update($data);
        return $project;
    }

    public function delete(int $id): bool
    {
        return $this->model->find($id)?->delete() ?? false;
    }
}