<?php

namespace App\Jobs;

use App\Models\Task;
use App\Notifications\TaskDueReminderNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;

class SendDueTaskRemindersJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $windowStart = Carbon::now();
        $windowEnd = Carbon::now()->addDay();

        Task::query()
            ->where('status', 'pending')
            ->whereNotNull('due_at')
            ->whereBetween('due_at', [$windowStart, $windowEnd])
            ->with('user')
            ->chunkById(50, function ($tasks): void {
                foreach ($tasks as $task) {
                    $task->user->notify(new TaskDueReminderNotification($task));
                }
            });
    }
}
