<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Doctor>
 */
class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->firstName() . ' ' . fake()->lastName();
        
        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . uniqid(),
            'specialty' => 'Medicina Interna',
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'bio' => fake()->paragraph(),
            'is_active' => true,
            'available_hours' => [
                'monday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
                'tuesday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
                'wednesday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
                'thursday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
                'friday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
                'saturday' => ['is_available' => false, 'start' => '09:00', 'end' => '13:00'],
                'sunday' => ['is_available' => false, 'start' => null, 'end' => null],
            ],
        ];
    }
}
