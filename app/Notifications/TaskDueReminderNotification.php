<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskDueReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Task $task,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $due = $this->task->due_at?->toDayDateTimeString() ?? 'soon';

        return (new MailMessage)
            ->subject('Reminder: '.$this->task->title)
            ->line('This task is due '.$due.'.')
            ->line($this->task->title)
            ->action('Open tasks', url('/tasks'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'message' => 'Task due reminder.',
            'due_at' => $this->task->due_at?->toIso8601String(),
        ];
    }
}
