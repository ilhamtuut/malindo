<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function all(Request $request){
        $slug = $request->category;
        $categories = GalleryCategory::all();
        $data = Gallery::when($slug, function($query) use ($slug) {
            $query->whereHas('category', function ($query) use ($slug) {
                $query->where('gallery_categories.slug', $slug);
            });
        })->inRandomOrder()->paginate(20);
        return view('gallery', compact('data','categories'));
    }

    public function index(){
        $data = Gallery::latest()->paginate(20);
        return view('gallery.index', compact('data'));
    }

    public function create()
    {
        $categories = GalleryCategory::all();
        return view('gallery.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validate = [
            'title' => 'required|string|max:255',
            'category' => 'required|exists:gallery_categories,id',
            'type' => 'required|string|in:image,video'
        ];
        if($request->type == 'image'){
            $validate['image'] = 'required|image|max:2048';
        }else{
            $validate['video'] = [
                'required',
                'string',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/[^\s]+$/i'
            ];
        }
        $request->validate($validate, [
            'video.regex' => 'The video URL must come from YouTube.',
        ]);

        if($request->type == 'image'){
            $path = $request->file('image')->store('gallery', 'public');
        }else{
            $path = $request->video;
        }

        Gallery::create([
            'title' => $request->title,
            'category_id' => $request->category,
            'type' => $request->type,
            'image_path' => $path,
        ]);

        return redirect()->route('gallery.index')->with('success', 'Gallery uploaded successfully!');
    }

    public function edit(Gallery $gallery)
    {
        $categories = GalleryCategory::all();
        return view('gallery.edit', compact('gallery','categories'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validate = [
            'title' => 'required|string|max:255',
            'category' => 'required|exists:gallery_categories,id',
            'type' => 'required|string|in:image,video'
        ];
        if($request->type == 'image'){
            $validate['image'] = 'nullable|image|max:2048';
        }else{
            $validate['video'] = [
                'nullable',
                'string',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/[^\s]+$/i'
            ];
        }
        $request->validate($validate, [
            'video.regex' => 'The video URL must come from YouTube.',
        ]);

        $data = ['title' => $request->title, 'type' => $request->type, 'category_id' => $request->category];
        if($request->type == 'image'){
            if ($request->hasFile('image')) {
                // Hapus foto lama
                Storage::disk('public')->delete($gallery->image_path);

                // Upload foto baru
                $data['image_path'] = $request->file('image')->store('gallery', 'public');
            }
        }

        if($request->type == 'video'){
            $data['image_path'] = $request->video;
        }

        $gallery->update($data);

        return redirect()->route('gallery.index')->with('success', 'Gallery updated successfully!');
    }


    public function destroy(Gallery $gallery)
    {
        if($gallery->type == 'image'){
            Storage::disk('public')->delete($gallery->image_path);
        }
        $gallery->delete();

        return back()->with('success', 'Gallery deleted.');
    }

    public function sliders(){
        $data = Gallery::where('type', 'image')->where('is_slider', '1')->paginate(20);
        return view('gallery.sliders', compact('data'));
    }

    public function setSlider(Gallery $gallery) {
        $gallery->is_slider = !$gallery->is_slider;
        $gallery->save();
        return redirect()->route('gallery.sliders')->with('success', 'Slider status updated.');
    }
}
