<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CasePhase extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'description',
        'order',
        'is_required',
    ];

    protected $casts = [
        'order' => 'integer',
        'is_required' => 'boolean',
    ];

    public function casePhaseProgresses(): HasMany
    {
        return $this->hasMany(CasePhaseProgress::class);
    }
}
