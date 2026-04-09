<?php

namespace App\Pipelines\Tasks\Pipes;

use App\Pipelines\Tasks\CreateTaskPayload;
use Closure;

class NormalizeTaskInput
{
    public function handle(CreateTaskPayload $payload, Closure $next): mixed
    {
        $payload->title = trim($payload->title);
        $payload->description = $payload->description !== null
            ? trim($payload->description) !== '' ? trim($payload->description) : null
            : null;

        return $next($payload);
    }
}
