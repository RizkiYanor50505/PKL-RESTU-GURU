<?php

namespace App\Http\Controllers\PenyewaanReklame;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PenyewaanReklame\Concerns\ResolvesSessionUser;
use App\Models\Klien;
use App\Models\KontrakSewa;
use App\Models\TitikReklame;
use App\Support\PenyewaanReklame\ImageCompressor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KontrakSewaController extends Controller
{
    use ResolvesSessionUser;

    public function index(Request $request): View
    {
        $query = KontrakSewa::query()
            ->with(['titikReklame', 'klien', 'revisualTerbaru'])
            ->withSum('pembayarans', 'jumlah_bayar')
            ->withSum('revisuals', 'biaya_revisual');

        if ($request->filled('status_kontrak')) {
            $query->where('status_kontrak', $request->string('status_kontrak'));
        }

        if ($request->filled('status_materi')) {
            $query->where('status_materi', $request->string('status_materi'));
        }

        if ($request->filled('kategori_klien')) {
            $kategori = $request->string('kategori_klien');
            $query->whereHas('klien', fn ($q) => $q->where('kategori_klien', $kategori));
        }

        if ($request->filled('q')) {
            $keyword = '%' . trim($request->string('q')) . '%';
            $query->where(function ($sub) use ($keyword): void {
                $sub->where('no_penawaran', 'like', $keyword)
                    ->orWhere('no_kontrak', 'like', $keyword)
                    ->orWhere('materi_iklan', 'like', $keyword)
                    ->orWhereHas('klien', fn ($k) => $k->where('nama_klien', 'like', $keyword))
                    ->orWhereHas('titikReklame', fn ($t) => $t->where('kode_titik', 'like', $keyword)
                        ->orWhere('wilayah', 'like', $keyword));
            });
        }

        $kontraks = $query->latest('tgl_penawaran')->latest('id')->get();

        $summary = [
            'penawaran' => KontrakSewa::whereIn('status_kontrak', ['penawaran', 'acc'])->count(),
            'aktif' => KontrakSewa::where('status_kontrak', 'aktif')->count(),
            'jatuh_tempo' => KontrakSewa::where('status_kontrak', 'aktif')
                ->whereNotNull('tgl_berakhir')
                ->whereDate('tgl_berakhir', '<=', now()->addDays(14)->toDateString())
                ->count(),
            'perlu_dicopot' => KontrakSewa::where('status_materi', 'perlu_dicopot')->count(),
        ];

        return view('penyewaanreklame.kontrak.index', compact('kontraks', 'summary'));
    }

    public function create(Request $request): View
    {
        $titikReklames = TitikReklame::orderByRaw("CASE status_titik WHEN 'Tersedia' THEN 1 WHEN 'Tersewa' THEN 2 WHEN 'Maintenance' THEN 3 ELSE 4 END")
            ->orderBy('kode_titik')
            ->get();
        $kliens = Klien::orderBy('nama_klien')->get();
        $selectedTitikId = $request->integer('titik_reklame_id') ?: null;

        return view('penyewaanreklame.kontrak.create', compact(
            'titikReklames',
            'kliens',
            'selectedTitikId'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titik_reklame_id' => ['required', 'exists:adv_titik_reklame,id'],
            'klien_id' => ['required', 'exists:adv_klien,id'],
            'no_penawaran' => ['required', 'string', 'max:60'],
            'tgl_penawaran' => ['required', 'date'],
            'tgl_tayang_mulai' => ['nullable', 'date'],
            'tgl_tayang_berakhir' => ['nullable', 'date', 'after_or_equal:tgl_tayang_mulai'],
            'durasi_bulan' => ['required', 'integer', 'min:1', 'max:36'],
            'harga_penawaran' => ['nullable', 'numeric', 'min:0'],
            'nilai_kontrak' => ['required', 'numeric', 'min:0'],
            'materi_iklan' => ['nullable', 'string'],
            'file_penawaran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:6144'],
            'catatan' => ['nullable', 'string'],
        ]);

        $hargaDeal = (float) $validated['nilai_kontrak'];
        $hargaPenawaran = isset($validated['harga_penawaran']) && $validated['harga_penawaran'] !== ''
            ? (float) $validated['harga_penawaran']
            : $hargaDeal;

        $filePenawaranPath = $this->handleDocumentUpload($request, 'file_penawaran', 'penyewaanreklame/penawaran');

        // Penawaran awal tidak mengunci status papan (tanpa holding/booking berbayar).
        $kontrak = KontrakSewa::create(array_merge($validated, [
            'user_id' => $this->resolveSessionUserId(),
            'harga_penawaran' => $hargaPenawaran,
            'nilai_kontrak' => $hargaDeal,
            'file_penawaran' => $filePenawaranPath,
            'status_kontrak' => 'penawaran',
            'status_perpanjangan' => 'belum_konfirmasi',
            'status_materi' => 'belum_pasang',
        ]));

        return redirect()
            ->route('penyewaanreklame.kontrak.show', $kontrak)
            ->with('success', "Surat penawaran {$kontrak->no_penawaran} berhasil dicatat. Status titik tetap Tersedia sampai proses pemasangan.");
    }

    public function show(KontrakSewa $kontrak): View
    {
        $kontrak->load([
            'titikReklame',
            'klien',
            'user',
            'pembayarans' => fn ($q) => $q->with('user')->latest('tgl_bayar')->latest('id'),
            'revisuals' => fn ($q) => $q->with('user')->orderByDesc('urutan')->orderByDesc('id'),
        ]);

        $totalDibayar = (float) $kontrak->pembayarans->sum('jumlah_bayar');
        $totalBiayaRevisual = (float) $kontrak->revisuals->sum('biaya_revisual');
        $totalTagihan = (float) $kontrak->nilai_kontrak + $totalBiayaRevisual;

        return view('penyewaanreklame.kontrak.show', compact(
            'kontrak',
            'totalDibayar',
            'totalBiayaRevisual',
            'totalTagihan'
        ));
    }

    public function tandaiAcc(Request $request, KontrakSewa $kontrak): RedirectResponse
    {
        if ($kontrak->status_kontrak !== 'penawaran') {
            return back()->with('error', 'Hanya penawaran yang belum diproses yang dapat ditandai ACC.');
        }

        $validated = $request->validate([
            'tgl_acc' => ['required', 'date'],
            'no_kontrak' => [
                'nullable',
                'string',
                'max:60',
                Rule::unique('adv_kontrak_sewa', 'no_kontrak')->ignore($kontrak->id),
            ],
            'nilai_kontrak' => ['nullable', 'numeric', 'min:0'],
            'file_kontrak' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:6144'],
        ]);

        $fileKontrakPath = $this->handleDocumentUpload($request, 'file_kontrak', 'penyewaanreklame/kontrak', $kontrak->file_kontrak);

        $kontrak->update([
            'tgl_acc' => $validated['tgl_acc'],
            'no_kontrak' => ($validated['no_kontrak'] ?? null) ?: null,
            'nilai_kontrak' => isset($validated['nilai_kontrak']) ? (float) $validated['nilai_kontrak'] : $kontrak->nilai_kontrak,
            'file_kontrak' => $fileKontrakPath,
            'status_kontrak' => 'acc',
        ]);

        return back()->with('success', 'Penawaran berhasil ditandai ACC oleh klien.');
    }

    public function aktivasiPemasangan(Request $request, KontrakSewa $kontrak): RedirectResponse
    {
        $kontrak->loadMissing(['klien', 'titikReklame']);

        if (! in_array($kontrak->status_kontrak, ['acc', 'aktif'], true)) {
            return back()->with('error', 'Penawaran harus berstatus ACC terlebih dahulu sebelum pemasangan.');
        }

        // Aturan hasil wawancara: klien perorangan wajib payment di awal sebelum produksi & pemasangan.
        if ($kontrak->klien?->kategori_klien === 'perorangan' && ! $kontrak->pembayarans()->exists()) {
            return back()->with('error', 'Klien kategori Perorangan wajib melakukan pembayaran di awal terlebih dahulu sebelum produksi & pemasangan.');
        }

        $validated = $request->validate([
            'no_kontrak' => [
                'nullable',
                'string',
                'max:60',
                Rule::unique('adv_kontrak_sewa', 'no_kontrak')->ignore($kontrak->id),
            ],
            'tgl_mulai' => ['required', 'date'],
            'tgl_berakhir' => ['required', 'date', 'after_or_equal:tgl_mulai'],
            'tgl_tayang_mulai' => ['nullable', 'date'],
            'tgl_tayang_berakhir' => ['nullable', 'date', 'after_or_equal:tgl_tayang_mulai'],
            'durasi_bulan' => ['required', 'integer', 'min:1', 'max:36'],
            'nilai_kontrak' => ['nullable', 'numeric', 'min:0'],
            'tgl_pemasangan' => ['required', 'date'],
            'materi_iklan' => ['nullable', 'string'],
            'file_berita_acara' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:6144'],
            'file_kontrak' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:6144'],
        ]);

        $beritaAcaraPath = $this->handleDocumentUpload($request, 'file_berita_acara', 'penyewaanreklame/berita-acara', $kontrak->file_berita_acara);
        $kontrakFilePath = $this->handleDocumentUpload($request, 'file_kontrak', 'penyewaanreklame/kontrak', $kontrak->file_kontrak);

        DB::transaction(function () use ($kontrak, $validated, $beritaAcaraPath, $kontrakFilePath): void {
            $kontrak->update([
                'no_kontrak' => ($validated['no_kontrak'] ?? null) ?: $kontrak->no_kontrak,
                'tgl_mulai' => $validated['tgl_mulai'],
                'tgl_berakhir' => $validated['tgl_berakhir'],
                'tgl_tayang_mulai' => $validated['tgl_tayang_mulai'] ?? $validated['tgl_mulai'],
                'tgl_tayang_berakhir' => $validated['tgl_tayang_berakhir'] ?? $validated['tgl_berakhir'],
                'durasi_bulan' => $validated['durasi_bulan'],
                'nilai_kontrak' => isset($validated['nilai_kontrak']) ? (float) $validated['nilai_kontrak'] : $kontrak->nilai_kontrak,
                'tgl_pemasangan' => $validated['tgl_pemasangan'],
                'materi_iklan' => $validated['materi_iklan'] ?? $kontrak->materi_iklan,
                'file_berita_acara' => $beritaAcaraPath,
                'file_kontrak' => $kontrakFilePath,
                'status_kontrak' => 'aktif',
                'status_materi' => 'terpasang',
            ]);

            $kontrak->titikReklame()->update(['status_titik' => 'Tersewa']);
        });

        return back()->with('success', 'Kontrak sewa aktif, masa tayang dicatat, dan status papan diubah menjadi Tersewa.');
    }

    public function updateDokumen(Request $request, KontrakSewa $kontrak): RedirectResponse
    {
        $validated = $request->validate([
            'no_kontrak' => [
                'nullable',
                'string',
                'max:60',
                Rule::unique('adv_kontrak_sewa', 'no_kontrak')->ignore($kontrak->id),
            ],
            'harga_penawaran' => ['required', 'numeric', 'min:0'],
            'nilai_kontrak' => ['required', 'numeric', 'min:0'],
            'tgl_tayang_mulai' => ['nullable', 'date'],
            'tgl_tayang_berakhir' => ['nullable', 'date', 'after_or_equal:tgl_tayang_mulai'],
            'file_penawaran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:6144'],
            'file_kontrak' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:6144'],
        ]);

        $filePenawaran = $this->handleDocumentUpload($request, 'file_penawaran', 'penyewaanreklame/penawaran', $kontrak->file_penawaran);
        $fileKontrak = $this->handleDocumentUpload($request, 'file_kontrak', 'penyewaanreklame/kontrak', $kontrak->file_kontrak);

        $kontrak->update([
            'no_kontrak' => ($validated['no_kontrak'] ?? null) ?: $kontrak->no_kontrak,
            'harga_penawaran' => (float) $validated['harga_penawaran'],
            'nilai_kontrak' => (float) $validated['nilai_kontrak'],
            'tgl_tayang_mulai' => $validated['tgl_tayang_mulai'] ?? $kontrak->tgl_tayang_mulai,
            'tgl_tayang_berakhir' => $validated['tgl_tayang_berakhir'] ?? $kontrak->tgl_tayang_berakhir,
            'file_penawaran' => $filePenawaran,
            'file_kontrak' => $fileKontrak,
        ]);

        return back()->with('success', 'Harga negosiasi, masa penayangan, & berkas dokumen berhasil diperbarui.');
    }

    public function updatePerpanjangan(Request $request, KontrakSewa $kontrak): RedirectResponse
    {
        $validated = $request->validate([
            'status_perpanjangan' => ['required', Rule::in(['belum_konfirmasi', 'diperpanjang', 'tidak_diperpanjang'])],
        ]);

        $updates = ['status_perpanjangan' => $validated['status_perpanjangan']];

        if (
            $validated['status_perpanjangan'] === 'tidak_diperpanjang'
            && $kontrak->tgl_berakhir
            && $kontrak->tgl_berakhir->isPast()
            && $kontrak->status_materi === 'terpasang'
        ) {
            $updates['status_materi'] = 'perlu_dicopot';
        }

        $kontrak->update($updates);

        return back()->with('success', 'Status konfirmasi perpanjangan sewa berhasil diperbarui.');
    }

    public function tandaiPerluDicopot(KontrakSewa $kontrak): RedirectResponse
    {
        if ($kontrak->status_materi !== 'terpasang') {
            return back()->with('error', 'Penanda pencopotan hanya berlaku untuk materi yang masih terpasang.');
        }

        $kontrak->update([
            'status_perpanjangan' => 'tidak_diperpanjang',
            'status_materi' => 'perlu_dicopot',
        ]);

        return back()->with('success', 'Kontrak ditandai perlu pencopotan materi oleh tim lapangan.');
    }

    public function konfirmasiTurunMateri(KontrakSewa $kontrak): RedirectResponse
    {
        DB::transaction(function () use ($kontrak): void {
            $kontrak->update([
                'status_materi' => 'sudah_dicopot',
                'status_kontrak' => 'selesai',
            ]);

            $kontrak->titikReklame()->update(['status_titik' => 'Tersedia']);
        });

        return back()->with('success', 'Materi iklan dikonfirmasi sudah dicopot, kontrak selesai, dan status titik kembali Tersedia.');
    }

    public function batalkan(KontrakSewa $kontrak): RedirectResponse
    {
        DB::transaction(function () use ($kontrak): void {
            $wasAktif = $kontrak->status_kontrak === 'aktif';
            $kontrak->update(['status_kontrak' => 'batal']);

            if ($wasAktif) {
                $adaKontrakAktifLain = KontrakSewa::where('titik_reklame_id', $kontrak->titik_reklame_id)
                    ->where('id', '!=', $kontrak->id)
                    ->where('status_kontrak', 'aktif')
                    ->exists();

                if (! $adaKontrakAktifLain) {
                    $kontrak->titikReklame()->update(['status_titik' => 'Tersedia']);
                }
            }
        });

        return back()->with('success', 'Penawaran/kontrak telah dibatalkan.');
    }

    public function destroy(KontrakSewa $kontrak): RedirectResponse
    {
        if (! in_array($kontrak->status_kontrak, ['penawaran', 'batal'], true) || $kontrak->pembayarans()->exists()) {
            return redirect()
                ->route('penyewaanreklame.kontrak.index')
                ->with('error', 'Hanya penawaran/kontrak batal tanpa riwayat pembayaran yang dapat dihapus.');
        }

        foreach ([$kontrak->file_berita_acara, $kontrak->file_penawaran, $kontrak->file_kontrak] as $filePath) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
        }

        foreach ($kontrak->revisuals as $rev) {
            if ($rev->foto_terpasang && Storage::disk('public')->exists($rev->foto_terpasang)) {
                Storage::disk('public')->delete($rev->foto_terpasang);
            }
        }

        $nomor = $kontrak->no_penawaran;
        $kontrak->delete();

        return redirect()
            ->route('penyewaanreklame.kontrak.index')
            ->with('success', "Data penawaran {$nomor} berhasil dihapus.");
    }

    private function handleDocumentUpload(
        Request $request,
        string $field,
        string $directory,
        ?string $existingPath = null
    ): ?string {
        if (! $request->hasFile($field)) {
            return $existingPath;
        }

        if ($existingPath && Storage::disk('public')->exists($existingPath)) {
            Storage::disk('public')->delete($existingPath);
        }

        return ImageCompressor::storeOptimized($request->file($field), $directory, 'public');
    }
}
