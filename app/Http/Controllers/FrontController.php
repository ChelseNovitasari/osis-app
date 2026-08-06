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

    // Menampilkan SELURUH dokumentasi kegiatan 
    public function eventsDok()
    {
        // Ambil seluruh data event dengan paginasi (misal 9 data per halaman)
        $events = OsisEvent::latest()->paginate(9);

        return view('front.events-dok', compact('events'));
    }

    public function showEvent($id)
    {
        // Ambil event beserta relasi sekbid/departemen-nya
        $event = OsisEvent::with('OsisDepartement')->findOrFail($id);

        return view('front.event-detail', compact('event'));
    }
}
