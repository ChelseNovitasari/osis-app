<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OsisMember;
use App\Models\OsisEvent;
use App\Models\OsisSchedule;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Ambil Total Data
        $totalMembers = OsisMember::count();
        $totalEvents  = OsisEvent::count();
        $totalSchedules  = OsisSchedule::count();

        // 2. Ambil Hari Ini dalam Format Bahasa Inggris (misal: 'Monday', 'Tuesday')
        $todayName = Carbon::now()->format('l');

        // 3. Ambil Jadwal Piket Hari Ini
        $todaySchedules = OsisSchedule::where('day', $todayName)->get();

        return view('home', compact('totalMembers', 'totalEvents', 'totalSchedules', 'todaySchedules', 'todayName'));
    }
}
