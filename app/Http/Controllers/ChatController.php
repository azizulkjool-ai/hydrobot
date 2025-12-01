<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    /**
     * 1. Tampilkan Halaman Chat
     * (Bisa diakses Petani & Admin)
     */
    public function index()
    {
        $role = Auth::user()->role;

        // Izinkan jika Petani ATAU Admin
        if ($role !== 'petani' && $role !== 'admin') {
            return redirect()->route('dashboard');
        }
        return view('chat.index');
    }

    /**
     * 2. Kirim Pesan (Text / File)
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,xls,xlsx,csv|max:5120',
        ]);

        if (!$request->message && !$request->file('attachment')) {
            return response()->json(['status' => 'error', 'message' => 'Pesan kosong'], 422);
        }

        $data = [
            'user_id' => Auth::id(),
            'message' => $request->message ?? '',
        ];

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('chat_uploads', 'public'); 
            
            $extension = strtolower($file->getClientOriginalExtension());
            $type = 'document';
            if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                $type = 'image';
            }

            $data['file_path'] = $path;
            $data['file_type'] = $type;
            $data['original_name'] = $file->getClientOriginalName();
        }

        ChatMessage::create($data);

        return response()->json(['status' => 'success']);
    }

    /**
     * 3. Ambil List Pesan
     */
    public function getMessages()
    {
        $currentUserId = Auth::id();

        $messages = ChatMessage::with('user')
                               ->latest()
                               ->take(50)
                               ->get()
                               ->reverse();

        return view('chat.messages', compact('messages', 'currentUserId'));
    }

    /**
     * 4. Hapus Pesan (Moderasi Admin)
     */
    public function destroy($id)
    {
        $message = ChatMessage::findOrFail($id);
        $user = Auth::user();

        // LOGIKA IZIN HAPUS:
        // Boleh jika: (Pesan Sendiri) ATAU (Saya adalah Admin)
        if ($message->user_id !== $user->id && $user->role !== 'admin') {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        // Hapus file fisik
        if ($message->file_path) {
            if (Storage::disk('public')->exists($message->file_path)) {
                Storage::disk('public')->delete($message->file_path);
            }
        }

        $message->delete();

        return response()->json(['status' => 'success']);
    }
}