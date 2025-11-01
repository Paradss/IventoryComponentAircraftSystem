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
        Schema::create('aircraft_type', function (Blueprint $table) {
            $table->id();
            $table->string('manufacturer', 100);
            $table->string('series', 50);
            $table->integer('max_takeoff_weight');
            $table->integer('fuel_capacity');
            $table->decimal('wing_span');
            $table->string('model', 50);
            $table->string('engine_type', 50);
            $table->integer('max_landing_weight');
            $table->bigInteger('range');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft_type');
    }
};
