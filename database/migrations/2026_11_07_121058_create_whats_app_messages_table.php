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
        Schema::create('whats_app_messages', function (Blueprint $table) {
            $table->id();
            $table->string('wa_message_id')->nullable();
            $table->string('chat_id');
            $table->string('sender_phone');
            $table->string('sender_name')->nullable();
            $table->string('direction')->default('inbound'); // inbound, outbound
            $table->text('body');
            $table->string('status')->default('received'); // received, sent, failed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whats_app_messages');
    }
};
