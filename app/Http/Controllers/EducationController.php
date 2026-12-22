<?php

namespace App\Http\Controllers;

use App\Models\EducationEvent;
use App\Models\EducationRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EducationController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|integer|exists:education_events,id',
            'nama_penanggung_jawab' => 'required|string|max:100',
            'instansi' => 'required|string|max:150',
            'email' => 'required|email|max:100',
            'no_whatsapp' => 'required|string|max:20',
            'jumlah_peserta' => 'required|integer|min:1|max:200',
            'catatan' => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($validated) {
            $event = EducationEvent::where('is_active', true)
                ->lockForUpdate()
                ->findOrFail($validated['event_id']);

            $terdaftar = EducationRegistration::where('education_event_id', $event->id)
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->sum('jumlah_peserta');

            $sisaKuota = $event->kuota - $terdaftar;

            if ($validated['jumlah_peserta'] > $sisaKuota) {
                return back()->withErrors(['jumlah_peserta' => "Kuota tidak mencukupi. Sisa kuota hanya {$sisaKuota} orang."]);
            }

            $kode = 'EDK-'.strtoupper(Str::random(6));
            EducationRegistration::create([
                'education_event_id' => $event->id,
                'kode_pendaftaran' => $kode,
                'nama_penanggung_jawab' => $validated['nama_penanggung_jawab'],
                'instansi' => $validated['instansi'],
                'email' => $validated['email'],
                'no_whatsapp' => $validated['no_whatsapp'],
                'jumlah_peserta' => $validated['jumlah_peserta'],
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'menunggu',
            ]);

            return back()->with('success', "Pendaftaran berhasil! Kode registrasi Anda: {$kode}. Menunggu konfirmasi pengelola.");
        });
    }
}
