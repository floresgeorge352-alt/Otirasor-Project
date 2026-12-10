<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function getUnreadCount()
    {
        $count = Message::where('user_id', Auth::id())
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->count();

        return response()->json(['unread_count' => $count]);
    }

    // ✅ LIVE REAL-TIME UNREAD CHECK WITH LATEST MESSAGE DATA FOR 3-MINUTE TOAST NOTIFICATIONS
    public function unreadCheck()
    {
        $unreadCount = Message::where('sender_type', 'customer')
            ->where('is_read', false)
            ->count();

        $latestMessage = Message::where('sender_type', 'customer')
            ->where('is_read', false)
            ->with('sender:id,name,role,position')
            ->latest()
            ->first();

        return response()->json([
            'unread_count' => $unreadCount,
            'latest_message' => $latestMessage,
        ]);
    }

    public function getCustomerMessages()
    {
        $userId = Auth::id();

        Message::where('user_id', $userId)
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // ✅ KASAMA ANG SENDER DETAILS (Pangalan, Role, at Position)
        $messages = Message::where('user_id', $userId)
            ->with('sender:id,name,role,position')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function sendCustomerMessage(Request $request)
    {
        $request->validate([
            'message' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if (!$request->filled('message') && !$request->hasFile('image')) {
            return response()->json(['success' => false, 'message' => 'Message or image is required.'], 422);
        }

        $user = Auth::user();
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat_images', 'public');
        }

        $message = Message::create([
            'user_id' => $user->id,
            'sender_id' => $user->id,
            'sender_type' => 'customer',
            'message' => $request->message,
            'image_path' => $imagePath,
            'is_read' => false,
        ]);

        $message->load('sender:id,name,role,position');

        return response()->json([
            'success' => true,
            'data' => $message,
        ]);
    }

    /**
     * ✅ Admin / Staff Chat Dashboard - Ipinapakita ang mga totoong customers.
     */
    public function adminIndex()
    {
        // Kukunin lang ang mga users na role ay 'customer' (hindi kasama ang employees/admin)
        $customers = User::where('role', 'customer')
            ->withCount(['messages as unread_count' => function ($query) {
                $query->where('sender_type', 'customer')->where('is_read', false);
            }])
            ->get();

        return view('admin.chat', compact('customers'));
    }

    public function adminGetMessages($userId)
    {
        Message::where('user_id', $userId)
            ->where('sender_type', 'customer')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // ✅ KASAMA ANG SENDER DETAILS (Pangalan, Role, at Position ng Admin/Staff)
        $messages = Message::where('user_id', $userId)
            ->with('sender:id,name,role,position')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function adminSendMessage(Request $request, $userId)
    {
        $request->validate([
            'message' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if (!$request->filled('message') && !$request->hasFile('image')) {
            return response()->json(['success' => false, 'message' => 'Message or image is required.'], 422);
        }

        $sender = Auth::user();
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat_images', 'public');
        }

        // Gumawa ng bagong message kasama ang sender_id ng Admin/Staff
        $message = Message::create([
            'user_id' => $userId,
            'sender_id' => $sender->id,
            'sender_type' => 'admin',
            'message' => $request->message,
            'image_path' => $imagePath,
            'is_read' => false,
        ]);

        $message->load('sender:id,name,role,position');

        return response()->json([
            'success' => true,
            'data' => $message,
        ]);
    }
}