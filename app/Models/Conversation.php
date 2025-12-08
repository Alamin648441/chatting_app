<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $guarded = [];

    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps()->withPivot('is_admin');
    }
    public function message()
    {
        return $this->hasMany(Message::class);
    }
}
