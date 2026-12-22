<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('education_event_id')->constrained('education_events')->cascadeOnDelete();
            $table->string('kode_pendaftaran')->unique();
            $table->string('nama_penanggung_jawab');
            $table->string('instansi');
            $table->string('email');
            $table->string('no_whatsapp');
            $table->integer('jumlah_peserta');
            $table->text('catatan')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_registrations');
    }
};
