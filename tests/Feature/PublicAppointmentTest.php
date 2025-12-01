<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class PublicAppointmentTest extends TestCase
{
    use RefreshDatabase;

    private Doctor $doctor;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->doctor = Doctor::factory()->create();
    }

    /**
     * Test public can view doctor list.
     */
    public function test_public_can_view_doctors_list(): void
    {
        $response = $this->get(route('doctors.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($assert) =>
            $assert->component('Public/DoctorIndex')
                ->has('doctors', 1)
                ->where('doctors.0.name', $this->doctor->name)
        );
    }

    /**
     * Test public can view doctor profile.
     */
    public function test_public_can_view_doctor_profile(): void
    {
        $response = $this->get(route('doctors.show', $this->doctor->slug));

        $response->assertStatus(200);
        $response->assertInertia(fn ($assert) =>
            $assert->component('Public/DoctorShow')
                ->where('doctor.name', $this->doctor->name)
                ->has('available_dates')
        );
    }

    /**
     * Test public can view appointment creation form.
     */
    public function test_public_can_view_appointment_creation_form(): void
    {
        $date = Carbon::tomorrow()->format('Y-m-d');
        $slots = $this->doctor->getAvailableSlots($date);
        $startTime = $date . ' ' . $slots[0];

        $response = $this->get(route('appointments.create', [
            'doctor' => $this->doctor->slug,
            'start' => $startTime,
        ]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($assert) =>
            $assert->component('Public/AppointmentCreate')
                ->where('doctor.slug', $this->doctor->slug)
        );
    }

    /**
     * Test public can create appointment with valid data.
     */
    public function test_public_can_create_appointment_with_valid_data(): void
    {
        $date = Carbon::tomorrow()->format('Y-m-d');
        $slots = $this->doctor->getAvailableSlots($date);
        $startTime = Carbon::parse($date . ' ' . $slots[0]);

        $response = $this->postJson(route('appointments.store'), [
            'doctor_slug' => $this->doctor->slug,
            'patient_name' => 'John Doe',
            'patient_email' => 'john@example.com',
            'patient_phone' => '1234567890',
            'scheduled_at' => $startTime->format('Y-m-d H:i'),
            'notes' => 'I have a headache',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('appointments', [
            'doctor_id' => $this->doctor->id,
            'patient_name' => 'John Doe',
            'patient_email' => 'john@example.com',
            'status' => Appointment::STATUS_PENDING,
        ]);
    }

    /**
     * Test public cannot create appointment with invalid email.
     */
    public function test_public_cannot_create_appointment_with_invalid_email(): void
    {
        $date = Carbon::tomorrow()->format('Y-m-d');
        $slots = $this->doctor->getAvailableSlots($date);
        $startTime = Carbon::parse($date . ' ' . $slots[0]);

        $response = $this->postJson(route('appointments.store'), [
            'doctor_slug' => $this->doctor->slug,
            'patient_name' => 'John Doe',
            'patient_email' => 'invalid-email',
            'scheduled_at' => $startTime->format('Y-m-d H:i'),
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('appointments', 0);
    }

    /**
     * Test public cannot create appointment for past date.
     */
    public function test_public_cannot_create_appointment_for_past_date(): void
    {
        $pastDate = Carbon::yesterday()->format('Y-m-d H:i');

        $response = $this->postJson(route('appointments.store'), [
            'doctor_slug' => $this->doctor->slug,
            'patient_name' => 'John Doe',
            'patient_email' => 'john@example.com',
            'scheduled_at' => $pastDate,
        ]);

        $response->assertStatus(422);
    }

    /**
     * Test public can view appointment status.
     */
    public function test_public_can_view_appointment_status(): void
    {
        $appointment = Appointment::factory()->create([
            'doctor_id' => $this->doctor->id,
        ]);

        $response = $this->get(route('appointments.show', $appointment->slug));

        $response->assertStatus(200);
        $response->assertInertia(fn ($assert) =>
            $assert->component('Public/AppointmentShow')
                ->where('appointment.patient_name', $appointment->patient_name)
                ->where('appointment.status', $appointment->status)
        );
    }
}
