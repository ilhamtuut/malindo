<?php

use App\Models\News;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\NewsCategory;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsCategoryController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GalleryCategoryController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $newscategories = NewsCategory::all();
    $categories = GalleryCategory::all();
    $news = News::where('is_published', '1')->inRandomOrder()->limit(8)->get();
    $gallery = Gallery::inRandomOrder()->limit(8)->get();
    return view('welcome', compact('news', 'gallery','categories','newscategories'));
});

Route::get('login', [AuthController::class,'index'])->name('login');
Route::post('postlogin', [AuthController::class,'postlogin'])->name('postlogin');
Route::get('logout', [AuthController::class,'logout'])->name('logout');
Route::get('news/all', [NewsController::class,'all'])->name('news.all');
Route::get('news/read/{slug}', [NewsController::class,'read'])->name('news.read');
Route::get('gallery/all', [GalleryController::class,'all'])->name('gallery.all');

Route::group(['middleware' => ['auth']], function () {
    Route::group(['middleware' => ['authlogin:admin']], function () {
        Route::resource('admin', AdminController::class);
        Route::resource('gallery/categories', GalleryCategoryController::class)->names([
            'index'   => 'gallery.categories.index',
            'create'  => 'gallery.categories.create',
            'store'   => 'gallery.categories.store',
            'edit'    => 'gallery.categories.edit',
            'update'  => 'gallery.categories.update',
            'destroy' => 'gallery.categories.destroy',
        ]);
        Route::resource('news/categories', NewsCategoryController::class)->names([
            'index'   => 'news.categories.index',
            'create'  => 'news.categories.create',
            'store'   => 'news.categories.store',
            'edit'    => 'news.categories.edit',
            'update'  => 'news.categories.update',
            'destroy' => 'news.categories.destroy',
        ]);
        Route::resource('news', NewsController::class);
        Route::resource('gallery', GalleryController::class);
    });
});
