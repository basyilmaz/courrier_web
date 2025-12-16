<?php

declare(strict_types=1);

namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'is_enabled',
        'version',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];
}
