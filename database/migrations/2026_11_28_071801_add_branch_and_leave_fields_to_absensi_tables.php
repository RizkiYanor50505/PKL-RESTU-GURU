<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('lokasis', function (Blueprint $table) {
            $table->string('kode_cabang', 20)->nullable()->unique()->after('id');
            $table->timestamp('qr_rotated_at')->nullable()->after('allowed_ips');
            $table->unsignedSmallInteger('qr_auto_rotate_minutes')->default(0)->after('qr_rotated_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('lokasi_id')->nullable()->after('shift_id')->constrained('lokasis')->nullOnDelete();
        });

        Schema::table('presensis', function (Blueprint $table) {
            $table->foreignId('pengajuan_izin_id')->nullable()->after('lokasi_id')->constrained('pengajuan_izins')->nullOnDelete();
            $table->string('keterangan', 255)->nullable()->after('pulang_ip');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presensis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pengajuan_izin_id');
            $table->dropColumn('keterangan');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('lokasi_id');
        });

        Schema::table('lokasis', function (Blueprint $table) {
            $table->dropUnique(['kode_cabang']);
            $table->dropColumn(['kode_cabang', 'qr_rotated_at', 'qr_auto_rotate_minutes']);
        });
    }
};
