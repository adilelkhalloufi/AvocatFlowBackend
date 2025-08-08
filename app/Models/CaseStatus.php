<?php

namespace App\Models;

use App\Enum\CaseStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaseStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'color',
        'order',
        'enum_value',
    ];

    protected $casts = [
        'enum_value' => CaseStatusEnum::class,
        'order' => 'integer',
    ];

    public function cases(): HasMany
    {
        return $this->hasMany(LegalCase::class);
    }
}
