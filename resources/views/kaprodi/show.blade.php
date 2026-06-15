@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header d-flex justify-content-between">
                <h4 class="page-title">Detail Review Pengajuan</h4>
                <a href="{{ route('kaprodi.pengajuan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-header"><div class="card-title">{{ $pengajuan->jenisSurat->nama_surat }}</div></div>
                <div class="card-body">
                    @include('partials.pengajuan-detail', ['pengajuan' => $pengajuan])
                    @if($pengajuan->status_pengajuan === 'menunggu')
                        <form method="POST" action="{{ route('kaprodi.pengajuan.review', $pengajuan) }}" class="mt-3">
                            @csrf
                            @method('PATCH')
                            <div class="form-group">
                                <label>Catatan Kaprodi</label>
                                <textarea name="catatan_kaprodi" class="form-control" rows="3" placeholder="Wajib diisi jika pengajuan ditolak">{{ old('catatan_kaprodi') }}</textarea>
                            </div>
                            <button name="aksi" value="setujui" class="btn btn-success" type="submit"><i class="fa fa-check mr-1"></i> Setujui</button>
                            <button name="aksi" value="tolak" class="btn btn-danger" type="submit"><i class="fa fa-times mr-1"></i> Tolak</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
