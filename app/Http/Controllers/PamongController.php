<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Kinerja;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
Use Illuminate\Support\Facades\Storage;



class PamongController extends Controller
{
    
    public function index(Request $request) {
        $today = Carbon::today()->toDateString();
        $user = Auth::user();

        $selectedDate = $request->input('tanggal', $today);

        //cek presensi dan kinerja (today)
        $presensiHariIni = Presensi::where('user_id', $user->id)->where('tanggal', $today)
            ->first(); 

        $kinerjaHariIni = Kinerja::where('user_id', $user->id)->where('tanggal', $today)
            ->first();   
        
        //cek presensi dan kinerja (filter tanggal)    
        $presensiFiltered = Presensi::where('user_id', $user->id)->where('tanggal', $selectedDate)
            ->first(); 

        $kinerjaFiltered = Kinerja::where('user_id', $user->id)->where('tanggal', $selectedDate)
            ->first();
   
            
        return view('pamong.dashboard', compact(
            'presensiHariIni', 
            'kinerjaHariIni',
            'presensiFiltered',
            'kinerjaFiltered',
            'selectedDate'
            )
            );    
    }

    public function storePresensi(Request $request) {
        $request->validate([
            'status' => 'required|in:izin,hadir,tugas_luar',
            'lokasi' => 'required_if:status,hadir,tugas_luar|nullable|string|max:255',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $today = Carbon::today()->toDateString();
        $user = Auth::user();

        $presensi = Presensi::where('user_id', $user->id)->where('tanggal', $today)->first();

        if ($presensi) {
            return back()->withErrors(['error'=>'Anda sudah presensi masuk hari ini!.']);
        }

        $now = Carbon::now();
        $jamMasuk = $now->toTimeString();
        $statusFinal = $request->status;

        if ($request->status === 'hadir' && $now->format('H:i:s') > '08:00:00') {
            $statusFinal = 'terlambat';
        }

        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $fotoPath = $request->file('foto_bukti')->store('presensi_bukti', 'public');
        }

        Presensi::create([
            'user_id' => $user->id,
            'tanggal' => $today,
            'jam_masuk' => $jamMasuk,
            'lokasi' => $request->status === 'izin' ? null : $request->lokasi,
            'status' => $statusFinal,
            'foto_bukti' => $fotoPath,
        ]);

        $pesan = $statusFinal === 'terlambat' 
            ? 'Presensi masuk berhasil disimpan (Tercatat Terlambat karena lewat jam 08.00).'
            : 'Presensi masuk berhasil disimpan!.';


        return back()->with('success', $pesan);
    }

    public function presensiKeluar(Request $request) {
        $today = Carbon::today()->toDateString();
        $user = Auth::user();

        $presensi = Presensi::where('user_id', $user->id)->where('tanggal', $today)->first();

        if (!$presensi) {
            return back()->withErrors([
                'error' => 'Anda belum presensi masuk!.'
            ]);
        }

        if ($presensi->jam_keluar !== null) {
            return back()->withErrors([
                'error' => 'Anda sudah presensi keluar hari ini!.'
            ]);
        }

        $presensi->update([
            'jam_keluar' => Carbon::now()->toTimeString(),
        ]);

        return back()->with('success', 'Presensi keluar disimpan!.');
    }

    public function storeKinerja(Request $request) {
        $request->validate([
            'rencana_kegiatan' => 'required|string|min:5',
            'realisasi_kegiatan' => 'nullable|url',
        ], [
            'realisasi_kegiatan.url' => 'Format link realisasi harus berupa URL valid (misal: https://drive.google.com/...)',
        ]);

        $today = Carbon::today()->toDateString();
        $userId = Auth::id();

        $kinerja = Kinerja::where('user_id', $userId)->where('tanggal', $today)->first();

        if ($kinerja && in_array($kinerja->status_evaluasi, ['disetujui', 'ditolak'])) {
            return back()->withErrors(['error' => 'Laporan kinerja hari ini sudah final dan tidak dapat diubah lagi!']);
        }

        if ($kinerja) {
            $kinerja->update([
                'rencana_kegiatan' => $request->rencana_kegiatan,
                'realisasi_kegiatan' => $request->realisasi_kegiatan ?? $kinerja->realisasi_kegiatan,
                'status_evaluasi' => 'pending', // Reset ke pending jika pamong merevisi
            ]);
            $message = 'Laporan kinerja harian berhasil diperbarui!';
        } else {
            Kinerja::create([
                'user_id' => $userId,
                'tanggal' => $today,
                'rencana_kegiatan' => $request->rencana_kegiatan,
                'realisasi_kegiatan' => $request->realisasi_kegiatan,
                'status_evaluasi' => 'pending',
            ]);
            $message = 'Rencana kinerja harian berhasil disimpan!';
        }

        return back()->with('success', $message);
    }

    // Helper penguncian administratif agar data lama tidak dimanipulasi
    private function isFotoLocked(Presensi $presensi): bool
    {
        // Kunci jika bukan hari berjalan atau sudah presensi keluar
        if ($presensi->tanggal !== now()->toDateString() || !is_null($presensi->jam_keluar)) {
            return true;
        }

        return false;
    }

    // 1. Menampilkan Galeri Foto Bukti milik Pamong yang login (Query tidak kosong + Pagination)
    public function galeriIndex()
    {
        $galleries = Presensi::where('user_id', Auth::id())
            ->whereNotNull('foto_bukti')
            ->where('foto_bukti', '!=', '')
            ->orderBy('tanggal', 'desc')
            ->paginate(6);

        return view('pamong.galeri-index', compact('galleries'));
    }

    // 2. Menampilkan Halaman Detail berdasarkan SEO Slug
    public function galeriDetail($slug)
    {
        $presensi = Presensi::where('user_id', Auth::id())
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pamong.galeri-detail', compact('presensi'));
    }

    // 3. Mengganti (Update) Foto Bukti (Hanya menimpa kolom foto_bukti, jam_masuk tetap aman)
    public function updateFoto(Request $request, $id)
    {
        $presensi = Presensi::where('user_id', Auth::id())->findOrFail($id);

        if ($this->isFotoLocked($presensi)) {
            return back()->withErrors(['msg' => 'Foto bukti sudah terkunci karena sesi presensi telah berakhir.']);
        }

        $request->validate([
            'foto_bukti' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Hapus file fisik lama dari storage agar tidak menumpuk
        if ($presensi->foto_bukti && Storage::disk('public')->exists($presensi->foto_bukti)) {
            Storage::disk('public')->delete($presensi->foto_bukti);
        }

        $path = $request->file('foto_bukti')->store('presensi_bukti', 'public');
        $presensi->update(['foto_bukti' => $path]);

        return back()->with('success', 'Foto bukti presensi berhasil diperbarui!');
    }

    // 4. Menghapus (Delete) Foto Bukti & File Fisiknya (Baris presensi tetap tersimpan)
    public function deleteFoto($id)
    {
        $presensi = Presensi::where('user_id', Auth::id())->findOrFail($id);

        if ($this->isFotoLocked($presensi) || $presensi->status === 'tugas_luar') {
            return back()->withErrors(['msg' => 'Foto bukti tidak dapat dihapus karena aturan arsip atau status tugas luar.']);
        }

        if ($presensi->foto_bukti && Storage::disk('public')->exists($presensi->foto_bukti)) {
            Storage::disk('public')->delete($presensi->foto_bukti);
        }

        $presensi->update(['foto_bukti' => null]);

        return redirect()->route('pamong.galeri.index')->with('success', 'Foto bukti presensi berhasil dihapus!');
    }
}
