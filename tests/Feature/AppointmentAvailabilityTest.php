<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class AppointmentAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    private Doctor $doctor;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->doctor = Doctor::factory()->create();
    }

    /**
     * Test that available slots are calculated correctly.
     */
    public function test_available_slots_are_calculated_correctly(): void
    {
        $date = Carbon::tomorrow()->format('Y-m-d');
        $slots = $this->doctor->getAvailableSlots($date);

        $this->assertIsArray($slots);
        $this->assertGreaterThan(0, count($slots));
        
        // Verify slots are in correct format HH:mm
        foreach ($slots as $slot) {
            $this->assertMatchesRegularExpression('/^\d{2}:\d{2}$/', $slot);
        }
    }

    /**
     * Test that booked appointments reduce available slots.
     */
    public function test_booked_appointments_reduce_available_slots(): void
    {
        $date = Carbon::tomorrow()->format('Y-m-d');
        $initialSlots = $this->doctor->getAvailableSlots($date);
        $initialCount = count($initialSlots);

        // Book an appointment
        $scheduledAt = Carbon::parse($date . ' ' . $initialSlots[0]);
        Appointment::create([
            'doctor_id' => $this->doctor->id,
            'slug' => 'apt-test-001',
            'patient_name' => 'Test Patient',
            'patient_email' => 'test@example.com',
            'scheduled_at' => $scheduledAt,
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        $afterSlots = $this->doctor->getAvailableSlots($date);
        $afterCount = count($afterSlots);

        $this->assertLessThan($initialCount, $afterCount);
    }

    /**
     * Test that overlapping appointments are prevented.
     */
    public function test_overlapping_appointments_are_prevented(): void
    {
        $date = Carbon::tomorrow()->format('Y-m-d');
        $slots = $this->doctor->getAvailableSlots($date);
        $scheduledAt = Carbon::parse($date . ' ' . $slots[0]);

        // Create first appointment
        $first = Appointment::create([
            'doctor_id' => $this->doctor->id,
            'slug' => 'apt-test-001',
            'patient_name' => 'Patient 1',
            'patient_email' => 'patient1@example.com',
            'scheduled_at' => $scheduledAt,
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        // Try to create overlapping appointment
        $slotsAfter = $this->doctor->getAvailableSlots($date);
        
        $this->assertFalse(in_array($scheduledAt->format('H:i'), $slotsAfter));
    }

    /**
     * Test that pending appointments block slots.
     */
    public function test_pending_appointments_block_slots(): void
    {
        $date = Carbon::tomorrow()->format('Y-m-d');
        $slots = $this->doctor->getAvailableSlots($date);
        $scheduledAt = Carbon::parse($date . ' ' . $slots[0]);

        // Create pending appointment
        Appointment::create([
            'doctor_id' => $this->doctor->id,
            'slug' => 'apt-test-pending',
            'patient_name' => 'Test Patient',
            'patient_email' => 'test@example.com',
            'scheduled_at' => $scheduledAt,
            'status' => Appointment::STATUS_PENDING,
        ]);

        $slotsAfter = $this->doctor->getAvailableSlots($date);
        
        $this->assertFalse(in_array($scheduledAt->format('H:i'), $slotsAfter));
    }

    /**
     * Test that rejected appointments don't block slots.
     */
    public function test_rejected_appointments_dont_block_slots(): void
    {
        $date = Carbon::tomorrow()->format('Y-m-d');
        $slots = $this->doctor->getAvailableSlots($date);
        $scheduledAt = Carbon::parse($date . ' ' . $slots[0]);

        // Create rejected appointment
        Appointment::create([
            'doctor_id' => $this->doctor->id,
            'slug' => 'apt-test-rejected',
            'patient_name' => 'Test Patient',
            'patient_email' => 'test@example.com',
            'scheduled_at' => $scheduledAt,
            'status' => Appointment::STATUS_REJECTED,
        ]);

        $slotsAfter = $this->doctor->getAvailableSlots($date);
        
        $this->assertTrue(in_array($scheduledAt->format('H:i'), $slotsAfter));
    }

    /**
     * Test available dates for next weeks.
     */
    public function test_available_dates_for_next_weeks(): void
    {
        $availableDates = $this->doctor->getAvailableDates(2);

        $this->assertIsArray($availableDates);
        $this->assertGreaterThan(0, count($availableDates));
        
        // All dates should be in future
        foreach ($availableDates as $date => $slots) {
            $this->assertGreaterThanOrEqual(Carbon::today()->format('Y-m-d'), $date);
            $this->assertIsArray($slots);
            $this->assertGreaterThan(0, count($slots));
        }
    }
}
