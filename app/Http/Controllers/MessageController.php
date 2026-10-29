<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        return view('messages.index', [
            'messages' => $request->user()->messages()->latest()->get(),
        ]);
    }

    public function show(Request $request, Message $message): View
    {
        abort_unless($message->user_id === $request->user()->id, 403);

        if (! $message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return view('messages.show', [
            'message' => $message,
        ]);
    }
}
