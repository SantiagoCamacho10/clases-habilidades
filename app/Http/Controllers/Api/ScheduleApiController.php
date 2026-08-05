<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Schedule::with('activity')
            ->where('is_available', true)
            ->where('start_at', '>', now());

        if ($request->filled('activity_id')) {
            $query->where('activity_id', $request->integer('activity_id'));
        }

        return response()->json([
            'data' => $query->orderBy('start_at')->get(),
        ]);
    }

    public function show(Schedule $schedule): JsonResponse
    {
        return response()->json([
            'data' => $schedule->load('activity'),
        ]);
    }
}
