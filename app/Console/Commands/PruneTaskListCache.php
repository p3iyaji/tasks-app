<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

#[Signature('tasks:prune-cache')]
#[Description('Invalidate cached task lists for all users (weekly maintenance).')]
class PruneTaskListCache extends Command
{
    public function handle(): int
    {
        $count = 0;
        User::query()->pluck('id')->each(function (int $id) use (&$count): void {
            Cache::increment('tasks:list:ver:user:'.$id);
            $count++;
        });

        $this->info("Bumped list cache version for {$count} user(s).");

        return self::SUCCESS;
    }
}
