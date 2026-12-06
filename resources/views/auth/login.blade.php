@extends('layouts.auth')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white fw-bold text-center py-3">
                Login SIMONIKA Lite
            </div>
            <div class="card-body p-4">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">{{ $message }}</div>
                @endif

                @if ($message = Session::get('error'))
                    <div class="alert alert-danger">{{ $message }}</div>
                @endif

                <form action="{{ route('authenticate') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                        @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Masuk Ke Sistem</button>
                </form>

                <hr class="my-3">

                <a href="{{ route('google.redirect') }}"
                    class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center gap-2 py-2">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" width="20" alt="Google">
                    <span>Login dengan Google</span>
                </a>
            </div>
            <div class="card-footer bg-white text-center py-3">
                <small class="text-muted">Belum punya akun Pamong? <a href="{{ route('register') }}">Daftar di sini</a></small>
            </div>
        </div>
    </div>
</div>
@endsection