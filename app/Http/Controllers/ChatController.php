<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Forum Obrolan Umum.
 *
 * Satu ruang untuk semua karyawan yang sudah login.
 *
 * Pesan baru tidak didorong lewat WebSocket, melainkan ditanyakan
 * oleh browser tiap beberapa detik (polling). Konsekuensinya pesan
 * sampai dalam hitungan detik, bukan seketika. Itu pilihan sadar:
 * sistem ini Laravel 10 dan servernya tanpa Node.js, jadi WebSocket
 * belum bisa dipakai tanpa menambah infrastruktur baru.
 */
class ChatController extends Controller
{
    /** Pesan yang dimuat saat halaman pertama kali dibuka. */
    private const INITIAL_LIMIT = 50;

    /** Batas pesan yang diambil dalam satu kali polling. */
    private const FETCH_LIMIT = 100;

    /** Panjang maksimal satu pesan. */
    private const MAX_LENGTH = 2000;

    /** Maksimal pesan per menit per orang, penahan spam. */
    private const RATE_PER_MINUTE = 20;

    /** Seseorang dianggap online jika terlihat dalam rentang ini. */
    private const ONLINE_WINDOW_MINUTES = 3;

    /** Pemilik pesan boleh menghapus pesannya sendiri sampai batas ini. */
    private const OWNER_DELETE_MINUTES = 10;

    public function index()
    {
        return view('chat.index');
    }

    /**
     * Dipanggil berulang oleh browser.
     *
     * ?after=<id>  -> hanya pesan yang lebih baru dari id tersebut
     * tanpa after  -> 50 pesan terakhir
     */
    public function fetch(Request $request): JsonResponse
    {
        $this->touchLastSeen();

        $after = (int) $request->query('after', 0);

        $query = ChatMessage::with('user:id,name,avatar')
            ->orderBy('id');

        if ($after > 0) {
            $messages = $query->where('id', '>', $after)
                              ->limit(self::FETCH_LIMIT)
                              ->get();
        } else {
            // Ambil yang paling baru, lalu balik urutannya supaya
            // tampil dari lama ke baru seperti percakapan biasa.
            $messages = ChatMessage::with('user:id,name,avatar')
                ->orderByDesc('id')
                ->limit(self::INITIAL_LIMIT)
                ->get()
                ->reverse()
                ->values();
        }

        return response()->json([
            'messages' => $messages->map(fn ($m) => $this->present($m))->all(),
            'online'   => $this->onlineCount(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:' . self::MAX_LENGTH],
        ], [
            'body.required' => 'Pesan tidak boleh kosong.',
            'body.max'      => 'Pesan terlalu panjang, maksimal ' . self::MAX_LENGTH . ' karakter.',
        ]);

        $body = trim($validated['body']);

        if ($body === '') {
            return response()->json(['message' => 'Pesan tidak boleh kosong.'], 422);
        }

        if ($this->isRateLimited()) {
            return response()->json([
                'message' => 'Terlalu cepat mengirim pesan. Tunggu sebentar.',
            ], 429);
        }

        $message = ChatMessage::create([
            'user_id' => Auth::id(),
            'body'    => $body,
        ]);

        $message->load('user:id,name,avatar');

        $this->touchLastSeen(true);

        return response()->json([
            'message' => $this->present($message),
        ], 201);
    }

    public function destroy(ChatMessage $message): JsonResponse
    {
        if (! $this->canDelete($message)) {
            return response()->json([
                'message' => 'Anda tidak berhak menghapus pesan ini.',
            ], 403);
        }

        $message->deleted_by = Auth::id();
        $message->save();
        $message->delete();

        return response()->json(['ok' => true]);
    }

    // ------------------------------------------------------------------

    /**
     * Bentuk satu pesan untuk dikirim ke browser.
     *
     * Isi pesan dikirim apa adanya; yang menjaga agar tidak jadi HTML
     * adalah sisi browser, yang memasangnya sebagai teks, bukan markup.
     */
    private function present(ChatMessage $m): array
    {
        $name = $m->user->name ?? 'Pengguna';
        $time = $m->created_at instanceof Carbon ? $m->created_at : Carbon::parse($m->created_at);

        return [
            'id'         => $m->id,
            'user_id'    => $m->user_id,
            'name'       => $name,
            'initials'   => mb_strtoupper(mb_substr($name, 0, 2)),
            'avatar'     => $this->avatarUrl($m),
            'body'       => $m->body,
            'time'       => $time->format('H:i'),
            'date'       => $time->translatedFormat('j F Y'),
            'date_key'   => $time->format('Y-m-d'),
            'mine'       => $m->user_id === Auth::id(),
            'can_delete' => $this->canDelete($m),
        ];
    }

    private function avatarUrl(ChatMessage $m): ?string
    {
        $avatar = $m->user->avatar ?? null;

        if (! $avatar) {
            return null;
        }

        return route('media.serve', [
            'type'     => 'avatars',
            'filename' => basename($avatar),
        ]);
    }

    private function canDelete(ChatMessage $m): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if (method_exists($user, 'isSuperUser') && $user->isSuperUser()) {
            return true;
        }

        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return true;
        }

        if ($m->user_id !== $user->id) {
            return false;
        }

        return $m->created_at
            && $m->created_at->gt(now()->subMinutes(self::OWNER_DELETE_MINUTES));
    }

    /**
     * Catat bahwa user ini sedang aktif.
     *
     * Ditulis paling sering sekali per menit, bukan tiap polling,
     * supaya tabel users tidak dihujani UPDATE tiap beberapa detik.
     */
    private function touchLastSeen(bool $force = false): void
    {
        $id = Auth::id();

        if (! $id) {
            return;
        }

        $query = DB::table('users')->where('id', $id);

        if (! $force) {
            $query->where(function ($q) {
                $q->whereNull('last_seen_at')
                  ->orWhere('last_seen_at', '<', now()->subSeconds(60));
            });
        }

        $query->update(['last_seen_at' => now()]);
    }

    private function onlineCount(): int
    {
        return (int) DB::table('users')
            ->where('last_seen_at', '>=', now()->subMinutes(self::ONLINE_WINDOW_MINUTES))
            ->count();
    }

    private function isRateLimited(): bool
    {
        $recent = ChatMessage::where('user_id', Auth::id())
            ->where('created_at', '>=', now()->subMinute())
            ->count();

        return $recent >= self::RATE_PER_MINUTE;
    }
}
