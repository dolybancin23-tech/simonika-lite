<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMONIKA Lite - System Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('dist/css/lightbox.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">SIMONIKA Lite</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navDashboard">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navDashboard">
                <div class="ms-auto d-flex align-items-center text-white gap-3">
                    
                    {{-- Dropdown Notifikasi Khusus Lurah (Admin) --}}
                    @if(Auth::check() && Auth::user()->role === 'lurah')
                        @php
                            $unreadNotifications = Auth::user()->unreadNotifications;
                            $unreadCount = $unreadNotifications->count();
                        @endphp

                        <div class="dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle position-relative" type="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                Notifikasi
                                @if($unreadCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </button>

                            <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0 text-dark" style="width: 330px;" aria-labelledby="notifDropdown">
                                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light">
                                    <span class="fw-bold small">Notifikasi ({{ $unreadCount }})</span>

                                    @if($unreadCount > 0)
                                        <form action="{{ route('lurah.notifications.readAll') }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-link btn-sm text-decoration-none p-0">
                                                Tandai semua dibaca
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <div style="max-height: 260px; overflow-y: auto;">
                                    @forelse($unreadNotifications as $notif)
                                        <div class="px-3 py-2 border-bottom small">
                                            <div class="fw-semibold">
                                                {{ $notif->data['message'] ?? 'Pamong baru mendaftar via Google' }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                {{ $notif->data['nama'] ?? '' }} ({{ $notif->data['email'] ?? '' }}) &bull; {{ $notif->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    @empty
                                        <div class="px-3 py-4 text-center text-muted small">
                                            Tidak ada notifikasi baru.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endif

                    <span class="fw-semibold">
                        {{ Auth::user()->name }} 
                        <span class="badge bg-light text-primary ms-1">{{ Str::headline(Auth::user()->role) }}</span>
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mb-5">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('dist/js/lightbox-plus-jquery.min.js') }}"></script>
    
    @stack('scripts')
</body>
</html>