@php
	$user = auth()->user();
	$unreadCount = $user?->notifikasi()->whereNull('dibaca_at')->count() ?? 0;
	$recentNotifications = $user?->notifikasi()->latest()->limit(5)->get() ?? collect();
@endphp

<div class="logo-header">
	<a href="{{ route('dashboard') }}" class="logo text-white font-weight-bold">
		SISURAT
	</a>
	<button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
		<span class="navbar-toggler-icon">
			<i class="fa fa-bars"></i>
		</span>
	</button>
	<button class="topbar-toggler more"><i class="fa fa-ellipsis-v"></i></button>
	<div class="navbar-minimize">
		<button class="btn btn-minimize btn-rounded">
			<i class="fa fa-bars"></i>
		</button>
	</div>
</div>

<nav class="navbar navbar-header navbar-expand-lg">
	<div class="container-fluid">
		<div class="navbar-left">
			<span class="navbar-brand mb-0 h5 text-dark">Layanan Pengajuan Surat Prodi</span>
		</div>
		<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
			<li class="nav-item dropdown hidden-caret">
				<a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fa fa-bell"></i>
					@if($unreadCount > 0)
						<span class="notification">{{ $unreadCount }}</span>
					@endif
				</a>
				<ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
					<li>
						<div class="dropdown-title">{{ $unreadCount }} notifikasi belum dibaca</div>
					</li>
					<li>
						<div class="notif-scroll scrollbar-outer">
							<div class="notif-center">
								@forelse($recentNotifications as $notif)
									<a href="{{ route('notifikasi.index') }}">
										<div class="notif-icon {{ $notif->dibaca_at ? 'notif-secondary' : 'notif-primary' }}">
											<i class="fa fa-info"></i>
										</div>
										<div class="notif-content">
											<span class="block">{{ $notif->judul }}</span>
											<span class="time">{{ $notif->created_at->diffForHumans() }}</span>
										</div>
									</a>
								@empty
									<div class="px-3 py-2 text-muted">Belum ada notifikasi.</div>
								@endforelse
							</div>
						</div>
					</li>
					<li>
						<a class="see-all" href="{{ route('notifikasi.index') }}">Lihat semua <i class="fa fa-angle-right"></i></a>
					</li>
				</ul>
			</li>
			<li class="nav-item dropdown hidden-caret">
				<a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
					<div class="avatar-sm">
						<img src="{{ asset('assets/img/profile.jpg') }}" alt="profile" class="avatar-img rounded-circle">
					</div>
				</a>
				<ul class="dropdown-menu dropdown-user animated fadeIn">
					<li>
						<div class="user-box">
							<div class="avatar-lg">
								<img src="{{ asset('assets/img/profile.jpg') }}" alt="profile" class="avatar-img rounded">
							</div>
							<div class="u-text">
								<h4>{{ $user?->name }}</h4>
								<p class="text-muted mb-1">{{ $user?->email }}</p>
								<small>{{ $user?->role?->description ?? $user?->role?->name }}</small>
							</div>
						</div>
					</li>
					<li>
						<div class="dropdown-divider"></div>
						<form method="POST" action="{{ route('logout') }}">
							@csrf
							<button type="submit" class="dropdown-item">Logout</button>
						</form>
					</li>
				</ul>
			</li>
		</ul>
	</div>
</nav>
