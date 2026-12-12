<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\CareMilestone;
use App\Models\HospitalNotification;
use App\Models\Invoice;
use App\Models\LabOrder;
use App\Models\Prescription;
use App\Models\User;
use App\Models\Ward;
use App\Models\WardBed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClinicalCareController extends Controller
{
    // --- Doctor: Lab & Imaging Orders ---
    public function doctorLabs(Request $request): View
    {
        $status = $request->query('status', 'all');
        $query = LabOrder::with(['patient.patientProfile', 'doctor']);

        if ($status !== 'all' && in_array($status, ['ordered', 'sample_collected', 'completed'], true)) {
            $query->where('status', $status);
        }

        $orders = $query->latest('ordered_at')->get();
        $patients = User::with('patientProfile')->where('role', 'patient')->orderBy('name')->get();

        return view('doctor.labs', compact('orders', 'patients', 'status'));
    }

    public function storeLabOrder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:users,id'],
            'test_name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:hematology,urinalysis,microbiology,imaging'],
            'priority' => ['required', 'in:routine,urgent'],
        ]);

        $code = 'LAB-' . random_int(3200, 9999);

        LabOrder::create([
            'order_code' => $code,
            'patient_id' => $data['patient_id'],
            'doctor_id' => Auth::id(),
            'test_name' => $data['test_name'],
            'category' => $data['category'],
            'priority' => $data['priority'],
            'status' => 'ordered',
            'ordered_at' => now(),
        ]);

        HospitalNotification::create([
            'user_id' => $data['patient_id'],
            'title' => "Lab / Imaging Ordered ({$code})",
            'message' => Auth::user()->name . " ordered {$data['test_name']}. Please visit the Central Laboratory.",
            'type' => 'lab',
        ]);

        return back()->with('success', "Lab order {$code} submitted for {$data['test_name']}.");
    }

    public function updateLabOrder(Request $request, LabOrder $labOrder): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:ordered,sample_collected,completed'],
            'result_summary' => ['nullable', 'string', 'max:2000'],
        ]);

        $labOrder->update([
            'status' => $data['status'],
            'result_summary' => $data['result_summary'] ?? $labOrder->result_summary,
            'completed_at' => $data['status'] === 'completed' ? now() : null,
        ]);

        if ($data['status'] === 'completed') {
            HospitalNotification::create([
                'user_id' => $labOrder->patient_id,
                'title' => "Lab Result Ready ({$labOrder->order_code})",
                'message' => "Results for {$labOrder->test_name} are now available in your Patient Portal.",
                'type' => 'lab',
            ]);
        }

        return back()->with('success', "Lab order {$labOrder->order_code} updated.");
    }

    // --- Doctor: Antenatal & Immunization Trackers ---
    public function doctorMilestones(Request $request): View
    {
        $track = $request->query('track', 'all');
        $query = CareMilestone::with(['patient.patientProfile', 'doctor']);

        if (in_array($track, ['antenatal', 'immunization'], true)) {
            $query->where('track_type', $track);
        }

        $milestones = $query->orderByDesc('visit_date')->get();
        $patients = User::with('patientProfile')->where('role', 'patient')->orderBy('name')->get();

        return view('doctor.milestones', compact('milestones', 'patients', 'track'));
    }

    public function storeMilestone(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:users,id'],
            'track_type' => ['required', 'in:antenatal,immunization'],
            'milestone_title' => ['required', 'string', 'max:160'],
            'visit_date' => ['required', 'date'],
            'status' => ['required', 'in:scheduled,completed'],
            'gestational_weeks' => ['nullable', 'integer', 'min:1', 'max:45'],
            'edd' => ['nullable', 'date'],
            'fetal_heart_rate' => ['nullable', 'integer', 'min:80', 'max:220'],
            'fundal_height_cm' => ['nullable', 'numeric', 'min:5', 'max:50'],
            'urine_protein' => ['nullable', 'string', 'max:30'],
            'vaccine_name' => ['nullable', 'string', 'max:120'],
            'dose_number' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ]);

        CareMilestone::create(array_merge($data, [
            'doctor_id' => Auth::id(),
        ]));

        HospitalNotification::create([
            'user_id' => $data['patient_id'],
            'title' => ucfirst($data['track_type']) . ' Milestone Logged',
            'message' => "{$data['milestone_title']} ({$data['status']}) has been added to your care timeline.",
            'type' => 'appointment',
        ]);

        return back()->with('success', 'Care milestone recorded on patient timeline.');
    }

    // --- Doctor: Ward Admission ---
    public function doctorWards(): View
    {
        $wards = Ward::with(['beds.patient.patientProfile', 'beds.doctor'])->orderBy('id')->get();
        $patients = User::with('patientProfile')->where('role', 'patient')->orderBy('name')->get();

        return view('doctor.wards', compact('wards', 'patients'));
    }

    public function admitToBed(Request $request, WardBed $bed): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:available,occupied,cleaning'],
            'patient_id' => ['nullable', 'exists:users,id'],
            'admission_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['status'] === 'occupied') {
            if (empty($data['patient_id'])) {
                return back()->withErrors(['patient_id' => 'Please select a patient to admit.']);
            }
            $bed->update([
                'status' => 'occupied',
                'patient_id' => $data['patient_id'],
                'doctor_id' => Auth::id(),
                'admission_notes' => $data['admission_notes'] ?? null,
                'admitted_at' => now(),
            ]);
        } else {
            $bed->update([
                'status' => $data['status'],
                'patient_id' => null,
                'doctor_id' => null,
                'admission_notes' => $data['admission_notes'] ?? null,
                'admitted_at' => null,
            ]);
        }

        return back()->with('success', "Ward bed {$bed->bed_code} updated.");
    }

    // --- Patient: Antenatal / Immunization Timeline & Lab Orders ---
    public function patientTimeline(): View
    {
        $patient = Auth::user()->load('patientProfile');

        $milestones = CareMilestone::with('doctor')
            ->where('patient_id', $patient->id)
            ->orderByDesc('visit_date')
            ->get();

        $labOrders = LabOrder::with('doctor')
            ->where('patient_id', $patient->id)
            ->latest('ordered_at')
            ->get();

        return view('patient.timeline', compact('patient', 'milestones', 'labOrders'));
    }

    // --- Patient: Billing & Receipts ---
    public function patientBilling(): View
    {
        $patient = Auth::user()->load('patientProfile');

        $invoices = Invoice::where('patient_id', $patient->id)
            ->latest('issued_at')
            ->get();

        $totals = [
            'paid' => $invoices->where('status', 'paid')->sum('amount'),
            'unpaid' => $invoices->where('status', 'unpaid')->sum('amount'),
            'waived' => $invoices->where('status', 'waived')->sum('amount'),
        ];

        return view('patient.billing', compact('patient', 'invoices', 'totals'));
    }

    // --- Shared: Notifications ---
    public function markNotificationsRead(): RedirectResponse
    {
        HospitalNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    // --- Shared: Printable Hospital Documents ---
    public function printPrescription(Prescription $prescription): View
    {
        $user = Auth::user();
        abort_unless(
            $user->isAdmin() || $prescription->doctor_id === $user->id || $prescription->patient_id === $user->id,
            403
        );

        $prescription->load(['patient.patientProfile', 'doctor.doctorProfile']);

        return view('print.prescription', compact('prescription'));
    }

    public function printAppointment(Appointment $appointment): View
    {
        $user = Auth::user();
        abort_unless(
            $user->isAdmin() || $appointment->doctor_id === $user->id || $appointment->patient_id === $user->id,
            403
        );

        $appointment->load(['patient.patientProfile', 'doctor.doctorProfile']);

        return view('print.appointment', compact('appointment'));
    }

    public function printInvoice(Invoice $invoice): View
    {
        $user = Auth::user();
        abort_unless(
            $user->isAdmin() || $invoice->patient_id === $user->id,
            403
        );

        $invoice->load(['patient.patientProfile', 'creator']);

        return view('print.invoice', compact('invoice'));
    }
}
