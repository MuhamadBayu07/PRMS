
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('downtime_category_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('downtime_category_id')
                ->constrained('downtime_categories')
                ->restrictOnDelete();

            $table->unsignedInteger('version_number');
            $table->string('code', 30);
            $table->string('name', 150);
            $table->string('unit', 20)->default('min');
            $table->dateTime('effective_at');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->unique(
                ['downtime_category_id', 'version_number'],
                'dcv_category_version_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downtime_category_versions');
    }
};
