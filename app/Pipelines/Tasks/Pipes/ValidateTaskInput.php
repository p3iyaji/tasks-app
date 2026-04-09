<?php

namespace App\Pipelines\Tasks\Pipes;

use App\Pipelines\Tasks\CreateTaskPayload;
use Closure;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ValidateTaskInput
{
    public function handle(CreateTaskPayload $payload, Closure $next): mixed
    {
        $validator = Validator::make(
            [
                'title' => $payload->title,
                'description' => $payload->description,
                'due_at' => $payload->dueAt,
            ],
            [
                'title' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string', 'max:5000'],
                'due_at' => ['nullable', 'date'],
            ],
        );

        if ($validator->fails()) {
            throw ValidationException::withMessages($validator->errors()->toArray());
        }

        return $next($payload);
    }
}
