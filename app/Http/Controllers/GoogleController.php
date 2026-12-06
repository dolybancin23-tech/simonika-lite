<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // 1) Arahkan user ke halaman login Google dengan petunjuk domain kampus
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['hd' => 'mail.ugm.ac.id'])
            ->redirect();
    }

    // 2) Google mengembalikan user ke sini setelah memilih akun & menyetujui izin
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        // Validasi sisi server: tolak jika bukan email @mail.ugm.ac.id
        if (! str_ends_with($googleUser->getEmail(), '@mail.ugm.ac.id')) {
            return redirect()->route('login')
                ->with('error', 'Akses ditolak! Login SSO hanya diizinkan menggunakan email kampus (@mail.ugm.ac.id).');
        }

        // 3) Cari user berdasarkan google_id atau email (mencegah akun ganda)
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        $userBaru = false;

        if (! $user) {
            // 4a) Belum terdaftar -> buat akun Pamong baru secara otomatis
            $user = User::create([
                'name'              => $googleUser->getName(),
                'email'             => $googleUser->getEmail(),
                'role'              => 'pamong',
                'jabatan'           => 'Staf Pamong',
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'email_verified_at' => now(),
            ]);
            $userBaru = true;
        } else {
            // 4b) Sudah terdaftar -> perbarui google_id dan foto profil terbaru
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
        }

        // 5) Login-kan user & regenerasi session ID demi keamanan
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        // 6) Kirim email sesuai status pengguna (baru vs lama)
        if ($userBaru) {
            KirimEmailSelamatDatang::dispatch($user);

            $lurah = User::where('role', 'lurah')->first();
            $lurah?->notify(new UserBaruNotification($user));
        } else {
            Mail::to($user->email)->send(new LoginBaruMail(
                user: $user,
                ipAddress: $request->ip(),
                waktuLogin: now()->translatedFormat('d F Y, H:i:s') . ' WIB'
            ));
        }

        // 7) Arahkan ke dashboard sesuai peran di SIMONIKA-Lite
        $targetRoute = $user->role === 'lurah' ? 'lurah.dashboard' : 'pamong.dashboard';

        return redirect()->intended(route($targetRoute))
            ->with('success', 'Selamat datang di SIMONIKA-Lite, ' . $user->name . '!');
    }
}