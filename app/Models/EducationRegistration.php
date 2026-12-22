<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationRegistration extends Model
{
    use HasFactory;

    protected $table = 'education_registrations';

    protected $fillable = [
        'education_event_id',
        'kode_pendaftaran',
        'nama_penanggung_jawab',
        'instansi',
        'email',
        'no_whatsapp',
        'jumlah_peserta',
        'catatan',
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(EducationEvent::class);
    }
}
