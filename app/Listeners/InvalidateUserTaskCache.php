<?php

namespace App\Listeners;

use App\Events\TaskCompleted;
use App\Services\TaskService;

class InvalidateUserTaskCache
{
    public function __construct(
        private readonly TaskService $tasks,
    ) {}

    public function handle(TaskCompleted $event): void
    {
        $user = $event->task->user;
        $this->tasks->forgetUserTaskCaches($user, $event->task);
    }
}
