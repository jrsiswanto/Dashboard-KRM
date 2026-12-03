<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('mitras', 'nama_perusahaan/instansi')) {
            Schema::table('mitras', function (Blueprint $table) {
                $table->renameColumn('nama_perusahaan/instansi', 'nama_instansi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('mitras', 'nama_instansi')) {
            Schema::table('mitras', function (Blueprint $table) {
                $table->renameColumn('nama_instansi', 'nama_perusahaan/instansi');
            });
        }
    }
};
