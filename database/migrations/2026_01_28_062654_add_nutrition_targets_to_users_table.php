<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('calorie_target')->nullable()->after('password');
            $table->decimal('protein_target', 6, 2)->nullable()->after('calorie_target');
            $table->decimal('fats_target', 6, 2)->nullable()->after('protein_target');
            $table->decimal('carbs_target', 6, 2)->nullable()->after('fats_target');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'calorie_target',
                'protein_target',
                'fats_target',
                'carbs_target',
            ]);
        });
    }
};
