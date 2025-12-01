<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'specialty',
        'email',
        'phone',
        'bio',
        'is_active',
        'available_hours',
    ];

    protected $casts = [
        'available_hours' => 'array',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the route key for model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get all appointments for this doctor.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get available slots for a given date.
     * 
     * @param string $date Format: Y-m-d
     * @return array Array of available time slots
     */
    public function getAvailableSlots(string $date): array
    {
        $dayOfWeek = strtolower(\Carbon\Carbon::parse($date)->format('l'));
        
        if (!isset($this->available_hours[$dayOfWeek])) {
            return [];
        }

        $dayHours = $this->available_hours[$dayOfWeek];
        
        if (!$dayHours['is_available']) {
            return [];
        }

        $startTime = \Carbon\Carbon::parse($date . ' ' . $dayHours['start']);
        $endTime = \Carbon\Carbon::parse($date . ' ' . $dayHours['end']);
        $duration = config('app.appointment_duration_minutes', 20);

        $slots = [];
        $current = $startTime->copy();

        while ($current->copy()->addMinutes($duration) <= $endTime) {
            $slot = $current->copy();
            
            // Check if slot is already booked
            $isBooked = $this->appointments()
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereBetween('scheduled_at', [
                    $slot,
                    $slot->copy()->addMinutes($duration)
                ])
                ->exists();

            if (!$isBooked) {
                $slots[] = $slot->format('H:i');
            }

            $current = $current->copy()->addMinutes($duration);
        }

        return $slots;
    }

    /**
     * Get available dates for the next N weeks.
     */
    public function getAvailableDates(int $weeks = 4): array
    {
        $dates = [];
        $today = \Carbon\Carbon::today();

        for ($i = 0; $i < $weeks * 7; $i++) {
            $date = $today->copy()->addDays($i);
            $dayOfWeek = strtolower($date->format('l'));

            if (isset($this->available_hours[$dayOfWeek]) && $this->available_hours[$dayOfWeek]['is_available']) {
                $slots = $this->getAvailableSlots($date->format('Y-m-d'));
                if (!empty($slots)) {
                    $dates[$date->format('Y-m-d')] = $slots;
                }
            }
        }

        return $dates;
    }
}
