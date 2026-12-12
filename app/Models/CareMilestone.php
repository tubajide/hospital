<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'patient_id',
    'doctor_id',
    'track_type',
    'milestone_title',
    'gestational_weeks',
    'edd',
    'fetal_heart_rate',
    'fundal_height_cm',
    'urine_protein',
    'vaccine_name',
    'dose_number',
    'status',
    'notes',
    'visit_date',
])]
class CareMilestone extends Model
{
    protected function casts(): array
    {
        return [
            'edd' => 'date',
            'visit_date' => 'date',
            'fundal_height_cm' => 'decimal:1',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
