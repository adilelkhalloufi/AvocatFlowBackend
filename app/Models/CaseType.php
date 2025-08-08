<?php

namespace App\Models;

use App\Enum\CaseTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaseType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'description',
        'enum_value',
    ];

    protected $casts = [
        'enum_value' => CaseTypeEnum::class,
    ];

    public function cases(): HasMany
    {
        return $this->hasMany(LegalCase::class);
    }
}
