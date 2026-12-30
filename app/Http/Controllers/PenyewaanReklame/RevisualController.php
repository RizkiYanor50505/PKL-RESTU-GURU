<?php

namespace App\Http\Controllers\PenyewaanReklame;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PenyewaanReklame\Concerns\ResolvesSessionUser;
use App\Models\KontrakSewa;
use App\Models\Revisual;
use App\Support\PenyewaanReklame\ImageCompressor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RevisualController extends Controller
{
    use ResolvesSessionUser;

    public function store(Request $request, KontrakSewa $kontrak): RedirectResponse
    {
        $validated = $request->validate([
            'materi_iklan' => ['required', 'string', 'max:255'],
            'tgl_tayang_mulai' => ['required', 'date'],
            'tgl_tayang_berakhir' => ['nullable', 'date', 'after_or_equal:tgl_tayang_mulai'],
            'biaya_revisual' => ['nullable', 'numeric', 'min:0'],
            'foto_terpasang' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'catatan' => ['nullable', 'string'],
        ]);

        $fotoPath = $request->hasFile('foto_terpasang')
            ? ImageCompressor::storeOptimized($request->file('foto_terpasang'), 'penyewaanreklame/revisual', 'public')
            : null;

        DB::transaction(function () use ($kontrak, $validated, $fotoPath): void {
            $nextUrutan = ((int) $kontrak->revisuals()->max('urutan')) + 1;

            Revisual::create([
                'kontrak_sewa_id' => $kontrak->id,
                'user_id' => $this->resolveSessionUserId(),
                'urutan' => $nextUrutan,
                'materi_iklan' => $validated['materi_iklan'],
                'tgl_tayang_mulai' => $validated['tgl_tayang_mulai'],
                'tgl_tayang_berakhir' => $validated['tgl_tayang_berakhir'] ?? null,
                'foto_terpasang' => $fotoPath,
                'biaya_revisual' => (float) ($validated['biaya_revisual'] ?? 0),
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $updates = ['materi_iklan' => $validated['materi_iklan']];
            if ($kontrak->tgl_tayang_mulai === null) {
                $updates['tgl_tayang_mulai'] = $validated['tgl_tayang_mulai'];
            }
            if ($kontrak->tgl_tayang_berakhir === null && ! empty($validated['tgl_tayang_berakhir'])) {
                $updates['tgl_tayang_berakhir'] = $validated['tgl_tayang_berakhir'];
            }
            $kontrak->update($updates);
        });

        return back()->with('success', 'Riwayat revisual & foto materi tayang terbaru berhasil dicatat.');
    }

    public function destroy(Revisual $revisual): RedirectResponse
    {
        if ($revisual->foto_terpasang && Storage::disk('public')->exists($revisual->foto_terpasang)) {
            Storage::disk('public')->delete($revisual->foto_terpasang);
        }

        $revisual->delete();

        return back()->with('success', 'Catatan revisual berhasil dihapus.');
    }
}
