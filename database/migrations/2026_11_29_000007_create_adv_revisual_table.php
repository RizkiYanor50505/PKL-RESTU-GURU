<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adv_revisual', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('kontrak_sewa_id')
                ->constrained('adv_kontrak_sewa')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->unsignedSmallInteger('urutan')->default(1);
            $table->string('materi_iklan');
            $table->date('tgl_tayang_mulai');
            $table->date('tgl_tayang_berakhir')->nullable();
            $table->string('foto_terpasang')->nullable();
            $table->decimal('biaya_revisual', 15, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adv_revisual');
    }
};
