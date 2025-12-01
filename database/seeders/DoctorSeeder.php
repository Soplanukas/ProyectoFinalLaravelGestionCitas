<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = [
            [
                'name' => 'Dr. Carlos González Martínez',
                'slug' => 'dr-carlos-gonzalez',
                'email' => 'carlos.gonzalez@medicinainterna.local',
                'phone' => '+34 912 345 678',
                'bio' => 'Especialista en enfermedades cardiovasculares y metabolismo. 15 años de experiencia en Medicina Interna.',
            ],
            [
                'name' => 'Dra. María López Rodríguez',
                'slug' => 'dra-maria-lopez',
                'email' => 'maria.lopez@medicinainterna.local',
                'phone' => '+34 912 345 679',
                'bio' => 'Experta en inmunología y enfermedades infecciosas. Especializada en diagnóstico complejo.',
            ],
            [
                'name' => 'Dr. Juan Pérez Sánchez',
                'slug' => 'dr-juan-perez',
                'email' => 'juan.perez@medicinainterna.local',
                'phone' => '+34 912 345 680',
                'bio' => 'Especialista en endocrinología y enfermedades crónicas. Dedicado a la medicina preventiva.',
            ],
        ];

        foreach ($doctors as $doctorData) {
            Doctor::create([
                'name' => $doctorData['name'],
                'slug' => $doctorData['slug'],
                'specialty' => 'Medicina Interna',
                'email' => $doctorData['email'],
                'phone' => $doctorData['phone'],
                'bio' => $doctorData['bio'],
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
            ]);
        }
    }
}
