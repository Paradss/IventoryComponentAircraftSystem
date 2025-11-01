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
        Schema::create('component_out', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->integer('id_at');
            $table->integer('id_component');
            $table->string('name_user');
            $table->string('component');
            $table->string('manufacturer');
            $table->string('ac_type');
            $table->string('part_number');
            $table->string('serial_number');
            $table->string('category');
            $table->string('status');
            $table->string('from_to');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('component_out');
    }
};
