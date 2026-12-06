@extends('layouts.main')

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-0">Galeri Bukti Presensi Saya</h4>
            <small class="text-muted">Arsip dokumentasi kehadiran {{ Auth::user()->name }}</small>
        </div>
        <a href="{{ route('pamong.dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
    </div>
    <hr>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse ($galleries as $item)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <!-- Implementasi Lightbox2 -->
                    <a href="{{ asset('storage/' . $item->foto_bukti) }}" 
                       data-lightbox="galeri-pamong" 
                       data-title="{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('D MMMM Y') }} - {{ $item->lokasi ?? 'Kantor Kalurahan' }}">
                        <img src="{{ asset('storage/' . $item->foto_bukti) }}" 
                             class="card-img-top" 
                             style="height: 200px; object-fit: cover;" 
                             alt="Bukti Presensi">
                    </a>
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-1">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('D MMMM Y') }}</h6>
                            <p class="small text-muted mb-2">
                                Lokasi: {{ $item->lokasi ?? '-' }} <br>
                                Jam Masuk: {{ $item->jam_masuk }}
                            </p>
                        </div>
                        <a href="{{ route('pamong.galeri.detail', $item->slug) }}" class="btn btn-sm btn-primary w-100 mt-2">
                            Detail & Kelola Foto
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">
                <h5>Belum ada foto bukti presensi yang diunggah.</h5>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        {{ $galleries->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection