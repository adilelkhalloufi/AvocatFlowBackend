<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LegalCase extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'legal_cases';

    protected $fillable = [
        'title',
        'description',
        'case_number',
        'client_id',
        'case_type_id',
        'case_status_id',
        'current_phase_id',
        'deadline_date',
        'court',
        'opposing_party',
        'is_client_defendant',
        'user_id',
    ];

    protected $casts = [
        'deadline_date' => 'date',
        'is_client_defendant' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($case) {
            if (!$case->case_number) {
                $case->case_number = self::generateCaseNumber();
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function caseType(): BelongsTo
    {
        return $this->belongsTo(CaseType::class);
    }

    public function caseStatus(): BelongsTo
    {
        return $this->belongsTo(CaseStatus::class);
    }

    public function currentPhase(): BelongsTo
    {
        return $this->belongsTo(CasePhase::class, 'current_phase_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'case_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(CaseNote::class, 'case_id');
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(CaseAlert::class, 'case_id');
    }

    public function phases(): HasMany
    {
        return $this->hasMany(CasePhaseProgress::class, 'case_id');
    }

    private static function generateCaseNumber(): string
    {
        $year = date('Y');
        $lastCase = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastCase ? (int)substr($lastCase->case_number, -4) + 1 : 1;

        return 'CASE-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function scopeActive($query)
    {
        return $query->whereHas('caseStatus', function ($q) {
            $q->whereNotIn('enum_value', ['archive']);
        });
    }

    public function scopeUrgent($query, $days = 7)
    {
        return $query->where('deadline_date', '<=', now()->addDays($days))
            ->where('deadline_date', '>=', now());
    }
}
