<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class OutUnitController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('OutUnit/Index', [
            'user' => [
                'name' => 'AKHMAD MAULANA',
            ],
        ]);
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

        // Cari trip user ini yang sudah In Unit (ada jam_sampai_toko)
        $userTrip = \App\Models\VehicleTrip::where('no_spj', 'LIKE', $request->scan_code . '%')
            ->where('user_nik', auth()->user()->nik)
            ->whereNotNull('jam_sampai_toko')
            ->whereNull('jam_berangkat_toko')
            ->first();

        if (!$userTrip) {
            return response()->json([
                'success' => false,
                'message' => 'Data In Unit tidak ditemukan. Lakukan scan In Unit terlebih dahulu.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'no_spj' => $userTrip->no_spj,
                'nopol' => $userTrip->nopol,
                'km' => $userTrip->km_toko,
                'kode_toko' => $userTrip->kode_toko,
                'nama_toko' => $userTrip->nama_toko ?? '',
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

        // Cari trip user ini yang sudah In Unit
        $userTrip = \App\Models\VehicleTrip::where('no_spj', $request->noSpj)
            ->where('user_nik', auth()->user()->nik)
            ->whereNotNull('jam_sampai_toko')
            ->first();

        if (!$userTrip) {
            return back()->withErrors(['message' => 'Data In Unit tidak ditemukan']);
        }

        // Update jam berangkat dari toko
        $userTrip->update([
            'jam_berangkat_toko' => $request->tanggal . ' ' . $request->jam,
        ]);

        return redirect()->back()->with('success', 'Data berhasil disimpan');
    }
}
