<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // References users.id
            $table->integer('steps_goal')->default(10000);      // Daily steps goal
            $table->integer('calories_goal')->default(2000);    // Daily calories goal
            $table->integer('water_goal')->default(8);          // Glasses of water per day
            $table->decimal('sleep_goal', 4, 2)->default(8.00); // Hours of sleep goal
            $table->timestamps();                               // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};
