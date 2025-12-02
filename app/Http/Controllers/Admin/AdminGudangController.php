<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleTrip;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminGudangController extends Controller
{
    public function index()
    {
        // Ambil semua data trips (master dari admin + data user)
        // Urutkan berdasarkan no_spj, lalu prioritaskan master (user_nik NULL) di atas
        $trips = VehicleTrip::orderBy('no_spj', 'asc')
            ->orderByRaw('CASE WHEN user_nik IS NULL THEN 0 ELSE 1 END')
            ->orderBy('scan_keluar_dc', 'desc')
            ->get();

        return Inertia::render('Admin/Gudang/Index', [
            'user' => auth()->user(),
            'trips' => $trips,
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

        return redirect()->route('admin.gudang.index')->with('success', 'Data kendaraan berhasil disimpan');
    }

    public function update(Request $request, $id)
    {
        $trip = VehicleTrip::findOrFail($id);

        $request->validate([
            'nopol' => 'required|string',
            'km' => 'required|numeric',
            'tanggal' => 'required|date',
            'jam' => 'required|string',
            'masuk_dc' => 'nullable|date',
        ]);

        // Combine date and time to create scan_keluar_dc timestamp
        $scanKeluarDc = $request->tanggal . ' ' . $request->jam . ':00';

        $updateData = [
            'nopol' => $request->nopol,
            'km' => $request->km,
            'scan_keluar_dc' => $scanKeluarDc,
        ];

        // Jika admin mengisi waktu masuk DC, update field masuk_dc
        // Update SEMUA record dengan no_spj yang sama
        if ($request->masuk_dc) {
            $updateData['masuk_dc'] = $request->masuk_dc;
            
            // Update semua trips dengan no_spj yang sama
            VehicleTrip::where('no_spj', $trip->no_spj)
                ->update(['masuk_dc' => $request->masuk_dc]);
        }

        $trip->update($updateData);

        return redirect()->route('admin.gudang.index')->with('success', 'Data kendaraan berhasil diupdate');
    }

    public function destroy($id)
    {
        $trip = VehicleTrip::findOrFail($id);
        $trip->delete();

        return redirect()->route('admin.gudang.index')->with('success', 'Data kendaraan berhasil dihapus');
    }

    public function reset()
    {
        // Delete all vehicle trips
        VehicleTrip::query()->delete();

        return redirect()->route('admin.gudang.index')->with('success', 'Semua data SPJ berhasil dihapus');
    }
}
