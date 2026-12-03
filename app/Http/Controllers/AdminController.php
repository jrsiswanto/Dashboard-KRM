<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Mitra;
use App\Models\Program;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function Dasboard()
    {
        $totalProgram = Program::count();
        $totalMitra = Mitra::count();

        $aktivitasTahunIni = Activity::whereYear('tanggal', date('Y'))->get(['tanggal']);
        $aktivitasPerBulan = $aktivitasTahunIni
            ->groupBy(fn ($a) => (int) Carbon::parse($a->tanggal)->format('n'))
            ->map->count();

        $aktivitasBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $aktivitasBulanan[$i] = $aktivitasPerBulan->get($i, 0);
        }

        $aktivitasBulanIni = $aktivitasBulanan[(int) date('n')] ?? 0;
        $maksAktivitas = max($aktivitasBulanan) ?: 1;

        $programs = Program::latest()->take(5)->get();
        $aktivitasTerakhir = Activity::orderBy('tanggal', 'desc')->take(5)->get();

        return view('pages.admin.dashboard', compact(
            'totalProgram',
            'aktivitasBulanIni',
            'totalMitra',
            'programs',
            'aktivitasBulanan',
            'maksAktivitas',
            'aktivitasTerakhir'
        ));
    }

    public function activityIndex()
    {
        $activities = Activity::orderBy('tanggal', 'desc')->paginate(15);

        return view('pages.admin.aktivitas', compact('activities'));
    }

    public function activityStore(Request $request)
    {
        $data = $request->validate([
            'deskripsi' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
        ]);

        Activity::create($data);

        return redirect()->route('activity.index')->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    public function activityUpdate(Request $request, $id)
    {
        $data = $request->validate([
            'deskripsi' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
        ]);

        Activity::findOrFail($id)->update($data);

        return back()->with('success', 'Data Aktivitas berhasil diperbarui!');
    }

    public function activityDestroy($id)
    {
        Activity::findOrFail($id)->delete();

        return back()->with('success', 'Data Aktivitas berhasil dihapus!');
    }
}
