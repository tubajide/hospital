<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'specialty',
    'department',
    'license_number',
    'room_number',
    'years_experience',
    'consultation_fee',
    'status',
    'bio',
])]
class DoctorProfile extends Model
{
    protected function casts(): array
    {
        return [
            'consultation_fee' => 'decimal:2',
            'years_experience' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
