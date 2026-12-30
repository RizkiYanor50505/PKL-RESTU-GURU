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
        if (! Schema::hasTable('jabatans')) {
            Schema::create('jabatans', function (Blueprint $table) {
                $table->id();
                $table->string('nama_jabatan', 100)->unique();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('users', 'jabatan_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('jabatan_id')->nullable()->after('division')->constrained('jabatans')->nullOnDelete();
            });
        }

        // Backfill distinct existing division values into jabatans and link users.jabatan_id
        $divisions = DB::table('users')
            ->whereNotNull('division')
            ->where('division', '!=', '')
            ->distinct()
            ->orderBy('division')
            ->pluck('division');

        foreach ($divisions as $division) {
            $name = trim((string) $division);
            if ($name === '') {
                continue;
            }

            $existingId = DB::table('jabatans')->where('nama_jabatan', $name)->value('id');
            if ($existingId === null) {
                $existingId = DB::table('jabatans')->insertGetId([
                    'nama_jabatan' => $name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('users')
                ->where('division', $division)
                ->whereNull('jabatan_id')
                ->update(['jabatan_id' => $existingId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'jabatan_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('jabatan_id');
            });
        }

        Schema::dropIfExists('jabatans');
    }
};
