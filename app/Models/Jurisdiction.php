<?php

namespace App\Models;

use App\Enum\JurisdictionTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurisdiction extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'type',
    ];

    protected $casts = [
        'type' => JurisdictionTypeEnum::class,
    ];
}
