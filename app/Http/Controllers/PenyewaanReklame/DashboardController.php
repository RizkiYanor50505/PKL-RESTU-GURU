<?php

namespace App\Http\Controllers\PenyewaanReklame;

use App\Http\Controllers\Controller;
use App\Models\KontrakSewa;
use App\Models\Pembayaran;
use App\Models\Revisual;
use App\Models\TitikReklame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $searchQuery = trim((string) $request->query('q', ''));
        $searchResults = collect();

        $summary = [
            'total' => 0,
            'tersedia' => 0,
            'tersewa' => 0,
            'maintenance' => 0,
            'internal' => 0,
            'mitra' => 0,
            'nilai_kontrak_aktif' => 0.0,
            'total_terbayar' => 0.0,
        ];
        $kontrakAkanHabis = collect();
        $materiPerluDicopot = collect();
        $revisualTerbaru = collect();

        if (Schema::hasTable('adv_titik_reklame')) {
            $summary['total'] = TitikReklame::count();
            $summary['tersedia'] = TitikReklame::where('status_titik', 'Tersedia')->count();
            $summary['tersewa'] = TitikReklame::where('status_titik', 'Tersewa')->count();
            $summary['maintenance'] = TitikReklame::where('status_titik', 'Maintenance')->count();
            $summary['internal'] = TitikReklame::where('kategori_space', 'internal')->count();
            $summary['mitra'] = TitikReklame::where('kategori_space', 'mitra')->count();

            if ($searchQuery !== '') {
                $like = '%' . $searchQuery . '%';
                $searchResults = TitikReklame::query()
                    ->with([
                        'kontrakAktif.klien',
                        'kontrakAktif.revisualTerbaru',
                        'kontrakSewas' => fn ($q) => $q->with(['klien', 'revisuals'])->latest('tgl_penawaran'),
                    ])
                    ->where(function ($q) use ($like): void {
                        $q->where('kode_titik', 'like', $like)
                            ->orWhere('wilayah', 'like', $like)
                            ->orWhere('alamat_lokasi', 'like', $like)
                            ->orWhere('ukuran', 'like', $like)
                            ->orWhereHas('kontrakSewas', function ($k) use ($like): void {
                                $k->where('no_kontrak', 'like', $like)
                                    ->orWhere('no_penawaran', 'like', $like)
                                    ->orWhere('materi_iklan', 'like', $like)
                                    ->orWhereHas('klien', fn ($kl) => $kl->where('nama_klien', 'like', $like))
                                    ->orWhereHas('revisuals', fn ($rv) => $rv->where('materi_iklan', 'like', $like));
                            });
                    })
                    ->orderBy('wilayah')
                    ->orderBy('kode_titik')
                    ->get();
            }
        }

        if (Schema::hasTable('adv_kontrak_sewa')) {
            $batasPengingat = now()->addDays(14)->toDateString();

            $activeContractIds = KontrakSewa::where('status_kontrak', 'aktif')->pluck('id');
            $nilaiKontrak = (float) KontrakSewa::where('status_kontrak', 'aktif')->sum('nilai_kontrak');
            $nilaiRevisual = Schema::hasTable('adv_revisual') && $activeContractIds->isNotEmpty()
                ? (float) Revisual::whereIn('kontrak_sewa_id', $activeContractIds)->sum('biaya_revisual')
                : 0.0;
            $summary['nilai_kontrak_aktif'] = $nilaiKontrak + $nilaiRevisual;

            $kontrakAkanHabis = KontrakSewa::query()
                ->with(['titikReklame', 'klien'])
                ->where('status_kontrak', 'aktif')
                ->whereNotNull('tgl_berakhir')
                ->whereDate('tgl_berakhir', '<=', $batasPengingat)
                ->orderBy('tgl_berakhir')
                ->get();

            $materiPerluDicopot = KontrakSewa::query()
                ->with(['titikReklame', 'klien'])
                ->where('status_materi', 'perlu_dicopot')
                ->orderBy('tgl_berakhir')
                ->get();
        }

        if (Schema::hasTable('adv_pembayaran')) {
            $summary['total_terbayar'] = (float) Pembayaran::sum('jumlah_bayar');
        }

        if (Schema::hasTable('adv_revisual')) {
            $revisualTerbaru = Revisual::query()
                ->with(['kontrakSewa.titikReklame', 'kontrakSewa.klien'])
                ->latest('tgl_tayang_mulai')
                ->latest('id')
                ->limit(6)
                ->get();
        }

        return view('penyewaanreklame.dashboard', compact(
            'summary',
            'kontrakAkanHabis',
            'materiPerluDicopot',
            'revisualTerbaru',
            'searchQuery',
            'searchResults'
        ));
    }
}
