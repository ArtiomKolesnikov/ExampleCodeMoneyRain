<?php

namespace App\Services;

use App\Models\TaskSession;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redis;

class TaskSessionService
{
    private const HEARTBEAT_TTL = 20; // seconds

    public function start($user, int $taskId): TaskSession
    {
        $session = TaskSession::create([
            'user_id' => $user->id,
            'task_id' => $taskId,
            'started_at' => now(),
        ]);

        Redis::setex($this->key($user->id), self::HEARTBEAT_TTL, now()->timestamp);

        return $session;
    }

    public function heartbeat($user): void
    {
        Redis::setex($this->key($user->id), self::HEARTBEAT_TTL, now()->timestamp);
    }

    public function finish($user): ?TaskSession
    {
        $lastPing = Redis::get($this->key($user->id));

        $session = TaskSession::where('user_id', $user->id)
            ->whereNull('finished_at')
            ->latest()
            ->first();

        if (!$session) {
            return null;
        }

        $session->update([
            'finished_at' => now(),
            'duration' => $lastPing ? Carbon::now()->diffInSeconds(Carbon::createFromTimestamp($lastPing)) : null,
        ]);

        Redis::del($this->key($user->id));

        return $session;
    }

    private function key(int $userId): string
    {
        return "task_session:{$userId}";
    }
}
