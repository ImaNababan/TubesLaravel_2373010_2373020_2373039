@php
    $user = auth()->user();
@endphp

<div class="sidebar">
    <div class="sidebar-background"></div>
    <div class="sidebar-wrapper scrollbar-inner">
        <div class="sidebar-content">
            <div class="user">
                <div class="avatar-sm float-left mr-2">
                    <img src="{{ asset('assets/img/profile.jpg') }}" alt="profile" class="avatar-img rounded-circle">
                </div>
                <div class="info">
                    <span class="text-dark">
                        {{ $user?->name }}
                        <span
                            class="user-level text-muted">{{ $user?->role?->description ?? $user?->role?->name }}</span>
                    </span>
                    <div class="clearfix"></div>

                </div>
            </div>
            <ul class="nav">
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @if($user?->hasRole('mahasiswa'))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                        <h4 class="text-section">Mahasiswa</h4>
                    </li>
                    <li class="nav-item {{ request()->routeIs('pengajuan.index') ? 'active' : '' }}">
                        <a href="{{ route('pengajuan.index') }}">
                            <i class="fas fa-folder-open"></i>
                            <p>Pengajuan Saya</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('pengajuan.create') ? 'active' : '' }}">
                        <a href="{{ route('pengajuan.create') }}">
                            <i class="fas fa-plus-circle"></i>
                            <p>Ajukan Surat</p>
                        </a>
                    </li>
                @endif

                @if($user?->hasRole('kaprodi'))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                        <h4 class="text-section">Kaprodi</h4>
                    </li>
                    <li class="nav-item {{ request()->routeIs('kaprodi.pengajuan.*') ? 'active' : '' }}">
                        <a href="{{ route('kaprodi.pengajuan.index') }}">
                            <i class="fas fa-user-check"></i>
                            <p>Review Pengajuan</p>
                        </a>
                    </li>
                @endif

                @if($user?->hasRole(['manajer_operasional', 'tata_usaha']))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                        <h4 class="text-section">TU</h4>
                    </li>
                    <li class="nav-item {{ request()->routeIs('tu.pengajuan.*') ? 'active' : '' }}">
                        <a href="{{ route('tu.pengajuan.index') }}">
                            <i class="fas fa-file-upload"></i>
                            <p>Upload Surat</p>
                        </a>
                    </li>
                @endif

                @if($user?->hasRole('manajer_operasional'))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                        <h4 class="text-section">Master Data</h4>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.user.index') }}">
                            <i class="fas fa-users-cog"></i>
                            <p>Kelola User</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.prodi.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.prodi.index') }}">
                            <i class="fas fa-university"></i>
                            <p>Kelola Prodi</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.matkul.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.matkul.index') }}">
                            <i class="fas fa-book"></i>
                            <p>Kelola Mata Kuliah</p>
                        </a>
                    </li>
                @endif

                <li class="nav-item {{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">
                    <a href="{{ route('notifikasi.index') }}">
                        <i class="fas fa-bell"></i>
                        <p>Notifikasi</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>