<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageRead extends Model
{
    protected $fillable = [
        'message_id',
        'user_id',
        'read_at',
    ];

    // Relation with Message
    public function message()
    {
        return $this->belongsTo(Message::class);
    }

    // Relation with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public $timestamps = false; // read_at timestamp আমরা manually handle করব
}
