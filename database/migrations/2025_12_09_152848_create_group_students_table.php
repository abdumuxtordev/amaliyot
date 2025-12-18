<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('group_students', function (Blueprint $table) {
            $table->id();
            // Add clinic_id column
            $table->bigInteger('clinic_id')->nullable();
            $table->bigInteger('group_id');
            $table->bigInteger('student_id');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_students');
    }
};