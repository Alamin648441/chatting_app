<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Traits\ApiResponse;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ConversationController extends Controller
{
    use ApiResponse;

    public function createOneToOne(Request $request)
    {
        try {
            $receiver_id = $request->receiver->id;
            $sender_id = Auth::user()->id;

            $conv = Conversation::where('is_group', false)
                ->whereHas('users', fn($q) => $q->whereIn('user_id', [$sender_id, $receiver_id]))
                ->with('users')
                ->withCount('users')
                ->get()
                ->first(fn($c) => $c->users->count() == 2);

            if (!$conv) {
                $conv = Conversation::create([
                    'is_group' => false,
                    'created_by' => $sender_id
                ]);
                $conv->users()->attach([$sender_id, $receiver_id]);
                $conv->load('users');
            }

            return $this->success($conv, "Conversation retrieved successfully", 201);
        } catch (\Exception $e) {
            return $this->error(null, "Something went wrong: " . $e->getMessage(), 500);
        }
    }


    public function createGroup(Request $r)
    {
        $data = $r->validate(['title' => 'required', 'user_ids' => 'required|array']);
        $conv = Conversation::create(['title' => $data['title'], 'is_group' => true, 'created_by' => $r->user()->id]);
        $members = array_unique(array_merge([$r->user()->id], $data['user_ids']));
        $sync = [];
        foreach ($members as $id) $sync[$id] = ['is_admin' => $id == $r->user()->id];
        $conv->users()->attach($sync);
        return $conv->load('users');
    }
}
