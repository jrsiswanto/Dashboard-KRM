<?php

namespace App\Http\Controllers;

use App\Http\Requests\MitraRequest;
use App\Models\Mitra;
use App\Models\PengajuanCsr;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function index()
    {
        $totalMitraAktif = Mitra::where('status', 'AKTIF')->count();
        $laporanTahunIni = Mitra::whereYear('created_at', now()->year)->count();
        $mitras = Mitra::latest()->paginate(10, ['*'], 'mitra_page');

        $totalPengajuan = PengajuanCsr::count();
        $pengajuanBaru = PengajuanCsr::where('status', 'BARU')->count();
        $pengajuanTahunIni = PengajuanCsr::whereYear('created_at', now()->year)->count();
        $pengajuans = PengajuanCsr::latest()->paginate(10, ['*'], 'pengajuan_page');

        return view('pages.admin.csr', compact(
            'totalMitraAktif',
            'laporanTahunIni',
            'mitras',
            'totalPengajuan',
            'pengajuanBaru',
            'pengajuanTahunIni',
            'pengajuans'
        ));
    }

    public function store(MitraRequest $request)
    {
        Mitra::create($request->validated());

        return back()->with('success', 'Data Mitra CSR berhasil ditambahkan!');
    }

    public function update(MitraRequest $request, $id)
    {
        Mitra::findOrFail($id)->update($request->validated());

        return back()->with('success', 'Data Mitra CSR berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Mitra::findOrFail($id)->delete();

        return back()->with('success', 'Data Mitra CSR berhasil dihapus!');
    }

    public function readPengajuan($id)
    {
        PengajuanCsr::findOrFail($id)->update(['status' => 'DIBACA']);

        return back()->with('success', 'Pengajuan CSR ditandai sebagai sudah dibaca.');
    }

    public function destroyPengajuan($id)
    {
        PengajuanCsr::findOrFail($id)->delete();

        return back()->with('success', 'Pengajuan CSR berhasil dihapus.');
    }

    public function submitPengajuan(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'perusahaan' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'kategori' => ['required', 'string', 'in:bibit,edukasi,offset,lainnya'],
            'pesan' => ['required', 'string', 'max:5000'],
        ]);

        PengajuanCsr::create([...$data, 'status' => 'BARU']);

        return back()->with('success', 'Permintaan CSR berhasil dikirim. Tim KRM akan meninjau pengajuan Anda.');
    }
}
