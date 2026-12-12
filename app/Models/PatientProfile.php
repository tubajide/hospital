<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'mrn',
    'date_of_birth',
    'gender',
    'blood_group',
    'allergies',
    'chronic_conditions',
    'emergency_contact_name',
    'emergency_contact_phone',
    'insurance_provider',
    'address',
])]
class PatientProfile extends Model
{
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function age(): ?int
    {
        return $this->date_of_birth?->age;
    }
}
