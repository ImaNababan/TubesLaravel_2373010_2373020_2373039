<div class="row">
    <div class="col-md-6">
        <table class="table table-sm">
            <tr><th>Mahasiswa</th><td>{{ $pengajuan->mahasiswa->name }} ({{ $pengajuan->nomor_induk }})</td></tr>
            <tr><th>Program Studi</th><td>{{ $pengajuan->programStudi->nama_prodi }}</td></tr>
            <tr><th>Jenis Surat</th><td>{{ $pengajuan->jenisSurat->nama_surat }}</td></tr>
            <tr><th>Status</th><td>@include('partials.status-badge', ['status' => $pengajuan->status_pengajuan, 'label' => $pengajuan->status_label])</td></tr>
            <tr><th>Tanggal Pengajuan</th><td>{{ $pengajuan->tanggal_pengajuan?->format('d M Y H:i') }}</td></tr>
            <tr><th>Catatan Kaprodi</th><td>{{ $pengajuan->catatan_kaprodi ?? '-' }}</td></tr>
            <tr><th>Catatan TU</th><td>{{ $pengajuan->catatan_tu ?? '-' }}</td></tr>
        </table>
    </div>
    <div class="col-md-6">
        @if($pengajuan->ska)
            <table class="table table-sm">
                <tr><th>Keperluan</th><td>{{ $pengajuan->ska->keperluan }}</td></tr>
                <tr><th>Semester</th><td>{{ $pengajuan->ska->semester }}</td></tr>
                <tr><th>Tahun Akademik</th><td>{{ $pengajuan->ska->tahun_akademik_awal }}/{{ $pengajuan->ska->tahun_akademik_akhir }}</td></tr>
            </table>
        @elseif($pengajuan->skl)
            <table class="table table-sm">
                <tr><th>Tanggal Lulus</th><td>{{ $pengajuan->skl->tanggal_lulus?->format('d M Y') }}</td></tr>
                <tr><th>Gelar</th><td>{{ $pengajuan->skl->gelar }}</td></tr>
            </table>
        @elseif($pengajuan->spm)
            <table class="table table-sm">
                <tr><th>Mata Kuliah</th><td>{{ $pengajuan->spm->mataKuliah?->nama_mk }} ({{ $pengajuan->spm->kode_mk }})</td></tr>
                <tr><th>Tujuan</th><td>{{ $pengajuan->spm->tujuan_perusahaan }}</td></tr>
                <tr><th>Alamat</th><td>{{ $pengajuan->spm->alamat_perusahaan }}</td></tr>
                <tr><th>PIC</th><td>{{ $pengajuan->spm->nama_pic_perusahaan ?? '-' }}</td></tr>
                <tr><th>Keperluan</th><td>{{ $pengajuan->spm->keperluan }}</td></tr>
                <tr><th>Anggota</th><td>{{ $pengajuan->spm->anggota->pluck('mahasiswa.name')->filter()->join(', ') }}</td></tr>
            </table>
        @endif
    </div>
</div>
