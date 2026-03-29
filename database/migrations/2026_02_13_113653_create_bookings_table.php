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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->string('service_name'); // Nama layanan (Signature Cut, dll)
        $table->date('appointment_date'); // Tanggal cukur
        $table->string('barber_name');   // Nama Capster
        $table->timestamps(); // Mencatat kapan data ini masuk
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
