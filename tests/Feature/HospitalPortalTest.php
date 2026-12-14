<?php

namespace Tests\Feature;

use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HospitalPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        // Portal tests below exercise dashboards, not the first-login password change.
        User::query()->update(['must_change_password' => false]);
    }

    public function test_login_and_register_pages_render_hospital_name(): void
    {
        $this->get('/')->assertOk()->assertSee('Maryam Abacha Women');
        $this->get('/login')->assertOk()->assertSee('Maryam Abacha Women');
        $this->get('/register')->assertOk()->assertSee('Maryam Abacha Women');
    }

    public function test_admin_can_authenticate_manage_doctors_patients_and_users(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@mawch-sokoto.org',
            'password' => 'password',
            'portal' => 'admin',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Hospital Overview');
        $this->get(route('admin.doctors'))->assertOk()->assertSee('Doctors & Clinical Staff');
        $this->get(route('admin.patients'))->assertOk()->assertSee('Hospital Patient Registry');
        $this->get(route('admin.appointments'))->assertOk()->assertSee('Hospital Appointments Monitor');
        $this->get(route('admin.records'))->assertOk()->assertSee('Clinical Records & Pharmacy Audit');
        $this->get(route('admin.users'))->assertOk()->assertSee('System User Accounts');

        // Admin cannot access doctor/patient portals directly
        $this->get(route('doctor.dashboard'))->assertRedirect(route('admin.dashboard'));
        $this->get(route('patient.dashboard'))->assertRedirect(route('admin.dashboard'));

        // Admin onboards a new doctor
        $this->post(route('admin.doctors.store'), [
            'name' => 'Dr. Sadiya Umar',
            'email' => 's.umar@mawch-sokoto.org',
            'phone' => '+234 800 000 0101',
            'password' => 'password123',
            'specialty' => 'Pediatrics',
            'department' => 'Pediatric Outpatient Unit',
            'license_number' => 'MDCN-99100-SK',
            'room_number' => 'Peds Clinic 205',
            'years_experience' => 7,
            'consultation_fee' => 4500,
            'status' => 'available',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 's.umar@mawch-sokoto.org',
            'role' => 'doctor',
        ]);

        // Admin creates a new administrator account
        $this->post(route('admin.users.store-admin'), [
            'name' => 'Mal. Abubakar Sani',
            'email' => 'a.sani@mawch-sokoto.org',
            'phone' => '+234 800 000 0102',
            'password' => 'password123',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'a.sani@mawch-sokoto.org',
            'role' => 'admin',
        ]);
    }

    public function test_doctor_can_authenticate_and_use_all_doctor_routes(): void
    {
        $response = $this->post('/login', [
            'email' => 'doctor@mawch-sokoto.org',
            'password' => 'password',
            'portal' => 'doctor',
        ]);

        $response->assertRedirect(route('doctor.dashboard'));

        $this->get(route('doctor.dashboard'))->assertOk()->assertSee('Clinical Overview');
        $this->get(route('doctor.appointments'))->assertOk()->assertSee('Appointments & Triage Queue');
        $this->get(route('doctor.patients'))->assertOk()->assertSee('Patient Directory & Charts');
        $this->get(route('doctor.prescriptions'))->assertOk()->assertSee('Electronic Prescriptions');
        $this->get(route('doctor.records'))->assertOk()->assertSee('Clinical Records & Vitals');
        $this->get(route('doctor.profile'))->assertOk()->assertSee('Physician Duty & Profile');

        // Doctor blocked from admin & patient portals
        $this->get(route('admin.dashboard'))->assertRedirect(route('doctor.dashboard'));
        $this->get(route('patient.dashboard'))->assertRedirect(route('doctor.dashboard'));

        $patient = User::where('email', 'patient@mawch-sokoto.org')->firstOrFail();

        $this->post(route('doctor.prescriptions.store'), [
            'patient_id' => $patient->id,
            'medication_name' => 'Amlodipine',
            'dosage' => '5 mg Tablet',
            'frequency' => 'Once daily',
            'duration' => '30 days',
            'instructions' => 'Take in the morning.',
        ])->assertRedirect();

        $this->assertDatabaseHas('prescriptions', [
            'patient_id' => $patient->id,
            'medication_name' => 'Amlodipine',
        ]);
    }

    public function test_patient_can_authenticate_book_appointment_and_request_refill(): void
    {
        $response = $this->post('/login', [
            'email' => 'patient@mawch-sokoto.org',
            'password' => 'password',
            'portal' => 'patient',
        ]);

        $response->assertRedirect(route('patient.dashboard'));

        $this->get(route('patient.dashboard'))->assertOk()->assertSee('Health Overview');
        $this->get(route('patient.appointments'))->assertOk()->assertSee('My Appointments');
        $this->get(route('patient.prescriptions'))->assertOk()->assertSee('Prescriptions & Medications');
        $this->get(route('patient.records'))->assertOk()->assertSee('Medical Records & Lab Results');
        $this->get(route('patient.doctors'))->assertOk()->assertSee('Care Team & Physicians');
        $this->get(route('patient.profile'))->assertOk()->assertSee('Patient Profile & Emergency Details');

        // Patient blocked from admin & doctor portals
        $this->get(route('admin.dashboard'))->assertRedirect(route('patient.dashboard'));
        $this->get(route('doctor.dashboard'))->assertRedirect(route('patient.dashboard'));

        $doctor = User::where('email', 'doctor@mawch-sokoto.org')->firstOrFail();

        $this->post(route('patient.appointments.store'), [
            'doctor_id' => $doctor->id,
            'scheduled_date' => now()->addDays(3)->toDateString(),
            'scheduled_time' => '10:30',
            'visit_type' => 'in_person',
            'reason' => 'Antenatal follow-up visit',
        ])->assertRedirect();

        $this->assertDatabaseHas('appointments', [
            'doctor_id' => $doctor->id,
            'reason' => 'Antenatal follow-up visit',
        ]);

        $rx = Prescription::where('status', 'active')
            ->whereHas('patient', fn ($q) => $q->where('email', 'patient@mawch-sokoto.org'))
            ->firstOrFail();

        $this->patch(route('patient.prescriptions.refill', $rx))->assertRedirect();
        $this->assertSame('refill_requested', $rx->fresh()->status);
    }

    public function test_new_patient_registration_assigns_mawch_mrn(): void
    {
        $response = $this->post('/register', [
            'name' => 'Hafsat Muhammad',
            'email' => 'hafsat.m@example.com',
            'phone' => '+234 800 000 0103',
            'date_of_birth' => '1994-05-10',
            'gender' => 'Female',
            'blood_group' => 'O+',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect(route('patient.dashboard'));

        $user = User::where('email', 'hafsat.m@example.com')->with('patientProfile')->firstOrFail();
        $this->assertSame('patient', $user->role);
        $this->assertStringStartsWith('MAWCH-', $user->patientProfile->mrn);
    }

    public function test_extended_admin_doctor_patient_and_print_features_work(): void
    {
        // Landing page shows announcements, schedule, SOCHEMA, and FAQ
        $this->get('/')
            ->assertOk()
            ->assertSee('Hospital Notices')
            ->assertSee('Outpatient, antenatal')
            ->assertSee('SOCHEMA, NHIA')
            ->assertSee('Frequently asked questions');

        // Admin extended modules + CSV export
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);
        $this->get(route('admin.wards'))->assertOk()->assertSee('Wards & Bed Occupancy');
        $this->get(route('admin.billing'))->assertOk()->assertSee('Billing, Receipts & SOCHEMA Claims');
        $this->get(route('admin.pharmacy'))->assertOk()->assertSee('Pharmacy Inventory');
        $this->get(route('admin.announcements'))->assertOk()->assertSee('Hospital Announcements');
        $this->get(route('admin.export', 'billing'))->assertOk();

        // Doctor extended modules + printable Rx
        $doctor = User::where('email', 'doctor@mawch-sokoto.org')->firstOrFail();
        $this->actingAs($doctor);
        $this->get(route('doctor.labs'))->assertOk()->assertSee('Laboratory & Imaging Orders');
        $this->get(route('doctor.milestones'))->assertOk()->assertSee('Antenatal & Immunization Trackers');
        $this->get(route('doctor.wards'))->assertOk()->assertSee('Ward Admissions');

        $rx = Prescription::firstOrFail();
        $this->get(route('print.prescription', $rx))->assertOk()->assertSee($rx->rx_number);

        // Patient extended modules + notifications + printable invoice
        $patient = User::where('email', 'patient@mawch-sokoto.org')->firstOrFail();
        $this->actingAs($patient);
        $this->get(route('patient.timeline'))->assertOk()->assertSee('Care Milestones Timeline');
        $this->get(route('patient.billing'))->assertOk()->assertSee('Billing, SOCHEMA Coverage & Receipts');
        $this->post(route('notifications.read'))->assertRedirect();

        $invoice = $patient->patientInvoices()->firstOrFail();
        $this->get(route('print.invoice', $invoice))->assertOk()->assertSee($invoice->invoice_number);
    }
}
