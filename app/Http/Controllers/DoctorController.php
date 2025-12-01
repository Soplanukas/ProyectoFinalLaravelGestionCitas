<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class DoctorController extends Controller
{
    /**
     * Display a listing of the doctors.
     */
    public function index()
    {
        $doctors = Doctor::paginate(10);

        return Inertia::render('Admin/Doctors/Index', [
            'doctors' => $doctors,
        ]);
    }

    /**
     * Show the form for creating a new doctor.
     */
    public function create()
    {
        return Inertia::render('Admin/Doctors/Create');
    }

    /**
     * Store a newly created doctor in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(6);
        $validated['specialty'] = config('app.specialty', 'Medicina Interna');
        $validated['available_hours'] = [
            'monday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
            'tuesday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
            'wednesday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
            'thursday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
            'friday' => ['is_available' => true, 'start' => '08:00', 'end' => '17:00'],
            'saturday' => ['is_available' => false, 'start' => '09:00', 'end' => '13:00'],
            'sunday' => ['is_available' => false, 'start' => null, 'end' => null],
        ];

        Doctor::create($validated);

        return redirect()->route('doctors.index')->with('success', 'Doctor creado exitosamente.');
    }

    /**
     * Display the specified doctor.
     */
    public function show(Doctor $doctor)
    {
        return Inertia::render('Admin/Doctors/Show', [
            'doctor' => $doctor,
        ]);
    }

    /**
     * Show the form for editing the specified doctor.
     */
    public function edit(Doctor $doctor)
    {
        return Inertia::render('Admin/Doctors/Edit', [
            'doctor' => $doctor,
        ]);
    }

    /**
     * Update the specified doctor in storage.
     */
    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email,' . $doctor->id,
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'available_hours' => 'nullable|array',
        ]);

        $doctor->update($validated);

        return redirect()->route('doctors.show', $doctor)->with('success', 'Doctor actualizado exitosamente.');
    }

    /**
     * Remove the specified doctor from storage.
     */
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Doctor eliminado exitosamente.');
    }
}
