<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Pusher\Pusher;

class ChatController extends Controller
{
    public function index()
    {
        auth()->user()->update([
            'is_online' => true,
            'last_seen_at' => now(),
        ]);

        $users = User::where('id', '!=', auth()->id())
            ->select('id', 'name', 'email', 'is_online', 'last_seen_at')
            ->get()
            ->map(function ($user) {
                $user->unread_count = Message::where('sender_id', $user->id)
                    ->where('receiver_id', auth()->id())
                    ->where('is_read', false)
                    ->count();
                return $user;
            });

        return Inertia::render('Chat/Index', [
            'users' => $users,
        ]);
    }

    public function getMessages(User $user)
    {

        $messages = Message::where(function ($query) use ($user) {
            $query->where('sender_id', auth()->id())
                ->where('receiver_id', $user->id);
        })->orWhere(function ($query) use ($user) {
            $query->where('sender_id', $user->id)
                ->where('receiver_id', auth()->id());
        })
        ->with(['sender:id,name', 'receiver:id,name'])
        ->orderBy('created_at', 'asc')
        ->get();

        $unreadMessages = Message::where('sender_id', $user->id)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->get();

        if ($unreadMessages->isNotEmpty()) {
            Message::where('sender_id', $user->id)
                ->where('receiver_id', auth()->id())
                ->where('is_read', false)
                ->update(['is_read' => true]);

            // Broadcast read status to sender
            $pusher = new Pusher(
                config('broadcasting.connections.pusher.key'),
                config('broadcasting.connections.pusher.secret'),
                config('broadcasting.connections.pusher.app_id'),
                config('broadcasting.connections.pusher.options')
            );

            $pusher->trigger('chat', 'messages-read', [
                'senderId' => $user->id,
                'receiverId' => auth()->id(),
                'messageIds' => $unreadMessages->pluck('id')->toArray(),
            ]);
        }

        return response()->json($messages);
    }

    public function sendMessage(Request $request, User $user)
    {

        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $user->id,
            'message' => $request->message,
            'is_read' => false,
        ]);

        $message->load(['sender:id,name', 'receiver:id,name']);

        $pusher = new Pusher(
            config('broadcasting.connections.pusher.key'),
            config('broadcasting.connections.pusher.secret'),
            config('broadcasting.connections.pusher.app_id'),
            config('broadcasting.connections.pusher.options')
        );

        $pusher->trigger('chat', 'message-sent', [
            'message' => $message,
        ]);

        return back();
    }

    public function typing(Request $request, User $user)
    {
        $pusher = new Pusher(
            config('broadcasting.connections.pusher.key'),
            config('broadcasting.connections.pusher.secret'),
            config('broadcasting.connections.pusher.app_id'),
            config('broadcasting.connections.pusher.options')
        );

        $pusher->trigger('chat', 'user-typing', [
            'userId' => auth()->id(),
            'userName' => auth()->user()->name,
            'receiverId' => $user->id,
            'isTyping' => $request->isTyping,
        ]);

        return response()->json(['success' => true]);
    }

    public function updateOnlineStatus(Request $request)
    {
        auth()->user()->update([
            'is_online' => $request->isOnline,
            'last_seen_at' => now(),
        ]);

        // Mark users as offline if they haven't updated in 2 minutes
        User::where('is_online', true)
            ->where('last_seen_at', '<', now()->subMinutes(2))
            ->update(['is_online' => false]);

        $pusher = new Pusher(
            config('broadcasting.connections.pusher.key'),
            config('broadcasting.connections.pusher.secret'),
            config('broadcasting.connections.pusher.app_id'),
            config('broadcasting.connections.pusher.options')
        );

        $pusher->trigger('chat', 'user-status-changed', [
            'userId' => auth()->id(),
            'isOnline' => $request->isOnline,
            'lastSeenAt' => now()->toISOString(),
        ]);

        return response()->json(['success' => true]);
    }
}
