<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'pending' => Appointment::where('status', Appointment::STATUS_PENDING)->count(),
            'confirmed' => Appointment::where('status', Appointment::STATUS_CONFIRMED)->count(),
            'completed' => Appointment::where('status', Appointment::STATUS_COMPLETED)->count(),
            'doctors' => Doctor::where('is_active', true)->count(),
        ];

        $recentAppointments = Appointment::with('doctor')
            ->orderBy('scheduled_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($appointment) {
                $appointment->scheduled_at_display = $appointment->getScheduledAtForDisplay();
                return $appointment;
            });

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentAppointments' => $recentAppointments,
        ]);
    }

    /**
     * Get dashboard statistics.
     */
    public function stats()
    {
        return response()->json([
            'pending' => Appointment::where('status', Appointment::STATUS_PENDING)->count(),
            'confirmed' => Appointment::where('status', Appointment::STATUS_CONFIRMED)->count(),
            'rejected' => Appointment::where('status', Appointment::STATUS_REJECTED)->count(),
            'doctors' => Doctor::where('is_active', true)->count(),
        ]);
    }
}
