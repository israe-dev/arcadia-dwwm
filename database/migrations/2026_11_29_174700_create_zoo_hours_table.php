<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zoo_hours', function (Blueprint $table) {
            $table->id();
            $table->string('opening_days', 100);
            $table->string('opens_at', 5);
            $table->string('closes_at', 5);
            $table->string('last_admission_at', 5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zoo_hours');
    }
};
