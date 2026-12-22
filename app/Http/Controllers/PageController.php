<?php

namespace App\Http\Controllers;

use App\Models\EducationEvent;
use App\Models\Program;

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

    public function biodiversitas()
    {
        return $this->renderProgram('pages.biodiversitas', 'biodiversitas');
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
