<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_events', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('judul_en')->nullable();
            $table->text('deskripsi');
            $table->text('deskripsi_en')->nullable();
            $table->date('tanggal');
            $table->string('waktu');
            $table->string('lokasi');
            $table->string('tipe'); // 'Tur Sekolah' / 'Workshop' / 'Penanaman'
            $table->integer('kuota');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_events');
    }
};
