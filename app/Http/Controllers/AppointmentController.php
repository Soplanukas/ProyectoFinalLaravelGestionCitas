<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Mail\AppointmentAccepted;
use App\Mail\AppointmentRejected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class AppointmentController extends Controller
{
    /**
     * Display a listing of appointments.
     */
    public function index(Request $request)
    {
        $query = Appointment::with('doctor');

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by doctor
        if ($request->has('doctor_id') && $request->doctor_id !== '') {
            $query->where('doctor_id', $request->doctor_id);
        }

        // Filter by date range
        if ($request->has('from_date') && $request->from_date !== '') {
            $query->whereDate('scheduled_at', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date !== '') {
            $query->whereDate('scheduled_at', '<=', $request->to_date);
        }

        $appointments = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Transform appointments to include formatted dates
        $appointments->getCollection()->transform(function ($appointment) {
            $appointment->scheduled_at_display = $appointment->getScheduledAtForDisplay();
            return $appointment;
        });
        
        $doctors = Doctor::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('Admin/Appointments/Index', [
            'appointments' => $appointments,
            'doctors' => $doctors,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment)
    {
        $appointment->load('doctor');
        
        // Ensure the formatted date is included in the response
        $appointment->scheduled_at_display = $appointment->getScheduledAtForDisplay();

        return Inertia::render('Admin/Appointments/Show', [
            'appointment' => $appointment,
        ]);
    }

    /**
     * Accept an appointment.
     */
    public function accept(Appointment $appointment)
    {
        if (!$appointment->canBeAccepted()) {
            return response()->json([
                'message' => 'Esta cita no puede ser aceptada.',
            ], 422);
        }

        $appointment->update(['status' => Appointment::STATUS_CONFIRMED]);

        // Send confirmation email
        try {
            Mail::to($appointment->patient_email)->send(new AppointmentAccepted($appointment));
        } catch (\Exception $e) {
            Log::error('Error sending appointment accepted email: ' . $e->getMessage());
        }

        return redirect()->route('admin.appointments.show', $appointment)
            ->with('success', 'Cita confirmada exitosamente.');
    }

    /**
     * Reject an appointment.
     */
    public function reject(Appointment $appointment, Request $request)
    {
        if (!$appointment->canBeRejected()) {
            return response()->json([
                'message' => 'Esta cita no puede ser rechazada.',
            ], 422);
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $appointment->update(['status' => Appointment::STATUS_REJECTED]);

        // Send rejection email
        try {
            Mail::to($appointment->patient_email)
                ->send(new AppointmentRejected($appointment, $validated['reason'] ?? null));
        } catch (\Exception $e) {
            Log::error('Error sending appointment rejected email: ' . $e->getMessage());
        }

        return redirect()->route('admin.appointments.show', $appointment)
            ->with('success', 'Cita rechazada exitosamente.');
    }

    /**
     * Cancel an appointment.
     */
    public function cancel(Appointment $appointment, Request $request)
    {
        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);

        // Send cancellation email
        try {
            Mail::to($appointment->patient_email)
                ->send(new AppointmentRejected($appointment, 'Cita cancelada. ' . ($validated['reason'] ?? '')));
        } catch (\Exception $e) {
            Log::error('Error sending appointment cancellation email: ' . $e->getMessage());
        }

        return redirect()->route('admin.appointments.show', $appointment)
            ->with('success', 'Cita cancelada exitosamente.');
    }

    /**
     * Mark an appointment as completed.
     */
    public function complete(Appointment $appointment)
    {
        if (!$appointment->isConfirmed()) {
            return response()->json([
                'message' => 'Solo se pueden completar citas confirmadas.',
            ], 422);
        }

        $appointment->update(['status' => Appointment::STATUS_COMPLETED]);

        return redirect()->route('admin.appointments.show', $appointment)
            ->with('success', 'Cita marcada como completada.');
    }
}
