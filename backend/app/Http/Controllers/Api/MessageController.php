<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        return request()->user()->conversations()
            ->with('participants:id,name,role', 'messages.sender:id,name')
            ->latest()
            ->paginate(20);
    }

    public function store(Request $request, AuditLogger $audit): JsonResponse
    {
        $data = $request->validate(['title' => ['nullable', 'string', 'max:255'], 'type' => ['required', 'string'], 'participant_ids' => ['array'], 'participant_ids.*' => ['exists:users,id'], 'body' => ['required', 'string']]);
        $conversation = Conversation::create(['title' => $data['title'] ?? null, 'type' => $data['type']]);
        $conversation->participants()->sync(array_unique([...($data['participant_ids'] ?? []), $request->user()->id]));
        $message = $conversation->messages()->create(['sender_id' => $request->user()->id, 'body' => $data['body']]);
        $audit->log('conversation_created', $conversation);

        return response()->json(['data' => $conversation->load('participants', 'messages.sender'), 'first_message' => $message], 201);
    }

    public function show(Conversation $conversation): JsonResponse
    {
        abort_unless($conversation->participants()->where('user_id', request()->user()->id)->exists() || in_array(request()->user()->role, ['admin', 'super_admin', 'support'], true), 403);
        return response()->json(['data' => $conversation->load('participants:id,name,role', 'messages.sender:id,name')]);
    }

    public function send(Request $request, Conversation $conversation, AuditLogger $audit): JsonResponse
    {
        abort_unless($conversation->participants()->where('user_id', $request->user()->id)->exists(), 403);
        $data = $request->validate(['body' => ['required', 'string'], 'attachment_id' => ['nullable', 'exists:file_attachments,id']]);
        $message = Message::create([...$data, 'conversation_id' => $conversation->id, 'sender_id' => $request->user()->id]);
        $audit->log('message_sent', $message);

        return response()->json(['data' => $message->load('sender')], 201);
    }
}
