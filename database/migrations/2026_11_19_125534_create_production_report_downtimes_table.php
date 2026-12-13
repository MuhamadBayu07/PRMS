
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_report_downtimes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('production_report_id')
                ->constrained('production_reports')
                ->restrictOnDelete();

            $table->foreignId('downtime_category_version_id')
                ->constrained('downtime_category_versions')
                ->restrictOnDelete();

            $table->decimal('duration_minutes', 8, 2)->default(0);

            $table->unique(
                ['production_report_id', 'downtime_category_version_id'],
                'prd_report_category_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_report_downtimes');
    }
};
