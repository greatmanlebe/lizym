<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
public function share(Request $request): array
{
    return array_merge(parent::share($request), [
        'auth' => [
            'buyer' => auth('web')->check() ? auth('web')->user() : null,
            'seller' => auth('seller')->check() ? auth('seller')->user() : null,
        ],

        'csrf_token' => csrf_token(),
        'message' => session('message'),
        
        // Logic to count unread messages for the logged-in entity
    'unread_messages_count' => function () use ($request) {
        $user = $request->user('web') ?? $request->user('seller');
        if (!$user) return 0;

        $myId = $user->id;

        return \App\Models\Message::where('is_read', 0)
            ->where('sender_id', '!=', $myId) // Only count if someone else sent it
            ->whereHas('conversation', function ($q) use ($myId) {
                $q->where('buyer_id', $myId)->orWhere('seller_id', $myId);
            })
            ->count();
    },
    ]);
}


}


