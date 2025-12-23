<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carte_grises', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
            $table->date('date_emission');
            $table->foreignId('owner_id')->constrained();
            $table->foreignId('vehicle_id')->constrained();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carte_grises');
    }
};
