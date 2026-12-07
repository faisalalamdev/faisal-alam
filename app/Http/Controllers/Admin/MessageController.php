<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    /**
     * Contact form inbox.
     */
    public function index(): View
    {
        return view('admin.modules.messages.message_list', [
            'adminData' => ['messages' => Message::query()->latest()->get()->map->toAdminArray()],
        ]);
    }

    /**
     * Mark a message as read or unread.
     */
    public function update(Request $request, Message $message): JsonResponse
    {
        $data = $request->validate(['read' => ['required', 'boolean']]);
        $message->update(['is_read' => $data['read']]);

        return response()->json(['message' => $message->is_read ? 'Marked as read' : 'Marked as unread', 'item' => $message->toAdminArray(), 'unread' => Message::query()->unread()->count()]);
    }

    /**
     * Mark every message as read.
     */
    public function markAllRead(): JsonResponse
    {
        Message::query()->unread()->update(['is_read' => true]);

        return response()->json(['message' => 'All messages marked as read', 'unread' => 0]);
    }

    /**
     * Delete a message.
     */
    public function destroy(Message $message): JsonResponse
    {
        $message->delete();

        return response()->json(['message' => 'Message deleted', 'unread' => Message::query()->unread()->count()]);
    }

    /**
     * Delete several messages at once.
     */
    public function bulkDestroy(Request $request): JsonResponse
    {
        $data = $request->validate(['ids' => ['required', 'array', 'min:1'], 'ids.*' => ['integer']]);
        $count = Message::query()->whereIn('id', $data['ids'])->delete();

        return response()->json(['message' => $count.' message(s) deleted', 'unread' => Message::query()->unread()->count()]);
    }
}
