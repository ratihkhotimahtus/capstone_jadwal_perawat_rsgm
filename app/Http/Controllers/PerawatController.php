<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;


class PerawatController extends Controller
{
    public function dashboard(Request $request) 
    {
        $user_id = Auth::id();
        $nama_lengkap = Auth::user()->nama_lengkap;

        // Ambil tanggal filter dari URL
        $startDate = $request->query('start_date');
        $endDate   = $request->query('end_date');


        // Ambil jumlah pengajuan yang masih 'Menunggu'
        $total_requests = DB::table('requests')
            ->where('user_id', $user_id)
            ->where('request_status', 'Menunggu')
            ->count();

        // Query Jadwal SEMUA PERAWAT (bukan hanya user yang login)
        $query = DB::table('schedules as s')
            ->join('shifts as sh', 's.shift_id', '=', 'sh.id')
            ->join('users as u', 's.user_id', '=', 'u.id') // JOIN dengan tabel users
            ->orderBy('s.schedule_date', 'asc')
            ->select(
                's.id', 
                's.schedule_date', 
                'sh.shift_name', 
                'sh.start_time', 
                'sh.end_time',
                'u.nama_lengkap as perawat_nama', // Ambil nama perawat
                's.user_id'
            );
        
        // HANYA filter jika user memilih tanggal
       if ($startDate && $endDate) {
            $query->whereBetween('s.schedule_date', [$startDate, $endDate]);

            $formattedStart = Carbon::parse($startDate)->locale('id')->isoFormat('DD MMMM YYYY');
            $formattedEnd   = Carbon::parse($endDate)->locale('id')->isoFormat('DD MMMM YYYY');

            $headerTitle = "Jadwal Semua Perawat ($formattedStart - $formattedEnd)";
        } else {
            $headerTitle = "Jadwal Semua Perawat";
        }

        
        $jadwal_data = $query->get()
            ->map(function($item) use ($user_id) {
                return [
                    'id' => $item->id,
                    'tanggal' => date('d/m/Y', strtotime($item->schedule_date)),
                    'shift' => $item->shift_name,
                    'waktu' => date('H:i', strtotime($item->start_time)) . '-' . date('H:i', strtotime($item->end_time)),
                    'perawat_nama' => $item->perawat_nama,
                    'is_mine' => $item->user_id == $user_id // Tandai apakah jadwal milik user yang login
                ];
            });

       return view('perawat.dashboard', compact(
            'nama_lengkap',
            'total_requests',
            'jadwal_data',
            'headerTitle',
            'startDate',
            'endDate'
        ));
    }

public function pengajuan()
{
    $user_id = Auth::id();
    $nama_lengkap = Auth::user()->nama_lengkap;

    // Hitung total request yang menunggu (dari kedua tabel)
    $total_requests_old = DB::table('requests')
        ->where('user_id', $user_id)
        ->where('request_status', 'Menunggu')
        ->count();
    
    $total_requests_new = DB::table('schedule_requests')
        ->where('user_id', $user_id)
        ->where('request_status', 'Menunggu Persetujuan Kepala Perawat')
        ->count();
    
    $total_requests = $total_requests_old + $total_requests_new;

    // Ambil data dari tabel LAMA (requests)
    $requests_old = DB::table('requests as r')
        ->join('schedules as s', 'r.schedule_id', '=', 's.id')
        ->join('shifts as sh', 's.shift_id', '=', 'sh.id')
        ->where('r.user_id', $user_id)
        ->select(
            'r.id',
            'r.request_reason', 
            'r.request_status', 
            'r.created_at', 
            'r.approved_by_kepala_perawat',
            'r.approved_by_direktur',
            'r.proof_file',
            's.schedule_date', 
            'sh.start_time', 
            'sh.end_time',
            DB::raw("'old' as source")
        )
        ->get();

    // Ambil data dari tabel BARU (schedule_requests)
    $requests_new = DB::table('schedule_requests')
        ->where('user_id', $user_id)
        ->select(
            'id',
            DB::raw("NULL as request_reason"), // 🔥 INI YANG FIX
            'request_status',
            'created_at',
            'approved_by_kepala_perawat',
            DB::raw("NULL as approved_by_direktur"),
            DB::raw("NULL as proof_file"),
            'schedule_date',
            DB::raw("CASE 
                WHEN shift_id = 'AP' THEN '07:00:00'
                WHEN shift_id = 'S1' THEN '08:00:00'
                WHEN shift_id = 'S' THEN '13:00:00'
                WHEN shift_id = 'B' THEN '14:00:00'
                ELSE '08:00:00'
            END as start_time"),
            DB::raw("CASE 
                WHEN shift_id = 'AP' THEN '14:00:00'
                WHEN shift_id = 'S1' THEN '15:00:00'
                WHEN shift_id = 'S' THEN '17:00:00'
                WHEN shift_id = 'B' THEN '21:00:00'
                ELSE '16:00:00'
            END as end_time"),
            DB::raw("'new' as source")
        )
        ->get();


    // Gabungkan kedua koleksi dan urutkan berdasarkan created_at
    $requests = $requests_old->concat($requests_new)->sortByDesc('created_at');

    return view('perawat.pengajuan', compact('nama_lengkap', 'total_requests', 'requests'));
}

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $user_id = Auth::id();
        
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'profile_' . $user_id . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            $oldPhoto = DB::table('users')->where('id', $user_id)->value('photo');
            if ($oldPhoto && file_exists(public_path('asset/profiles/' . $oldPhoto))) {
                unlink(public_path('asset/profiles/' . $oldPhoto));
            }
            
            $file->move(public_path('asset/profiles'), $filename);
            
            DB::table('users')
                ->where('id', $user_id)
                ->update(['photo' => $filename]);
        }
        
        return redirect()->route('perawat.dashboard')->with('success', 'Foto profil berhasil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();
        
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
        }
        
        DB::table('users')
            ->where('id', $user->id)
            ->update(['password' => Hash::make($request->new_password)]);
        
        return redirect()->route('perawat.dashboard')->with('success', 'Password berhasil diperbarui');
    }

    /**
     * Cetak Surat Cuti (Perawat)
     */
    public function cetakSuratCuti($id)
    {
        $request = \App\Models\RequestModel::with(['user', 'schedule.shift'])->findOrFail($id);

        // Validasi: hanya bisa cetak surat milik sendiri
        if ($request->user_id !== Auth::id()) {
            return redirect()->route('perawat.pengajuan')->with('error', 'Anda tidak memiliki akses untuk mencetak surat ini!');
        }

        // Validasi: harus sudah disetujui keduanya
        if ($request->approved_by_kepala_perawat !== 'disetujui' || $request->approved_by_direktur !== 'disetujui') {
            return redirect()->route('perawat.pengajuan')->with('error', 'Surat cuti hanya bisa dicetak jika sudah disetujui Kepala Perawat dan Direktur!');
        }

        // Generate PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('kepegawaian.surat_cuti', compact('request'));
        return $pdf->download('Surat_Cuti_' . $request->user->nama_lengkap . '.pdf');
    }

  public function storeRequestJadwal(Request $request)
{
    // Validasi input
    $request->validate([
        'schedule_date' => 'required|date',
        'shift_id' => 'required|string',
        
    ]);

    // Ambil data user yang login
    $userId = Auth::id();

    // Data yang akan disimpan
    $data = [
        'user_id' => $userId,
        'schedule_date' => $request->schedule_date,
        'shift_id' => $request->shift_id,
        'request_status' => 'Menunggu Persetujuan Kepala Perawat',
        'approved_by_kepala_perawat' => 'menunggu',
        'created_at' => now(),
        'updated_at' => now()
    ];

    // Insert ke database
    DB::table('schedule_requests')->insert($data);

    return redirect()->route('perawat.pengajuan')
        ->with('success', 'Pengajuan berhasil dikirim!');
}

public function submitAjukan(Request $request)
{
    // Validasi input
    $validated = $request->validate([
        'schedule_id' => 'required',
        'category' => 'required',
        'reason' => 'required|string|max:500',
        'surat_dokter' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
    ]);

    $userId = Auth::id();

    // Upload file jika kategori sakit
    $filePath = null;
    if ($request->category === 'sakit' && $request->hasFile('surat_dokter')) {
        $file = $request->file('surat_dokter');
        $filename = 'surat_dokter_' . $userId . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('asset/surat_dokter'), $filename);
        $filePath = $filename;
    }

    // Simpan ke tabel requests
    DB::table('requests')->insert([
        'user_id' => $userId,
        'schedule_id' => $request->schedule_id,
        'request_reason' => $request->reason,
        'proof_file' => $filePath,
        'request_status' => 'Menunggu',
        'approved_by_kepala_perawat' => 'pending',    // Sesuai ENUM: pending/disetujui/ditolak
        'approved_by_direktur' => 'menunggu',         // Sesuai ENUM: menunggu/disetujui/ditolak
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return redirect()->route('perawat.dashboard')->with('success', 'Pengajuan perubahan jadwal berhasil dikirim!');
}
}