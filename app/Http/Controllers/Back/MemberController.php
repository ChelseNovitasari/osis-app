<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\OsisClass;
use App\Models\OsisDepartement;
use App\Models\OsisMember;
use Illuminate\Contracts\Support\ValidatedData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = OsisMember::with('osisClass:id,name', 'osisDepartement:id,name')->latest()->get([
            'id',
            'uuid',
            'osis_class_id',
            'osis_departement_id',
            'name',
            'position'
        ]);
        return view('back.member.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = OsisClass::get(['id', 'name']);
        $departements = OsisDepartement::get(['id', 'name']);

        return view('back.member.create', compact ('classes', 'departements'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'osis_class_id'         => 'required|exists:osis_classes,id',
            'osis_departement_id'   => 'required|exists:osis_departements,id',
            'name'                  => 'required|string|max:255',
            'position'              => 'required|string|max:255',
            'description'           => 'required|string',
            'phone'                 => 'required|string|max:20',
            'email'                 => 'required|email|max:255',
            'image'                 => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $validated['uuid'] = (string) Str::uuid();

        if ($request->hasFile('image')) {
        $file = $request->file('image');
        $fileName = uniqid() . '.'. $file->getClientOriginalExtension();
        $file->storeAs('members', $fileName, 'public');

        $validated['image'] = $fileName;

        }

        OsisMember::create($validated);

        return redirect()->route('member.index')->with('status', 'Member successfully craeted!.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = OsisMember::find($id);

        return view('back.member.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = OsisMember::find($id);

        $classes = OsisClass::get(['id', 'name']);
        $departements = OsisDepartement::get(['id', 'name']);

        return view('back.member.edit', compact('member', 'classes', 'departements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $member = OsisMember::find($id);

        $validated = $request->validate([
            'osis_class_id'         => 'required|exists:osis_classes,id',
            'osis_departement_id'   => 'required|exists:osis_departements,id',
            'name'                  => 'required|string|max:255',
            'position'              => 'required|string|max:255',
            'description'           => 'required|string',
            'phone'                 => 'required|string|max:20',
            'email'                 => 'required|email|max:255',
            'image'                 => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($member->image && Storage::disk('public')->exists('members/'. $member->image)) {
                Storage::disk('public')->delete('members/'. $member->image);
            }

            $file = $request->file('image');
            $fileName = uniqid(). '.' . $file->getClientOriginalExtension();
            $file->storeAs('members', $fileName, 'public');

            $validatedData['image'] = $fileName;
        }

        $member->update($validated);

        return redirect()->route('member.index')->with('status', 'Member successfully edited!.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $member = OsisMember::find($id);

        if ($member->image && Storage::disk('public')->exists('members/'. $member->image)) {
        Storage::disk('public')->delete('image/'. $member->image);
        }

        $member->delete();

        return redirect(url('member'))->with('success', 'Member deleted successfully.');
    }
}
