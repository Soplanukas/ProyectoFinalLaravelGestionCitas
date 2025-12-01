<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'slug',
        'patient_name',
        'patient_email',
        'patient_phone',
        'scheduled_at',
        'status',
        'notes',
    ];

    protected $appends = ['scheduled_at_display'];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the scheduled_at datetime in the application timezone formatted for display
     */
    public function getScheduledAtForDisplay(): string
    {
        return $this->scheduled_at->format('d/m/Y') . ' a las ' . $this->scheduled_at->format('H:i');
    }

    /**
     * Get scheduled_at formatted for frontend display
     */
    public function getScheduledAtDisplayAttribute(): string
    {
        return $this->getScheduledAtForDisplay();
    }

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_COMPLETED = 'completed';
    const STATUS_REJECTED = 'rejected';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get the route key for model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the doctor for this appointment.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Check if appointment is pending.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if appointment is confirmed.
     */
    public function isConfirmed(): bool
    {
        return $this->status === self::STATUS_CONFIRMED;
    }

    /**
     * Check if appointment can be accepted.
     */
    public function canBeAccepted(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if appointment can be rejected.
     */
    public function canBeRejected(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }
}
