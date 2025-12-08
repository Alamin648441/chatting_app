<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $guarded = [];
    protected $casts = ['attachment' => 'array'];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }
    public function users()
    {
        return $this->belongsTo(User::class);
    }
    public function reads()
    {
        return $this->hasMany(MessageRead::class);
    }
}
