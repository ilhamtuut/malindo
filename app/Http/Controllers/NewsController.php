<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function all(Request $request){
        $slug = $request->category;
        $categories = NewsCategory::all();
        $data = News::when($slug, function($query) use ($slug) { 
            $query->whereHas('category', function ($query) use ($slug) {
                $query->where('news_categories.slug', $slug);
            }); 
        })->inRandomOrder()->paginate(20);
        return view('news', compact('data','categories'));
    }

    public function read(Request $request, $slug)
    {
        $news = News::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('news-detail', compact('news'));
    }

    public function index(){
        $data = News::latest()->paginate(20);
        return view('news.index', compact('data'));
    }

    public function create()
    {
        $categories = NewsCategory::all();
        return view('news.create',compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'category' => 'required|exists:news_categories,id',
            'content' => 'required',
            'image'   => 'required|image|max:2048',
            'published' => 'required|boolean',
        ]);

        $path = $request->file('image')->store('news', 'public');
        $baseSlug = Str::slug($request->title);
        $slug = $baseSlug;
        $counter = 1;
        while (\App\Models\News::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        News::create([
            'title' => $request->title,
            'category_id' => $request->category,
            'slug' => $slug,
            'content' => $request->content,
            'image_path' => $path,
            'is_published' => $request->published
        ]);

        return redirect()->route('news.index')->with('success', 'News successfully added.');
    }

    public function edit(News $news)
    {
        $categories = NewsCategory::all();
        return view('news.edit', compact('news','categories'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title'      => 'required|max:255',
            'category' => 'required|exists:news_categories,id',
            'content'    => 'required',
            'image'      => 'nullable|image|max:2048',
            'published' => 'required|boolean',
        ]);

        // Generate slug unik (jika judul berubah)
        if ($request->title !== $news->title) {
            $baseSlug = Str::slug($request->title);
            $slug = $baseSlug;
            $counter = 1;
            while (News::where('slug', $slug)->where('id', '!=', $news->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $news->slug = $slug;
        }

        // Update image jika ada
        if ($request->hasFile('image')) {
            if ($news->image_path) {
                Storage::disk('public')->delete($news->image_path);
            }
            $news->image_path = $request->file('image')->store('news/images', 'public');
        }

        $news->title   = $request->title;
        $news->category_id = $request->category;
        $news->content = $request->content;
        $news->is_published = $request->published;
        $news->save();

        return redirect()->route('news.index')->with('success', 'News updated successfully.');
    }

    public function destroy(News $news)
    {
        if ($news->image_path) {
            Storage::disk('public')->delete($news->image_path);
        }

        $news->delete();

        return back()->with('success', 'News successfully deleted.');
    }
}
