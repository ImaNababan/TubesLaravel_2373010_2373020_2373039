<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Auth::user()->notifikasi()
            ->with('pengajuan.jenisSurat')
            ->latest()
            ->paginate(15);

        return view('notifikasi.index', compact('notifikasi'));
    }

    public function read(Notifikasi $notifikasi)
    {
        abort_unless($notifikasi->user_id === Auth::id(), 403);
        $notifikasi->update(['dibaca_at' => now()]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}
