<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            // Data Pelanggan (Kita simpelkan tanpa tabel terpisah dulu biar ngebut)
            $table->string('customer_name');
            $table->string('customer_address');

            // Data Masalah
            $table->string('title'); // Judul keluhan
            $table->text('description')->nullable();

            // Logic SLA
            $table->enum('priority', ['Low', 'Medium', 'High']); // Menentukan target waktu
            $table->dateTime('deadline_at'); // Waktu tiket HARUS selesai

            // Status
            $table->enum('status', ['Open', 'In Progress', 'Done'])->default('Open');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};