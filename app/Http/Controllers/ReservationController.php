<?php

namespace App\Http\Controllers;

use App\Models\Activity;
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

    public function index(): View
    {
        $reservations = auth()->user()
            ->reservations()
            ->with(['activity', 'schedule'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('reservations.index', compact('reservations'));
    }

    public function history(): View
    {
        $reservations = auth()->user()
            ->reservations()
            ->with(['activity', 'schedule'])
            ->whereIn('status', ['completed', 'cancelled'])
            ->latest()
            ->get();

        return view('reservations.history', compact('reservations'));
    }

    public function create(Activity $activity): View
    {
        $schedules = $activity->schedules()
            ->where('is_available', true)
            ->where('start_at', '>', now())
            ->orderBy('start_at')
            ->get()
            ->filter(function (Schedule $schedule) {
                if (! $schedule->hasCapacity()) {
                    return false;
                }

                return ! Reservation::where('user_id', auth()->id())
                    ->where('schedule_id', $schedule->id)
                    ->where('status', '!=', 'cancelled')
                    ->exists();
            });

        return view('reservations.create', compact('activity', 'schedules'));
    }

    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $validated = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $schedule = Schedule::findOrFail($validated['schedule_id']);
        $this->reservationService->validateScheduleBelongsToActivity($schedule, $activity->id);
        $this->reservationService->validateUserDoesNotHaveReservationOnSchedule(auth()->id(), $schedule);
        $this->reservationService->validateScheduleAvailability($schedule);

        auth()->user()->reservations()->create([
            'activity_id' => $activity->id,
            'schedule_id' => $schedule->id,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reserva creada exitosamente.');
    }

    public function edit(Reservation $reservation): View
    {
        $this->authorizeReservation($reservation);

        $schedules = $reservation->activity->schedules()
            ->where('is_available', true)
            ->where('start_at', '>', now())
            ->orderBy('start_at')
            ->get()
            ->filter(function (Schedule $schedule) use ($reservation) {
                if ($schedule->id === $reservation->schedule_id) {
                    return true;
                }

                if (! $schedule->hasCapacity($reservation)) {
                    return false;
                }

                return ! Reservation::where('user_id', $reservation->user_id)
                    ->where('schedule_id', $schedule->id)
                    ->where('status', '!=', 'cancelled')
                    ->where('id', '!=', $reservation->id)
                    ->exists();
            });

        return view('reservations.edit', compact('reservation', 'schedules'));
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->authorizeReservation($reservation);

        $validated = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $schedule = Schedule::findOrFail($validated['schedule_id']);
        $this->reservationService->validateScheduleBelongsToActivity($schedule, $reservation->activity_id);
        $this->reservationService->validateUserDoesNotHaveReservationOnSchedule($reservation->user_id, $schedule, $reservation);
        $this->reservationService->validateScheduleAvailability($schedule, $reservation);

        $reservation->update([
            'schedule_id' => $schedule->id,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reserva actualizada exitosamente.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $this->authorizeReservation($reservation);

        $reservation->update(['status' => 'cancelled']);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reserva cancelada exitosamente.');
    }

    private function authorizeReservation(Reservation $reservation): void
    {
        abort_unless($reservation->user_id === auth()->id(), 403);
        abort_if($reservation->status !== 'pending', 403, 'Solo puedes modificar reservas pendientes.');
    }
}
