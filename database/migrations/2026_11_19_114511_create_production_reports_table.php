
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('production_month_id')
                ->constrained('production_months')
                ->restrictOnDelete();

            $table->foreignId('production_month_version_id')
                ->constrained('production_month_versions')
                ->restrictOnDelete();

            $table->date('report_date');
            $table->string('shift', 50);

            $table->unsignedInteger('operator_count');
            $table->unsignedInteger('actual_production');

            $table->decimal('normal_work_hours', 8, 2);
            $table->decimal('overtime_hours', 8, 2);
            $table->decimal('bridging_hours', 8, 2);

            $table->string('jp_name', 100)->nullable();
            $table->string('ldr_name', 100)->nullable();
            $table->string('spv_name', 100)->nullable();

            $table->unique(
                ['production_month_id', 'report_date'],
                'production_reports_daily_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_reports');
    }
};
