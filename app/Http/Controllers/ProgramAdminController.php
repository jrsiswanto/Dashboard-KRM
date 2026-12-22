<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveProgramRequest;
use App\Models\Program;
use App\Models\ProgramContent;
use App\Services\AssetManager;
use Illuminate\Support\Facades\DB;

class ProgramAdminController extends Controller
{
    public function index()
    {
        $programs = Program::all();

        return view('pages.admin.tambahprogram', compact('programs'));
    }

    public function getProgramData($id)
    {
        return response()->json(Program::with('contents')->findOrFail($id));
    }

    public function save(SaveProgramRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data) {
            $program = ! empty($data['program_id'])
                ? Program::findOrFail($data['program_id'])
                : new Program;

            $program->fill([
                'nama' => $data['nama'],
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'status' => $data['status'],
            ]);

            if ($request->hasFile('gambar_utama')) {
                $program->gambar_utama = AssetManager::replace(
                    $request->file('gambar_utama'),
                    $program->gambar_utama
                );
            } elseif (! $program->exists) {
                $program->gambar_utama = 'home.jpg';
            }

            $program->save();

            $this->deleteRemovedContents($program, $data['deleted_contents'] ?? null);
            $this->syncContents($program, $data['contents'] ?? []);
        });

        return back()->with('success', 'Data program berhasil disimpan!');
    }

    public function destroy($id)
    {
        $program = Program::with('contents')->findOrFail($id);

        DB::transaction(function () use ($program) {
            foreach ($program->contents as $content) {
                AssetManager::delete($content->gambar);
            }
            AssetManager::delete($program->gambar_utama);
            $program->delete();
        });

        return redirect()->route('admin.program')->with('success', 'Program berhasil dihapus.');
    }

    private function deleteRemovedContents(Program $program, ?string $deletedCsv): void
    {
        if (! $deletedCsv) {
            return;
        }

        $ids = array_filter(array_map('intval', explode(',', $deletedCsv)));
        if (empty($ids)) {
            return;
        }

        $contents = ProgramContent::where('program_id', $program->id)
            ->whereIn('id', $ids)
            ->get();

        foreach ($contents as $content) {
            AssetManager::delete($content->gambar);
            $content->delete();
        }
    }

    private function syncContents(Program $program, array $items): void
    {
        if (empty($items)) {
            return;
        }

        $existingIds = collect($items)->pluck('id')->filter()->all();
        $existingMap = empty($existingIds)
            ? collect()
            : ProgramContent::where('program_id', $program->id)
                ->whereIn('id', $existingIds)
                ->get()
                ->keyBy('id');

        foreach ($items as $item) {
            $content = ! empty($item['id'])
                ? ($existingMap->get((int) $item['id']) ?? abort(403, 'Akses konten program tidak valid.'))
                : new ProgramContent(['program_id' => $program->id]);

            $content->judul = $item['judul'];
            $content->kategori = $item['kategori'] ?? 'umum';
            $content->nama_ilmiah = $item['nama_ilmiah'] ?? null;
            $content->deskripsi = $item['deskripsi'];

            if (isset($item['gambar']) && $item['gambar']->isValid()) {
                $content->gambar = AssetManager::replace($item['gambar'], $content->gambar, 'content');
            }

            $content->save();
        }
    }
}
