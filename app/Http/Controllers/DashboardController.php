<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user()->load('role', 'programStudi');

        $query = Pengajuan::query();

        if ($user->hasRole('mahasiswa')) {
            $query->where('nomor_induk', $user->nomor_induk);
        } elseif ($user->hasRole('kaprodi')) {
            $query->forProdi($user->activeProdiCodesFor('kaprodi'));
        } elseif ($user->hasRole(['manajer_operasional', 'tata_usaha'])) {
            $query->forProdi($user->activeProdiCodesFor(['manajer_operasional', 'tata_usaha']));
        }

        $stats = [
            'menunggu' => (clone $query)->where('status_pengajuan', 'menunggu')->count(),
            'disetujui' => (clone $query)->where('status_pengajuan', 'disetujui')->count(),
            'ditolak' => (clone $query)->where('status_pengajuan', 'ditolak')->count(),
            'selesai' => (clone $query)->where('status_pengajuan', 'selesai')->count(),
        ];

        $pengajuanTerbaru = $query->with(['mahasiswa', 'jenisSurat', 'programStudi'])
            ->latest('tanggal_pengajuan')
            ->limit(8)
            ->get();

        return view('dashboard', compact('user', 'stats', 'pengajuanTerbaru'));
    }
}
