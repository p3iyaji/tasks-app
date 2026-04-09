<?php

namespace App\Pipelines\Tasks\Pipes;

use App\Pipelines\Tasks\CreateTaskPayload;
use Closure;

class PersistTask
{
    public function handle(CreateTaskPayload $payload, Closure $next): mixed
    {
        $payload->task = $payload->user->tasks()->create([
            'title' => $payload->title,
            'description' => $payload->description,
            'status' => 'pending',
            'due_at' => $payload->dueAt,
            'completed_at' => null,
        ]);

        return $next($payload);
    }
}
