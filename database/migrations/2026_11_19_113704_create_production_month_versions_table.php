
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_month_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('production_month_id')
                ->constrained('production_months')
                ->restrictOnDelete();

            $table->unsignedInteger('version_number');

            $table->decimal('previous_efficiency', 8, 4)->nullable();
            $table->decimal('target_efficiency', 8, 4);
            $table->decimal('cycle_time', 10, 2);

            $table->dateTime('effective_at');

            $table->text('change_reason')->nullable();

            $table->boolean('is_current')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->unique(
                ['production_month_id', 'version_number'],
                'production_month_versions_number_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_month_versions');
    }
};
