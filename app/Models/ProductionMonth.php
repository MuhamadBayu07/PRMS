<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionMonth extends Model
{
    protected $fillable = [
        'line_id',
        'production_group_id',
        'month',
        'year',
    ];

    public function line(): BelongsTo
    {
        return $this->belongsTo(Line::class);
    }

    public function productionGroup(): BelongsTo
    {
        return $this->belongsTo(ProductionGroup::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ProductionReport::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ProductionMonthVersion::class);
    }

    public function downtimeCategoryVersions(): BelongsToMany
    {
        return $this->belongsToMany(
            DowntimeCategoryVersion::class,
            'production_month_downtime_versions',
            'production_month_id',
            'downtime_category_version_id'
        )
            ->withPivot('downtime_category_id')
            ->withTimestamps();
    }
}
