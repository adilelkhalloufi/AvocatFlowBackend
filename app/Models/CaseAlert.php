<?php

namespace App\Models;

use App\Enum\AlertPriorityEnum;
use App\Enum\AlertTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'alert_date',
        'is_read',
        'case_id',
        'type',
        'priority',
    ];

    protected $casts = [
        'alert_date' => 'datetime',
        'is_read' => 'boolean',
        'type' => AlertTypeEnum::class,
        'priority' => AlertPriorityEnum::class,
    ];

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeUpcoming($query, $days = 7)
    {
        return $query->where('alert_date', '<=', now()->addDays($days))
            ->where('alert_date', '>=', now());
    }
}
