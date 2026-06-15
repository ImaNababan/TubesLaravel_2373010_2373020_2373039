@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header"><h4 class="page-title">Review Pengajuan Kaprodi</h4></div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Tanggal</th><th>Mahasiswa</th><th>Jenis</th><th>Prodi</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse($pengajuan as $item)
                                <tr>
                                    <td>{{ $item->tanggal_pengajuan?->format('d M Y H:i') }}</td>
                                    <td>{{ $item->mahasiswa->name }}<br><small class="text-muted">{{ $item->nomor_induk }}</small></td>
                                    <td>{{ $item->jenisSurat->kode_surat }}</td>
                                    <td>{{ $item->programStudi->nama_prodi }}</td>
                                    <td>@include('partials.status-badge', ['status' => $item->status_pengajuan, 'label' => $item->status_label])</td>
                                    <td><a href="{{ route('kaprodi.pengajuan.show', $item) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted">Tidak ada pengajuan untuk prodi Anda.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $pengajuan->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
