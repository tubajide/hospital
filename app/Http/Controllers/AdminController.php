<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\MedicalRecord;
use App\Models\PatientProfile;
use App\Models\Prescription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $today = Carbon::today();

        $stats = [
            'total_doctors' => User::where('role', 'doctor')->count(),
            'total_patients' => User::where('role', 'patient')->count(),
            'today_appointments' => Appointment::whereDate('scheduled_at', $today)->count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'active_prescriptions' => Prescription::whereIn('status', ['active', 'refill_requested'])->count(),
            'total_records' => MedicalRecord::count(),
        ];

        $recentAppointments = Appointment::with(['patient.patientProfile', 'doctor.doctorProfile'])
            ->orderByDesc('scheduled_at')
            ->limit(8)
            ->get();

        $doctors = User::with('doctorProfile')
            ->where('role', 'doctor')
            ->orderBy('name')
            ->get();

        $departments = DoctorProfile::select('department', DB::raw('count(*) as staff_count'))
            ->groupBy('department')
            ->orderByDesc('staff_count')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAppointments', 'doctors', 'departments'));
    }

    public function doctors(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $department = $request->query('department', 'all');

        $query = User::with('doctorProfile')->where('role', 'doctor');

        if ($department !== 'all') {
            $query->whereHas('doctorProfile', fn ($q) => $q->where('department', $department));
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('doctorProfile', fn ($dq) => $dq->where('specialty', 'like', "%{$search}%")->orWhere('license_number', 'like', "%{$search}%"));
            });
        }

        $doctors = $query->orderBy('name')->get();
        $departments = DoctorProfile::distinct()->pluck('department')->sort()->values();

        return view('admin.doctors', compact('doctors', 'departments', 'department', 'search'));
    }

    public function storeDoctor(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
            'specialty' => ['required', 'string', 'max:100'],
            'department' => ['required', 'string', 'max:100'],
            'license_number' => ['required', 'string', 'max:50', 'unique:doctor_profiles,license_number'],
            'room_number' => ['nullable', 'string', 'max:30'],
            'years_experience' => ['required', 'integer', 'min:0', 'max:60'],
            'consultation_fee' => ['required', 'numeric', 'min:0', 'max:500000'],
            'status' => ['required', 'in:available,in_consultation,on_rounds,off_duty'],
            'bio' => ['nullable', 'string', 'max:1500'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role' => 'doctor',
                'password' => Hash::make($data['password']),
                'email_verified_at' => now(),
            ]);

            DoctorProfile::create([
                'user_id' => $user->id,
                'specialty' => $data['specialty'],
                'department' => $data['department'],
                'license_number' => $data['license_number'],
                'room_number' => $data['room_number'] ?? null,
                'years_experience' => $data['years_experience'],
                'consultation_fee' => $data['consultation_fee'],
                'status' => $data['status'],
                'bio' => $data['bio'] ?? null,
            ]);
        });

        return back()->with('success', "Physician account for {$data['name']} has been created.");
    }

    public function updateDoctor(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isDoctor(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'specialty' => ['required', 'string', 'max:100'],
            'department' => ['required', 'string', 'max:100'],
            'room_number' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:available,in_consultation,on_rounds,off_duty'],
        ]);

        $user->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
        ]);

        $user->doctorProfile()->update([
            'specialty' => $data['specialty'],
            'department' => $data['department'],
            'room_number' => $data['room_number'],
            'status' => $data['status'],
        ]);

        return back()->with('success', "Updated physician record for {$user->name}.");
    }

    public function patients(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $query = User::with([
            'patientProfile',
            'patientAppointments' => fn ($q) => $q->with('doctor')->latest('scheduled_at')->limit(3),
            'patientRecords' => fn ($q) => $q->latest('recorded_at')->limit(3),
        ])->where('role', 'patient');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('patientProfile', fn ($pq) => $pq->where('mrn', 'like', "%{$search}%"));
            });
        }

        $patients = $query->orderBy('name')->get();

        return view('admin.patients', compact('patients', 'search'));
    }

    public function storePatient(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'allergies' => ['nullable', 'string', 'max:500'],
            'emergency_contact_name' => ['nullable', 'string', 'max:120'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role' => 'patient',
                'password' => Hash::make($data['password']),
                'email_verified_at' => now(),
            ]);

            $mrn = 'MAWCH-' . str_pad((string) (10500 + $user->id), 5, '0', STR_PAD_LEFT);

            PatientProfile::create([
                'user_id' => $user->id,
                'mrn' => $mrn,
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'],
                'blood_group' => $data['blood_group'] ?? null,
                'allergies' => $data['allergies'] ?? 'None known',
                'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
                'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
                'address' => $data['address'] ?? null,
            ]);
        });

        return back()->with('success', "Patient chart created for {$data['name']}.");
    }

    public function appointments(Request $request): View
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Appointment::with(['patient.patientProfile', 'doctor.doctorProfile']);

        if ($status !== 'all' && in_array($status, ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('appointment_code', 'like', "%{$search}%")
                    ->orWhereHas('patient', fn ($pq) => $pq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('doctor', fn ($dq) => $dq->where('name', 'like', "%{$search}%"));
            });
        }

        $appointments = $query->orderByDesc('scheduled_at')->get();
        $doctors = User::with('doctorProfile')->where('role', 'doctor')->orderBy('name')->get();

        return view('admin.appointments', compact('appointments', 'doctors', 'status', 'search'));
    }

    public function updateAppointment(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'status' => ['required', 'in:pending,confirmed,in_progress,completed,cancelled'],
            'room_number' => ['nullable', 'string', 'max:30'],
            'doctor_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $appointment->update($data);

        return back()->with('success', "Appointment {$appointment->appointment_code} updated.");
    }

    public function records(): View
    {
        $records = MedicalRecord::with(['patient.patientProfile', 'doctor.doctorProfile'])
            ->latest('recorded_at')
            ->limit(25)
            ->get();

        $prescriptions = Prescription::with(['patient.patientProfile', 'doctor.doctorProfile'])
            ->latest('prescribed_at')
            ->limit(25)
            ->get();

        return view('admin.records', compact('records', 'prescriptions'));
    }

    public function users(Request $request): View
    {
        $role = $request->query('role', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = User::with(['doctorProfile', 'patientProfile']);

        if ($role !== 'all' && in_array($role, ['admin', 'doctor', 'patient'], true)) {
            $query->where('role', $role);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('role')->orderBy('name')->get();

        return view('admin.users', compact('users', 'role', 'search'));
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => 'admin',
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ]);

        return back()->with('success', "Administrator account for {$data['name']} created.");
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own active administrator account.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "User account {$name} has been removed.");
    }
}
