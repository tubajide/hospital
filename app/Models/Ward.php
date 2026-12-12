<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'wing', 'total_beds', 'nurse_in_charge'])]
class Ward extends Model
{
    public function beds(): HasMany
    {
        return $this->hasMany(WardBed::class);
    }
}
