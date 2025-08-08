<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CasePhaseProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id',
        'case_phase_id',
        'is_completed',
        'completed_at',
        'started_at',
        'notes',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
        'started_at' => 'datetime',
        'notes' => 'array',
    ];

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function casePhase(): BelongsTo
    {
        return $this->belongsTo(CasePhase::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'phase_id');
    }
}
