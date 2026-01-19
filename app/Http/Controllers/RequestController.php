<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Request as RequestModel;
use App\Models\Schedule;

class RequestController extends Controller
{
    // 🟢 PERAWAT - kirim request jadwal
    public function storeJadwal(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'shift_id' => 'required',
            'ruangan' => 'required'
        ]);

        RequestModel::create([
            'user_id' => auth()->id(),
            'request_type' => 'jadwal',
            'tanggal' => $request->tanggal,
            'shift_id' => $request->shift_id,
            'ruangan' => $request->ruangan,
            'keterangan' => $request->keterangan,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Request jadwal berhasil dikirim');
    }

    // 🟢 KEPALA PERAWAT - approve
    public function approveJadwal($id)
    {
        $request = RequestModel::findOrFail($id);

        Schedule::create([
            'perawat_id' => $request->user_id,
            'tanggal' => $request->tanggal,
            'shift_id' => $request->shift_id,
            'ruangan' => $request->ruangan
        ]);

        $request->update(['status' => 'approved']);

        return back()->with('success', 'Request jadwal disetujui');
    }

    // 🔴 KEPALA PERAWAT - reject
    public function rejectJadwal($id)
    {
        RequestModel::where('id', $id)
            ->update(['status' => 'rejected']);

        return back()->with('error', 'Request ditolak');
    }
}
