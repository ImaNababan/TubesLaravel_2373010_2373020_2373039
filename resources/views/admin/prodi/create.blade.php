@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title">Tambah Program Studi</h4>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.prodi.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Kode Prodi</label>
                            <input type="text" name="kode_prodi" class="form-control" maxlength="10" value="{{ old('kode_prodi') }}" placeholder="Contoh: IF, SI" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Program Studi</label>
                            <input type="text" name="nama_prodi" class="form-control" value="{{ old('nama_prodi') }}" placeholder="Contoh: Teknik Informatika" required>
                        </div>
                        <div class="form-group">
                            <label>Jenjang</label>
                            <select name="jenjang" class="form-control" required>
                                <option value="">-- Pilih Jenjang --</option>
                                @foreach(['D3', 'D4', 'S1', 'S2', 'S3'] as $j)
                                    <option value="{{ $j }}" {{ old('jenjang') === $j ? 'selected' : '' }}>{{ $j }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('admin.prodi.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
