<?php

namespace App\Http\Controllers;

use App\Models\VehicleTrip;
use Inertia\Inertia;

class TrackingController extends Controller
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

        return Inertia::render('Tracking/Index', [
            'user' => auth()->user(),
            'trackingList' => $trackingList,
        ]);
    }
}
