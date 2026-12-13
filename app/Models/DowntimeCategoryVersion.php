<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DowntimeCategoryVersion extends Model
{
    protected $fillable = [
        'downtime_category_id',
        'version_number',
        'code',
        'name',
        'unit',
        'effective_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'version_number' => 'integer',
            'effective_at' => 'datetime',
        ];
    }

    public function downtimeCategory(): BelongsTo
    {
        return $this->belongsTo(DowntimeCategory::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reportDowntimes(): HasMany
    {
        return $this->hasMany(ProductionReportDowntime::class);
    }
}
