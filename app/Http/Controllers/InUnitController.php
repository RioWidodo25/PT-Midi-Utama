<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class InUnitController extends Controller
{
    public function index()
    {
        return Inertia::render('InUnit/Index');
    }

    public function scan(Request $request)
    {
        $request->validate([
            'scan_code' => 'required|string',
        ]);

        // Cek apakah SPJ sudah masuk DC (cek semua trip dengan no_spj yang sama)
        $spjMasukDc = \App\Models\VehicleTrip::where('no_spj', 'LIKE', $request->scan_code . '%')
            ->whereNotNull('masuk_dc')
            ->first();

        if ($spjMasukDc) {
            return response()->json([
                'success' => false,
                'message' => 'SPJ ini sudah masuk DC. Tidak bisa scan lagi.'
            ], 403);
        }

        // Cari data SPJ dari admin (yang scan_keluar_dc ada)
        $masterTrip = \App\Models\VehicleTrip::where('no_spj', 'LIKE', $request->scan_code . '%')
            ->whereNotNull('scan_keluar_dc')
            ->first();

        if (!$masterTrip) {
            return response()->json([
                'success' => false,
                'message' => 'Data SPJ tidak ditemukan di sistem'
            ], 404);
        }

        // Cek apakah user ini sudah pernah scan In Unit untuk SPJ ini
        $userTrip = \App\Models\VehicleTrip::where('no_spj', $masterTrip->no_spj)
            ->where('user_nik', auth()->user()->nik)
            ->whereNotNull('jam_sampai_toko')
            ->first();

        if ($userTrip) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan scan In Unit untuk SPJ ini'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'no_spj' => $masterTrip->no_spj,
                'nopol' => $masterTrip->nopol,
                'km' => null,
                'kode_toko' => $masterTrip->kode_toko ?? '',
                'nama_toko' => $masterTrip->nama_toko ?? '',
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'scan_code' => 'required|string',
            'noSpj' => 'required|string',
            'kodeStore' => 'required|string',
            'namaStore' => 'required|string',
            'noPolisi' => 'required|string',
            'tanggal' => 'required|date',
            'hari' => 'required|string',
            'jam' => 'required|string',
            'km' => 'required|numeric',
        ]);

        // Cari master trip (data dari admin)
        $masterTrip = \App\Models\VehicleTrip::where('no_spj', $request->noSpj)
            ->whereNotNull('scan_keluar_dc')
            ->whereNull('user_nik')
            ->first();

        if (!$masterTrip) {
            return back()->withErrors(['message' => 'Data SPJ tidak ditemukan']);
        }

        // Buat record baru untuk user ini
        \App\Models\VehicleTrip::create([
            'no_spj' => $request->noSpj,
            'user_nik' => auth()->user()->nik,
            'user_name' => auth()->user()->name,
            'nopol' => $request->noPolisi,
            'km' => $masterTrip->km, // KM awal dari master
            'scan_keluar_dc' => $masterTrip->scan_keluar_dc,
            'kode_toko' => $request->kodeStore,
            'nama_toko' => $request->namaStore,
            'jam_sampai_toko' => $request->tanggal . ' ' . $request->jam,
            'km_toko' => $request->km,
        ]);

        return redirect()->back()->with('success', 'Data berhasil disimpan');
    }
}
