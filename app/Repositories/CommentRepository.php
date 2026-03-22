<?php

namespace App\Repositories;

use App\Models\Comment;

class CommentRepository
{
    public function __construct(private Comment $model)
    {
    }

    public function getByTask(int $taskId)
    {
        return $this->model->where('task_id', $taskId)->orderBy('created_at', 'asc');
    }

    public function paginateByTask(int $taskId, int $perPage = 15)
    {
        return $this->getByTask($taskId)->paginate($perPage);
    }

    public function findById(int $id)
    {
        return $this->model->find($id);
    }

    public function create(array $data): Comment
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Comment
    {
        $comment = $this->findById($id);
        $comment->update($data);
        return $comment;
    }

    public function delete(int $id): bool
    {
        return $this->model->find($id)?->delete() ?? false;
    }
}