<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\User;
use Auth;

class ChatAdminController extends Controller
{
    public function index($userId = null)
    {
        $user = Auth::user();

        $users = $user->isAdmin()
            ? User::where('id', '!=', $user->id)->get()
            : User::where('role', 'admin')->get();

        $chatWith = $userId ? User::findOrFail($userId) : null;

        // Tandai sebagai terbaca
        if ($chatWith) {
            Chat::where('from_id', $chatWith->id)
                ->where('to_id', $user->id)
                ->where('is_read', false)
                ->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);
        }

        $chats = [];
        if ($chatWith) {
            $chats = Chat::with('from')->where(function ($q) use ($user, $chatWith) {
                $q->where('from_id', $user->id)->where('to_id', $chatWith->id);
            })->orWhere(function ($q) use ($user, $chatWith) {
                $q->where('from_id', $chatWith->id)->where('to_id', $user->id);
            })->orderBy('created_at')->get();
        }

        $unreadCounts = Chat::selectRaw('from_id, COUNT(*) as unread')
            ->where('to_id', $user->id)
            ->where('is_read', false)
            ->groupBy('from_id')
            ->pluck('unread', 'from_id');

        $chatUnread = $unreadCounts->sum();

        return view('chatadmin.index', compact('users', 'chatWith', 'chats', 'unreadCounts', 'chatUnread'));
    }


    public function send(Request $request)
    {
        $request->validate([
            'message' => 'nullable|string',
            'files.*' => 'nullable|file|max:5120',
            'to_id'   => 'required|exists:users,id',
        ]);

        $chat = new Chat();
        $chat->from_id = auth()->id();
        $chat->to_id = $request->to_id;
        $chat->message = $request->message;

        if ($request->hasFile('files')) {
            $paths = [];
            foreach ($request->file('files') as $file) {
                $paths[] = $file->store('uploads', 'public');
            }
            $chat->files = json_encode($paths);
        }

        $chat->created_at = now();  // now() otomatis pakai timezone app, yaitu Asia/Jakarta
        $chat->save();

        return response()->json(['success' => true]);
    }

    public function fetch($userId)
{
    $user = Auth::user();
    $chatWith = User::findOrFail($userId);

    $chats = Chat::with('from')->where(function($q) use ($user, $chatWith) {
        $q->where('from_id', $user->id)->where('to_id', $chatWith->id);
    })->orWhere(function($q) use ($user, $chatWith) {
        $q->where('from_id', $chatWith->id)->where('to_id', $user->id);
    })->orderBy('created_at')->get();

    // Loop untuk baca isi file
    foreach ($chats as $chat) {
        if ($chat->files) {
            $files = json_decode($chat->files);
            foreach ($files as $file) {
                $path = storage_path('app/public/' . $file);
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, ['sql', 'txt', 'json', 'js', 'php', 'py', 'html', 'css'])) {
                    if (file_exists($path)) {
                        $content = file_get_contents($path);
                        $chat->file_contents[$file] = e($content); // Escape HTML special chars
                    }
                }
            }
        }
    }

    return view('chatadmin.partials.messages', compact('chats', 'chatWith'))->render();
}

}
