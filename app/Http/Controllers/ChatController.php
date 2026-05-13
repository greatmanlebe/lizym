<?php
namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
public function startChat(Request $request)
{
    $buyer = auth('web')->user();
    $grouped = $request->grouped_cart;

    $conversationIds = [];

    foreach ($grouped as $sellerId => $items) {

        $conversation = Conversation::firstOrCreate([
            'buyer_id'  => $buyer->id,
            'seller_id' => $sellerId,
        ]);

        $conversationIds[] = $conversation->id;

        // Build message text
        $text = "New order request from {$buyer->name} ({$buyer->email})\n\n";
        $text .= "Products:\n";

        foreach ($items as $item) {
            $text .= "- {$item['name']} x{$item['quantity']} (FCFA {$item['price']})\n";
        }

        // Create first message
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $buyer->id,
            'sender_type'     => 'buyer',
            'message'         => $text,
        ]);
    }

    // Redirect buyer to chat list
    return redirect('/message/chats');
}

public function show(Conversation $conversation)
{
    if (!auth('web')->check() && !auth('seller')->check()) {
        return redirect('/login');
    }

    // Security Checks
    if (auth('web')->check() && $conversation->buyer_id !== auth('web')->id()) {
        abort(403);
    }

    if (auth('seller')->check() && $conversation->seller_id !== auth('seller')->id()) {
        abort(403);
    }

    // --- NEW LOGIC: MARK MESSAGES AS READ ---
    $myId = auth('web')->id() ?? auth('seller')->id();

    // Mark as read only if I DID NOT send it
    $conversation->messages()
        ->where('sender_id', '!=', $myId)
        ->where('is_read', 0)
        ->update(['is_read' => 1]);

    $messages = $conversation->messages()->orderBy('created_at')->get();

    return inertia('message/Conversation', [
        'conversation' => $conversation->load(['buyer', 'seller']),
        'messages'     => $messages,
    ]);
}
public function send(Request $request, Conversation $conversation)
{
    $request->validate(['message' => 'required|string']);

    $myId = auth('web')->id() ?? auth('seller')->id();
    $myType = auth('web')->check() ? 'buyer' : 'seller';

    \App\Models\Message::create([
        'conversation_id' => $conversation->id,
        'sender_id'       => $myId,
        'sender_type'     => $myType,
        'message'         => $request->message,
        'is_read'         => 0, // Explicitly 0
    ]);

    $conversation->touch();
    return back();
}

}