<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Login Baru</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <h2>Halo {{ $user->name }},</h2>
    <p>Kami mendeteksi aktivitas login baru ke akun <b>{{ config('app.name') }}</b> Anda menggunakan Google SSO.</p>
    <table style="border-collapse: collapse; margin: 15px 0;">
        <tr>
            <td style="padding: 6px 12px; border: 1px solid #ddd;"><b>Email Akun</b></td>
            <td style="padding: 6px 12px; border: 1px solid #ddd;">{{ $user->email }}</td>
        </tr>
        <tr>
            <td style="padding: 6px 12px; border: 1px solid #ddd;"><b>Waktu Login</b></td>
            <td style="padding: 6px 12px; border: 1px solid #ddd;">{{ $waktuLogin }}</td>
        </tr>
        <tr>
            <td style="padding: 6px 12px; border: 1px solid #ddd;"><b>Alamat IP</b></td>
            <td style="padding: 6px 12px; border: 1px solid #ddd;">{{ $ipAddress }}</td>
        </tr>
    </table>
    <p>Jika ini adalah Anda, silakan abaikan email ini. Jika bukan, segera hubungi admin Kalurahan Hargomulyo.</p>
    <br>
    <p>Salam,<br><b>Keamanan {{ config('app.name') }}</b></p>
</body>
</html>