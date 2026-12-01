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
        Schema::table('auto_replies', function (Blueprint $table) {
            $table->string('reply_type')->default('text')->after('match_type'); // text, image, file, location
            $table->string('media_path')->nullable()->after('reply_text');
            $table->string('media_name')->nullable()->after('media_path');
            $table->json('extra_data')->nullable()->after('media_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auto_replies', function (Blueprint $table) {
            $table->dropColumn(['reply_type', 'media_path', 'media_name', 'extra_data']);
        });
    }
};
