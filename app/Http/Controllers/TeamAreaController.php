<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class TeamAreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Location::latest()->paginate(20);
        return view('team.area.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('team.area.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:locations,name',
        ]);

        Location::create([
            'name' => $request->name,
        ]);

        return redirect()->route('team.groups.index')->with('success', 'Group created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Location $group)
    {
        return view('team.area.edit', compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Location $group)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:locations,name,'.$group->id,
        ]);

        $group->update([
            'name' => $request->name,
        ]);

        return redirect()->route('team.groups.index')->with('success', 'Group updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Location $group)
    {
        $group->delete();
        return back()->with('success', 'Group deleted.');
    }
}
