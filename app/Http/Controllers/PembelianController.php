<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembelianController extends Controller
{
    /**
     * Halaman 1: Deskripsi Produk
     */
    public function index()
    {
        // Pastikan hanya user biasa yang bisa akses
        if (Auth::user()->role !== 'user') {
            return redirect()->route('dashboard');
        }
        return view('pembelian.index');
    }

    /**
     * Halaman 2: Form Pembayaran (Checkout)
     */
    public function checkout()
    {
        // Pastikan hanya user biasa yang bisa akses
        if (Auth::user()->role !== 'user') {
            return redirect()->route('dashboard');
        }
        return view('pembelian.checkout');
    }

    /**
     * Proses: Aktivasi Role (Setelah klik Bayar)
     */
    public function aktivasi(Request $request)
    {
        // Validasi dummy (biar seolah-olah ngecek kartu kredit)
        // --- VALIDASI DIMATIKAN (UNTUK DEMO) ---
        // $request->validate([
        //     'card_name' => 'required|string|max:255',
        //     'card_number' => 'required|numeric|digits:16',
        //     'cvv' => 'required|numeric|digits:3',
        //     'expiry' => 'required|string',

        // Ubah role user jadi Petani
        $user = Auth::user();
        $user->role = 'petani';
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Pembayaran Berhasil! Selamat datang di HydroBot Dashboard.');
    }
}