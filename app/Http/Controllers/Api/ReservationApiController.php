<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Schedule;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationApiController extends Controller
{
    public function __construct(
        private readonly ReservationService $reservationService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Reservation::with(['user', 'activity', 'schedule']);

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if ($request->filled('activity_id')) {
            $query->where('activity_id', $request->integer('activity_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        return response()->json([
            'data' => $query->latest()->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'activity_id' => ['required', 'exists:activities,id'],
            'schedule_id' => ['required', 'exists:schedules,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $schedule = Schedule::findOrFail($validated['schedule_id']);
        $this->reservationService->validateScheduleBelongsToActivity($schedule, (int) $validated['activity_id']);
        $this->reservationService->validateUserDoesNotHaveReservationOnSchedule((int) $validated['user_id'], $schedule);
        $this->reservationService->validateScheduleAvailability($schedule);

        $reservation = Reservation::create([
            ...$validated,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Reserva creada exitosamente.',
            'data' => $reservation->load(['user', 'activity', 'schedule']),
        ], 201);
    }

    public function show(Reservation $reservation): JsonResponse
    {
        return response()->json([
            'data' => $reservation->load(['user', 'activity', 'schedule']),
        ]);
    }

    public function update(Request $request, Reservation $reservation): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['sometimes', 'in:pending,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'schedule_id' => ['sometimes', 'exists:schedules,id'],
        ]);

        if (isset($validated['schedule_id'])) {
            $schedule = Schedule::findOrFail($validated['schedule_id']);
            $this->reservationService->validateScheduleBelongsToActivity($schedule, $reservation->activity_id);
            $this->reservationService->validateUserDoesNotHaveReservationOnSchedule($reservation->user_id, $schedule, $reservation);
            $this->reservationService->validateScheduleAvailability($schedule, $reservation);
        }

        $reservation->update($validated);

        return response()->json([
            'message' => 'Reserva actualizada exitosamente.',
            'data' => $reservation->fresh()->load(['user', 'activity', 'schedule']),
        ]);
    }

    public function reschedule(Request $request, Reservation $reservation): JsonResponse
    {
        $validated = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
        ]);

        if ($reservation->status === 'cancelled') {
            return response()->json(['message' => 'No se puede reprogramar una reserva cancelada.'], 422);
        }

        $schedule = Schedule::findOrFail($validated['schedule_id']);
        $this->reservationService->validateScheduleBelongsToActivity($schedule, $reservation->activity_id);
        $this->reservationService->validateUserDoesNotHaveReservationOnSchedule($reservation->user_id, $schedule, $reservation);
        $this->reservationService->validateScheduleAvailability($schedule, $reservation);

        $reservation->update([
            'schedule_id' => $validated['schedule_id'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Reserva reprogramada exitosamente.',
            'data' => $reservation->fresh()->load(['user', 'activity', 'schedule']),
        ]);
    }

    public function destroy(Reservation $reservation): JsonResponse
    {
        $reservation->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Reserva cancelada exitosamente.',
            'data' => $reservation->fresh()->load(['user', 'activity', 'schedule']),
        ]);
    }
}
