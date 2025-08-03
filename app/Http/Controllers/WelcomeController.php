<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Location;
use App\Models\GalleryCategory;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index(Request $request) {
        $groups = Location::all();
        $newscategories = NewsCategory::all();
        $categories = GalleryCategory::all();
        $news = News::where('is_published', '1')->inRandomOrder()->limit(8)->get();
        $gallery = Gallery::inRandomOrder()->limit(8)->get();
        $sliders = Gallery::where('is_slider', '1')->get();
        return view('welcome', compact('news', 'gallery','categories','newscategories','sliders','groups'));
    }

    public function teams(Request $request) {
        $group = $request->group;
        $teams = Team::select(['name','position','image'])->whereHas('location', function($query) use ($group) {
                return $query->where('locations.name', $group);
            })->get();
        return \response()->json($teams);
    }
}
