@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header d-flex justify-content-between">
                <h4 class="page-title">Detail Pengajuan</h4>
                <a href="{{ route('pengajuan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-header"><div class="card-title">{{ $pengajuan->jenisSurat->nama_surat }}</div></div>
                <div class="card-body">
                    @include('partials.pengajuan-detail', ['pengajuan' => $pengajuan])
                    <div class="mt-3">
                        @if($pengajuan->status_pengajuan === 'selesai')
                            <a href="{{ route('pengajuan.print', $pengajuan) }}" target="_blank" class="btn btn-info btn-sm"><i class="fa fa-print mr-1"></i> Cetak Surat</a>
                            <a href="{{ route('pengajuan.download', $pengajuan) }}" class="btn btn-success btn-sm"><i class="fa fa-download mr-1"></i> Download Surat</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
