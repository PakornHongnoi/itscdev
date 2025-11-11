<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ShowCarController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\LoginController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function () {
//     $productUrl = route('product.view', ['land' => 'en' , 'id' => 1]);
//     dd($productUrl);
//     return view('welcome');
// });

Route::get('/', [HomeController::Class, 'index'])->name('home');

Route::get('/signup', [SignupController::Class, 'create']);
Route::get('/login', [LoginController::Class, 'create']);


Route::get('/test', [HomeController::class, 'test'])->name('test.form');
Route::post('/testSubmit', [HomeController::class, 'testSubmit'])->name('test.submit');

Route::get('/hello', [HelloController::Class, 'welcome'])->name('hello');

Route::fallback(function(){
    return 'Fallback';
});

Route::get('/lang/{lang}', [HomeController::class, 'changeLang']);

Route::get('/clear-cache', function() {
    $exitCode = Artisan::call('optimize:clear');
    // Artisan::call('route:cache');
    // Artisan::call('config:cache');
    // Artisan::call('config:clear');
    // Artisan::call('cache:clear');
    // Artisan::call('route:clear');
    return "clear cache";
});
