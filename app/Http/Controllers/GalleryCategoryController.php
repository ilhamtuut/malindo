<?php

namespace App\Http\Controllers;

use App\Models\GalleryCategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class GalleryCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = GalleryCategory::latest()->paginate(20);
        return view('gallery.category.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('gallery.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:gallery_categories,name',
        ]);

        $slug = Str::slug($request->name);
        $exists = GalleryCategory::where('slug', $slug)->exists();
        if ($exists) {
            $slug .= '-' . time();
        }

        GalleryCategory::create([
            'name' => $request->name,
            'slug' => $slug
        ]);

        return redirect()->route('gallery.categories.index')->with('success', 'Category created.');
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
    public function edit(GalleryCategory $category)
    {
        return view('gallery.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GalleryCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $slug = Str::slug($request->name);
        if ($slug !== $category->slug && GalleryCategory::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $category->update([
            'name' => $request->name,
            'slug' => $slug,
        ]);

        return redirect()->route('gallery.categories.index')->with('success', 'Category updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GalleryCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
