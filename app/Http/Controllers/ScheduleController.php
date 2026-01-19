<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Shift;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    /**
     * Tampilkan halaman kelola jadwal
     */
    public function index()
    {
        $schedules = Schedule::with(['user', 'shift'])
            ->orderBy('schedule_date', 'desc')
            ->get();

        $perawat = User::where('posisi', 'perawat')->get();
        $shifts = Shift::all();

        return view('admin.kelola_jadwal', compact('schedules', 'perawat', 'shifts'));
    }

    /**
     * Simpan jadwal baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'perawat_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'shift_id' => 'required|exists:shifts,id',
        ]);

        try {
            // Cek apakah sudah ada jadwal untuk perawat di tanggal dan shift yang sama
            $exists = Schedule::where('user_id', $request->perawat_id)
                ->where('schedule_date', $request->tanggal)
                ->where('shift_id', $request->shift_id)
                ->exists();

            if ($exists) {
                return redirect()->route('admin.kelola.jadwal')
                    ->with('error', 'Perawat sudah memiliki jadwal pada tanggal dan shift tersebut');
            }

            Schedule::create([
                'user_id' => $request->perawat_id,
                'schedule_date' => $request->tanggal,
                'shift_id' => $request->shift_id,
            ]);

            return redirect()->route('admin.kelola.jadwal')
                ->with('success', 'Jadwal berhasil ditambahkan');

        } catch (\Exception $e) {
            return redirect()->route('admin.kelola.jadwal')
                ->with('error', 'Gagal menambahkan jadwal: ' . $e->getMessage());
        }
    }

    /**
     * Update jadwal
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'perawat_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'shift_id' => 'required|exists:shifts,id',
        ]);

        try {
            $schedule = Schedule::findOrFail($id);

            // Cek duplikasi kecuali untuk jadwal yang sedang diedit
            $exists = Schedule::where('user_id', $request->perawat_id)
                ->where('schedule_date', $request->tanggal)
                ->where('shift_id', $request->shift_id)
                ->where('id', '!=', $id)
                ->exists();

            if ($exists) {
                return redirect()->route('admin.kelola.jadwal')
                    ->with('error', 'Perawat sudah memiliki jadwal pada tanggal dan shift tersebut');
            }

            $schedule->update([
                'user_id' => $request->perawat_id,
                'schedule_date' => $request->tanggal,
                'shift_id' => $request->shift_id,
            ]);

            return redirect()->route('admin.kelola.jadwal')
                ->with('success', 'Jadwal berhasil diperbarui');

        } catch (\Exception $e) {
            return redirect()->route('admin.kelola.jadwal')
                ->with('error', 'Gagal memperbarui jadwal: ' . $e->getMessage());
        }
    }

    /**
     * Hapus jadwal
     */
    public function destroy($id)
    {
        try {
            $schedule = Schedule::findOrFail($id);
            $schedule->delete();

            return redirect()->route('admin.kelola.jadwal')
                ->with('success', 'Jadwal berhasil dihapus');

        } catch (\Exception $e) {
            return redirect()->route('admin.kelola.jadwal')
                ->with('error', 'Gagal menghapus jadwal: ' . $e->getMessage());
        }
    }
}