<?php

namespace App\Http\Controllers\IrAssist;

use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use App\Services\AiAssistantService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AiAssistantController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $conversation = null;

        if ($request->query('conversation')) {
            $conversation = $user->aiConversations()->with('messages')->find($request->query('conversation'));
        }

        if (! $conversation) {
            $conversation = $user->aiConversations()->with('messages')->latest()->first();
        }

        return view('ir-assist.ai-assistant', [
            'active' => 'ai-assistant',
            'conversation' => $conversation,
            'conversations' => $user->aiConversations()->latest()->limit(15)->get(),
        ]);
    }

    public function store(Request $request, AiAssistantService $ai): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
            'conversation_id' => ['nullable', 'exists:ai_conversations,id'],
        ]);

        $user = Auth::user();

        $conversation = $data['conversation_id']
            ? $user->aiConversations()->findOrFail($data['conversation_id'])
            : $user->aiConversations()->create(['title' => Str::limit($data['message'], 60)]);

        $conversation->messages()->create([
            'role' => 'user',
            'content' => $data['message'],
        ]);

        $reply = $ai->reply($conversation);

        $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $reply,
        ]);

        return redirect()->route('ir-assist.ai-assistant', ['conversation' => $conversation->id]);
    }
}
