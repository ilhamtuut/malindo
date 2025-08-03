<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Location;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    public function index(Request $request){
        $location = $request->groups;
        $groups = Location::all();
        $data = Team::when($location, function ($query, $location) {
            return $query->where('location_id', $location);
        })->latest()->paginate(20);
        return view('team.index', compact('data','groups'));
    }

    public function create()
    {
        $groups = Location::all();
        return view('team.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'groups' => 'required|exists:locations,id',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'required|image|max:2048|mimetypes:image/jpeg,image/png,image/gif',
        ]);

        $path = $request->file('image')->store('team', 'public');
        Team::create([
            'name' => $request->name,
            'location_id' => $request->groups,
            'position' => $request->position,
            'image' => $path,
        ]);

        return redirect()->route('team.index')->with('success', 'Team added successfully!');
    }

    public function edit(Team $team)
    {
        $groups = Location::all();
        return view('team.edit', compact('team','groups'));
    }

    public function update(Request $request, Team $team)
    {
        $request->validate([
            'groups' => 'required|exists:locations,id',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048|mimetypes:image/jpeg,image/png,image/gif',
        ]);

        $data = ['name' => $request->name, 'location_id' => $request->groups, 'position' => $request->position];
        if ($request->hasFile('image')) {
            // Hapus foto lama
            Storage::disk('public')->delete($Team->image_path);

            // Upload foto baru
            $data['image'] = $request->file('image')->store('team', 'public');
        }

        $team->update($data);

        return redirect()->route('team.index')->with('success', 'Team updated successfully!');
    }


    public function destroy(Team $team)
    {
        Storage::disk('public')->delete($team->image);
        $team->delete();

        return back()->with('success', 'Team deleted.');
    }
}
