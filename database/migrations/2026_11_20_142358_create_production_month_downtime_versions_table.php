<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_month_downtime_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('production_month_id')
                ->constrained('production_months')
                ->restrictOnDelete();

            $table->foreignId('downtime_category_id')
                ->constrained('downtime_categories')
                ->restrictOnDelete();

            $table->foreignId('downtime_category_version_id');

            $table->foreign(
                'downtime_category_version_id',
                'pmdv_category_version_fk'
            )
                ->references('id')
                ->on('downtime_category_versions')
                ->restrictOnDelete();

            $table->unique(
                ['production_month_id', 'downtime_category_id'],
                'pmdv_month_category_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_month_downtime_versions');
    }
};
