<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Schedule;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(
        private readonly ReservationService $reservationService
    ) {}

    public function index(Request $request): View
    {
        $reservations = Reservation::with(['user', 'activity', 'schedule'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('activity_id'), fn ($q) => $q->where('activity_id', $request->integer('activity_id')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    public function edit(Reservation $reservation): View
    {
        $reservation->load(['user', 'activity', 'schedule']);

        $schedules = $reservation->activity->schedules()
            ->where('is_available', true)
            ->where('start_at', '>', now())
            ->orderBy('start_at')
            ->get();

        return view('admin.reservations.edit', compact('reservation', 'schedules'));
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,completed,cancelled'],
            'schedule_id' => ['required', 'exists:schedules,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $schedule = Schedule::findOrFail($validated['schedule_id']);
        $this->reservationService->validateScheduleBelongsToActivity($schedule, $reservation->activity_id);

        if ($validated['status'] !== 'cancelled') {
            $this->reservationService->validateScheduleAvailability($schedule, $reservation);
        }

        $reservation->update($validated);

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Reserva actualizada exitosamente.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->update(['status' => 'cancelled']);

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Reserva cancelada exitosamente.');
    }
}
