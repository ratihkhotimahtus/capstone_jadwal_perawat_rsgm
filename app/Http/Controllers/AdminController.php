<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Shift;
use App\Models\RequestModel;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class AdminController extends Controller
{
    public function dashboard(Request $request)
        {
            $startDate = $request->query('start_date');
            $endDate   = $request->query('end_date');

            $query = Schedule::with(['user', 'shift'])
                ->orderBy('schedule_date', 'asc');

            if ($startDate && $endDate) {
                $query->whereBetween('schedule_date', [$startDate, $endDate]);

                $headerTitle = 'Jadwal ' .
                    Carbon::parse($startDate)->format('d/m/Y') .
                    ' - ' .
                    Carbon::parse($endDate)->format('d/m/Y');
            } else {
                $headerTitle = 'Semua Jadwal Perawat';
            }

            $schedules = $query->get();

            return view('admin.dashboard', compact(
                'schedules',
                'headerTitle',
                'startDate',
                'endDate'
            ));
        }


    /**
     * Halaman Pengajuan
     */
public function pengajuan()
{
    $nama_lengkap = Auth::user()->nama_lengkap;

    // Ambil data dari tabel LAMA (requests) - yang perlu approval Direktur
    $requests_old = DB::table('requests as r')
        ->join('schedules as s', 'r.schedule_id', '=', 's.id')
        ->join('shifts as sh', 's.shift_id', '=', 'sh.id')
        ->join('users as u', 'r.user_id', '=', 'u.id')
        ->select(
            'r.id',
            'u.nama_lengkap as perawat_nama',
            'u.nip as nip',
            'u.jenis_perawat as jenis_perawat',
            'r.request_reason',
            'r.request_status',
            'r.created_at',
            'r.approved_by_kepala_perawat',
            'r.approved_by_direktur',
            'r.proof_file',
            's.schedule_date',
            'sh.start_time',
            'sh.end_time',
            'sh.shift_name',
            DB::raw("'old' as source")
        )
        ->orderBy('r.created_at', 'desc')
        ->get();

    // Ambil data dari tabel BARU (schedule_requests) - yang langsung diubah jadwal
    $requests_new = DB::table('schedule_requests as sr')
        ->join('users as u', 'sr.user_id', '=', 'u.id')
        ->select(
            'sr.id',
            'u.nama_lengkap as perawat_nama',
            'u.nip as nip',
            'sr.request_reason',
            'sr.request_status',
            'sr.created_at',
            'sr.approved_by_kepala_perawat',
            DB::raw("NULL as approved_by_direktur"),
            DB::raw("NULL as proof_file"),
            'sr.schedule_date',
            DB::raw("CASE 
                WHEN sr.shift_id = 'AP' THEN '07:00:00'
                WHEN sr.shift_id = 'S1' THEN '08:00:00'
                WHEN sr.shift_id = 'S' THEN '13:00:00'
                WHEN sr.shift_id = 'B' THEN '14:00:00'
                ELSE '08:00:00'
            END as start_time"),
            DB::raw("CASE 
                WHEN sr.shift_id = 'AP' THEN '14:00:00'
                WHEN sr.shift_id = 'S1' THEN '15:00:00'
                WHEN sr.shift_id = 'S' THEN '17:00:00'
                WHEN sr.shift_id = 'B' THEN '21:00:00'
                ELSE '16:00:00'
            END as end_time"),
            'sr.shift_id as shift_name',
            DB::raw("'new' as source")
        )
        ->orderBy('sr.created_at', 'desc')
        ->get();

       $requests_old = $requests_old ?? collect();
        $requests_new = $requests_new ?? collect();

        return view('admin.pengajuan', compact(
            'nama_lengkap',
            'requests_old',
            'requests_new'
        ));


}


    /**
     * Proses Pengajuan (Approve/Reject)
     */
    public function processRequest(Request $request)
    {
        $requestId = $request->input('request_id');
        $action = $request->input('action');

        $requestData = RequestModel::findOrFail($requestId);

        if ($action == 'setujui') {
            $requestData->request_status = 'Disetujui';
            $requestData->approved_by_kepala_perawat = 'disetujui';
        } else {
            $requestData->request_status = 'Ditolak';
            $requestData->approved_by_kepala_perawat = 'ditolak';
        }

        $requestData->save();

        return redirect()->route('admin.pengajuan')->with('message', 'Pengajuan berhasil diproses');
    }

    /**
     * Halaman Tambah Perawat
     */
   
public function tambahPerawat()
{
    $perawat = User::where('posisi', 'perawat')
                   ->orderBy('id', 'desc')
                   ->get();

    $totalPerawat = $perawat->count();

    $perawatAktif = User::where('posisi', 'perawat')
                        ->where('status_aktif', 'aktif')
                        ->count();

    $perawatTidakAktif = User::where('posisi', 'perawat')
                             ->where('status_aktif', 'tidak aktif')
                             ->count();

    return view('admin.tambah_perawat', compact(
        'perawat',
        'totalPerawat',
        'perawatAktif',
        'perawatTidakAktif'
    ));
}



    /**
     * Simpan Perawat Baru
     */
    public function storePerawat(Request $request)
    {
        $request->validate([
            'nama_perawat' => 'required|string|max:255',
            'username_perawat' => 'required|string|unique:users,username|max:255',
            'password_perawat' => 'required|string|min:6',
        ], [
            'nama_perawat.required' => 'Nama perawat wajib diisi',
            'username_perawat.required' => 'Username wajib diisi',
            'username_perawat.unique' => 'Username sudah digunakan, pilih username lain',
            'password_perawat.required' => 'Password wajib diisi',
            'password_perawat.min' => 'Password minimal 6 karakter',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_perawat,
            'username' => $request->username_perawat,
            'password' => Hash::make($request->password_perawat),
            'posisi' => 'perawat',
        ]);

        return redirect()->route('admin.tambah.perawat')->with('message', 'Perawat berhasil ditambahkan!');
    }

    public function detailPerawat($id)
{
    $perawat = User::findOrFail($id);

    return view('admin.perawat.detail', compact('perawat'));
}


    
/**
 * Approve Schedule Request (HANYA approve, tidak ubah jadwal otomatis)
 */
public function approveScheduleRequest($id)
{
    // Ambil data request
    $request = DB::table('schedule_requests')->where('id', $id)->first();
    
    if (!$request) {
        return back()->with('error', 'Request tidak ditemukan!');
    }

    // Update status request menjadi disetujui
    DB::table('schedule_requests')
        ->where('id', $id)
        ->update([
            'approved_by_kepala_perawat' => 'disetujui',
            'request_status' => 'Disetujui',
            'updated_at' => now()
        ]);

    return back()->with('success', 'Request berhasil disetujui! Silakan ubah jadwal di menu Edit Jadwal.');
}

/**
 * Reject Schedule Request (tetap sama)
 */
public function rejectScheduleRequest($id)
{
    DB::table('schedule_requests')
        ->where('id', $id)
        ->update([
            'approved_by_kepala_perawat' => 'ditolak',
            'request_status' => 'Ditolak',
            'updated_at' => now()
        ]);

    return back()->with('success', 'Request ditolak!');
}

/**
 * Halaman Rekap Kehadiran Perawat
 */
public function rekapKehadiran()
{
    $nama_lengkap = Auth::user()->nama_lengkap;
    $perawat = User::where('posisi', 'perawat')->get();
    
    return view('admin.rekap_kehadiran', compact('nama_lengkap', 'perawat'));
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
        $jumlahMasuk = DB::table('schedules')
            ->where('user_id', $p->id)
            ->whereYear('schedule_date', $tahun)
            ->whereMonth('schedule_date', $bulan)
            ->count();
        
        // ✅ HITUNG CUTI/TIDAK MASUK (dari requests yang disetujui)
        $jumlahCuti = DB::table('requests')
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