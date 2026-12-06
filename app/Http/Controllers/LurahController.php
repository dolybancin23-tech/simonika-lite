<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Kinerja;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class LurahController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $request->input('tanggal', Carbon::today()->toDateString());

        $presensiHariIni = Presensi::with(['user.kinerjas' => function($q) use ($selectedDate) {
            $q->where('tanggal', $selectedDate);
        }])->where('tanggal', $selectedDate)
        ->orderBy('created_at', 'desc')
        ->get();

        $totalHadir = $presensiHariIni->whereIn('status', ['hadir','terlambat'])->count();
        $totalTerlambat =  $presensiHariIni->where('status', 'terlambat')->count();
        $totalIzin = $presensiHariIni->where('status', 'izin')->count();
        $totalTugasLuar = $presensiHariIni->where('status', 'tugas_luar')->count();

        return view('lurah.dashboard', compact(
            'presensiHariIni', 
            'totalHadir', 
            'totalIzin', 
            'totalTugasLuar',
            'totalTerlambat',
            'selectedDate'
        ));
    }

    public function markAllNotificationsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }

    public function nilaiKinerja(Request $request, int $id)
    {
        $request->validate([
            'skor_lurah' => 'required|integer|min:0|max:100',
            'status_evaluasi' => 'required|in:disetujui,ditolak,revisi',
            'catatan_lurah' => 'nullable|string',
        ]);

        $kinerja = Kinerja::findOrFail($id);
        $kinerja->update([
            'skor_lurah' => $request->skor_lurah,
            'status_evaluasi' => $request->status_evaluasi,
            'catatan_lurah' => $request->catatan_lurah,
        ]);

        return back()->with('success', 'Evaluasi dan catatan kinerja pamong berhasil disimpan!');
    }

    public function destroyKinerja(int $id)
    {
        $kinerja = Kinerja::findOrFail($id);
        $kinerja->delete;

        return back()->with('success', 'Laporan kinerja berhasil dihapus dari sistem');
    }
}