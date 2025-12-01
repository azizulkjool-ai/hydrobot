<?php

namespace App\Http\Controllers;

use App\Models\HelpMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HelpController extends Controller
{
    // 1. Tampilkan Halaman Chat Support
    public function index()
    {
        return view('help.index');
    }

    // 2. Petani Kirim Pesan (AJAX)
    public function store(Request $request)
    {
        $request->validate(['message' => 'required|string']);

        HelpMessage::create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'subject' => 'Support Chat', // Default subject
            'is_admin_reply' => false // Ini pesan dari Petani
        ]);

        return response()->json(['status' => 'success']);
    }

    // 3. Ambil Pesan Privat (Petani <-> Admin) (AJAX)
    public function getMessages()
    {
        $userId = Auth::id();

        // Ambil pesan milik user ini saja
        $messages = HelpMessage::where('user_id', $userId)
                               ->latest()
                               ->take(50)
                               ->get()
                               ->reverse();

        return view('help.messages', compact('messages'));
    }
}