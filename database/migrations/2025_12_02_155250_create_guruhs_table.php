<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guruhs', function (Blueprint $table) {
            $table->id();
            // Add clinic_id column
            $table->bigInteger('clinic_id')->nullable();
            $table->string('name');
            $table->string('room');
            $table->string('science_id');
            $table->string('teacher_id');
            $table->string('time');
            $table->string('days');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guruhs');
    }
};