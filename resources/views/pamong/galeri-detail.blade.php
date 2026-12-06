@extends('layouts.main')

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-0">Detail Dokumentasi Presensi</h4>
            <small class="text-muted">SEO Slug URL: <code>/pamong/galeri/{{ $presensi->slug }}</code></small>
        </div>
        <a href="{{ route('pamong.galeri.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Galeri</a>
    </div>
    <hr>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    @if($presensi->foto_bukti)
                        <a href="{{ asset('storage/' . $presensi->foto_bukti) }}" 
                           data-lightbox="detail-foto" 
                           data-title="Bukti Presensi - {{ $presensi->lokasi ?? 'Kantor' }}">
                            <img src="{{ asset('storage/' . $presensi->foto_bukti) }}" 
                                 class="img-fluid rounded" 
                                 style="max-height: 350px;" 
                                 alt="Foto Bukti">
                        </a>
                        <div class="small text-muted mt-2">Klik gambar untuk memperbesar (Lightbox2)</div>
                    @else
                        <div class="py-5 text-muted">Foto bukti telah dihapus.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-bold">Informasi Kehadiran</div>
                <div class="card-body">
                    <p class="mb-1"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($presensi->tanggal)->isoFormat('D MMMM Y') }}</p>
                    <p class="mb-1"><strong>Jam Masuk:</strong> {{ $presensi->jam_masuk }}</p>
                    <p class="mb-1"><strong>Jam Keluar:</strong> {{ $presensi->jam_keluar ?? 'Belum absen keluar' }}</p>
                    <p class="mb-1"><strong>Status:</strong> {{ Str::headline($presensi->status) }}</p>
                    <p class="mb-0"><strong>Lokasi:</strong> {{ $presensi->lokasi ?? '-' }}</p>
                </div>
            </div>

            <!-- Form Update & Delete Foto (Terkunci otomatis jika sudah lewat hari / sudah presensi keluar) -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Kelola Berkas Foto</div>
                <div class="card-body">
                    @if($presensi->tanggal === now()->toDateString() && is_null($presensi->jam_keluar))
                        <form action="{{ route('pamong.galeri.update', $presensi->id) }}" method="POST" enctype="multipart/form-data" class="mb-3">
                            @csrf
                            @method('PUT')
                            <label class="form-label small fw-semibold">Ganti Foto Bukti Baru (JPG/PNG, Maks 2MB)</label>
                            <div class="input-group">
                                <input type="file" name="foto_bukti" class="form-control form-control-sm" accept="image/*" required>
                                <button type="submit" class="btn btn-sm btn-warning">Ganti Foto</button>
                            </div>
                        </form>

                        @if($presensi->foto_bukti && $presensi->status !== 'tugas_luar')
                            <hr>
                            <form action="{{ route('pamong.galeri.delete', $presensi->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto bukti ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100">Hapus Foto Bukti</button>
                            </form>
                        @endif
                    @else
                        <div class="alert alert-secondary small mb-0">
                            Foto bukti presensi sudah terkunci permanen karena sesi kehadiran hari tersebut telah selesai.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection