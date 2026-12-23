<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Services\ChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    private const DAILY_LIMIT = 10;

    public function index(Request $request, ?Conversation $conversation = null)
    {
        $this->authorizeOwner($request, $conversation);

        return view('chat.index', [
            'conversation' => $conversation,
            'history' => Conversation::where('user_id', $request->user()->id)->latest('updated_at')->get(),
            'messages' => $conversation ? $conversation->messages()->orderBy('id')->get() : collect(),
            'remaining' => $this->remaining($request),
        ]);
    }

    public function store(Request $request, ChatService $chat, ?Conversation $conversation = null)
    {
        $this->authorizeOwner($request, $conversation);

        $text = $request->validate(['message' => ['required', 'string', 'max:1000']])['message'];
        $emergency = $chat->emergencyReply($text);

        // Peringatan darurat tetap diberikan walaupun kuota habis
        if (! $emergency && $this->remaining($request) === 0) {
            return back()->withErrors(['message' => 'Kuota hari ini sudah habis. Coba lagi besok.'])->withInput();
        }

        $answer = $emergency;

        if (! $answer) {
            // Kirim 10 pesan terakhir sebagai konteks
            $history = $conversation
                ? $conversation->messages()->latest('id')->take(10)->get()->reverse()
                    ->map(fn ($m) => ['role' => $m->sender === 'ai' ? 'assistant' : 'user', 'content' => $m->content])
                    ->values()->all()
                : [];
            $history[] = ['role' => 'user', 'content' => $text];

            set_time_limit(90);

            try {
                $answer = $chat->reply($history);
            } catch (\Throwable $e) {
                report($e);

                return back()->withErrors(['message' => 'AI sedang tidak bisa dihubungi. Coba lagi.'])->withInput();
            }
        }

        $conversation ??= Conversation::create([
            'user_id' => $request->user()->id,
            'title' => str($text)->limit(60),
        ]);

        $conversation->messages()->create([
            'sender' => 'user', 'content' => $text, 'is_emergency' => (bool) $emergency,
        ]);
        $conversation->messages()->create([
            'sender' => 'ai', 'content' => $answer, 'is_emergency' => (bool) $emergency,
        ]);
        $conversation->touch();

        return redirect()->route('chat.show', $conversation);
    }

    // Pengguna hanya boleh membuka percakapannya sendiri
    private function authorizeOwner(Request $request, ?Conversation $conversation): void
    {
        abort_if($conversation && (int) $conversation->user_id !== $request->user()->id, 404);
    }

    // Kuota direset pukul 00.00 WIB
    private function remaining(Request $request): int
    {
        $used = Message::where('sender', 'user')
            ->where('is_emergency', false)
            ->where('created_at', '>=', now('Asia/Jakarta')->startOfDay()->utc())
            ->whereIn('conversation_id', Conversation::where('user_id', $request->user()->id)->select('id'))
            ->count();

        return max(0, self::DAILY_LIMIT - $used);
    }
}
