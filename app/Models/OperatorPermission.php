<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperatorPermission extends Model
{
    protected $fillable = [
        'feature',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
        ];
    }
}
