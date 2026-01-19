<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\RequestModel;
use App\Models\Schedule;
use App\Models\Shift;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class KepegawaianController extends Controller
{
    /**
     * Dashboard Kepegawaian - Daftar Perawat
     */
    public function dashboard()
    {
        $perawat = User::whereIn('posisi', ['perawat'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Statistik
        $totalPerawat = $perawat->count();
        $perawatAktif = $perawat->where('status_aktif', 'aktif')->count();
        $perawatTidakAktif = $perawat->where('status_aktif', 'tidak aktif')->count();

        return view('kepegawaian.dashboard', compact('perawat', 'totalPerawat', 'perawatAktif', 'perawatTidakAktif'));
    }

    /**
     * Simpan Perawat Baru
     */
    public function storePerawat(Request $request)
{
    $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'nip' => 'required|string|max:50|unique:users,nip',
        'nik' => 'nullable|string|max:50',
        'tanggal_lahir' => 'required|date',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'gol_darah' => 'nullable|string|max:5',
        'agama' => 'nullable|string|max:50',
        'alamat' => 'required|string',
        'kabupaten' => 'nullable|string|max:100',
        'no_telepon' => 'required|string|max:20',
        'email' => 'nullable|email|max:100',
        'pendidikan' => 'required|string|max:50',
        'jenis_perawat' => 'required|in:perawat umum,perawat gigi',
        'tanggal_masuk' => 'nullable|date',
        'status_aktif' => 'required|in:aktif,tidak aktif',
    ]);

    
    $username = $request->nip;
    
    
    $password = Hash::make('unimus*1');

    User::create([
        'nama_lengkap' => $request->nama_lengkap,
        'username' => $username,  
        'password' => $password,
        'posisi' => 'perawat',
        'nip' => $request->nip,
        'nik' => $request->nik,
        'tanggal_lahir' => $request->tanggal_lahir,
        'jenis_kelamin' => $request->jenis_kelamin,
        'gol_darah' => $request->gol_darah,
        'agama' => $request->agama,
        'alamat' => $request->alamat,
        'kabupaten' => $request->kabupaten,
        'no_telepon' => $request->no_telepon,
        'email' => $request->email,
        'pendidikan' => $request->pendidikan,
        'jenis_perawat' => $request->jenis_perawat,
        'tanggal_masuk' => $request->tanggal_masuk,
        'status_aktif' => $request->status_aktif,
    ]);

    return redirect()->route('kepegawaian.dashboard')->with('success', 'Perawat berhasil ditambahkan!');
}

    /**
     * Edit Perawat
     */
    public function editPerawat($id)
    {
        $perawat = User::findOrFail($id);
        return view('kepegawaian.edit_perawat', compact('perawat'));
    }

    /**
     * Update Perawat
     */
    public function updatePerawat(Request $request, $id)
    {
        $perawat = User::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nip' => 'required|string|max:50|unique:users,nip,' . $id,
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'pendidikan' => 'required|string|max:50',
            'jenis_perawat' => 'required|in:perawat umum,perawat gigi',
            'tanggal_masuk' => 'required|date',
            'status_aktif' => 'required|in:aktif,tidak aktif',
        ]);

        $perawat->update([
            'nama_lengkap' => $request->nama_lengkap,
            'nip' => $request->nip,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
            'pendidikan' => $request->pendidikan,
            'jenis_perawat' => $request->jenis_perawat,
            'tanggal_masuk' => $request->tanggal_masuk,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()->route('kepegawaian.dashboard')->with('success', 'Data perawat berhasil diupdate!');
    }

    /**
     * Detail Perawat (dengan file upload)
     */
    public function detailPerawat($id)
    {
        $perawat = User::findOrFail($id);
        return view('kepegawaian.detail_perawat', compact('perawat'));
    }

    /**
     * Upload File Dokumen Perawat
     */
    /**
 * Upload File Dokumen Perawat
 */
    public function uploadFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx|max:5120', // ✅ Hanya PDF dan Word
            'nama_file' => 'required|string|max:255',
        ]);

        $perawat = User::findOrFail($id);

        // Upload file
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('dokumen_perawat', $fileName, 'public');

        // Simpan info file ke database (array JSON)
        $files = json_decode($perawat->dokumen_files, true) ?? [];
        $files[] = [
            'nama' => $request->nama_file,
            'path' => $filePath,
            'original_name' => $file->getClientOriginalName(),
            'uploaded_at' => now()->format('Y-m-d H:i:s')
        ];

        $perawat->dokumen_files = json_encode($files);
        $perawat->save();

        return redirect()->route('kepegawaian.detail', $id)->with('success', 'File berhasil diupload!');
    }

    /**
     * Hapus File Dokumen
     */
    public function deleteFile($id, $fileIndex)
    {
        $perawat = User::findOrFail($id);
        $files = json_decode($perawat->dokumen_files, true) ?? [];

        if (isset($files[$fileIndex])) {
            // Hapus file dari storage
            Storage::disk('public')->delete($files[$fileIndex]['path']);
            
            // Hapus dari array
            unset($files[$fileIndex]);
            $files = array_values($files); // Re-index array

            $perawat->dokumen_files = json_encode($files);
            $perawat->save();
        }

        return redirect()->route('kepegawaian.detail', $id)->with('success', 'File berhasil dihapus!');
    }

    /**
     * Update Status Perawat
     */
    public function updateStatus(Request $request, $id)
    {
        $perawat = User::findOrFail($id);
        $perawat->status_aktif = $request->status_aktif;
        $perawat->save();

        return redirect()->route('kepegawaian.dashboard')->with('success', 'Status perawat berhasil diubah!');
    }

    /**
     * Hapus Perawat
     */
    public function deletePerawat($id)
    {
        $perawat = User::findOrFail($id);
        
        // Hapus semua file dokumen
        $files = json_decode($perawat->dokumen_files, true) ?? [];
        foreach ($files as $file) {
            Storage::disk('public')->delete($file['path']);
        }
        
        $perawat->delete();

        return redirect()->route('kepegawaian.dashboard')->with('success', 'Perawat berhasil dihapus!');
    }

    /**
     * Halaman Jadwal Semua Perawat
     */
    public function jadwal(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate   = $request->query('end_date');

        $query = Schedule::join('users', 'schedules.user_id', '=', 'users.id')
            ->join('shifts', 'schedules.shift_id', '=', 'shifts.id')
            ->select(
                'schedules.*',
                'users.nama_lengkap',
                'users.nip',
                'users.jenis_perawat',
                'shifts.shift_name',
                'shifts.start_time',
                'shifts.end_time'
            );

            if ($startDate && $endDate) {
                $query->whereBetween('schedules.schedule_date', [$startDate, $endDate]);
            }


        $schedules = $query->orderBy('schedules.schedule_date', 'desc')->get();

        return view('kepegawaian.jadwal', compact(
            'schedules',
            'startDate',
            'endDate'
        ));

    }

    public function pengajuan()
    {
        $requests = RequestModel::with(['user', 'schedule.shift'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('kepegawaian.pengajuan', compact('requests'));
    }

    /**
     * Proses Cetak Surat (simpan data TTD & info surat)
     */
    public function cetakSuratProcess(Request $request)
    {
        $request->validate([
            'request_id' => 'required|exists:requests,id',
            'nomor_surat' => 'required|string|max:100',
            'kode_bpjs' => 'nullable|string|max:50',
            'ttd_kepala_perawat' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'ttd_direktur' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload TTD
        $ttdKepalaPath = $request->file('ttd_kepala_perawat')->store('ttd', 'public');
        $ttdDirekturPath = $request->file('ttd_direktur')->store('ttd', 'public');

        // Update data request
        $requestData = RequestModel::findOrFail($request->request_id);
        $requestData->nomor_surat = $request->nomor_surat;
        $requestData->kode_bpjs = $request->kode_bpjs;
        $requestData->ttd_kepala_perawat = $ttdKepalaPath;
        $requestData->ttd_direktur = $ttdDirekturPath;
        $requestData->save();

        // Generate PDF
        return $this->cetakSuratCuti($request->request_id);
    }

    /**
     * Generate PDF Surat Cuti
     */
    public function cetakSuratCuti($id)
    {
        $request = RequestModel::with(['user', 'schedule.shift'])->findOrFail($id);

        // Pastikan sudah disetujui keduanya
        if ($request->approved_by_kepala_perawat !== 'disetujui' || $request->approved_by_direktur !== 'disetujui') {
            return redirect()->back()->with('error', 'Surat cuti hanya bisa dicetak jika sudah disetujui Kepala Perawat dan Direktur!');
        }

        $pdf = Pdf::loadView('kepegawaian.surat_cuti', compact('request'));
        return $pdf->download('Surat_Cuti_' . $request->user->nama_lengkap . '.pdf');
    }

    /**
     * Halaman Rekap Kehadiran Perawat
     */
    public function rekapKehadiran()
    {
        $perawat = User::where('posisi', 'perawat')->get();
        
        return view('kepegawaian.rekap_kehadiran', compact('perawat'));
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
