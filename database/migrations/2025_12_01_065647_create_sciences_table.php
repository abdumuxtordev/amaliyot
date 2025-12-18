<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sciences', function (Blueprint $table) {
            $table->id();
            // Add clinic_id column
            $table->bigInteger('clinic_id')->nullable();
            $table->string('name');
            $table->string('duration');
            $table->string('price');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sciences');
    }
};