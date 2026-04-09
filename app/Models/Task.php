<?php

namespace App\Models;

use App\Events\TaskCompleted;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'title',
    'description',
    'status',
    'due_at',
    'completed_at',
])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    protected static function booted(): void
    {
        static::updated(function (Task $task): void {
            if (
                $task->wasChanged('status')
                && $task->status === 'completed'
                && $task->getOriginal('status') !== 'completed'
            ) {
                TaskCompleted::dispatch($task);
            }
        });
    }
}
