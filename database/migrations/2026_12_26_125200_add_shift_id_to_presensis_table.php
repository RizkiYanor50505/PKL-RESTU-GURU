<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('presensis', function (Blueprint $table) {
            $table->foreignId('shift_id')->nullable()->after('lokasi_id')->constrained('shifts')->nullOnDelete();
        });

        if (Schema::hasTable('shifts') && ! DB::table('shifts')->where('nama_shift', 'Shift Malam')->exists()) {
            DB::table('shifts')->insert([
                'nama_shift' => 'Shift Malam',
                'jam_masuk' => '17:00:00',
                'jam_pulang' => '21:00:00',
                'toleransi_menit' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presensis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('shift_id');
        });
    }
};
