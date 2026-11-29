<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adv_titik_reklame', function (Blueprint $table): void {
            $columns = array_values(array_filter(
                ['no_izin', 'tgl_izin_berakhir', 'tgl_pajak_berakhir'],
                fn (string $col): bool => Schema::hasColumn('adv_titik_reklame', $col)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('adv_kontrak_sewa', function (Blueprint $table): void {
            $table->date('tgl_tayang_mulai')->nullable()->after('tgl_berakhir');
            $table->date('tgl_tayang_berakhir')->nullable()->after('tgl_tayang_mulai');
            $table->decimal('harga_penawaran', 15, 2)->default(0)->after('durasi_bulan');
            $table->string('file_penawaran')->nullable()->after('file_berita_acara');
            $table->string('file_kontrak')->nullable()->after('file_penawaran');
        });

        DB::table('adv_kontrak_sewa')->update([
            'tgl_tayang_mulai' => DB::raw('COALESCE(tgl_tayang_mulai, tgl_pemasangan, tgl_mulai)'),
            'tgl_tayang_berakhir' => DB::raw('COALESCE(tgl_tayang_berakhir, tgl_berakhir)'),
            'harga_penawaran' => DB::raw('CASE WHEN harga_penawaran = 0 THEN nilai_kontrak ELSE harga_penawaran END'),
        ]);
    }

    public function down(): void
    {
        Schema::table('adv_kontrak_sewa', function (Blueprint $table): void {
            $table->dropColumn([
                'tgl_tayang_mulai',
                'tgl_tayang_berakhir',
                'harga_penawaran',
                'file_penawaran',
                'file_kontrak',
            ]);
        });

        Schema::table('adv_titik_reklame', function (Blueprint $table): void {
            $table->string('no_izin', 100)->nullable()->after('status_titik');
            $table->date('tgl_izin_berakhir')->nullable()->after('no_izin');
            $table->date('tgl_pajak_berakhir')->nullable()->after('tgl_izin_berakhir');
        });
    }
};
