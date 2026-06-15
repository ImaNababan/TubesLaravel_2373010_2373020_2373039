@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header d-flex justify-content-between">
                <h4 class="page-title">Pengajuan Saya</h4>
                <a href="{{ route('pengajuan.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus mr-1"></i> Ajukan Surat</a>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>No</th><th>Tanggal</th><th>Jenis Surat</th><th>Status</th><th>File</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse($pengajuan as $item)
                                <tr>
                                    <td>{{ $loop->iteration + ($pengajuan->currentPage() - 1) * $pengajuan->perPage() }}</td>
                                    <td>{{ $item->tanggal_pengajuan?->format('d M Y H:i') }}</td>
                                    <td>{{ $item->jenisSurat->nama_surat }}</td>
                                    <td>@include('partials.status-badge', ['status' => $item->status_pengajuan, 'label' => $item->status_label])</td>
                                    <td>{{ $item->file_surat ? 'Tersedia' : '-' }}</td>
                                    <td>
                                        <a href="{{ route('pengajuan.show', $item) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                        @if($item->status_pengajuan === 'selesai')
                                            <a href="{{ route('pengajuan.download', $item) }}" class="btn btn-success btn-sm"><i class="fa fa-download"></i></a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted">Belum ada pengajuan surat.</td></tr>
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
