<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mengubah aturan unik laporan berdasarkan tanggal dan shift.
     */
    public function up(): void
    {
        // 1. Buat index baru terlebih dahulu.
        Schema::table('production_reports', function (Blueprint $table) {
            $table->unique(
                ['production_month_id', 'report_date', 'shift'],
                'production_reports_month_date_shift_unique'
            );
        });

        // 2. Setelah index baru tersedia, hapus index lama.
        Schema::table('production_reports', function (Blueprint $table) {
            $table->dropUnique('production_reports_daily_unique');
        });
    }

    /**
     * Mengembalikan aturan unik sebelumnya.
     */
    public function down(): void
    {
        // 1. Buat kembali aturan unik lama.
        Schema::table('production_reports', function (Blueprint $table) {
            $table->unique(
                ['production_month_id', 'report_date'],
                'production_reports_daily_unique'
            );
        });

        // 2. Setelah itu, hapus aturan unik baru.
        Schema::table('production_reports', function (Blueprint $table) {
            $table->dropUnique(
                'production_reports_month_date_shift_unique'
            );
        });
    }
};
