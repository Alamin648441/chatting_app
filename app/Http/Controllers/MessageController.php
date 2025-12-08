<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageRead;
use App\Events\MessageSent;
use App\Events\MessageRead as MessageReadEvent;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // Fetch messages
    public function index($conversationId)
    {
        $conversation = Conversation::with('messages.user')->findOrFail($conversationId);
        return $conversation->messages;
    }

    // Send new message
    public function store(Request $request, $conversationId)
    {
        $request->validate(['message' => 'required|string']);
        $conversation = Conversation::findOrFail($conversationId);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => Auth::id(),
            'message' => $request->message
        ]);

        $message->load('user');

        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message);
    }

    // Mark messages as read
    public function markAsRead(Request $request, $conversationId)
    {
        $conversation = Conversation::findOrFail($conversationId);

        $unread = $conversation->messages()
            ->whereDoesntHave('reads', function ($q) {
                $q->where('user_id', Auth::id());
            })->get();

        foreach ($unread as $msg) {
            MessageRead::create([
                'message_id' => $msg->id,
                'user_id' => Auth::id(),
                'read_at' => now(),
            ]);
            broadcast(new MessageReadEvent($msg, Auth::user()))->toOthers();
        }

        return response()->json(['status' => 'ok']);
    }
}
