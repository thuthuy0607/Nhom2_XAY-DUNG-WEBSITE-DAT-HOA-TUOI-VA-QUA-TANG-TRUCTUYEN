<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    /**
     * Initialize or retrieve the active conversation for the logged-in customer.
     */
    public function init(Request $request): JsonResponse
    {
        if (!auth()->check()) {
            return response()->json([
                'authenticated' => false,
                'message' => 'Vui lòng đăng nhập để chat trực tiếp với cửa hàng MayFlower.',
            ]);
        }

        $user = auth()->user();

        // If the user is seller/staff, they should use Seller Inbox, but can still test
        $seller = User::whereHas('role', function ($q) {
            $q->whereIn('slug', ['seller', 'sales', 'admin']);
        })->where('id', '!=', $user->id)->first();

        if (!$seller) {
            $seller = User::where('id', '!=', $user->id)->first();
        }

        $sellerId = $seller ? $seller->id : $user->id;

        $conversation = Conversation::firstOrCreate([
            'customer_id' => $user->id,
            'seller_id' => $sellerId,
        ], [
            'last_message_at' => now(),
            'status' => 'active',
        ]);

        // Load messages
        $messages = $conversation->messages()
            ->with('sender:id,full_name,role_id')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn ($m) => $this->formatMessage($m, $user->id));

        return response()->json([
            'authenticated' => true,
            'conversation_id' => $conversation->id,
            'seller' => [
                'name' => $seller ? $seller->full_name : 'MayFlower Support',
                'avatar' => '/storage/avatars/mayflower-shop.jpg',
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Fetch messages for a specific conversation.
     */
    public function messages(int $conversationId): JsonResponse
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $userId = auth()->id();
        $conversation = Conversation::findOrFail($conversationId);

        // Security check: must be customer or seller in the conversation, or admin
        if ($conversation->customer_id !== $userId && $conversation->seller_id !== $userId && !auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Mark incoming messages as read
        $conversation->messages()
            ->where('sender_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $conversation->messages()
            ->with('sender:id,full_name,role_id')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn ($m) => $this->formatMessage($m, $userId));

        return response()->json([
            'success' => true,
            'messages' => $messages,
        ]);
    }

    /**
     * Send a new message (text and/or image upload via Laravel Storage).
     */
    public function send(Request $request): JsonResponse
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message' => 'nullable|string|max:2000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        if (empty($request->message) && !$request->hasFile('image')) {
            return response()->json(['error' => 'Vui lòng nhập tin nhắn hoặc chọn hình ảnh đính kèm.'], 422);
        }

        $user = auth()->user();
        $conversation = Conversation::findOrFail($request->conversation_id);

        if ($conversation->customer_id !== $user->id && $conversation->seller_id !== $user->id && !$user->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('chat', 'public');
            $imageUrl = Storage::url($path);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'message' => $request->message ?? '',
            'image' => $imageUrl,
            'is_read' => false,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => $this->formatMessage($message->load('sender'), $user->id),
        ]);
    }

    /**
     * Get unread messages count for customer widget.
     */
    public function unreadCount(): JsonResponse
    {
        if (!auth()->check()) {
            return response()->json(['count' => 0]);
        }

        $userId = auth()->id();
        $count = Message::whereHas('conversation', function ($q) use ($userId) {
            $q->where('customer_id', $userId)->orWhere('seller_id', $userId);
        })
        ->where('sender_id', '!=', $userId)
        ->where('is_read', false)
        ->count();

        return response()->json(['count' => $count]);
    }

    private function formatMessage(Message $message, int $currentUserId): array
    {
        return [
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'is_me' => $message->sender_id === $currentUserId,
            'sender_name' => $message->sender?->full_name ?? 'Người dùng',
            'message' => $message->message,
            'image' => $message->image,
            'is_read' => $message->is_read,
            'time' => $message->created_at->format('H:i d/m'),
            'timestamp' => $message->created_at->timestamp,
        ];
    }
}
