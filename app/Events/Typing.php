<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class Typing implements ShouldBroadcast
{
    public $conversationId, $user;
    public function __construct($conversationId, User $user)
    {
        $this->conversationId = $conversationId;
        $this->user = $user;
    }
    public function broadcastOn()
    {
        return new PresenceChannel('conversation.' . $this->conversationId);
    }
    public function broadcastWith()
    {
        return ['user' => $this->user->only(['id', 'name'])];
    }
    public function broadcastAs()
    {
        return 'typing';
    }
}
