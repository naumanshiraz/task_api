<?php

namespace App\Repositories;

use App\Models\Notification;

class NotificationRepository
{
    public function __construct(private Notification $model)
    {
    }

    public function getUnreadByUser(int $userId)
    {
        return $this->model
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->orderBy('created_at', 'desc');
    }

    public function paginateUnreadByUser(int $userId, int $perPage = 15)
    {
        return $this->getUnreadByUser($userId)->paginate($perPage);
    }

    public function getByUser(int $userId)
    {
        return $this->model
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc');
    }

    public function paginateByUser(int $userId, int $perPage = 15)
    {
        return $this->getByUser($userId)->paginate($perPage);
    }

    public function findById(int $id)
    {
        return $this->model->find($id);
    }

    public function create(array $data): Notification
    {
        return $this->model->create($data);
    }

    public function markAsRead(int $id): Notification
    {
        $notification = $this->findById($id);
        $notification->markAsRead();
        return $notification;
    }
}