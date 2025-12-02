<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(): Response
    {
        // Dummy data branches - nanti bisa diganti dengan data dari database
        $branches = [
            ['code' => 'SCZ1', 'name' => 'BRANCH BEKASI'],
            ['code' => 'SCZ2', 'name' => 'BRANCH JAKARTA'],
            ['code' => 'SCZ3', 'name' => 'BRANCH BANDUNG'],
            ['code' => 'SCZ4', 'name' => 'BRANCH SURABAYA'],
            ['code' => 'SCZ5', 'name' => 'BRANCH MEDAN'],
        ];

        // Ambil data yang sudah Out Unit (jam_berangkat_toko sudah terisi)
        // Report menampilkan semua kendaraan yang sudah keluar dari toko
        // Urutkan berdasarkan no_spj dan scan_keluar_dc untuk grouping
        $trips = \App\Models\VehicleTrip::whereNotNull('jam_berangkat_toko')
            ->orderBy('no_spj', 'asc')
            ->orderBy('scan_keluar_dc', 'desc')
            ->get();

        return Inertia::render('Report/Index', [
            'user' => [
                'name' => auth()->user()->name,
                'nik' => auth()->user()->nik,
            ],
            'branches' => $branches,
            'trips' => $trips,
        ]);
    }

    public function getData(Request $request)
    {
        // Validasi input
        $request->validate([
            'branch' => 'required|string',
            'periode' => 'required|string',
        ]);

        // Di sini Anda bisa menambahkan logic untuk:
        // 1. Query database berdasarkan branch dan periode
        // 2. Generate report data
        // 3. Return data dalam format JSON
        
        // Contoh dummy data
        $reportData = [
            'branch' => $request->branch,
            'periode' => $request->periode,
            'data' => [
                // Data report di sini
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $reportData
        ]);
    }

    public function exportExcel(Request $request)
    {
        // Implementasi export ke Excel
        // Anda bisa menggunakan package seperti Laravel Excel
        
        return response()->json([
            'success' => true,
            'message' => 'Export Excel berhasil'
        ]);
    }

    public function exportPDF(Request $request)
    {
        // Implementasi export ke PDF
        // Anda bisa menggunakan package seperti DomPDF atau TCPDF
        
        return response()->json([
            'success' => true,
            'message' => 'Export PDF berhasil'
        ]);
    }

    public function reset()
    {
        try {
            // Hapus semua data vehicle_trips yang dibuat dari halaman Gudang
            \App\Models\VehicleTrip::query()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Semua data berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
