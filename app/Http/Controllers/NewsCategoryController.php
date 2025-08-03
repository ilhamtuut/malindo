<?php

namespace App\Http\Controllers;

use App\Models\NewsCategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class NewsCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = NewsCategory::latest()->paginate(20);
        return view('news.category.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('news.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:news_categories,name',
        ]);

        $slug = Str::slug($request->name);
        $exists = NewsCategory::where('slug', $slug)->exists();
        if ($exists) {
            $slug .= '-' . time();
        }

        NewsCategory::create([
            'name' => $request->name,
            'slug' => $slug
        ]);

        return redirect()->route('news.categories.index')->with('success', 'Category created.');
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
    public function edit(NewsCategory $category)
    {
        return view('news.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NewsCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $slug = Str::slug($request->name);
        if ($slug !== $category->slug && NewsCategory::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $category->update([
            'name' => $request->name,
            'slug' => $slug,
        ]);

        return redirect()->route('news.categories.index')->with('success', 'Category updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NewsCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
