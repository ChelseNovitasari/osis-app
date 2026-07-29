<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\OsisDepartement;
use App\Models\OsisEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Pest\Support\View;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = OsisEvent::with('OsisDepartement')->latest()->get();
        return view('back.event.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departements = OsisDepartement::get(['id', 'name']);
        return view('back.event.create', compact('departements'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'event'               => 'required|string|max:255',
        'osis_departement_id' => 'required|exists:osis_departements,id',
        'description'         => 'required|string',
        'location'            => 'required|string|max:255',
        'start_date'          => 'required|date',
        'end_date'            => 'nullable|date|after_or_equal:start_date',
        'image'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $validated['uuid'] = (string) Str::uuid();

        if ($request->hasFile('image')) {
        $file = $request->file('image');
        $fileName = uniqid() . '.'. $file->getClientOriginalExtension();
        $file->storeAs('events', $fileName, 'public');

        $validated['image'] = $fileName;

        }

        OsisEvent::create($validated);

        return redirect()->route('event.index')->with('status', 'Event successfully craeted!.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = OsisEvent::find($id);

        return view('back.event.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $event = OsisEvent::find($id);

        $departements = OsisDepartement::get(['id', 'name']);

        return view('back.event.edit', compact('event', 'departements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $event = OsisEvent::find($id);

         $validated = $request->validate([
        'event'               => 'required|string|max:255',
        'osis_departement_id' => 'required|exists:osis_departements,id',
        'description'         => 'required|string',
        'location'            => 'required|string|max:255',
        'start_date'          => 'required|date',
        'end_date'            => 'nullable|date|after_or_equal:start_date',
        'image'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('image')) {
            if ($event->image && Storage::disk('public')->exists('events/'. $event->image)) {
                Storage::disk('public')->delete('events/'. $event->image);
            }

    $validated['uuid'] = (string) Str::uuid();

        if ($request->hasFile('image')) {
        $file = $request->file('image');
        $fileName = uniqid() . '.'. $file->getClientOriginalExtension();
        $file->storeAs('events', $fileName, 'public');

        $validated['image'] = $fileName;

        }

        OsisEvent::create($validated);

        return redirect()->route('event.index')->with('status', 'Event successfully updated!.');
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = OsisEvent::find($id);

        if ($event->image && Storage::disk('public')->exists('events/'. $event->image)) {
        Storage::disk('public')->delete('image/'. $event->image);
        }

        $event->delete();

        return redirect(url('event'))->with('success', 'Event deleted successfully.');
    }
}
