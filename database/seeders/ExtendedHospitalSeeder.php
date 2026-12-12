<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\CareMilestone;
use App\Models\HospitalNotification;
use App\Models\Invoice;
use App\Models\LabOrder;
use App\Models\Medication;
use App\Models\User;
use App\Models\Ward;
use App\Models\WardBed;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ExtendedHospitalSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $doctors = User::where('role', 'doctor')->orderBy('id')->get();
        $patients = User::where('role', 'patient')->orderBy('id')->get();
        $today = Carbon::today();

        // 1. Hospital Announcements
        $announcements = [
            [
                'title' => 'Sokoto State Routine Childhood Immunization Week',
                'body' => 'Free BCG, Pentavalent, OPV, and Measles vaccinations are available daily from 08:00 to 15:00 at Pediatric Clinic 202. Bring your child\'s immunization card.',
                'category' => 'immunization',
                'audience' => 'public',
                'is_active' => true,
                'published_by' => $admin?->id,
                'published_at' => $today->copy()->subDays(1),
            ],
            [
                'title' => 'SOCHEMA & Maternal Waiver Desk Extended Hours',
                'body' => 'The Sokoto Contributory Health Management Agency (SOCHEMA) verification desk at the main reception now operates Monday through Saturday until 16:30 WAT.',
                'category' => 'clinic_hours',
                'audience' => 'public',
                'is_active' => true,
                'published_by' => $admin?->id,
                'published_at' => $today->copy()->subDays(3),
            ],
            [
                'title' => 'Updated High-Risk Antenatal Ultrasound Protocol',
                'body' => 'Attending obstetricians should submit third-trimester growth scan orders electronically via the Lab & Imaging Orders module for same-day reporting.',
                'category' => 'general',
                'audience' => 'doctors',
                'is_active' => true,
                'published_by' => $admin?->id,
                'published_at' => $today->copy()->subDays(2),
            ],
        ];
        foreach ($announcements as $a) {
            Announcement::create($a);
        }

        // 2. Wards & Beds
        $wardsData = [
            ['name' => 'Maternity & Labor Ward', 'wing' => 'Maternity Wing (Floor 1)', 'total_beds' => 4, 'nurse_in_charge' => 'Matron Hauwa Suleiman', 'prefix' => 'MAT'],
            ['name' => 'Postnatal Recovery Ward', 'wing' => 'Maternity Wing (Floor 2)', 'total_beds' => 4, 'nurse_in_charge' => 'NO Rahmatu Aliyu', 'prefix' => 'PNW'],
            ['name' => 'Pediatric Inpatient Ward', 'wing' => 'Child Health Block', 'total_beds' => 4, 'nurse_in_charge' => 'Matron Sadiya Bello', 'prefix' => 'PED'],
            ['name' => 'Special Care Baby Unit (SCBU)', 'wing' => 'Neonatal Wing', 'total_beds' => 4, 'nurse_in_charge' => 'NO Nafisa Usman', 'prefix' => 'SCBU'],
        ];

        $wards = [];
        foreach ($wardsData as $w) {
            $ward = Ward::create([
                'name' => $w['name'],
                'wing' => $w['wing'],
                'total_beds' => $w['total_beds'],
                'nurse_in_charge' => $w['nurse_in_charge'],
            ]);
            $wards[] = $ward;

            for ($i = 1; $i <= $w['total_beds']; $i++) {
                $code = $w['prefix'] . '-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT);
                WardBed::create([
                    'ward_id' => $ward->id,
                    'bed_code' => $code,
                    'status' => 'available',
                ]);
            }
        }

        // Occupy a few realistic beds
        if ($patients->count() >= 4 && $doctors->count() >= 2) {
            WardBed::where('bed_code', 'PNW-01')->update([
                'status' => 'occupied',
                'patient_id' => $patients[3]->id,
                'doctor_id' => $doctors[0]->id,
                'admission_notes' => 'Postnatal 48-hour observation following uncomplicated delivery. Stable vitals.',
                'admitted_at' => $today->copy()->subDays(1)->setTime(16, 20),
            ]);
            WardBed::where('bed_code', 'MAT-01')->update([
                'status' => 'occupied',
                'patient_id' => $patients[1]->id,
                'doctor_id' => $doctors[0]->id,
                'admission_notes' => 'Admitted for IV iron infusion and anemia stabilization.',
                'admitted_at' => $today->copy()->setTime(8, 15),
            ]);
            WardBed::where('bed_code', 'PED-02')->update([
                'status' => 'cleaning',
                'admission_notes' => 'Sanitization in progress after morning discharge.',
            ]);
        }

        // 3. Billing Invoices
        if ($patients->count() >= 4) {
            $invoices = [
                [
                    'invoice_number' => 'INV-2026-0412',
                    'patient_id' => $patients[0]->id,
                    'created_by' => $admin?->id,
                    'category' => 'consultation',
                    'description' => 'Antenatal Follow-Up Consultation — Dr. Amina Bello-Gusau',
                    'amount' => 5000.00,
                    'payment_method' => 'sochema',
                    'status' => 'paid',
                    'issued_at' => $today->copy()->subDays(18),
                    'paid_at' => $today->copy()->subDays(18),
                ],
                [
                    'invoice_number' => 'INV-2026-0419',
                    'patient_id' => $patients[0]->id,
                    'created_by' => $admin?->id,
                    'category' => 'laboratory',
                    'description' => 'Antenatal Urinalysis, PCV & Malaria RDT Panel',
                    'amount' => 3500.00,
                    'payment_method' => 'sochema',
                    'status' => 'paid',
                    'issued_at' => $today->copy()->subDays(14),
                    'paid_at' => $today->copy()->subDays(14),
                ],
                [
                    'invoice_number' => 'INV-2026-0435',
                    'patient_id' => $patients[0]->id,
                    'created_by' => $admin?->id,
                    'category' => 'pharmacy',
                    'description' => 'Methyldopa 250mg (30-day supply) & Prenatal Iron/Folate',
                    'amount' => 2800.00,
                    'payment_method' => 'transfer',
                    'status' => 'unpaid',
                    'issued_at' => $today->copy()->subDays(1),
                    'paid_at' => null,
                ],
                [
                    'invoice_number' => 'INV-2026-0438',
                    'patient_id' => $patients[3]->id,
                    'created_by' => $admin?->id,
                    'category' => 'maternity',
                    'description' => 'Safe Delivery & 48-Hour Postnatal Ward Care (Sokoto Maternal Waiver)',
                    'amount' => 25000.00,
                    'payment_method' => 'waiver',
                    'status' => 'waived',
                    'issued_at' => $today->copy()->subDays(1),
                    'paid_at' => $today->copy()->subDays(1),
                ],
                [
                    'invoice_number' => 'INV-2026-0441',
                    'patient_id' => $patients[1]->id,
                    'created_by' => $admin?->id,
                    'category' => 'ward',
                    'description' => 'Day-Care IV Iron Therapy & Hematology Review',
                    'amount' => 8500.00,
                    'payment_method' => 'nhia',
                    'status' => 'unpaid',
                    'issued_at' => $today,
                    'paid_at' => null,
                ],
            ];
            foreach ($invoices as $inv) {
                Invoice::create($inv);
            }
        }

        // 4. Pharmacy Inventory
        $medications = [
            ['sku' => 'DRG-101', 'name' => 'Methyldopa 250mg', 'category' => 'Antihypertensive (Maternal)', 'form' => 'Tablet', 'stock_quantity' => 340, 'reorder_level' => 80, 'unit_price' => 45.00, 'expiry_date' => $today->copy()->addMonths(14)],
            ['sku' => 'DRG-102', 'name' => 'Folic Acid 5mg + Ferrous Sulfate', 'category' => 'Prenatal Supplement', 'form' => 'Tablet', 'stock_quantity' => 520, 'reorder_level' => 100, 'unit_price' => 30.00, 'expiry_date' => $today->copy()->addMonths(18)],
            ['sku' => 'DRG-103', 'name' => 'Oxytocin 10 IU/mL', 'category' => 'Obstetric Emergency', 'form' => 'Ampoule', 'stock_quantity' => 18, 'reorder_level' => 30, 'unit_price' => 350.00, 'expiry_date' => $today->copy()->addMonths(9)],
            ['sku' => 'DRG-104', 'name' => 'Amoxicillin 125mg/5mL', 'category' => 'Pediatric Antibiotic', 'form' => 'Suspension', 'stock_quantity' => 14, 'reorder_level' => 25, 'unit_price' => 650.00, 'expiry_date' => $today->copy()->addMonths(11)],
            ['sku' => 'DRG-105', 'name' => 'Oral Rehydration Salts (ORS + Zinc)', 'category' => 'Pediatric Essential', 'form' => 'Sachet Kit', 'stock_quantity' => 210, 'reorder_level' => 50, 'unit_price' => 250.00, 'expiry_date' => $today->copy()->addMonths(20)],
            ['sku' => 'DRG-106', 'name' => 'Artemether / Lumefantrine 20/120mg', 'category' => 'Antimalarial', 'form' => 'Blister Pack', 'stock_quantity' => 95, 'reorder_level' => 40, 'unit_price' => 900.00, 'expiry_date' => $today->copy()->addMonths(12)],
        ];
        foreach ($medications as $m) {
            Medication::create($m);
        }

        // 5. Lab & Imaging Orders
        if ($patients->count() >= 3 && $doctors->count() >= 2) {
            $labs = [
                [
                    'order_code' => 'LAB-3091',
                    'patient_id' => $patients[0]->id,
                    'doctor_id' => $doctors[0]->id,
                    'test_name' => 'Third-Trimester Obstetric Ultrasound',
                    'category' => 'imaging',
                    'priority' => 'routine',
                    'status' => 'completed',
                    'result_summary' => 'Single live intrauterine fetus in cephalic presentation. FHR 142 bpm, adequate liquor volume, anterior placenta.',
                    'ordered_at' => $today->copy()->subDays(12),
                    'completed_at' => $today->copy()->subDays(11),
                ],
                [
                    'order_code' => 'LAB-3098',
                    'patient_id' => $patients[0]->id,
                    'doctor_id' => $doctors[0]->id,
                    'test_name' => 'Repeat PCV & Urine Dipstick Protein',
                    'category' => 'urinalysis',
                    'priority' => 'routine',
                    'status' => 'sample_collected',
                    'result_summary' => null,
                    'ordered_at' => $today->copy()->subDays(1),
                    'completed_at' => null,
                ],
                [
                    'order_code' => 'LAB-3102',
                    'patient_id' => $patients[1]->id,
                    'doctor_id' => $doctors[0]->id,
                    'test_name' => 'Full Blood Count & Reticulocyte Index',
                    'category' => 'hematology',
                    'priority' => 'urgent',
                    'status' => 'ordered',
                    'result_summary' => null,
                    'ordered_at' => $today,
                    'completed_at' => null,
                ],
            ];
            foreach ($labs as $l) {
                LabOrder::create($l);
            }
        }

        // 6. Antenatal & Immunization Milestones
        if ($patients->count() >= 3 && $doctors->count() >= 2) {
            $milestones = [
                [
                    'patient_id' => $patients[0]->id,
                    'doctor_id' => $doctors[0]->id,
                    'track_type' => 'antenatal',
                    'milestone_title' => '24-Week Antenatal Check & Anatomy Review',
                    'gestational_weeks' => 24,
                    'edd' => $today->copy()->addWeeks(12),
                    'fetal_heart_rate' => 144,
                    'fundal_height_cm' => 24.0,
                    'urine_protein' => 'Negative',
                    'status' => 'completed',
                    'notes' => 'Normal fetal movement and growth. Tetanus toxoid dose 1 administered.',
                    'visit_date' => $today->copy()->subWeeks(4),
                ],
                [
                    'patient_id' => $patients[0]->id,
                    'doctor_id' => $doctors[0]->id,
                    'track_type' => 'antenatal',
                    'milestone_title' => '28-Week Antenatal Visit & BP Check',
                    'gestational_weeks' => 28,
                    'edd' => $today->copy()->addWeeks(12),
                    'fetal_heart_rate' => 142,
                    'fundal_height_cm' => 28.5,
                    'urine_protein' => 'Negative',
                    'status' => 'completed',
                    'notes' => 'Blood pressure well controlled on Methyldopa. Ultrasound normal.',
                    'visit_date' => $today->copy()->subDays(10),
                ],
                [
                    'patient_id' => $patients[0]->id,
                    'doctor_id' => $doctors[0]->id,
                    'track_type' => 'antenatal',
                    'milestone_title' => '32-Week Third-Trimester Growth Review',
                    'gestational_weeks' => 32,
                    'edd' => $today->copy()->addWeeks(12),
                    'status' => 'scheduled',
                    'notes' => 'Repeat PCV, urinalysis, and birth preparedness counseling.',
                    'visit_date' => $today->copy()->addDays(14),
                ],
                [
                    'patient_id' => $patients[2]->id,
                    'doctor_id' => $doctors[1]->id,
                    'track_type' => 'immunization',
                    'milestone_title' => 'BCG & Birth Polio (OPV 0)',
                    'vaccine_name' => 'BCG + OPV 0 + HepB 0',
                    'dose_number' => 'Birth Dose',
                    'status' => 'completed',
                    'notes' => 'Administered cleanly at birth with no adverse reaction.',
                    'visit_date' => $today->copy()->subMonths(12),
                ],
                [
                    'patient_id' => $patients[2]->id,
                    'doctor_id' => $doctors[1]->id,
                    'track_type' => 'immunization',
                    'milestone_title' => 'Measles & Yellow Fever Booster',
                    'vaccine_name' => 'Measles 2 + Vitamin A',
                    'dose_number' => '15-Month Booster',
                    'status' => 'scheduled',
                    'notes' => 'Due at Pediatric Clinic 202 immunization desk.',
                    'visit_date' => $today->copy()->addDays(10),
                ],
            ];
            foreach ($milestones as $ms) {
                CareMilestone::create($ms);
            }
        }

        // 7. In-App Notifications
        if ($patients->count() >= 1 && $doctors->count() >= 1) {
            HospitalNotification::create([
                'user_id' => $patients[0]->id,
                'title' => 'Obstetric Ultrasound Report Ready',
                'message' => 'Your Third-Trimester Obstetric Ultrasound (LAB-3091) has been signed by Dr. Amina Bello-Gusau.',
                'type' => 'lab',
                'is_read' => false,
            ]);
            HospitalNotification::create([
                'user_id' => $patients[0]->id,
                'title' => 'Appointment Confirmed for Today',
                'message' => 'Your antenatal follow-up (APT-8841) is confirmed at Antenatal Suite 104.',
                'type' => 'appointment',
                'is_read' => false,
            ]);
            HospitalNotification::create([
                'user_id' => $doctors[0]->id,
                'title' => 'Pending Refill Request',
                'message' => 'Zainab Umar requested a refill for Ferrous Sulfate 200mg (RX-50924).',
                'type' => 'prescription',
                'is_read' => false,
            ]);
        }
    }
}
