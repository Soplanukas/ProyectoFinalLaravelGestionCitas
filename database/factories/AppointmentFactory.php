<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $doctor = Doctor::factory();
        $scheduledAt = Carbon::now()->addDays(rand(1, 30))->setHour(rand(8, 16))->setMinute(0)->setSecond(0);

        return [
            'doctor_id' => $doctor,
            'slug' => 'apt-' . Str::random(12),
            'patient_name' => fake()->firstName() . ' ' . fake()->lastName(),
            'patient_email' => fake()->safeEmail(),
            'patient_phone' => fake()->phoneNumber(),
            'scheduled_at' => $scheduledAt,
            'status' => fake()->randomElement(['pending', 'confirmed', 'completed']),
            'notes' => fake()->optional()->text(),
        ];
    }
}
