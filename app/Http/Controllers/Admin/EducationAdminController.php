<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationEvent;
use App\Models\EducationRegistration;
use Illuminate\Http\Request;

class EducationAdminController extends Controller
{
    public function index()
    {
        $events = EducationEvent::latest()->paginate(10);

        return view('pages.admin.edukasi', compact('events'));
    }

    public function create()
    {
        return view('pages.admin.tambah_edukasi');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'judul_en' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'deskripsi_en' => 'nullable|string',
            'tanggal' => 'required|date',
            'waktu' => 'required|string',
            'lokasi' => 'required|string',
            'tipe' => 'required|string', // Tur Sekolah / Workshop / Penanaman
            'kuota' => 'required|integer|min:1',
        ]);

        EducationEvent::create($data);

        return back()->with('success', 'Jadwal kegiatan edukasi berhasil ditambahkan.');
    }

    public function edit(EducationEvent $event)
    {
        return view('pages.admin.edit_edukasi', compact('event'));
    }

    public function update(Request $request, EducationEvent $event)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'judul_en' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'deskripsi_en' => 'nullable|string',
            'tanggal' => 'required|date',
            'waktu' => 'required|string',
            'lokasi' => 'required|string',
            'tipe' => 'required|string',
            'kuota' => 'required|integer|min:1',
        ]);

        $event->update($data);

        return back()->with('success', 'Jadwal kegiatan edukasi berhasil diperbarui.');
    }

    public function destroy(EducationEvent $event)
    {
        $event->delete();

        return back()->with('success', 'Jadwal kegiatan edukasi berhasil dihapus.');
    }

    public function pendaftarIndex($eventId)
    {
        $event = EducationEvent::findOrFail($eventId);
        $pendaftar = EducationRegistration::where('education_event_id', $eventId)
            ->latest()
            ->paginate(15);

        $terdaftar = EducationRegistration::where('education_event_id', $eventId)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->sum('jumlah_peserta');
        $sisaKuota = max(0, $event->kuota - $terdaftar);

        return view('pages.admin.daftar_pendaftar', compact('event', 'pendaftar', 'terdaftar', 'sisaKuota'));
    }

    public function pendaftarStatus(Request $request, $registrationId)
    {
        $registration = EducationRegistration::findOrFail($registrationId);
        $registration->update(['status' => $request->status]);

        return back()->with('success', "Pendaftar {$registration->nama_penanggung_jawab} {$request->status}.");
    }
}
