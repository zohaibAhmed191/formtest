<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;
use App\Events\MessageCreated;

class ForumController extends Controller
{
    public function index()
    {
        return view('forum.index', [
            'topics' => Topic::latest()->get()
        ]);
    }

    public function show(Topic $topic)
    {
        return view('forum.show', [
            'topic' => $topic,
            'messages' => $topic->messages()->with('user')->get()
        ]);
    }

    public function storeMessage(Request $request, Topic $topic)
    {
        $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $message = $topic->messages()->create([
            'body' => $request->body,
            'user_id' => auth()->id(),
        ]);

        // 🔴 Broadcast to OTHER users only
        broadcast(new MessageCreated($message->load('user')))->toOthers();

        // 🔵 Return message for sender append
        return response()->json([
            'message' => $message->load('user'),
        ]);
    }
}
