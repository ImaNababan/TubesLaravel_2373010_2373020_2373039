@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title">Edit Program Studi</h4>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.prodi.update', $prodi) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Kode Prodi</label>
                            <input type="text" class="form-control" value="{{ $prodi->kode_prodi }}" disabled>
                        </div>
                        <div class="form-group">
                            <label>Nama Program Studi</label>
                            <input type="text" name="nama_prodi" class="form-control" value="{{ old('nama_prodi', $prodi->nama_prodi) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Jenjang</label>
                            <select name="jenjang" class="form-control" required>
                                @foreach(['D3', 'D4', 'S1', 'S2', 'S3'] as $j)
                                    <option value="{{ $j }}" {{ old('jenjang', $prodi->jenjang) === $j ? 'selected' : '' }}>{{ $j }}</option>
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
