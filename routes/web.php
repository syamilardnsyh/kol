<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CreatorListController;
use App\Http\Controllers\Creator;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/search', [SearchController::class, 'index'])->name('search');

Route::get('/login', fn () =>view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::group(['middleware' => ['auth', 'check_role:costumer']], function (){
    Route::get('/costumer', fn () => 'testing');
}); 
Route::group(['middleware' => ['auth', 'check_role:admin,staff']], function (){
    Route::get('/dashboard', [DashboardController::class,'index']);
}); 
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/calendar', function (){
    return view('/calendar');
});

Route::get('/campaigns', [CampaignController::class, 'index']);
Route::post('/campaigns', [CampaignController::class, 'store']);

Route::get('/mylist', function () {
    return view('creator-list');
});

Route::get('/mylist', [CreatorListController::class, 'index']);
Route::post('/mylist/lists', [CreatorListController::class, 'storeList'])->name('lists.store');
Route::post('/mylist/creators', [CreatorListController::class, 'storeCreator'])->name('creators.store');
Route::delete('/mylist/lists/{id}', [CreatorListController::class, 'destroyList'])->name('lists.destroy');
Route::delete('/mylist/creators/{id}', [CreatorListController::class, 'destroyCreator'])->name('creators.destroy');
