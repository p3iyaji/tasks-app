<?php

namespace App\Pipelines\Tasks;

use App\Models\Task;
use App\Models\User;

class CreateTaskPayload
{
    public function __construct(
        public User $user,
        public string $title,
        public ?string $description,
        public ?\DateTimeInterface $dueAt,
        public ?Task $task = null,
    ) {}
}
