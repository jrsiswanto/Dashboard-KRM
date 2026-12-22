<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationEvent extends Model
{
    use HasFactory;

    protected $table = 'education_events';

    protected $fillable = [
        'judul',
        'judul_en',
        'deskripsi',
        'deskripsi_en',
        'tanggal',
        'waktu',
        'lokasi',
        'tipe',
        'kuota',
        'is_active',
    ];
}
