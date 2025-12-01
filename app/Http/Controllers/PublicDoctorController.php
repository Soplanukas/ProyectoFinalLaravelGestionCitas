<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Inertia\Inertia;

class PublicDoctorController extends Controller
{
    /**
     * Display a listing of available doctors for public users.
     */
    public function index()
    {
        $doctors = Doctor::where('is_active', true)
            ->select(['id', 'name', 'slug', 'specialty', 'email', 'bio', 'phone', 'available_hours'])
            ->get()
            ->map(function ($doctor) {
                return [
                    'id' => $doctor->id,
                    'name' => $doctor->name,
                    'slug' => $doctor->slug,
                    'specialty' => $doctor->specialty,
                    'email' => $doctor->email,
                    'bio' => $doctor->bio,
                    'phone' => $doctor->phone,
                    'available_hours' => $doctor->available_hours,
                    'available_dates' => $doctor->getAvailableDates(4), // Next 4 weeks
                ];
            });

        return Inertia::render('Public/DoctorIndex', [
            'doctors' => $doctors,
        ]);
    }

    /**
     * Display the specified doctor's profile and available slots.
     */
    public function show(Doctor $doctor)
    {
        if (!$doctor->is_active) {
            abort(404);
        }

        $availableDates = $doctor->getAvailableDates(4);

        return Inertia::render('Public/DoctorShow', [
            'doctor' => [
                'id' => $doctor->id,
                'name' => $doctor->name,
                'slug' => $doctor->slug,
                'specialty' => $doctor->specialty,
                'email' => $doctor->email,
                'bio' => $doctor->bio,
                'phone' => $doctor->phone,
                'available_hours' => $doctor->available_hours,
            ],
            'available_dates' => $availableDates,
        ]);
    }

    /**
     * Get available slots for a specific date.
     */
    public function getAvailableSlots(Doctor $doctor, $date)
    {
        if (!$doctor->is_active) {
            abort(404);
        }

        $slots = $doctor->getAvailableSlots($date);

        return response()->json([
            'date' => $date,
            'slots' => $slots,
        ]);
    }
}
