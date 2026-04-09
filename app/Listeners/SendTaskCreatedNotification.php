<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Notifications\TaskCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendTaskCreatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TaskCreated $event): void
    {
        $user = $event->task->user;
        $user->notify(new TaskCreatedNotification($event->task));
    }
}
