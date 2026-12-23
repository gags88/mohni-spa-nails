<?php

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

Route::get('/preview', 'App\Http\Controllers\ModernPreviewController@show')
    ->name('modern-preview.login');
Route::post('/preview', 'App\Http\Controllers\ModernPreviewController@authenticate')
    ->middleware('throttle:10,1')
    ->name('modern-preview.authenticate');
Route::post('/preview/logout', 'App\Http\Controllers\ModernPreviewController@logout')
    ->name('modern-preview.logout');

Route::get('/', 'App\Http\Controllers\HomepageController@index')->name('home.show');
// Route::get('/', function () {
//     return view('index');
// });
Route::get('/about', function () {
    return view('pages.about');
});
Route::get('/contact', 'App\Http\Controllers\ContactController@index')->name('contact.show');
Route::get('/book', 'App\Http\Controllers\BookingController@index')->name('booking.index');
Route::get('/book/availability', 'App\Http\Controllers\BookingController@availability')->name('booking.availability');
Route::get('/book/details', 'App\Http\Controllers\BookingController@details')->name('booking.details');
Route::post('/book/review', 'App\Http\Controllers\BookingController@review')
    ->middleware('throttle:20,1')
    ->name('booking.review');
Route::post('/contact', 'App\Http\Controllers\ContactController@store')
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::get('/pa', function () {
    dd(bcrypt('password'));
});
Route::group(['prefix' => '/services'], function () {
    Route::get("/body-treatments", function () {
        return view('pages.services.service', ['serviceKey' => 'body-treatments']);
    });
    Route::get("/dermaplaning", function () {
        return view('pages.services.service', ['serviceKey' => 'dermaplaning']);
    });
    Route::get("/facials", function () {
        return view('pages.services.service', ['serviceKey' => 'facials']);
    });
    Route::permanentRedirect('/hydra-facial', '/services/facials#hydrafacial');
    Route::get('/japanese-head-spa', function () {
        return view('pages.services.service', ['serviceKey' => 'japanese-head-spa']);
    });
    Route::get("/laser-hair-removal", function () {
        return view('pages.services.laser-hair-removal');
    });
    Route::get("/manicure-pedicure", function () {
        return view('pages.services.service', ['serviceKey' => 'nails']);
    });
    Route::get("/makeup", function () {
        return view('pages.services.service', ['serviceKey' => 'makeup']);
    });
    Route::get("/massage", function () {
        return view('pages.services.service', ['serviceKey' => 'massage']);
    });
    Route::get("/microdermabrasion", function () {
        return view('pages.services.service', ['serviceKey' => 'microdermabrasion']);
    });
    Route::get("/micro-needling", function () {
        return view('pages.services.service', ['serviceKey' => 'micro-needling']);
    });
    Route::get("/nail-recovery", function () {
        return view('pages.services.service', ['serviceKey' => 'nail-recovery']);
    });
    Route::get("/threading", function () {
        return view('pages.services.service', ['serviceKey' => 'threading']);
    });
    Route::get("/tinting", function () {
        return view('pages.services.service', ['serviceKey' => 'tinting']);
    });
    Route::get("/waxing", function () {
        return view('pages.services.service', ['serviceKey' => 'waxing']);
    });
});
Route::group(['namespace' => 'App\Http\Controllers', 'prefix' => '/admin'], function()
{   
   
    Route::group(['middleware' => ['guest']], function() {
        
        /**
         * Login Routes
         */
        Route::get('/login', 'LoginController@show')->name('login.show');
        Route::post('/login', 'LoginController@login')->name('login.perform');

    });

    Route::group(['middleware' => ['auth']], function() {
        /**
         * Logout Routes
         */
        Route::get('/logout', 'LogoutController@perform')->name('logout.perform');
    });
    
     /**
     * Home Routes
     */
    Route::get('/', 'BannerController@index')->name('banner.index');
    Route::get('/create', 'BannerController@create')->name('banner.create');
    Route::post('/store', 'BannerController@store')->name('banner.store');
    Route::get('/show/{id}', 'BannerController@show')->name('banner.show');
    Route::delete('/image/{id}', 'BannerController@destroy')->name('banner.destroy');

});
