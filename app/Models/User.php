<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'must_change_password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDoctor(): bool
    {
        return $this->role === 'doctor';
    }

    public function isPatient(): bool
    {
        return $this->role === 'patient';
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => 'admin.dashboard',
            'doctor' => 'doctor.dashboard',
            default => 'patient.dashboard',
        };
    }

    public function initials(): string
    {
        $clean = preg_replace('/^Dr\.\s*/i', '', trim($this->name));
        $parts = preg_split('/\s+/', $clean);
        $first = strtoupper(substr($parts[0] ?? 'U', 0, 1));
        $last = strtoupper(substr($parts[count($parts) - 1] ?? '', 0, 1));

        return count($parts) > 1 ? $first . $last : $first;
    }

    public function doctorProfile(): HasOne
    {
        return $this->hasOne(DoctorProfile::class);
    }

    public function patientProfile(): HasOne
    {
        return $this->hasOne(PatientProfile::class);
    }

    public function doctorAppointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function patientAppointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    public function doctorRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class, 'doctor_id');
    }

    public function patientRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class, 'patient_id');
    }

    public function doctorPrescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'doctor_id');
    }

    public function patientPrescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'patient_id');
    }

    public function patientInvoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'patient_id');
    }

    public function patientLabOrders(): HasMany
    {
        return $this->hasMany(LabOrder::class, 'patient_id');
    }

    public function patientMilestones(): HasMany
    {
        return $this->hasMany(CareMilestone::class, 'patient_id');
    }

    public function hospitalNotifications(): HasMany
    {
        return $this->hasMany(HospitalNotification::class, 'user_id');
    }
}
