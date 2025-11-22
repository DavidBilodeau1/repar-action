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
        Schema::create('repar_actions', function (Blueprint $table) {
            $table->id();
            $table->dateTime('event_date');
            $table->string('location');
            $table->text('address')->nullable();
            $table->integer('max_items')->nullable();
            $table->integer('max_reparacteurs')->nullable();
            $table->enum('status', ['upcoming', 'completed', 'cancelled'])->default('upcoming');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repar_actions');
    }
};
