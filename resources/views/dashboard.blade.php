@extends('layout.master')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title">Dashboard</h4>
            </div>

            @include('partials.alerts')

            <div class="row">
                @foreach([
                    'menunggu' => ['label' => 'Menunggu', 'icon' => 'fa-clock', 'color' => 'warning'],
                    'disetujui' => ['label' => 'Disetujui', 'icon' => 'fa-check-circle', 'color' => 'success'],
                    'ditolak' => ['label' => 'Ditolak', 'icon' => 'fa-times-circle', 'color' => 'danger'],
                    'selesai' => ['label' => 'Selesai', 'icon' => 'fa-file-download', 'color' => 'primary'],
                ] as $key => $item)
                    <div class="col-sm-6 col-lg-3">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-{{ $item['color'] }} bubble-shadow-small">
                                            <i class="fas {{ $item['icon'] }}"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">{{ $item['label'] }}</p>
                                            <h4 class="card-title">{{ $stats[$key] ?? 0 }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="card-title mb-0">Pengajuan Terbaru</h4>
                                <small class="text-muted">{{ $user->role?->description ?? $user->role?->name }}</small>
                            </div>

                            @if($user->hasRole('mahasiswa'))
                                <a href="{{ route('pengajuan.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus mr-1"></i> Ajukan Surat
                                </a>
                            @endif
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Mahasiswa</th>
                                        <th>Jenis Surat</th>
                                        <th>Prodi</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pengajuanTerbaru as $pengajuan)
                                        <tr>
                                            <td>{{ $pengajuan->tanggal_pengajuan?->format('d M Y H:i') }}</td>
                                            <td>
                                                {{ $pengajuan->mahasiswa->name }}
                                                <br><small class="text-muted">{{ $pengajuan->nomor_induk }}</small>
                                            </td>
                                            <td>{{ $pengajuan->jenisSurat->nama_surat }}</td>
                                            <td>{{ $pengajuan->programStudi->nama_prodi }}</td>
                                            <td>@include('partials.status-badge', ['status' => $pengajuan->status_pengajuan, 'label' => $pengajuan->status_label])</td>
                                            <td>
                                                @if($user->hasRole('mahasiswa'))
                                                    <a href="{{ route('pengajuan.show', $pengajuan) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                                @elseif($user->hasRole('kaprodi'))
                                                    <a href="{{ route('kaprodi.pengajuan.show', $pengajuan) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                                @elseif($user->hasRole(['manajer_operasional', 'tata_usaha']))
                                                    <a href="{{ route('tu.pengajuan.show', $pengajuan) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">Belum ada pengajuan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
