<x-mail::message>
# Selamat Datang, {{ $user->name }}!

Akun Anda telah berhasil didaftarkan di **{{ config('app.name') }}** (Sistem Informasi Monitoring Kinerja Kalurahan Hargomulyo) menggunakan autentikasi Google SSO.

<x-mail::panel>
**Detail Akun Anda:**
- **Nama:** {{ $user->name }}
- **Email:** {{ $user->email }}
- **Peran / Jabatan:** {{ ucfirst($user->role) }} ({{ $user->jabatan }})
</x-mail::panel>

Anda sekarang dapat mencatat presensi harian, mengunggah laporan kinerja, serta memantau dokumentasi kegiatan kalurahan langsung melalui dasbor.

<x-mail::button :url="route('pamong.dashboard')">
Buka Dashboard Pamong
</x-mail::button>

Terima kasih,<br>
**Tim {{ config('app.name') }}**
</x-mail::message>