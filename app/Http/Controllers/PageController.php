<?php

namespace App\Http\Controllers;

use App\Models\EducationEvent;
use App\Models\Program;
use App\Models\ProgramContent;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function program()
    {
        return view('pages.program');
    }

    public function biodiversitas(Request $request)
    {
        $program = Program::whereRaw('LOWER(nama) = ?', ['biodiversitas'])->first();

        $query = ProgramContent::query();
        if ($program) {
            $query->where('program_id', $program->id);
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('kategori') && in_array($request->kategori, ['flora', 'fauna'], true)) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('nama_ilmiah', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $contents = $query->orderBy('id')->paginate(12)->withQueryString();

        $floraCount = $program
            ? $program->contents()->where('kategori', 'flora')->count()
            : 0;
        $faunaCount = $program
            ? $program->contents()->where('kategori', 'fauna')->count()
            : 0;
        $totalCount = $program ? $program->contents()->count() : 0;

        $kategoriAktif = in_array($request->kategori, ['flora', 'fauna'], true) ? $request->kategori : '';
        $pills = [
            '' => 'Semua ('.$totalCount.')',
            'flora' => 'Flora Mangrove ('.$floraCount.')',
            'fauna' => 'Fauna Pesisir ('.$faunaCount.')',
        ];

        return view('pages.biodiversitas', compact(
            'program',
            'contents',
            'floraCount',
            'faunaCount',
            'totalCount',
            'kategoriAktif',
            'pills'
        ));
    }

    public function produkOlahan()
    {
        return view('pages.produk-olahan');
    }

    public function csr()
    {
        return view('pages.csr');
    }

    public function karbonTrading()
    {
        return view('pages.karbon-trading');
    }

    public function pirolisis()
    {
        return $this->renderProgram('pages.pirolisis', 'Pirolisis');
    }

    public function solarCell()
    {
        return view('pages.solar-cell');
    }

    public function silvoFishery()
    {
        return view('pages.silvo-fishery');
    }

    public function terangin()
    {
        $events = EducationEvent::where('is_active', true)
            ->orderBy('tanggal')
            ->get();

        return view('pages.terangin', compact('events'));
    }

    private function renderProgram(string $view, string $programName)
    {
        $program = Program::with('contents')
            ->whereRaw('LOWER(nama) = ?', [strtolower($programName)])
            ->first();

        return view($view, compact('program'));
    }
}
