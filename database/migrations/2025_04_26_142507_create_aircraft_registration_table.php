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
        Schema::create('aircraft_registration', function (Blueprint $table) {
            $table->id();
            $table->integer('id_aircraft_type');
            $table->string('aircraft_type', 255);
            $table->string('prefix_registration', 50);
            $table->string('registration_code', 50);
            $table->string('manufacture_serial_number', 100);
            $table->string('aircraft_line_number', 100);
            $table->string('aircraft_variable_number', 100);
            $table->date('manufacture_date');
            $table->date('delivery_date');
            $table->date('cofa_validity');
            $table->date('cofr_validity');
            $table->string('owner', 255);
            $table->string('lessor_servicer', 255);
            $table->string('operator', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft_registration');
    }
};
