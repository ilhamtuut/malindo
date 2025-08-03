<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Gallery;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
        $news = News::count();
        $gallery = Gallery::count();
        return view('dashboard',compact('gallery','news'));
    }
}
