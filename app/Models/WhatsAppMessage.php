<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'wa_message_id',
        'chat_id',
        'sender_phone',
        'sender_name',
        'direction',
        'body',
        'status',
    ];
}
