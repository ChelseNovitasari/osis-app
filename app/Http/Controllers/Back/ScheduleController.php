<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\OsisSchedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedules = OsisSchedule::latest()->get();
        return view('back.schedule.index', compact('schedules'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back.schedule.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_name' => 'required|string|max:255',
            'task_name'   => 'required|string|max:255',
            'day'         => 'required|string',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'location'    => 'required|string|max:255',
            'notes'       => 'nullable|string',
        ]);

        OsisSchedule::create($validated);

        return redirect()->route('schedule.index')->with('status', 'Schedule successfully craeted!.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $schedule = OsisSchedule::find($id);

        return view('back.schedule.show', compact('schedule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $schedule = OsisSchedule::findOrFail($id);
        return view('back.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $schedule = OsisSchedule::findOrFail($id);
        
        $validated = $request->validate([
            'member_name' => 'required|string|max:255',
            'task_name'   => 'required|string|max:255',
            'day'         => 'required|string',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'location'    => 'required|string|max:255',
            'notes'       => 'nullable|string',
        ]);

        $schedule->update($validated);

        return redirect()->route('schedule.index')->with('status', 'Schedule succesfully updated!.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schedule = OsisSchedule::find($id);
        $schedule->delete();

        return redirect()->route('schedule.index')->with('status', 'Schedule deleted successfully!.');
    }
}
