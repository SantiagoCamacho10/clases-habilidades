<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = [
        'activity_id',
        'start_at',
        'end_at',
        'capacity',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'capacity' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function activeReservationsCount(?Reservation $excludeReservation = null): int
    {
        $query = $this->reservations()->where('status', '!=', 'cancelled');

        if ($excludeReservation) {
            $query->where('id', '!=', $excludeReservation->id);
        }

        return $query->count();
    }

    public function availableSpots(?Reservation $excludeReservation = null): int
    {
        if (! $this->is_available) {
            return 0;
        }

        return max(0, $this->capacity - $this->activeReservationsCount($excludeReservation));
    }

    public function hasCapacity(?Reservation $excludeReservation = null): bool
    {
        return $this->availableSpots($excludeReservation) > 0;
    }
}
