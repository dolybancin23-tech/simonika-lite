@extends('layouts.main')

@section('content')
<div class="container my-4">
    <!-- Header Banner & 1 Filter Tanggal Terpusat Lurah -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 bg-primary text-white">
                <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h4 class="fw-bold mb-1">Selamat Datang, Bapak/Ibu {{ Auth::user()->name }}</h4>
                        <p class="mb-0 text-white-50">Monitoring Presensi & Kinerja Pamong Kalurahan Hargomulyo</p>
                    </div>

                    <!-- 1 KOLOM FILTER TANGGAL TERPUSAT LURAH -->
                    <form action="{{ route('lurah.dashboard') }}" method="GET" class="d-flex align-items-center gap-2 bg-white p-2 rounded shadow-sm">
                        <label for="tanggal" class="text-dark small fw-bold mb-0 ms-1">Pilih Tanggal Monitoring:</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control form-control-sm" value="{{ $selectedDate }}" onchange="this.form.submit()">
                        <a href="{{ route('lurah.dashboard') }}" class="btn btn-sm btn-outline-secondary">Hari Ini</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Notifikasi Berhasil / Gagal -->
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Ringkasan Statistik (Terfilter) -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-success border-4">
                <div class="card-body p-3">
                    <div class="text-muted small">Total Hadir</div>
                    <h3 class="fw-bold text-success mb-0">{{ $totalHadir }} <small class="fs-6 text-muted">Pamong</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-danger border-4">
                <div class="card-body p-3">
                    <div class="text-muted small">Terlambat (>08.00)</div>
                    <h3 class="fw-bold text-danger mb-0">{{ $totalTerlambat }} <small class="fs-6 text-muted">Pamong</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-warning border-4">
                <div class="card-body p-3">
                    <div class="text-muted small">Tugas / Dinas Luar</div>
                    <h3 class="fw-bold text-warning mb-0">{{ $totalTugasLuar }} <small class="fs-6 text-muted">Pamong</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-info border-4">
                <div class="card-body p-3">
                    <div class="text-muted small">Izin / Sakit</div>
                    <h3 class="fw-bold text-info mb-0">{{ $totalIzin }} <small class="fs-6 text-muted">Pamong</small></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Monitoring Presensi & Kinerja -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
            <span>Daftar Presensi & Kinerja Pamong ({{ \Carbon\Carbon::parse($selectedDate)->isoFormat('D MMMM Y') }})</span>
            <span class="badge bg-secondary">{{ $presensiHariIni->count() }} Data Masuk</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Pamong</th>
                            <th>Status Presensi</th>
                            <th>Jam Masuk/Keluar</th>
                            <th>Lokasi</th>
                            <th>Rencana & Link Realisasi</th>
                            <th>Evaluasi Lurah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($presensiHariIni as $p)
                            @php
                                $kinerja = $p->user->kinerjas->first();
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $p->user->name }}</div>
                                    <small class="text-muted">{{ $p->user->jabatan ?? '-' }}</small>
                                </td>
                                <td>
                                    @if($p->status == 'hadir')
                                        <span class="badge bg-success">Hadir Tepat Waktu</span>
                                    @elseif($p->status == 'terlambat')
                                        <span class="badge bg-danger">Terlambat (>08:00)</span>
                                    @elseif($p->status == 'tugas_luar')
                                        <span class="badge bg-warning text-dark">Tugas Luar</span>
                                    @else
                                        <span class="badge bg-info text-dark">Izin</span>
                                    @endif
                                </td>
                                <td>
                                    <small>Masuk: {{ $p->jam_masuk }}</small><br>
                                    <small>Keluar: {{ $p->jam_keluar ?? '-' }}</small>
                                </td>
                                <td>
                                    <small class="fw-semibold">{{ $p->lokasi ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold">{{ Str::limit($kinerja->rencana_kegiatan ?? 'Belum mengisi rencana', 40) }}</div>
                                    @if(optional($kinerja)->realisasi_kegiatan)
                                        <a href="{{ $kinerja->realisasi_kegiatan }}" target="_blank" class="btn btn-sm btn-outline-success mt-1 py-0">
                                            Buka Drive/Docs
                                        </a>
                                    @else
                                        <span class="text-muted small">Belum ada link realisasi</span>
                                    @endif
                                </td>
                                <td>
                                    @if(optional($kinerja)->id)
                                        <div class="d-flex gap-1">
                                            <button type="button" class="btn btn-sm {{ $kinerja->status_evaluasi == 'disetujui' ? 'btn-success' : ($kinerja->status_evaluasi == 'revisi' ? 'btn-warning text-dark' : ($kinerja->status_evaluasi == 'ditolak' ? 'btn-danger' : 'btn-primary')) }}" data-bs-toggle="modal" data-bs-target="#modalEvaluasi{{ $kinerja->id }}">
                                                Evaluasi ({{ Str::headline($kinerja->status_evaluasi) }})
                                            </button>

                                            <!-- TOMBOL DESTROY / HAPUS -->
                                            <form action="{{ route('lurah.kinerja.destroy', $kinerja->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan kinerja ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Laporan">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted small">Belum ada laporan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Tidak ada data presensi/kinerja pada tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ALL MODAL FORMS PLACED OUTSIDE THE TABLE TO PREVENT HTML FORM STRIPPING -->
@foreach ($presensiHariIni as $p)
    @php
        $kinerja = $p->user->kinerjas->first();
    @endphp
    @if(optional($kinerja)->id)
        <div class="modal fade" id="modalEvaluasi{{ $kinerja->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $kinerja->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('lurah.kinerja.nilai', $kinerja->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalLabel{{ $kinerja->id }}">Evaluasi Kinerja - {{ $p->user->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-start">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status Evaluasi</label>
                                <select name="status_evaluasi" class="form-select" required>
                                    <option value="disetujui" {{ $kinerja->status_evaluasi == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                    <option value="revisi" {{ $kinerja->status_evaluasi == 'revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                                    <option value="ditolak" {{ $kinerja->status_evaluasi == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Skor Penilaian (0-100)</label>
                                <input type="number" name="skor_lurah" class="form-control" min="0" max="100" value="{{ $kinerja->skor_lurah }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Catatan / Arahan Lurah</label>
                                <textarea name="catatan_lurah" class="form-control" rows="3" placeholder="Masukkan arahan atau alasan...">{{ $kinerja->catatan_lurah }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Evaluasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection