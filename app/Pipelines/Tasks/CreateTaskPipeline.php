<?php

namespace App\Pipelines\Tasks;

use App\Pipelines\Tasks\Pipes\NormalizeTaskInput;
use App\Pipelines\Tasks\Pipes\PersistTask;
use App\Pipelines\Tasks\Pipes\ValidateTaskInput;
use Illuminate\Pipeline\Pipeline;

class CreateTaskPipeline
{
    public function __construct(
        private readonly Pipeline $pipeline,
    ) {}

    public function run(CreateTaskPayload $payload): CreateTaskPayload
    {
        return $this->pipeline->send($payload)
            ->through([
                NormalizeTaskInput::class,
                ValidateTaskInput::class,
                PersistTask::class,
            ])
            ->thenReturn();
    }
}
