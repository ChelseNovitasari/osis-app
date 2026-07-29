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
        Schema::create('osis_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('member_name'); // Nama Anggota / Petugas Piket (Contoh: Ahmad, Siti)
            $table->string('task_name');   // Judul / Tugas Piket (Contoh: Piket Kebersihan, Piket Gerbang)
            $table->string('day');         // Hari Piket (Senin, Selasa, Rabu, dll)
            $table->time('start_time');    // Jam Mulai
            $table->time('end_time');      // Jam Selesai
            $table->string('location')->default('Ruang OSIS'); // Lokasi Piket
            $table->text('notes')->nullable(); // Catatan Tambahan (Opsional)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('osis_schedules');
    }
};
