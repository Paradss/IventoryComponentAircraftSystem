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
        Schema::create('log', function (Blueprint $table) {
            $table->id();

            //comoponent
            $table->integer('id_user');
            $table->integer('id_component');
            $table->string('component');
            $table->string('part_number');
            $table->string('serial_number');
            $table->string('category');

            //log
            $table->string('in_out');
            $table->string('from_to');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log');
    }
};
