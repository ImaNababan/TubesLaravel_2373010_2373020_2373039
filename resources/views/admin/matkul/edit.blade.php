@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title">Edit Mata Kuliah</h4>
            </div>
            @include('partials.alerts')
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.matkul.update', $matkul) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Kode Mata Kuliah</label>
                            <input type="text" class="form-control" value="{{ $matkul->kode_mk }}" disabled>
                        </div>
                        <div class="form-group">
                            <label>Nama Mata Kuliah</label>
                            <input type="text" name="nama_mk" class="form-control" value="{{ old('nama_mk', $matkul->nama_mk) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Program Studi</label>
                            <select name="kode_prodi" class="form-control" required>
                                @foreach($prodiList as $p)
                                    <option value="{{ $p->kode_prodi }}" {{ old('kode_prodi', $matkul->kode_prodi) === $p->kode_prodi ? 'selected' : '' }}>
                                        {{ $p->nama_prodi }} ({{ $p->kode_prodi }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>SKS</label>
                                    <input type="number" name="sks" class="form-control" min="1" max="6" value="{{ old('sks', $matkul->sks) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Semester</label>
                                    <input type="number" name="semester" class="form-control" min="1" max="14" value="{{ old('semester', $matkul->semester) }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('admin.matkul.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
