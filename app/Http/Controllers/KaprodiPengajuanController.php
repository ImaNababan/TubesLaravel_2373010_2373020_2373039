<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewPengajuanRequest;
use App\Models\JabatanProdi;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;

class KaprodiPengajuanController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->hasRole('kaprodi'), 403);

        $kodeProdi = Auth::user()->activeProdiCodesFor('kaprodi');

        $pengajuan = Pengajuan::with(['mahasiswa', 'jenisSurat', 'programStudi'])
            ->forProdi($kodeProdi)
            ->latest('tanggal_pengajuan')
            ->paginate(10);

        return view('kaprodi.index', compact('pengajuan'));
    }

    public function show(Pengajuan $pengajuan)
    {
        abort_unless(Auth::user()->hasRole('kaprodi'), 403);
        $this->authorizeProdi($pengajuan);

        $pengajuan->load(['mahasiswa', 'jenisSurat', 'programStudi', 'ska', 'skl', 'spm.mataKuliah', 'spm.anggota.mahasiswa']);

        return view('kaprodi.show', compact('pengajuan'));
    }

    public function review(ReviewPengajuanRequest $request, Pengajuan $pengajuan)
    {
        abort_unless(Auth::user()->hasRole('kaprodi'), 403);
        $this->authorizeProdi($pengajuan);
        abort_unless($pengajuan->status_pengajuan === 'menunggu', 422, 'Pengajuan ini sudah diproses.');

        $approved = $request->aksi === 'setujui';

        $pengajuan->update([
            'status_pengajuan' => $approved ? 'disetujui' : 'ditolak',
            'tanggal_persetujuan' => now(),
            'catatan_kaprodi' => $request->catatan_kaprodi,
            'disetujui_oleh' => Auth::id(),
        ]);

        Notifikasi::create([
            'user_id' => $pengajuan->mahasiswa->id,
            'pengajuan_id' => $pengajuan->id,
            'judul' => $approved ? 'Pengajuan disetujui Kaprodi' : 'Pengajuan ditolak Kaprodi',
            'pesan' => $approved
                ? 'Pengajuan '.$pengajuan->jenisSurat->nama_surat.' sudah disetujui dan menunggu upload surat.'
                : 'Pengajuan '.$pengajuan->jenisSurat->nama_surat.' ditolak. Catatan: '.$pengajuan->catatan_kaprodi,
        ]);

        if ($approved) {
            $tuIds = JabatanProdi::where('kode_prodi', $pengajuan->kode_prodi)
                ->whereIn('jabatan', ['manajer_operasional', 'tata_usaha'])
                ->where('status', 'aktif')
                ->whereNull('tanggal_selesai')
                ->pluck('user_id');

            foreach ($tuIds as $tuId) {
                Notifikasi::create([
                    'user_id' => $tuId,
                    'pengajuan_id' => $pengajuan->id,
                    'judul' => 'Surat siap dibuat',
                    'pesan' => 'Pengajuan '.$pengajuan->jenisSurat->nama_surat.' sudah disetujui Kaprodi.',
                ]);
            }
        }

        return redirect()->route('kaprodi.pengajuan.show', $pengajuan)->with('success', 'Keputusan pengajuan berhasil disimpan.');
    }

    private function authorizeProdi(Pengajuan $pengajuan): void
    {
        abort_unless(in_array($pengajuan->kode_prodi, Auth::user()->activeProdiCodesFor('kaprodi'), true), 403);
    }
}
