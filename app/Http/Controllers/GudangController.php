<?php

namespace App\Http\Controllers;

use App\Models\VehicleTrip;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GudangController extends Controller
{
    public function index()
    {
        // Ambil semua data vehicle_trips yang aktif, urutkan berdasarkan yang terbaru
        $trips = VehicleTrip::orderBy('scan_keluar_dc', 'desc')->get();

        return Inertia::render('Gudang/Index', [
            'user' => [
                'name' => 'Admin User', // TODO: Replace with actual authenticated user
            ],
            'trips' => $trips,
        ]);
    }

    public function scan(Request $request)
    {
        $request->validate([
            'scan_code' => 'required|string',
        ]);

        $scanCode = $request->scan_code;

        // Check if NO SPJ already exists (exact or prefix match)
        $exists = VehicleTrip::where('no_spj', 'LIKE', $scanCode . '%')->exists();

        return response()->json([
            'exists' => $exists,
            'message' => $exists 
                ? 'NO SPJ sudah terdaftar' 
                : 'NO SPJ tersedia',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_spj' => 'required|string|unique:vehicle_trips,no_spj',
            'nopol' => 'required|string',
            'km' => 'required|numeric',
            'tanggal' => 'required|date',
            'jam' => 'required|string',
        ]);

        // Combine date and time to create scan_keluar_dc timestamp
        $scanKeluarDc = $request->tanggal . ' ' . $request->jam . ':00';

        VehicleTrip::create([
            'no_spj' => $request->no_spj,
            'nopol' => $request->nopol,
            'km' => $request->km,
            'scan_keluar_dc' => $scanKeluarDc,
            // Other fields will be filled later at store (In Unit / Out Unit)
            'kode_toko' => null,
            'nama_toko' => null,
            'jam_sampai_toko' => null,
            'km_toko' => null,
            'jam_berangkat_toko' => null,
            'masuk_dc' => null,
        ]);

        return redirect()->back()->with('success', 'Data kendaraan berhasil disimpan');
    }
}
