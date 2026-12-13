<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operator_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('feature', 50)->unique();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });

        DB::table('operator_permissions')->insert([
            [
                'feature' => 'dashboard',
                'is_enabled' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'feature' => 'reports',
                'is_enabled' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'feature' => 'history',
                'is_enabled' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('operator_permissions');
    }
};
