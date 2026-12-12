<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\HospitalNotification;
use App\Models\MedicalRecord;
use App\Models\Prescription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function dashboard(): View
    {
        $doctor = Auth::user()->load('doctorProfile');
        $today = Carbon::today();

        $todayAppointments = Appointment::with(['patient.patientProfile'])
            ->where('doctor_id', $doctor->id)
            ->whereDate('scheduled_at', $today)
            ->orderBy('scheduled_at')
            ->get();

        $upcomingAppointments = Appointment::with(['patient.patientProfile'])
            ->where('doctor_id', $doctor->id)
            ->where('scheduled_at', '>=', $today)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->orderBy('scheduled_at')
            ->limit(8)
            ->get();

        $patients = User::with([
            'patientProfile',
            'patientRecords' => fn ($q) => $q->latest('recorded_at')->limit(3),
            'patientPrescriptions' => fn ($q) => $q->latest('prescribed_at')->limit(3),
        ])
            ->where('role', 'patient')
            ->orderBy('name')
            ->get();

        $recentRecords = MedicalRecord::with(['patient.patientProfile'])
            ->where('doctor_id', $doctor->id)
            ->latest('recorded_at')
            ->limit(5)
            ->get();

        $refillRequests = Prescription::with(['patient.patientProfile'])
            ->where('doctor_id', $doctor->id)
            ->where('status', 'refill_requested')
            ->latest('prescribed_at')
            ->get();

        $stats = [
            'today_count' => $todayAppointments->count(),
            'pending_triage' => Appointment::where('doctor_id', $doctor->id)->where('status', 'pending')->count(),
            'active_patients' => $patients->count(),
            'active_rx' => Prescription::where('doctor_id', $doctor->id)->where('status', 'active')->count(),
        ];

        return view('doctor.dashboard', compact(
            'doctor',
            'todayAppointments',
            'upcomingAppointments',
            'patients',
            'recentRecords',
            'refillRequests',
            'stats'
        ));
    }

    public function appointments(Request $request): View
    {
        $doctor = Auth::user()->load('doctorProfile');
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Appointment::with(['patient.patientProfile'])
            ->where('doctor_id', $doctor->id);

        if ($status !== 'all' && in_array($status, ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('appointment_code', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%")
                    ->orWhereHas('patient', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        $appointments = $query->orderByDesc('scheduled_at')->get();
        $patients = User::with('patientProfile')->where('role', 'patient')->orderBy('name')->get();

        return view('doctor.appointments', compact('doctor', 'appointments', 'patients', 'status', 'search'));
    }

    public function updateAppointment(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_unless($appointment->doctor_id === Auth::id(), 403);

        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,in_progress,completed,cancelled'],
            'room_number' => ['nullable', 'string', 'max:30'],
            'doctor_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $appointment->update($data);

        HospitalNotification::create([
            'user_id' => $appointment->patient_id,
            'title' => "Appointment {$appointment->appointment_code} Updated",
            'message' => Auth::user()->name . ' updated your visit status to ' . str_replace('_', ' ', $data['status']) . '.',
            'type' => 'appointment',
        ]);

        return back()->with('success', "Appointment {$appointment->appointment_code} updated to " . str_replace('_', ' ', $data['status']) . '.');
    }

    public function patients(Request $request): View
    {
        $doctor = Auth::user()->load('doctorProfile');
        $search = trim((string) $request->query('q', ''));

        $query = User::with([
            'patientProfile',
            'patientRecords' => fn ($q) => $q->with('doctor')->latest('recorded_at')->limit(4),
            'patientPrescriptions' => fn ($q) => $q->with('doctor')->latest('prescribed_at')->limit(4),
            'patientAppointments' => fn ($q) => $q->with('doctor')->latest('scheduled_at')->limit(4),
        ])->where('role', 'patient');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('patientProfile', fn ($pq) => $pq->where('mrn', 'like', "%{$search}%"));
            });
        }

        $patients = $query->orderBy('name')->get();

        return view('doctor.patients', compact('doctor', 'patients', 'search'));
    }

    public function prescriptions(Request $request): View
    {
        $doctor = Auth::user()->load('doctorProfile');
        $status = $request->query('status', 'all');

        $query = Prescription::with(['patient.patientProfile'])
            ->where('doctor_id', $doctor->id);

        if ($status !== 'all' && in_array($status, ['active', 'refill_requested', 'completed'], true)) {
            $query->where('status', $status);
        }

        $prescriptions = $query->latest('prescribed_at')->get();
        $patients = User::with('patientProfile')->where('role', 'patient')->orderBy('name')->get();

        return view('doctor.prescriptions', compact('doctor', 'prescriptions', 'patients', 'status'));
    }

    public function storePrescription(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:users,id'],
            'medication_name' => ['required', 'string', 'max:150'],
            'dosage' => ['required', 'string', 'max:80'],
            'frequency' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'string', 'max:80'],
            'instructions' => ['nullable', 'string', 'max:1000'],
        ]);

        $rxNumber = 'RX-' . random_int(51000, 99999);

        Prescription::create([
            'rx_number' => $rxNumber,
            'patient_id' => $data['patient_id'],
            'doctor_id' => Auth::id(),
            'medication_name' => $data['medication_name'],
            'dosage' => $data['dosage'],
            'frequency' => $data['frequency'],
            'duration' => $data['duration'],
            'instructions' => $data['instructions'],
            'status' => 'active',
            'prescribed_at' => now(),
        ]);

        return back()->with('success', "Prescription {$rxNumber} issued and added to the patient's chart.");
    }

    public function updatePrescriptionStatus(Request $request, Prescription $prescription): RedirectResponse
    {
        abort_unless($prescription->doctor_id === Auth::id(), 403);

        $data = $request->validate([
            'status' => ['required', 'in:active,completed,refill_requested'],
        ]);

        $prescription->update(['status' => $data['status']]);

        if ($data['status'] === 'active') {
            HospitalNotification::create([
                'user_id' => $prescription->patient_id,
                'title' => "Refill Approved ({$prescription->rx_number})",
                'message' => Auth::user()->name . " approved your refill for {$prescription->medication_name}.",
                'type' => 'prescription',
            ]);
        }

        return back()->with('success', "Prescription {$prescription->rx_number} status updated.");
    }

    public function records(Request $request): View
    {
        $doctor = Auth::user()->load('doctorProfile');
        $type = $request->query('type', 'all');

        $query = MedicalRecord::with(['patient.patientProfile'])
            ->where('doctor_id', $doctor->id);

        if ($type !== 'all' && in_array($type, ['consultation', 'lab_result', 'imaging', 'discharge'], true)) {
            $query->where('record_type', $type);
        }

        $records = $query->latest('recorded_at')->get();
        $patients = User::with('patientProfile')->where('role', 'patient')->orderBy('name')->get();

        return view('doctor.records', compact('doctor', 'records', 'patients', 'type'));
    }

    public function storeRecord(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:users,id'],
            'record_type' => ['required', 'in:consultation,lab_result,imaging,discharge'],
            'diagnosis' => ['required', 'string', 'max:200'],
            'symptoms' => ['nullable', 'string', 'max:1000'],
            'treatment_plan' => ['nullable', 'string', 'max:2000'],
            'blood_pressure' => ['nullable', 'string', 'max:20'],
            'heart_rate' => ['nullable', 'integer', 'min:30', 'max:240'],
            'temperature' => ['nullable', 'numeric', 'min:34', 'max:43'],
            'spo2' => ['nullable', 'integer', 'min:50', 'max:100'],
            'weight_kg' => ['nullable', 'numeric', 'min:1', 'max:350'],
        ]);

        MedicalRecord::create(array_merge($data, [
            'doctor_id' => Auth::id(),
            'recorded_at' => now(),
        ]));

        return back()->with('success', 'Clinical record and vitals saved to patient chart.');
    }

    public function profile(): View
    {
        $doctor = Auth::user()->load('doctorProfile');

        return view('doctor.profile', compact('doctor'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $doctor = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'specialty' => ['required', 'string', 'max:100'],
            'department' => ['required', 'string', 'max:100'],
            'room_number' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:available,in_consultation,on_rounds,off_duty'],
            'bio' => ['nullable', 'string', 'max:1500'],
        ]);

        $doctor->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
        ]);

        $doctor->doctorProfile()->update([
            'specialty' => $data['specialty'],
            'department' => $data['department'],
            'room_number' => $data['room_number'],
            'status' => $data['status'],
            'bio' => $data['bio'],
        ]);

        return back()->with('success', 'Physician profile and duty status updated.');
    }
}
