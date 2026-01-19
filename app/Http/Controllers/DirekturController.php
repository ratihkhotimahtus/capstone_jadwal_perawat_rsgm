<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Schedule;
use App\Models\RequestModel;
use Carbon\Carbon;

class DirekturController extends Controller
{
    // Dashboard
    public function dashboard(Request $request)
    {
        // Filter jadwal berdasarkan tanggal
        $selectedDate = $request->query('date');
        
        if ($selectedDate) {
            $schedules = Schedule::whereDate('schedule_date', $selectedDate)
                ->with(['user', 'shift'])
                ->orderBy('schedule_date', 'asc')
                ->get();
                
            $headerTitle = 'Jadwal Tanggal ' . Carbon::parse($selectedDate)->format('d F Y');
        } else {
            $schedules = Schedule::with(['user', 'shift'])
                ->whereDate('schedule_date', '>=', now())
                ->orderBy('schedule_date', 'asc')
                ->get();
                
            $headerTitle = 'Jadwal Hari Ini dan Mendatang';
        }

        return view('direktur.dashboard', compact(
            'schedules',
            'headerTitle',
            'selectedDate'
        ));
    }

    // Pengajuan
    public function pengajuan()
    {
        // Ambil SEMUA pengajuan perubahan jadwal
        $scheduleRequests = RequestModel::with(['user', 'schedule.shift'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Ambil SEMUA pengajuan cuti
        $cutiRequests = RequestModel::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('direktur.pengajuan', compact('scheduleRequests', 'cutiRequests'));
    }

    // Process Pengajuan Jadwal (Approve/Reject)
    public function processJadwal(Request $request)
    {
        $requestId = $request->input('request_id');
        $action = $request->input('action');

        $scheduleRequest = RequestModel::findOrFail($requestId);

        if ($action === 'setujui') {
            $scheduleRequest->update([
                'request_status' => 'Disetujui',
                'approved_by_direktur' => 'disetujui'
            ]);
            
            return redirect()->route('direktur.pengajuan')
                ->with('success', 'Pengajuan perubahan jadwal telah disetujui oleh Direktur');
        } else {
            // Tolak
            $scheduleRequest->update([
                'request_status' => 'Ditolak',
                'approved_by_direktur' => 'ditolak'
            ]);
            
            return redirect()->route('direktur.pengajuan')
                ->with('success', 'Pengajuan perubahan jadwal telah ditolak oleh Direktur');
        }
    }

    // Approve Cuti
    public function approveCuti($id)
    {
        $cutiRequest = RequestModel::findOrFail($id);

        $cutiRequest->update([
            'approved_by_direktur' => 'disetujui'
        ]);

        return redirect()->route('direktur.pengajuan')
            ->with('success', 'Pengajuan cuti telah disetujui oleh Direktur');
    }

    // Reject Cuti
    public function rejectCuti($id, Request $request)
    {
        $cutiRequest = RequestModel::findOrFail($id);

        $cutiRequest->update([
            'approved_by_direktur' => 'ditolak'
        ]);

        return redirect()->route('direktur.pengajuan')
            ->with('success', 'Pengajuan cuti telah ditolak oleh Direktur');
    }

    // Daftar Perawat (DENGAN STATISTIK)
    public function perawat()
    {
        // Hitung statistik perawat
        $perawatAktif = User::where('posisi', 'perawat')
            ->where('status_aktif', 'aktif')
            ->count();
            
        $perawatTidakAktif = User::where('posisi', 'perawat')
            ->where('status_aktif', 'tidak aktif')
            ->count();
            
        $totalPerawat = User::where('posisi', 'perawat')->count();

        // Ambil semua data perawat
        $perawat = User::where('posisi', 'perawat')
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        return view('direktur.perawat', compact(
            'perawat',
            'perawatAktif',
            'perawatTidakAktif',
            'totalPerawat'
        ));
    }

    /**
     * Halaman Rekap Kehadiran Perawat
     */
    public function rekapKehadiran()
    {
        $perawat = User::where('posisi', 'perawat')->get();
        
        return view('direktur.rekap_kehadiran', compact('perawat'));
    }

    /**
     * API Get Data Rekap (untuk AJAX)
     */
    public function getRekapData(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        
        // Ambil semua perawat
        $perawat = User::where('posisi', 'perawat')->get();
        
        $dataPerawat = [];
        $totalMasuk = 0;
        $totalCuti = 0;
        
        foreach ($perawat as $p) {
            // ✅ HITUNG MASUK (dari schedules)
            $jumlahMasuk = \DB::table('schedules')
                ->where('user_id', $p->id)
                ->whereYear('schedule_date', $tahun)
                ->whereMonth('schedule_date', $bulan)
                ->count();
            
            // ✅ HITUNG CUTI/TIDAK MASUK (dari requests yang disetujui)
            $jumlahCuti = \DB::table('requests')
                ->where('user_id', $p->id)
                ->where('approved_by_kepala_perawat', 'disetujui')
                ->where('approved_by_direktur', 'disetujui')
                ->whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->count();
            
            $dataPerawat[] = [
                'nama' => $p->nama_lengkap,
                'masuk' => $jumlahMasuk,
                'cuti' => $jumlahCuti
            ];
            
            $totalMasuk += $jumlahMasuk;
            $totalCuti += $jumlahCuti;
        }
        
        return response()->json([
            'perawat' => $dataPerawat,
            'total_masuk' => $totalMasuk,
            'total_cuti' => $totalCuti,
            'bulan' => $bulan,
            'tahun' => $tahun
        ]);
    }

}