<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionMonthVersion extends Model
{
    protected $fillable = [
        'production_month_id',
        'version_number',
        'previous_efficiency',
        'target_efficiency',
        'cycle_time',
        'effective_at',
        'change_reason',
        'is_current',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'previous_efficiency' => 'decimal:4',
            'target_efficiency' => 'decimal:4',
            'cycle_time' => 'decimal:2',
            'effective_at' => 'datetime',
            'is_current' => 'boolean',
        ];
    }

    public function productionMonth(): BelongsTo
    {
        return $this->belongsTo(ProductionMonth::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ProductionReport::class);
    }
}
