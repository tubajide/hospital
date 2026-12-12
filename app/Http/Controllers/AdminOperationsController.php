<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Appointment;
use App\Models\HospitalNotification;
use App\Models\Invoice;
use App\Models\Medication;
use App\Models\User;
use App\Models\Ward;
use App\Models\WardBed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminOperationsController extends Controller
{
    public function wards(): View
    {
        $wards = Ward::with(['beds.patient.patientProfile', 'beds.doctor'])->orderBy('id')->get();
        $patients = User::with('patientProfile')->where('role', 'patient')->orderBy('name')->get();
        $doctors = User::with('doctorProfile')->where('role', 'doctor')->orderBy('name')->get();

        $summary = [
            'total' => WardBed::count(),
            'occupied' => WardBed::where('status', 'occupied')->count(),
            'available' => WardBed::where('status', 'available')->count(),
            'cleaning' => WardBed::where('status', 'cleaning')->count(),
        ];

        return view('admin.wards', compact('wards', 'patients', 'doctors', 'summary'));
    }

    public function updateBed(Request $request, WardBed $bed): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:available,occupied,cleaning'],
            'patient_id' => ['nullable', 'exists:users,id'],
            'doctor_id' => ['nullable', 'exists:users,id'],
            'admission_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['status'] === 'occupied') {
            if (empty($data['patient_id'])) {
                return back()->withErrors(['patient_id' => 'Please select a patient when marking a bed as occupied.']);
            }
            $bed->update([
                'status' => 'occupied',
                'patient_id' => $data['patient_id'],
                'doctor_id' => $data['doctor_id'] ?? null,
                'admission_notes' => $data['admission_notes'] ?? null,
                'admitted_at' => $bed->admitted_at ?? now(),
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

        return back()->with('success', "Bed {$bed->bed_code} updated to {$data['status']}.");
    }

    public function billing(Request $request): View
    {
        $status = $request->query('status', 'all');
        $query = Invoice::with(['patient.patientProfile', 'creator']);

        if ($status !== 'all' && in_array($status, ['unpaid', 'paid', 'waived'], true)) {
            $query->where('status', $status);
        }

        $invoices = $query->latest('issued_at')->get();
        $patients = User::with('patientProfile')->where('role', 'patient')->orderBy('name')->get();

        $totals = [
            'collected' => Invoice::where('status', 'paid')->sum('amount'),
            'outstanding' => Invoice::where('status', 'unpaid')->sum('amount'),
            'waived' => Invoice::where('status', 'waived')->sum('amount'),
        ];

        return view('admin.billing', compact('invoices', 'patients', 'status', 'totals'));
    }

    public function storeInvoice(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:users,id'],
            'category' => ['required', 'in:consultation,laboratory,pharmacy,maternity,ward'],
            'description' => ['required', 'string', 'max:220'],
            'amount' => ['required', 'numeric', 'min:0', 'max:10000000'],
            'payment_method' => ['required', 'in:cash,transfer,sochema,nhia,waiver'],
            'status' => ['required', 'in:unpaid,paid,waived'],
        ]);

        $invNo = 'INV-' . now()->format('Y') . '-' . random_int(1000, 9999);

        $invoice = Invoice::create([
            'invoice_number' => $invNo,
            'patient_id' => $data['patient_id'],
            'created_by' => Auth::id(),
            'category' => $data['category'],
            'description' => $data['description'],
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'status' => $data['status'],
            'issued_at' => now(),
            'paid_at' => in_array($data['status'], ['paid', 'waived'], true) ? now() : null,
        ]);

        HospitalNotification::create([
            'user_id' => $invoice->patient_id,
            'title' => "New Hospital Bill ({$invNo})",
            'message' => "{$invoice->description} — ₦" . number_format((float) $invoice->amount, 0) . " ({$invoice->status}).",
            'type' => 'billing',
        ]);

        return back()->with('success', "Invoice {$invNo} issued successfully.");
    }

    public function updateInvoice(Request $request, Invoice $invoice): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:unpaid,paid,waived'],
            'payment_method' => ['required', 'in:cash,transfer,sochema,nhia,waiver'],
        ]);

        $invoice->update([
            'status' => $data['status'],
            'payment_method' => $data['payment_method'],
            'paid_at' => in_array($data['status'], ['paid', 'waived'], true) ? now() : null,
        ]);

        return back()->with('success', "Invoice {$invoice->invoice_number} marked as {$data['status']}.");
    }

    public function pharmacy(Request $request): View
    {
        $filter = $request->query('filter', 'all');
        $query = Medication::query();

        if ($filter === 'low') {
            $query->whereColumn('stock_quantity', '<=', 'reorder_level');
        }

        $medications = $query->orderBy('name')->get();
        $lowStockCount = Medication::whereColumn('stock_quantity', '<=', 'reorder_level')->count();

        return view('admin.pharmacy', compact('medications', 'filter', 'lowStockCount'));
    }

    public function storeMedication(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:30', 'unique:medications,sku'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'form' => ['required', 'string', 'max:60'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
        ]);

        Medication::create($data);

        return back()->with('success', "Medication {$data['name']} added to pharmacy inventory.");
    }

    public function updateStock(Request $request, Medication $medication): RedirectResponse
    {
        $data = $request->validate([
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $medication->update($data);

        return back()->with('success', "Inventory updated for {$medication->name}.");
    }

    public function announcements(): View
    {
        $announcements = Announcement::with('author')->latest('published_at')->get();

        return view('admin.announcements', compact('announcements'));
    }

    public function storeAnnouncement(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:2000'],
            'category' => ['required', 'in:general,immunization,clinic_hours,emergency'],
            'audience' => ['required', 'in:public,all,doctors,patients'],
        ]);

        Announcement::create([
            'title' => $data['title'],
            'body' => $data['body'],
            'category' => $data['category'],
            'audience' => $data['audience'],
            'is_active' => true,
            'published_by' => Auth::id(),
            'published_at' => now(),
        ]);

        return back()->with('success', 'Hospital announcement published.');
    }

    public function toggleAnnouncement(Announcement $announcement): RedirectResponse
    {
        $announcement->update(['is_active' => ! $announcement->is_active]);

        return back()->with('success', 'Announcement visibility updated.');
    }

    public function destroyAnnouncement(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('success', 'Announcement removed.');
    }

    public function exportCsv(string $type): StreamedResponse
    {
        abort_unless(in_array($type, ['appointments', 'patients', 'billing'], true), 404);

        $filename = "mawch-sokoto-{$type}-" . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output', 'w');

            if ($type === 'appointments') {
                fputcsv($out, ['Code', 'Scheduled At', 'Patient', 'MRN', 'Doctor', 'Department', 'Visit Type', 'Status']);
                Appointment::with(['patient.patientProfile', 'doctor.doctorProfile'])->orderByDesc('scheduled_at')->chunk(100, function ($rows) use ($out) {
                    foreach ($rows as $a) {
                        fputcsv($out, [
                            $a->appointment_code,
                            $a->scheduled_at->format('Y-m-d H:i'),
                            $a->patient->name,
                            $a->patient->patientProfile?->mrn,
                            $a->doctor->name,
                            $a->doctor->doctorProfile?->department,
                            $a->visit_type,
                            $a->status,
                        ]);
                    }
                });
            } elseif ($type === 'patients') {
                fputcsv($out, ['MRN', 'Name', 'Email', 'Phone', 'Gender', 'Blood Group', 'Insurance', 'Address']);
                User::with('patientProfile')->where('role', 'patient')->orderBy('name')->chunk(100, function ($rows) use ($out) {
                    foreach ($rows as $p) {
                        fputcsv($out, [
                            $p->patientProfile?->mrn,
                            $p->name,
                            $p->email,
                            $p->phone,
                            $p->patientProfile?->gender,
                            $p->patientProfile?->blood_group,
                            $p->patientProfile?->insurance_provider,
                            $p->patientProfile?->address,
                        ]);
                    }
                });
            } else {
                fputcsv($out, ['Invoice No', 'Issued At', 'Patient', 'MRN', 'Category', 'Description', 'Amount (NGN)', 'Method', 'Status']);
                Invoice::with('patient.patientProfile')->latest('issued_at')->chunk(100, function ($rows) use ($out) {
                    foreach ($rows as $i) {
                        fputcsv($out, [
                            $i->invoice_number,
                            $i->issued_at->format('Y-m-d'),
                            $i->patient->name,
                            $i->patient->patientProfile?->mrn,
                            $i->category,
                            $i->description,
                            $i->amount,
                            $i->payment_method,
                            $i->status,
                        ]);
                    }
                });
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
