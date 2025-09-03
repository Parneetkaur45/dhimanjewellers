<?php

use App\Http\Controllers\RedirectController;
use Illuminate\Routing\RedirectController as RoutingRedirectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('homepage');

Route::get('/details/{name}', [RedirectController::class, 'redirect'])->name('redirect-page');
Route::get('/shop-details',[RedirectController::class,'shopListing'])->name('shop-listing');
