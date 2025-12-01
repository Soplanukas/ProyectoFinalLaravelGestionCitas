<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAppointmentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Doctor $doctor;
    private Appointment $appointment;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create();
        $this->doctor = Doctor::factory()->create();
        $this->appointment = Appointment::factory()->create([
            'doctor_id' => $this->doctor->id,
            'status' => Appointment::STATUS_PENDING,
        ]);
    }

    /**
     * Test admin can view appointments list.
     */
    public function test_admin_can_view_appointments_list(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('appointments.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($assert) =>
            $assert->component('Admin/Appointments/Index')
                ->has('appointments.data', 1)
        );
    }

    /**
     * Test admin can accept pending appointment.
     */
    public function test_admin_can_accept_pending_appointment(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('appointments.accept', $this->appointment));

        $this->appointment->refresh();
        $this->assertEquals(Appointment::STATUS_CONFIRMED, $this->appointment->status);
    }

    /**
     * Test admin can reject pending appointment.
     */
    public function test_admin_can_reject_pending_appointment(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('appointments.reject', $this->appointment), [
                'reason' => 'Doctor is unavailable',
            ]);

        $this->appointment->refresh();
        $this->assertEquals(Appointment::STATUS_REJECTED, $this->appointment->status);
    }

    /**
     * Test admin can mark appointment as completed.
     */
    public function test_admin_can_mark_appointment_as_completed(): void
    {
        $this->appointment->update(['status' => Appointment::STATUS_CONFIRMED]);

        $response = $this->actingAs($this->admin)
            ->post(route('appointments.complete', $this->appointment));

        $this->appointment->refresh();
        $this->assertEquals(Appointment::STATUS_COMPLETED, $this->appointment->status);
    }

    /**
     * Test admin can filter appointments by status.
     */
    public function test_admin_can_filter_appointments_by_status(): void
    {
        Appointment::factory()->create([
            'doctor_id' => $this->doctor->id,
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('appointments.index', ['status' => Appointment::STATUS_PENDING]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($assert) =>
            $assert->component('Admin/Appointments/Index')
                ->has('appointments.data', 1)
                ->where('appointments.data.0.status', Appointment::STATUS_PENDING)
        );
    }

    /**
     * Test admin can filter appointments by doctor.
     */
    public function test_admin_can_filter_appointments_by_doctor(): void
    {
        $otherDoctor = Doctor::factory()->create();
        Appointment::factory()->create([
            'doctor_id' => $otherDoctor->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('appointments.index', ['doctor_id' => $this->doctor->id]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($assert) =>
            $assert->component('Admin/Appointments/Index')
                ->has('appointments.data', 1)
                ->where('appointments.data.0.doctor_id', $this->doctor->id)
        );
    }

    /**
     * Test non-authenticated user cannot access admin panel.
     */
    public function test_non_authenticated_user_cannot_access_admin_panel(): void
    {
        $response = $this->get(route('appointments.index'));

        $response->assertRedirect(route('login'));
    }
}
