<?php

namespace App\Http\Controllers;

use App\Services\PingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PingController extends Controller
{
    public function __construct(
        private readonly PingService $pingService,
    ) {}

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'uuid' => 'required|uuid',
            'battery_percent' => 'required|integer|min:0|max:100',
        ]);

        $this->pingService->store($validated);

        return response()->json(['status' => 'ok'], 201);
    }
}
