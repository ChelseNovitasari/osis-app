<?php

namespace App\Http\Controllers;

use App\Models\OsisEvent;
use App\Models\OsisSchedule;
use Carbon\Carbon;

class FrontController extends Controller
{
    public function index()
    {
        // Ambil event terbaru & jadwal piket hari ini untuk ditampilkan di landing page
        $todayName = Carbon::now()->format('l');
        $todaySchedules = OsisSchedule::where('day', $todayName)->get();
        $upcomingEvents = OsisEvent::latest()->take(3)->get();

        return view('front.index', compact('todaySchedules', 'todayName', 'upcomingEvents'));
    }
}
