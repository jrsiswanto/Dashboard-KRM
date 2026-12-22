<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_contents', function (Blueprint $table) {
            $table->string('kategori', 30)->default('umum')->after('program_id');
            $table->string('nama_ilmiah', 150)->nullable()->after('kategori');
            $table->index(['program_id', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::table('program_contents', function (Blueprint $table) {
            $table->dropIndex(['program_id', 'kategori']);
            $table->dropColumn(['kategori', 'nama_ilmiah']);
        });
    }
};
