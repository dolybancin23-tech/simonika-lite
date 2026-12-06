@extends('layouts.main')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm border-0 bg-primary text-white mb-4">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1">Dashboard Pamong - {{ Auth::user()->jabatan }}</h4>
                <p class="mb-0 text-white-50">Sistem Presensi & Laporan Kinerja Kalurahan Hargomulyo</p>
            </div>
            
            <!-- filter tanggal riwayat -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <form action="{{ route('pamong.dashboard') }}" method="GET" class="d-flex align-items-center gap-2 bg-white p-2 rounded shadow-sm">
                    <label for="tanggal" class="text-dark small fw-bold mb-0 ms-1">Cek Tanggal:</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control form-control-sm" value="{{ $selectedDate }}" onchange="this.form.submit()">
                    <a href="{{ route('pamong.dashboard') }}" class="btn btn-sm btn-outline-secondary">Hari Ini</a>
                </form>

                <a href="{{ route('pamong.galeri.index') }}" class="btn btn-light fw-bold shadow-sm py-2 px-3">
                    Galeri Bukti Saya
                </a>
        </div>
        </div>
    </div>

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

    <div class="row">
        <!-- Form Presensi dan Keluar-->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-bold py-3">
                    Form Presensi Masuk (Batas Jam 08:00 WIB)
                </div>
                <div class="card-body">
                    @if(!$presensiHariIni)
                        <form action="{{ route('pamong.presensi.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status Kehadiran</label>
                                <select name="status" class="form-select" required>
                                    <option value="hadir">Hadir Kantor</option>
                                    <option value="tugas_luar">Tugas Luar</option>
                                    <option value="izin">Izin / Sakit</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Spesifikasi Lokasi Sekarang / Tugas</label>
                                <input 
                                    type="text" 
                                    name="lokasi" 
                                    class="form-control @error('lokasi') is-invalid @enderror" 
                                    placeholder="Contoh: Balai RT 03 / Posko Kalurahan / Rumah Warga"
                                    value="{{ old('lokasi') }}">
                                <div class="form-text">Tuliskan lokasi spesifik tempat Anda bertugas saat ini.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Foto Bukti (Opsional)</label>
                                <input type="file" name="foto_bukti" class="form-control" accept="image/*">
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold py-2">Presensi Masuk Sekarang</button>
                        </form>
                    @else
                        <div class="alert alert-success text-center mb-3">
                            <h6 class="fw-bold mb-1">Presensi Masuk Hari Ini Dicatat</h6>
                            <small>Jam: {{ $presensiHariIni->jam_masuk }} | Status: 
                                <span class="badge {{ $presensiHariIni->status == 'terlambat' ? 'bg-danger' : 'bg-success' }}">
                                    {{ $presensiHariIni->status == 'terlambat' ? 'Terlambat (>08.00)' : Str::headline($presensiHariIni->status) }}
                                </span>
                            </small>
                        </div>

                        <!-- Form Presensi Keluar -->
                        @if($presensiHariIni->jam_keluar === null)
                            <form action="{{ route('pamong.presensi.keluar') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-warning w-100 fw-bold py-2 text-dark">Presensi Keluar (Pulang)</button>
                            </form>
                        @else
                            <div class="alert alert-secondary text-center mb-0">
                                <small>Presensi Keluar Dicatat Jam: <strong>{{ $presensiHariIni->jam_keluar }}</strong></small>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <!-- Form Laporan Kinerja Hari Ini -->
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                    <span>Laporan Kinerja Hari Ini</span>
                    @if(isset($kinerjaHariIni))
                        <div>
                            <span class="badge {{ $kinerjaHariIni->status_evaluasi == 'disetujui' ? 'bg-success' : ($kinerjaHariIni->status_evaluasi == 'revisi' ? 'bg-warning text-dark' : ($kinerjaHariIni->status_evaluasi == 'ditolak' ? 'bg-danger' : 'bg-secondary')) }}">
                                Status: {{ Str::headline($kinerjaHariIni->status_evaluasi) }}
                            </span>
                            @if($kinerjaHariIni->skor_lurah !== null)
                                <span class="badge bg-primary ms-1">Skor: {{ $kinerjaHariIni->skor_lurah }}/100</span>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="card-body">
                    @if(isset($kinerjaHariIni) && $kinerjaHariIni->catatan_lurah)
                        <div class="alert alert-info border-0 shadow-sm mb-4">
                            <h6 class="fw-bold mb-1"><i class="bi bi-chat-left-text me-1"></i> Catatan Evaluasi Lurah:</h6>
                            <p class="mb-0 italic">"{{ $kinerjaHariIni->catatan_lurah }}"</p>
                        </div>
                    @endif

                    @php
                        $isLocked = isset($kinerjaHariIni) && in_array($kinerjaHariIni->status_evaluasi, ['disetujui', 'ditolak']);
                    @endphp

                    <form action="{{ route('pamong.kinerja.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rencana Kegiatan Hari Ini</label>
                            <textarea name="rencana_kegiatan" rows="3" class="form-control" placeholder="Tuliskan rencana tugas pelayanan kalurahan..." {{ $isLocked ? 'disabled' : '' }} required>{{ old('rencana_kegiatan', $kinerjaHariIni->rencana_kegiatan ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Link Dokumen Realisasi (Google Drive / GDocs)</label>
                            <input type="url" name="realisasi_kegiatan" class="form-control" placeholder="https://drive.google.com/..." value="{{ old('realisasi_kegiatan', $kinerjaHariIni->realisasi_kegiatan ?? '') }}" {{ $isLocked ? 'disabled' : '' }}>
                        </div>

                        @if(!$isLocked)
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Laporan Kinerja</button>
                        @else
                            <div class="alert alert-secondary text-center mb-0">
                                Laporan ini telah berstatus <strong>{{ Str::headline($kinerjaHariIni->status_evaluasi) }}</strong> dan dikunci.
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Detail Riwayat Berdasarkan Filter Tanggal -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
            <span>Detail Presensi & Kinerja Tanggal: {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('D MMMM Y') }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Jam Masuk / Keluar</th>
                            <th>Status Presensi</th>
                            <th>Lokasi</th>
                            <th>Rencana Kegiatan</th>
                            <th>Link Realisasi</th>
                            <th>Evaluasi Lurah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($presensiFiltered)
                            <tr>
                                <td>
                                    <small>Masuk: <strong>{{ $presensiFiltered->jam_masuk }}</strong></small><br>
                                    <small>Keluar: <strong>{{ $presensiFiltered->jam_keluar ?? '-' }}</strong></small>
                                </td>
                                <td>
                                    @if($presensiFiltered->status == 'hadir')
                                        <span class="badge bg-success">Hadir Tepat Waktu</span>
                                    @elseif($presensiFiltered->status == 'terlambat')
                                        <span class="badge bg-danger">Terlambat (>08:00)</span>
                                    @elseif($presensiFiltered->status == 'tugas_luar')
                                        <span class="badge bg-warning text-dark">Tugas Luar</span>
                                    @else
                                        <span class="badge bg-info text-dark">Izin</span>
                                    @endif
                                </td>
                                <td>{{ $presensiFiltered->lokasi ?? '-' }}</td>
                                <td>{{ Str::limit($kinerjaFiltered->rencana_kegiatan ?? 'Belum ada rencana', 30) }}</td>
                                <td>
                                    @if(optional($kinerjaFiltered)->realisasi_kegiatan)
                                        <a href="{{ $kinerjaFiltered->realisasi_kegiatan }}" target="_blank" class="btn btn-sm btn-outline-primary py-0">Buka Link</a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if(optional($kinerjaFiltered)->id)
                                        <span class="badge {{ $kinerjaFiltered->status_evaluasi == 'disetujui' ? 'bg-success' : ($kinerjaFiltered->status_evaluasi == 'revisi' ? 'bg-warning text-dark' : ($kinerjaFiltered->status_evaluasi == 'ditolak' ? 'bg-danger' : 'bg-secondary')) }}">
                                            {{ Str::headline($kinerjaFiltered->status_evaluasi) }}
                                        </span>
                                        @if($kinerjaFiltered->skor_lurah !== null)
                                            <div class="small fw-bold text-primary mt-1">Skor: {{ $kinerjaFiltered->skor_lurah }}/100</div>
                                        @endif
                                    @else
                                        <span class="text-muted small">Belum dinilai</span>
                                    @endif
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Tidak ada catatan presensi/kinerja pada tanggal ini.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection