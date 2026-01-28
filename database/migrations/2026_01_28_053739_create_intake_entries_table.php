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
        Schema::create('intake_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 16);
            $table->string('name', 120)->nullable();
            $table->unsignedInteger('calories')->default(0);
            $table->decimal('protein', 6, 2)->default(0);
            $table->decimal('fats', 6, 2)->default(0);
            $table->decimal('carbs', 6, 2)->default(0);
            $table->timestamp('consumed_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'consumed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intake_entries');
    }
};
