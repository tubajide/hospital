<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\MedicalRecord;
use App\Models\PatientProfile;
use App\Models\Prescription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 0. Hospital Administrator
        User::create([
            'name' => 'Alh. Ibrahim Shehu',
            'email' => 'admin@mawch-sokoto.org',
            'role' => 'admin',
            'phone' => '+234 800 000 0001',
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        // 1. Physicians (Maryam Abacha Women & Children Hospital, Sokoto)
        $doctorsData = [
            [
                'name' => 'Dr. Amina Bello-Gusau',
                'email' => 'doctor@mawch-sokoto.org',
                'phone' => '+234 800 000 0011',
                'profile' => [
                    'specialty' => 'Obstetrics & Gynecology',
                    'department' => 'Maternity & Antenatal Wing',
                    'license_number' => 'MDCN-48219-SK',
                    'room_number' => 'Antenatal Suite 104',
                    'years_experience' => 14,
                    'consultation_fee' => 5000.00,
                    'status' => 'available',
                    'bio' => 'Consultant Obstetrician & Gynecologist leading high-risk antenatal care, safe motherhood clinics, and maternal-fetal medicine in Sokoto.',
                ],
            ],
            [
                'name' => 'Dr. Yusuf Abdullahi',
                'email' => 'y.abdullahi@mawch-sokoto.org',
                'phone' => '+234 800 000 0012',
                'profile' => [
                    'specialty' => 'Pediatrics & Child Health',
                    'department' => 'Pediatric Outpatient Unit',
                    'license_number' => 'MDCN-51904-SK',
                    'room_number' => 'Peds Clinic 202',
                    'years_experience' => 11,
                    'consultation_fee' => 4500.00,
                    'status' => 'in_consultation',
                    'bio' => 'Senior Consultant Pediatrician specializing in childhood infectious diseases, immunization programs, and pediatric nutrition.',
                ],
            ],
            [
                'name' => 'Dr. Halima Sani-Tambuwal',
                'email' => 'h.tambuwal@mawch-sokoto.org',
                'phone' => '+234 800 000 0013',
                'profile' => [
                    'specialty' => 'Neonatology & SCBU',
                    'department' => 'Special Care Baby Unit',
                    'license_number' => 'MDCN-60412-SK',
                    'room_number' => 'SCBU Ward 1B',
                    'years_experience' => 9,
                    'consultation_fee' => 5000.00,
                    'status' => 'available',
                    'bio' => 'Neonatologist overseeing premature newborn stabilization, neonatal jaundice management, and kangaroo mother care.',
                ],
            ],
            [
                'name' => 'Dr. Musa Garba-Wamakko',
                'email' => 'm.wamakko@mawch-sokoto.org',
                'phone' => '+234 800 000 0014',
                'profile' => [
                    'specialty' => 'Family & Internal Medicine',
                    'department' => 'General Outpatient Clinic',
                    'license_number' => 'MDCN-44901-SK',
                    'room_number' => 'GOPD Room 08',
                    'years_experience' => 16,
                    'consultation_fee' => 4000.00,
                    'status' => 'on_rounds',
                    'bio' => 'Consultant Family Physician managing maternal hypertension, anemia, malaria in pregnancy, and primary preventive care.',
                ],
            ],
        ];

        $doctors = [];
        foreach ($doctorsData as $d) {
            $user = User::create([
                'name' => $d['name'],
                'email' => $d['email'],
                'role' => 'doctor',
                'phone' => $d['phone'],
                'password' => $password,
                'email_verified_at' => now(),
            ]);
            DoctorProfile::create(array_merge(['user_id' => $user->id], $d['profile']));
            $doctors[] = $user;
        }

        // 2. Patients
        $patientsData = [
            [
                'name' => 'Fatima Abubakar',
                'email' => 'patient@mawch-sokoto.org',
                'phone' => '+234 800 000 0021',
                'profile' => [
                    'mrn' => 'MAWCH-10481',
                    'date_of_birth' => '1993-06-14',
                    'gender' => 'Female',
                    'blood_group' => 'O+',
                    'allergies' => 'Penicillin (skin rash)',
                    'chronic_conditions' => 'Mild gestational hypertension (monitored)',
                    'emergency_contact_name' => 'Sadiq Abubakar (Spouse)',
                    'emergency_contact_phone' => '+234 800 000 0022',
                    'insurance_provider' => 'SOCHEMA (Sokoto Contributory Health)',
                    'address' => '14 Sultan Abubakar Road, Sokoto',
                ],
            ],
            [
                'name' => 'Zainab Umar',
                'email' => 'z.umar@example.com',
                'phone' => '+234 800 000 0023',
                'profile' => [
                    'mrn' => 'MAWCH-10482',
                    'date_of_birth' => '1989-11-03',
                    'gender' => 'Female',
                    'blood_group' => 'A+',
                    'allergies' => 'None known',
                    'chronic_conditions' => 'Mild iron-deficiency anemia',
                    'emergency_contact_name' => 'Kabiru Umar',
                    'emergency_contact_phone' => '+234 800 000 0024',
                    'insurance_provider' => 'NHIA Federal Civil Service',
                    'address' => '28 Mabera Layout, Sokoto',
                ],
            ],
            [
                'name' => 'Aisha Lawal (Pediatric)',
                'email' => 'a.lawal@example.com',
                'phone' => '+234 800 000 0025',
                'profile' => [
                    'mrn' => 'MAWCH-10483',
                    'date_of_birth' => '2020-02-27',
                    'gender' => 'Female',
                    'blood_group' => 'B+',
                    'allergies' => 'None known',
                    'chronic_conditions' => 'Intermittent reactive airway (childhood)',
                    'emergency_contact_name' => 'Hauwa Lawal (Mother)',
                    'emergency_contact_phone' => '+234 800 000 0026',
                    'insurance_provider' => 'SOCHEMA Family Plan',
                    'address' => '7 Arkilla Federal Low Cost, Sokoto',
                ],
            ],
            [
                'name' => 'Bilkisu Danjuma',
                'email' => 'b.danjuma@example.com',
                'phone' => '+234 800 000 0027',
                'profile' => [
                    'mrn' => 'MAWCH-10484',
                    'date_of_birth' => '1996-09-19',
                    'gender' => 'Female',
                    'blood_group' => 'AB-',
                    'allergies' => 'Sulfonamides',
                    'chronic_conditions' => 'Postnatal recovery (6 weeks)',
                    'emergency_contact_name' => 'Danjuma Aliyu',
                    'emergency_contact_phone' => '+234 800 000 0028',
                    'insurance_provider' => 'Self-Pay / State Maternal Waiver',
                    'address' => '19 Runjin Sambo, Sokoto',
                ],
            ],
            [
                'name' => 'Maryam Ibrahim',
                'email' => 'm.ibrahim@example.com',
                'phone' => '+234 800 000 0029',
                'profile' => [
                    'mrn' => 'MAWCH-10485',
                    'date_of_birth' => '1991-04-08',
                    'gender' => 'Female',
                    'blood_group' => 'O-',
                    'allergies' => 'None known',
                    'chronic_conditions' => 'Routine antenatal care (28 weeks)',
                    'emergency_contact_name' => 'Ibrahim Bello',
                    'emergency_contact_phone' => '+234 800 000 0030',
                    'insurance_provider' => 'SOCHEMA (Sokoto Contributory Health)',
                    'address' => '52 Gawon Nama Area, Sokoto',
                ],
            ],
        ];

        $patients = [];
        foreach ($patientsData as $p) {
            $user = User::create([
                'name' => $p['name'],
                'email' => $p['email'],
                'role' => 'patient',
                'phone' => $p['phone'],
                'password' => $password,
                'email_verified_at' => now(),
            ]);
            PatientProfile::create(array_merge(['user_id' => $user->id], $p['profile']));
            $patients[] = $user;
        }

        $today = Carbon::today();

        // 3. Appointments
        $appointments = [
            [
                'appointment_code' => 'APT-8841',
                'patient_id' => $patients[0]->id,
                'doctor_id' => $doctors[0]->id,
                'scheduled_at' => $today->copy()->setTime(9, 30),
                'visit_type' => 'follow_up',
                'status' => 'confirmed',
                'room_number' => 'Antenatal Suite 104',
                'reason' => 'Antenatal blood pressure review & fetal heart rate check',
                'doctor_notes' => 'Home BP readings steady at 124/78 mmHg. Review methyldopa tolerance and urine dipstick.',
            ],
            [
                'appointment_code' => 'APT-8842',
                'patient_id' => $patients[1]->id,
                'doctor_id' => $doctors[0]->id,
                'scheduled_at' => $today->copy()->setTime(11, 0),
                'visit_type' => 'in_person',
                'status' => 'in_progress',
                'room_number' => 'Antenatal Suite 104',
                'reason' => 'PCV / Hemoglobin lab follow-up and iron supplementation review',
                'doctor_notes' => 'Repeat PCV improved to 34%. Continue ferrous sulfate and folic acid.',
            ],
            [
                'appointment_code' => 'APT-8843',
                'patient_id' => $patients[3]->id,
                'doctor_id' => $doctors[0]->id,
                'scheduled_at' => $today->copy()->setTime(14, 15),
                'visit_type' => 'urgent',
                'status' => 'pending',
                'room_number' => 'Antenatal Suite 104',
                'reason' => 'Postnatal 6-week incision and lactation assessment',
                'doctor_notes' => 'Check wound healing and blood pressure on arrival.',
            ],
            [
                'appointment_code' => 'APT-8844',
                'patient_id' => $patients[4]->id,
                'doctor_id' => $doctors[0]->id,
                'scheduled_at' => $today->copy()->addDays(2)->setTime(10, 0),
                'visit_type' => 'in_person',
                'status' => 'confirmed',
                'room_number' => 'Antenatal Suite 104',
                'reason' => 'Third-trimester obstetric ultrasound & tetanus toxoid dose',
                'doctor_notes' => null,
            ],
            [
                'appointment_code' => 'APT-8845',
                'patient_id' => $patients[0]->id,
                'doctor_id' => $doctors[1]->id,
                'scheduled_at' => $today->copy()->addDays(5)->setTime(15, 30),
                'visit_type' => 'in_person',
                'status' => 'pending',
                'room_number' => 'Peds Clinic 202',
                'reason' => 'Pre-delivery pediatric orientation & newborn immunization schedule',
                'doctor_notes' => null,
            ],
            [
                'appointment_code' => 'APT-8830',
                'patient_id' => $patients[0]->id,
                'doctor_id' => $doctors[0]->id,
                'scheduled_at' => $today->copy()->subDays(18)->setTime(10, 30),
                'visit_type' => 'in_person',
                'status' => 'completed',
                'room_number' => 'Antenatal Suite 104',
                'reason' => 'Routine antenatal clinic visit & baseline labs',
                'doctor_notes' => 'Fetal heart rate 144 bpm, fundal height appropriate for gestational age.',
            ],
            [
                'appointment_code' => 'APT-8828',
                'patient_id' => $patients[2]->id,
                'doctor_id' => $doctors[1]->id,
                'scheduled_at' => $today->copy()->subDays(9)->setTime(13, 45),
                'visit_type' => 'follow_up',
                'status' => 'completed',
                'room_number' => 'Peds Clinic 202',
                'reason' => 'Pediatric wheeze follow-up and growth chart review',
                'doctor_notes' => 'Clear chest on auscultation. Weight tracking on 60th percentile.',
            ],
        ];

        $createdAppointments = [];
        foreach ($appointments as $a) {
            $createdAppointments[] = Appointment::create($a);
        }

        // 4. Medical Records & Vitals
        $records = [
            [
                'patient_id' => $patients[0]->id,
                'doctor_id' => $doctors[0]->id,
                'appointment_id' => $createdAppointments[5]->id,
                'record_type' => 'consultation',
                'diagnosis' => 'Antenatal Care — Well-Controlled Gestational Hypertension',
                'symptoms' => 'No headache, visual changes, or epigastric pain. Normal fetal movements.',
                'treatment_plan' => 'Continue Methyldopa 250mg twice daily and routine prenatal vitamins. Return in 2 weeks for BP and urinalysis.',
                'blood_pressure' => '124/78',
                'heart_rate' => 76,
                'temperature' => 36.7,
                'spo2' => 99,
                'weight_kg' => 66.4,
                'recorded_at' => $today->copy()->subDays(18)->setTime(11, 5),
            ],
            [
                'patient_id' => $patients[0]->id,
                'doctor_id' => $doctors[0]->id,
                'appointment_id' => null,
                'record_type' => 'lab_result',
                'diagnosis' => 'Antenatal Urinalysis & Complete Blood Count — Normal',
                'symptoms' => 'Routine clinic laboratory screen',
                'treatment_plan' => 'PCV 36%, Urine protein negative, Fasting blood glucose 86 mg/dL, Malaria RDT negative.',
                'blood_pressure' => '122/76',
                'heart_rate' => 74,
                'temperature' => 36.6,
                'spo2' => 99,
                'weight_kg' => 66.8,
                'recorded_at' => $today->copy()->subDays(14)->setTime(8, 40),
            ],
            [
                'patient_id' => $patients[1]->id,
                'doctor_id' => $doctors[0]->id,
                'appointment_id' => $createdAppointments[1]->id,
                'record_type' => 'lab_result',
                'diagnosis' => 'Mild Iron-Deficiency Anemia — Responding to Therapy',
                'symptoms' => 'Improved energy levels, no dizziness or palpitations.',
                'treatment_plan' => 'PCV rose from 29% to 34%. Continue Ferrous Sulfate + Folic Acid with vitamin C rich meals.',
                'blood_pressure' => '118/74',
                'heart_rate' => 78,
                'temperature' => 36.8,
                'spo2' => 98,
                'weight_kg' => 61.5,
                'recorded_at' => $today->copy()->subDays(3)->setTime(9, 15),
            ],
            [
                'patient_id' => $patients[2]->id,
                'doctor_id' => $doctors[1]->id,
                'appointment_id' => $createdAppointments[6]->id,
                'record_type' => 'consultation',
                'diagnosis' => 'Pediatric Mild Intermittent Reactive Airway — Resolved Episode',
                'symptoms' => 'No nocturnal cough over the last 10 days. Active play and good appetite.',
                'treatment_plan' => 'No daily controller required. Keep salbutamol spacer on standby during dusty harmattan season.',
                'blood_pressure' => '96/62',
                'heart_rate' => 98,
                'temperature' => 36.6,
                'spo2' => 99,
                'weight_kg' => 19.4,
                'recorded_at' => $today->copy()->subDays(9)->setTime(14, 10),
            ],
        ];

        foreach ($records as $r) {
            MedicalRecord::create($r);
        }

        // 5. Prescriptions
        $prescriptions = [
            [
                'rx_number' => 'RX-50912',
                'patient_id' => $patients[0]->id,
                'doctor_id' => $doctors[0]->id,
                'medication_name' => 'Methyldopa',
                'dosage' => '250 mg Tablet',
                'frequency' => 'Twice daily (morning & evening)',
                'duration' => '30 days (2 refills)',
                'instructions' => 'Take consistently at 8:00 AM and 8:00 PM. Report any severe headache or blurred vision immediately.',
                'status' => 'active',
                'prescribed_at' => $today->copy()->subDays(18),
            ],
            [
                'rx_number' => 'RX-50918',
                'patient_id' => $patients[0]->id,
                'doctor_id' => $doctors[0]->id,
                'medication_name' => 'Folic Acid & Ferrous Sulfate',
                'dosage' => '5 mg / 200 mg',
                'frequency' => 'Once daily after meal',
                'duration' => '60 days',
                'instructions' => 'Take after lunch with citrus juice or water. Avoid taking alongside tea or calcium tablets.',
                'status' => 'active',
                'prescribed_at' => $today->copy()->subDays(10),
            ],
            [
                'rx_number' => 'RX-50924',
                'patient_id' => $patients[1]->id,
                'doctor_id' => $doctors[0]->id,
                'medication_name' => 'Ferrous Sulfate',
                'dosage' => '200 mg Tablet',
                'frequency' => 'Twice daily after meals',
                'duration' => '60 days',
                'instructions' => 'Continue full course to rebuild iron stores.',
                'status' => 'refill_requested',
                'prescribed_at' => $today->copy()->subDays(3),
            ],
        ];

        foreach ($prescriptions as $rx) {
            Prescription::create($rx);
        }

        $this->call(ExtendedHospitalSeeder::class);
    }
}
