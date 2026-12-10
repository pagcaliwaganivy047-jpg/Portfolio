<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\Message;
use Inertia\Inertia;

class MessageController extends Controller
{
    // Public: visitor sends a message
    public function store(ContactMessageRequest $request)
    {
        Message::create($request->validated());
        return back();
    }

    // Owner: view inbox
    public function index()
    {
        return Inertia::render('Messages/Index', [
            'messages' => Message::latest()->get(),
        ]);
    }

    // Owner: mark a message as read
    public function markAsRead(Message $message)
    {
        $message->update(['read_at' => now()]);
        return back();
    }
}