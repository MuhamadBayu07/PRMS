<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionReport extends Model
{
    protected $fillable = [
        'production_month_id',
        'production_month_version_id',
        'report_date',
        'shift',
        'operator_count',
        'actual_production',
        'normal_work_hours',
        'overtime_hours',
        'bridging_hours',
        'jp_name',
        'ldr_name',
        'spv_name',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'operator_count' => 'integer',
            'actual_production' => 'integer',
            'normal_work_hours' => 'decimal:2',
            'overtime_hours' => 'decimal:2',
            'bridging_hours' => 'decimal:2',
        ];
    }

    public function productionMonth(): BelongsTo
    {
        return $this->belongsTo(ProductionMonth::class);
    }

    public function productionMonthVersion(): BelongsTo
    {
        return $this->belongsTo(ProductionMonthVersion::class);
    }

    public function downtimes(): HasMany
    {
        return $this->hasMany(ProductionReportDowntime::class);
    }

    /**
     * WKT = waktu kerja normal + overtime + bridging.
     */
    public function getWktHoursAttribute(): float
    {
        return (float) $this->normal_work_hours
            + (float) $this->overtime_hours
            + (float) $this->bridging_hours;
    }

    /**
     * Total WTP dalam jam.
     * Mengikuti Excel: total menit dibagi 60,
     * kemudian dibulatkan menjadi 2 desimal.
     */
    public function getWtpHoursAttribute(): float
    {
        return round($this->getDowntimeMinutesByPrefix('E') / 60, 2);
    }

    /**
     * WP = WKT - WTP.
     */
    public function getWpHoursAttribute(): float
    {
        return $this->wkt_hours - $this->wtp_hours;
    }

    /**
     * Total planned downtime dalam jam.
     * Mengikuti Excel: total menit dibagi 60,
     * kemudian dibulatkan menjadi 2 desimal.
     */
    public function getWphttHoursAttribute(): float
    {
        return round($this->getDowntimeMinutesByPrefix('K') / 60, 2);
    }

    /**
     * Efisiensi Total.
     * Nilai dikembalikan dalam bentuk desimal,
     * misalnya 0.0833 = 8.33%.
     */
    public function getTotalEfficiencyAttribute(): ?float
    {
        if ($this->wkt_hours <= 0) {
            return null;
        }

        return (
            (float) $this->actual_production
            * (float) $this->productionMonthVersion->cycle_time
        ) / ($this->wkt_hours * 3600);
    }

    /**
     * Efisiensi Performa.
     */
    public function getPerformanceEfficiencyAttribute(): ?float
    {
        if ($this->wp_hours <= 0) {
            return null;
        }

        return (
            (float) $this->actual_production
            * (float) $this->productionMonthVersion->cycle_time
        ) / ($this->wp_hours * 3600);
    }

    /**
     * Kapasitas rata-rata aktual.
     * Mengikuti pembulatan ROUND pada Excel.
     */
    public function getAverageActualCapacityAttribute(): ?float
    {
        if ($this->wp_hours <= 0) {
            return null;
        }

        return round(
            (float) $this->actual_production / $this->wp_hours,
            0
        );
    }

    /**
     * MH Index.
     * Mengikuti hasil perhitungan pada laporan tulisan tangan:
     * jumlah operator x WP (jam) / produksi aktual.
     */
    public function getMhIndexAttribute(): ?float
    {
        if ($this->actual_production <= 0) {
            return null;
        }

        return (
            (int) $this->operator_count
            * $this->wp_hours
        ) / (int) $this->actual_production;
    }

    /**
     * Menghitung total menit downtime berdasarkan awalan kode kategori.
     */
    private function getDowntimeMinutesByPrefix(string $prefix): float
    {
        return (float) $this->downtimes
            ->filter(function ($downtime) use ($prefix) {
                $code = strtoupper(
                    $downtime->downtimeCategoryVersion?->code ?? ''
                );

                return str_starts_with($code, strtoupper($prefix));
            })
            ->sum('duration_minutes');
    }
}
