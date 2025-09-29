<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\PostsController;
use App\Http\Controllers\Dashboard\ProductsController;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\ArticleController;
use App\Http\Controllers\Frontend\ContactController;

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

// Route::get('/', function () {
//     return view('frontend/under-construction/index');
// });

Route::get('/home-old', [HomeController::class, 'index'])->name('home-old');
Route::get('/', [HomeController::class, 'new'])->name('home');
Route::get('/company-new', [AboutController::class, 'index'])->name('company-old');
Route::get('/company', [AboutController::class, 'new'])->name('company');
Route::get('/product', [ProductController::class, 'index'])->name('product');
Route::get('/service-old', [ServiceController::class, 'index'])->name('service-old');
Route::get('/service', [ServiceController::class, 'new'])->name('service');
Route::get('/article', [ArticleController::class, 'index'])->name('article');
Route::get('/article/search', [ArticleController::class, 'search'])->name('article.search');
Route::get('/read/{slug}', [ArticleController::class, 'detail'])->name('article.read');
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact-us');


Route::get('/generate-sitemap', [HomeController::class, 'generateSitemap'])->name('sitemap');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::get('/admin/products', [App\Http\Controllers\Dashboard\ProductsController::class, 'index'])->name('dashboard.index');

Route::get('locale/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'id'])) {
        abort(400);
    }
    
    App()->setLocale($locale);
    session()->put('locale', $locale);
    
    return redirect()->back();
})->name('locale');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/admin/posts/search', [PostsController::class, 'search'])->name('posts.search');
    Route::get('/admin/products/search', [ProductsController::class, 'search'])->name('products.search');

    Route::resource('/admin/products', 'App\Http\Controllers\Dashboard\ProductsController');
    Route::resource('/admin/faq', 'App\Http\Controllers\Dashboard\FaqController');
    Route::resource('/admin/tag', 'App\Http\Controllers\Dashboard\TagController');
    Route::resource('/admin/category', 'App\Http\Controllers\Dashboard\CategoryController');
    Route::resource('/admin/posts', 'App\Http\Controllers\Dashboard\PostsController');
    Route::resource('/admin/contact-us', 'App\Http\Controllers\Dashboard\ContactUsController');
});

require __DIR__.'/auth.php';
