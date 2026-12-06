@extends('layouts.auth')

@section('content')
<div class="row justify-content-center mt-3">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white fw-bold text-center py-3">
                Registrasi Pamong Baru
            </div>
            <div class="card-body p-4">
                <form action="{{ route('store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jabatan Pamong</label>
                        <select name="jabatan" class="form-select @error('jabatan') is-invalid @enderror">
                            <option value="">-- Pilih Jabatan (Opsional) --</option>
                            <option value="Carik / Sekretaris">Carik / Sekretaris</option>
                            <option value="Kasi Pemerintahan">Kasi Pemerintahan</option>
                            <option value="Kasi Kesejahteraan">Kasi Kesejahteraan</option>
                            <option value="Kaur Keuangan">Kaur Keuangan</option>
                            <option value="Dukuh">Dukuh</option>
                        </select>
                        @error('jabatan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Daftar Akun Pamong</button>
                </form>
            </div>
            <div class="card-footer bg-white text-center py-3">
                <small class="text-muted">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></small>
            </div>
        </div>
    </div>
</div>
@endsection