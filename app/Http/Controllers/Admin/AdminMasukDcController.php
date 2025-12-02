<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminMasukDcController extends Controller
{
    public function index()
    {
        $trips = \App\Models\VehicleTrip::orderBy('created_at', 'desc')->get();

        return Inertia::render('Admin/MasukDc/Index', [
            'trips' => $trips,
            'user' => auth()->user()
        ]);
    }
}
