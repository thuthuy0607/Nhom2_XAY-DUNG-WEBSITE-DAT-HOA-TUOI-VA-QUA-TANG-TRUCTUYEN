<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    /**
     * Show the seller chat management inbox.
     */
    public function index(Request $request)
    {
        $sellerId = auth()->id();

        // All conversations where current seller is involved or any active customer conversations
        $conversations = Conversation::with(['customer', 'latestMessage'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        $activeConversation = null;
        if ($request->has('conversation_id')) {
            $activeConversation = Conversation::with(['customer', 'messages.sender'])->find($request->conversation_id);
        } elseif ($conversations->isNotEmpty()) {
            $activeConversation = Conversation::with(['customer', 'messages.sender'])->find($conversations->first()->id);
        }

        if ($activeConversation) {
            // Mark customer's messages in this conversation as read
            $activeConversation->messages()
                ->where('sender_id', '!=', $sellerId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('seller.chat.index', compact('conversations', 'activeConversation'));
    }

    /**
     * Reply to a customer conversation from Seller Portal.
     */
    public function reply(Request $request, int $conversationId)
    {
        $request->validate([
            'message' => 'nullable|string|max:2000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        if (empty($request->message) && !$request->hasFile('image')) {
            return back()->with('error', 'Vui lòng nhập nội dung tin nhắn hoặc đính kèm ảnh.');
        }

        $conversation = Conversation::findOrFail($conversationId);
        $sellerId = auth()->id();

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('chat', 'public');
            $imageUrl = Storage::url($path);
        }

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $sellerId,
            'message' => $request->message ?? '',
            'image' => $imageUrl,
            'is_read' => false,
        ]);

        $conversation->update([
            'seller_id' => $sellerId,
            'last_message_at' => now(),
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('seller.chat.index', ['conversation_id' => $conversation->id])
            ->with('success', 'Đã gửi phản hồi thành công!');
    }
}
