<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionReportDowntime extends Model
{
    protected $fillable = [
        'production_report_id',
        'downtime_category_version_id',
        'duration_minutes',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'decimal:2',
        ];
    }

    public function productionReport(): BelongsTo
    {
        return $this->belongsTo(ProductionReport::class);
    }

    public function downtimeCategoryVersion(): BelongsTo
    {
        return $this->belongsTo(DowntimeCategoryVersion::class);
    }
}