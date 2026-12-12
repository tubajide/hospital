<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Prescription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function dashboard(): View
    {
        $patient = Auth::user()->load('patientProfile');

        $upcomingAppointments = Appointment::with(['doctor.doctorProfile'])
            ->where('patient_id', $patient->id)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->orderBy('scheduled_at')
            ->get();

        $latestRecord = MedicalRecord::with('doctor.doctorProfile')
            ->where('patient_id', $patient->id)
            ->latest('recorded_at')
            ->first();

        $activePrescriptions = Prescription::with('doctor.doctorProfile')
            ->where('patient_id', $patient->id)
            ->whereIn('status', ['active', 'refill_requested'])
            ->latest('prescribed_at')
            ->get();

        $recentRecords = MedicalRecord::with('doctor.doctorProfile')
            ->where('patient_id', $patient->id)
            ->latest('recorded_at')
            ->limit(4)
            ->get();

        $doctors = User::with('doctorProfile')
            ->where('role', 'doctor')
            ->orderBy('name')
            ->get();

        return view('patient.dashboard', compact(
            'patient',
            'upcomingAppointments',
            'latestRecord',
            'activePrescriptions',
            'recentRecords',
            'doctors'
        ));
    }

    public function appointments(): View
    {
        $patient = Auth::user()->load('patientProfile');

        $appointments = Appointment::with(['doctor.doctorProfile'])
            ->where('patient_id', $patient->id)
            ->orderByDesc('scheduled_at')
            ->get();

        $doctors = User::with('doctorProfile')
            ->where('role', 'doctor')
            ->orderBy('name')
            ->get();

        return view('patient.appointments', compact('patient', 'appointments', 'doctors'));
    }

    public function storeAppointment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'scheduled_time' => ['required', 'date_format:H:i'],
            'visit_type' => ['required', 'in:in_person,follow_up,telehealth,urgent'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $doctor = User::with('doctorProfile')->where('role', 'doctor')->findOrFail($data['doctor_id']);
        $scheduledAt = Carbon::parse($data['scheduled_date'] . ' ' . $data['scheduled_time']);
        $code = 'APT-' . random_int(8900, 9999);

        Appointment::create([
            'appointment_code' => $code,
            'patient_id' => Auth::id(),
            'doctor_id' => $doctor->id,
            'scheduled_at' => $scheduledAt,
            'visit_type' => $data['visit_type'],
            'status' => 'pending',
            'room_number' => $data['visit_type'] === 'telehealth'
                ? 'Virtual Clinic'
                : ($doctor->doctorProfile?->room_number ?? 'Main Outpatient'),
            'reason' => $data['reason'],
        ]);

        return back()->with('success', "Appointment {$code} requested with {$doctor->name} for {$scheduledAt->format('M j, Y \\a\\t g:i A')}.");
    }

    public function cancelAppointment(Appointment $appointment): RedirectResponse
    {
        abort_unless($appointment->patient_id === Auth::id(), 403);

        if (in_array($appointment->status, ['pending', 'confirmed'], true)) {
            $appointment->update(['status' => 'cancelled']);
        }

        return back()->with('success', "Appointment {$appointment->appointment_code} has been cancelled.");
    }

    public function prescriptions(): View
    {
        $patient = Auth::user()->load('patientProfile');

        $prescriptions = Prescription::with(['doctor.doctorProfile'])
            ->where('patient_id', $patient->id)
            ->latest('prescribed_at')
            ->get();

        return view('patient.prescriptions', compact('patient', 'prescriptions'));
    }

    public function requestRefill(Prescription $prescription): RedirectResponse
    {
        abort_unless($prescription->patient_id === Auth::id(), 403);

        if ($prescription->status === 'active') {
            $prescription->update(['status' => 'refill_requested']);
        }

        return back()->with('success', "Refill request submitted for {$prescription->medication_name} ({$prescription->rx_number}).");
    }

    public function records(): View
    {
        $patient = Auth::user()->load('patientProfile');

        $records = MedicalRecord::with(['doctor.doctorProfile'])
            ->where('patient_id', $patient->id)
            ->latest('recorded_at')
            ->get();

        return view('patient.records', compact('patient', 'records'));
    }

    public function doctors(Request $request): View
    {
        $patient = Auth::user()->load('patientProfile');
        $department = $request->query('department', 'all');

        $query = User::with('doctorProfile')->where('role', 'doctor');

        if ($department !== 'all') {
            $query->whereHas('doctorProfile', fn ($q) => $q->where('department', $department));
        }

        $doctors = $query->orderBy('name')->get();
        $departments = User::where('role', 'doctor')
            ->with('doctorProfile')
            ->get()
            ->pluck('doctorProfile.department')
            ->filter()
            ->unique()
            ->values();

        return view('patient.doctors', compact('patient', 'doctors', 'departments', 'department'));
    }

    public function profile(): View
    {
        $patient = Auth::user()->load('patientProfile');

        return view('patient.profile', compact('patient'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $patient = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'allergies' => ['nullable', 'string', 'max:500'],
            'chronic_conditions' => ['nullable', 'string', 'max:500'],
            'emergency_contact_name' => ['nullable', 'string', 'max:120'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'insurance_provider' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $patient->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
        ]);

        $patient->patientProfile()->update([
            'blood_group' => $data['blood_group'],
            'allergies' => $data['allergies'],
            'chronic_conditions' => $data['chronic_conditions'],
            'emergency_contact_name' => $data['emergency_contact_name'],
            'emergency_contact_phone' => $data['emergency_contact_phone'],
            'insurance_provider' => $data['insurance_provider'],
            'address' => $data['address'],
        ]);

        return back()->with('success', 'Your patient profile and emergency details have been saved.');
    }
}
