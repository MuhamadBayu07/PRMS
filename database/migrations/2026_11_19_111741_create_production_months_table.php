
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_months', function (Blueprint $table) {
            $table->id();

            $table->foreignId('line_id')
                ->constrained('lines')
                ->restrictOnDelete();

            $table->foreignId('production_group_id')
                ->constrained('production_groups')
                ->restrictOnDelete();

            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');

            $table->unique(
                ['line_id', 'production_group_id', 'month', 'year'],
                'production_months_period_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_months');
    }
};
