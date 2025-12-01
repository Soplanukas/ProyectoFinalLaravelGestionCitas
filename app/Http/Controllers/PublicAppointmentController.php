<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Mail\AppointmentCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Carbon\Carbon;

class PublicAppointmentController extends Controller
{
    /**
     * Show the form for creating a new appointment.
     */
    public function create(Request $request)
    {
        $doctorSlug = $request->query('doctor');
        $doctor = Doctor::where('slug', $doctorSlug)->firstOrFail();
        $startTime = $request->query('start');

        if (!$doctor->is_active) {
            abort(404);
        }

        // Validate the requested start time is available
        try {
            $requestedTime = Carbon::parse($startTime);
            $date = $requestedTime->format('Y-m-d');
            $availableSlots = $doctor->getAvailableSlots($date);

            if (!in_array($requestedTime->format('H:i'), $availableSlots)) {
                abort(404, 'El horario solicitado no está disponible.');
            }
        } catch (\Exception $e) {
            abort(404, 'Horario inválido.');
        }

        return Inertia::render('Public/AppointmentCreate', [
            'doctor' => [
                'id' => $doctor->id,
                'name' => $doctor->name,
                'slug' => $doctor->slug,
                'specialty' => $doctor->specialty,
            ],
            'scheduled_at' => $startTime,
        ]);
    }

    /**
     * Store a newly created appointment in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = Validator::make($request->all(), [
            'doctor_slug' => 'required|string|exists:doctors,slug',
            'patient_name' => 'required|string|max:255',
            'patient_email' => 'required|email|max:255',
            'patient_phone' => 'nullable|string|max:20',
            'scheduled_at' => 'required|date_format:Y-m-d H:i|after:now',
            'notes' => 'nullable|string|max:1000',
        ])->validate();

        $doctor = Doctor::where('slug', $validated['doctor_slug'])->firstOrFail();

        if (!$doctor->is_active) {
            return back()->withErrors(['message' => 'El doctor no está disponible.']);
        }

        $scheduledAt = Carbon::parse($validated['scheduled_at']);
        $date = $scheduledAt->format('Y-m-d');
        $duration = config('app.appointment_duration_minutes', 20);

        // Validate availability
        $availableSlots = $doctor->getAvailableSlots($date);
        
        if (!in_array($scheduledAt->format('H:i'), $availableSlots)) {
            return back()->withErrors(['scheduled_at' => 'El horario ha sido ocupado o no está disponible.']);
        }

        // Create appointment
        $appointment = new Appointment();
        $appointment->doctor_id = $doctor->id;
        $appointment->slug = 'apt-' . Str::random(12);
        $appointment->patient_name = $validated['patient_name'];
        $appointment->patient_email = $validated['patient_email'];
        $appointment->patient_phone = $validated['patient_phone'];
        $appointment->scheduled_at = $scheduledAt;
        $appointment->status = Appointment::STATUS_PENDING;
        $appointment->notes = $validated['notes'] ?? null;
        $appointment->save();

        // Send confirmation email
        try {
            Mail::to($appointment->patient_email)->send(new AppointmentCreated($appointment));
        } catch (\Exception $e) {
            Log::error('Error sending appointment created email: ' . $e->getMessage());
        }

        return redirect()->route('public.appointments.show', $appointment)
            ->with('success', 'Cita agendada exitosamente.');
    }

    /**
     * Display the status of a specific appointment.
     */
    public function show(Appointment $appointment)
    {
        return Inertia::render('Public/AppointmentShow', [
            'appointment' => [
                'slug' => $appointment->slug,
                'patient_name' => $appointment->patient_name,
                'patient_email' => $appointment->patient_email,
                'scheduled_at' => $appointment->scheduled_at,
                'status' => $appointment->status,
                'doctor' => [
                    'name' => $appointment->doctor->name,
                    'specialty' => $appointment->doctor->specialty,
                ],
            ],
        ]);
    }
}
