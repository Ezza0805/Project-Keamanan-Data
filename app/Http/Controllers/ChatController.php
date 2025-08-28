<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Message;

class ChatController extends Controller
{
    public function index($name = null)
    {
        $user = Auth::user();

        // Ambil semua user kecuali yang login
        $users = User::where('id', '!=', $user->id)->get();

        // Jika belum memilih user (contoh /chat tanpa nama), tampilkan user pertama secara default
        if (!$name && $users->count()) {
            $selectedUser = $users->first();
        } else {
            $selectedUser = User::where('name', $name)->first();
        }

        if (!$selectedUser) {
            abort(404, 'User tidak ditemukan.');
        }

        // Ambil pesan antara user login dan user yang dipilih
        $messages = Message::where(function ($query) use ($user, $selectedUser) {
            $query->where('sender_id', $user->id)
                  ->where('receiver_id', $selectedUser->id);
        })->orWhere(function ($query) use ($user, $selectedUser) {
            $query->where('sender_id', $selectedUser->id)
                  ->where('receiver_id', $user->id);
        })->orderBy('created_at')->get();

        return view('chat', [
            'users' => $users,
            'currentUser' => $user,
            'name' => $selectedUser->name,
            'receiver_id' => $selectedUser->id,
            'messages' => $messages, // ✅ kirim data messages ke blade
        ]);
    }

    public function chatPage()
    {
        $users = User::where('id', '!=', Auth::id())->get();
        return view('chat', [
            'users' => $users,
            'messages' => [],
            'receiver_id' => null
        ]);
    }

    public function getMessages($id)
    {
        $messages = Message::where(function ($query) use ($id) {
            $query->where('sender_id', auth()->id())
                ->where('receiver_id', $id);
        })->orWhere(function ($query) use ($id) {
            $query->where('sender_id', $id)
                ->where('receiver_id', auth()->id());
        })->orderBy('created_at')->get(['id', 'sender_id', 'receiver_id', 'content', 'is_encrypted', 'created_at']);

        $user = User::find($id);

        return response()->json([
            'messages' => $messages,
            'user_name' => $user->name,
            'public_key' => $user->public_key,
        ]);
    }

    public function sendMessage(Request $request)
    {
        $data = $request->json()->all(); // ✅ ambil data JSON dengan benar

        // Debug (lihat di log)
        \Log::info('Send message payload', $data);

        // ✅ VALIDASI
        if (!isset($data['receiver_id'], $data['content'], $data['is_encrypted'])) {
            return response()->json(['error' => 'Invalid request'], 422);
        }

        $isEncrypted = (bool) $data['is_encrypted'];

        $message = Message::create([
            'sender_id'    => auth()->id(),
            'receiver_id'  => $data['receiver_id'],
            'content'      => $data['content'],
            'is_encrypted' => $isEncrypted,
        ]);

        return response()->json($message);
    }
}
