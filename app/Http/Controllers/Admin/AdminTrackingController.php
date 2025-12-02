<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleTrip;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminTrackingController extends Controller
{
    public function index()
    {
        // Get all trips with SPJ (unique SPJ numbers)
        $trips = VehicleTrip::whereNotNull('no_spj')
            ->orderBy('no_spj', 'desc')
            ->orderBy('scan_keluar_dc', 'desc')
            ->get();

        // Group and format data for tracking display
        $trackingList = [];
        $processedSpj = [];

        foreach ($trips as $trip) {
            // Skip if we've already processed this SPJ
            if (in_array($trip->no_spj, $processedSpj)) {
                continue;
            }
            $processedSpj[] = $trip->no_spj;

            // Get all trips for this SPJ
            $allTripsForSpj = VehicleTrip::where('no_spj', $trip->no_spj)
                ->orderBy('jam_sampai_toko', 'asc')
                ->get();

            // Find master trip (the first one with scan_keluar_dc and no user_nik)
            $masterTrip = $allTripsForSpj->firstWhere(function ($t) {
                return $t->scan_keluar_dc && !$t->user_nik;
            }) ?? $allTripsForSpj->first();

            // Get all user trips with toko scans
            $userTrips = $allTripsForSpj->filter(function ($t) {
                return $t->user_nik && $t->kode_toko;
            })->values();

            // Build timeline from user trips
            $timeline = [];
            foreach ($userTrips as $userTrip) {
                $timeline[] = [
                    'kode_toko' => $userTrip->kode_toko,
                    'nama_toko' => $userTrip->nama_toko,
                    'jam_sampai_toko' => $userTrip->jam_sampai_toko,
                    'jam_berangkat_toko' => $userTrip->jam_berangkat_toko,
                    'km_toko' => $userTrip->km_toko,
                    'user_name' => $userTrip->user_name,
                ];
            }

            // Determine status
            $status = 'Dalam Perjalanan';
            $masukDc = null;
            
            // Check if any trip in this SPJ has masuk_dc set
            $masukDcTrip = $allTripsForSpj->firstWhere(function ($t) {
                return $t->masuk_dc;
            });
            
            if ($masukDcTrip) {
                $status = 'Selesai';
                $masukDc = $masukDcTrip->masuk_dc;
            }

            $trackingList[] = [
                'no_spj' => $trip->no_spj,
                'nopol' => $masterTrip->nopol,
                'km' => $masterTrip->km,
                'scan_keluar_dc' => $masterTrip->scan_keluar_dc,
                'masuk_dc' => $masukDc,
                'status' => $status,
                'timeline' => $timeline,
            ];
        }

        return Inertia::render('Admin/Tracking/Index', [
            'user' => auth()->user(),
            'trackingList' => $trackingList,
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'spj' => 'required|string'
        ]);

        $spj = $request->spj;

        // Get all trips with this SPJ number
        $trips = VehicleTrip::where('no_spj', 'LIKE', $spj . '%')
            ->orderBy('jam_sampai_toko', 'asc')
            ->get();

        if ($trips->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'SPJ tidak ditemukan'
            ]);
        }

        // Get master trip (data dari admin)
        $masterTrip = $trips->firstWhere('user_nik', null);
        
        // Get user trips (yang sudah scan)
        $userTrips = $trips->filter(function($trip) {
            return $trip->user_nik !== null && $trip->kode_toko !== null;
        })->sortBy('jam_sampai_toko');

        // Determine status
        $status = 'Dalam Perjalanan';
        $masukDc = null;
        
        if ($userTrips->isNotEmpty()) {
            $lastTrip = $userTrips->last();
            $masukDc = $lastTrip->masuk_dc;
            
            if ($masukDc) {
                $status = 'Selesai';
            }
        }

        // Build timeline
        $timeline = $userTrips->map(function($trip) {
            return [
                'kode_toko' => $trip->kode_toko,
                'nama_toko' => $trip->nama_toko,
                'jam_sampai_toko' => $trip->jam_sampai_toko,
                'jam_berangkat_toko' => $trip->jam_berangkat_toko,
                'km_toko' => $trip->km_toko,
                'user_name' => $trip->user_name,
                'user_nik' => $trip->user_nik,
            ];
        })->values()->toArray();

        return response()->json([
            'success' => true,
            'data' => [
                'no_spj' => $masterTrip->no_spj ?? $trips->first()->no_spj,
                'nopol' => $masterTrip->nopol ?? $trips->first()->nopol,
                'km' => $masterTrip->km ?? $trips->first()->km,
                'scan_keluar_dc' => $masterTrip->scan_keluar_dc ?? $trips->first()->scan_keluar_dc,
                'masuk_dc' => $masukDc,
                'status' => $status,
                'timeline' => $timeline
            ]
        ]);
    }
}
