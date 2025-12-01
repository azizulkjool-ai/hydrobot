<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HelpMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InboxController extends Controller
{
    /**
     * 1. Tampilkan Daftar User yang Kirim Pesan
     */
    public function index()
    {
        // Ambil ID user yang pernah kirim pesan bantuan
        $userIds = HelpMessage::distinct('user_id')->pluck('user_id');
        
        // Ambil data usernya untuk ditampilkan di list
        $users = User::whereIn('id', $userIds)->latest()->paginate(10);

        return view('admin.inbox.index', compact('users'));
    }

    /**
     * 2. Masuk ke Chat Room dengan User Tertentu
     */
    public function show($userId)
    {
        $targetUser = User::findOrFail($userId);
        return view('admin.inbox.show', compact('targetUser'));
    }

    /**
     * 3. Ambil Pesan User Tersebut (AJAX)
     * Fix: Menambahkan $targetUser agar tidak error "Undefined variable" di view
     */
    public function getMessages($userId)
    {
        $targetUser = User::findOrFail($userId); 

        $messages = HelpMessage::where('user_id', $userId)
                               ->latest()
                               ->take(50)
                               ->get()
                               ->reverse();

        // Kirim $messages DAN $targetUser ke view
        return view('admin.inbox.messages', compact('messages', 'targetUser'));
    }

    /**
     * 4. Admin Balas Pesan (AJAX)
     */
    public function reply(Request $request, $userId)
    {
        $request->validate(['message' => 'required|string']);

        HelpMessage::create([
            'user_id' => $userId, // ID Petani tujuan
            'message' => $request->message,
            'subject' => 'Admin Reply',
            'is_admin_reply' => true, // Tandai ini balasan admin
            'is_read' => true
        ]);

        return response()->json(['status' => 'success']);
    }

    /**
     * 5. Hapus Thread (Opsional)
     */
    public function destroy($id)
    {
        // Hapus pesan spesifik (jika perlu)
        HelpMessage::findOrFail($id)->delete();
        return back()->with('success', 'Pesan berhasil dihapus.');
    }

    /**
     * FITUR BARU: Hapus Seluruh Percakapan dengan User Tertentu
     */
    public function deleteConversation($userId)
    {
        // Hapus semua pesan di mana user_id-nya adalah petani ini
        // Baik pesan dari petani, maupun balasan admin ke petani tersebut
        HelpMessage::where('user_id', $userId)->delete();

        return back()->with('success', 'Percakapan berhasil dihapus bersih.');
    }

    /**
     * API AJAX: Refresh Daftar User Inbox
     */
    public function getUsersList()
    {
        $userIds = HelpMessage::distinct('user_id')->pluck('user_id');
        
        // Urutkan berdasarkan pesan terbaru (biar yang baru chat naik ke atas)
        // Kita join ke tabel help_messages untuk sorting yang akurat
        $users = User::whereIn('id', $userIds)
                     ->with(['helpMessages' => function($q) {
                         $q->latest();
                     }])
                     ->get()
                     ->sortByDesc(function($user) {
                         return $user->helpMessages->first()->created_at;
                     });

        // Kembalikan potongan HTML saja
        return view('admin.inbox.partials.table_body', compact('users'));
    }
}