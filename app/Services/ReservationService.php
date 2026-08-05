<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Schedule;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function validateScheduleAvailability(Schedule $schedule, ?Reservation $excludeReservation = null): void
    {
        if (! $schedule->is_available) {
            $this->fail('schedule_id', 'El horario seleccionado no está disponible.');
        }

        if ($schedule->start_at->isPast()) {
            $this->fail('schedule_id', 'No se pueden reservar horarios pasados.');
        }

        $query = Reservation::where('schedule_id', $schedule->id)
            ->where('status', '!=', 'cancelled');

        if ($excludeReservation) {
            $query->where('id', '!=', $excludeReservation->id);
        }

        if ($query->count() >= $schedule->capacity) {
            $this->fail('schedule_id', 'No hay cupos disponibles para este horario.');
        }
    }

    public function validateScheduleBelongsToActivity(Schedule $schedule, int $activityId): void
    {
        if ($schedule->activity_id !== $activityId) {
            $this->fail('schedule_id', 'El horario no pertenece a la actividad indicada.');
        }
    }

    public function validateUserDoesNotHaveReservationOnSchedule(
        int $userId,
        Schedule $schedule,
        ?Reservation $excludeReservation = null
    ): void {
        $query = Reservation::where('user_id', $userId)
            ->where('schedule_id', $schedule->id)
            ->where('status', '!=', 'cancelled');

        if ($excludeReservation) {
            $query->where('id', '!=', $excludeReservation->id);
        }

        if ($query->exists()) {
            $this->fail('schedule_id', 'Ya tienes una reserva en este horario para esta clase.');
        }
    }

    private function fail(string $field, string $message): void
    {
        throw ValidationException::withMessages([
            $field => $message,
        ]);
    }
}
