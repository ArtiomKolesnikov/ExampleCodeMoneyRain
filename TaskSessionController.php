<?php

namespace App\Http\Controllers;

use App\Http\Requests\StartTaskRequest;
use App\Http\Requests\HeartbeatRequest;
use App\Http\Requests\FinishTaskRequest;
use App\Services\TaskSessionService;
use Illuminate\Http\JsonResponse;

class TaskSessionController extends Controller
{
    public function __construct(
        private TaskSessionService $service
    ) {}

    public function start(StartTaskRequest $request): JsonResponse
    {
        $session = $this->service->start($request->user(), $request->task_id);
        return response()->json(['session' => $session]);
    }

    public function heartbeat(HeartbeatRequest $request): JsonResponse
    {
        $this->service->heartbeat($request->user());
        return response()->json(['status' => 'ok']);
    }

    public function finish(FinishTaskRequest $request): JsonResponse
    {
        $session = $this->service->finish($request->user());
        return response()->json(['session' => $session]);
    }
}
