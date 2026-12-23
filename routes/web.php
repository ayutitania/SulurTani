<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PlantController as AdminPlantController;
use App\Http\Controllers\Admin\SeasonSettingController as AdminSeasonSettingController;
use App\Http\Controllers\Admin\StageController as AdminStageController;
use App\Http\Controllers\Admin\VarietyController as AdminVarietyController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tanaman', [PlantController::class, 'index'])->name('plants.index');
Route::get('/tanaman/{plant:slug}', [PlantController::class, 'show'])->name('plants.show');
Route::get('/bandingkan', [CompareController::class, 'index'])->name('compare.index');
Route::get('/kalender', [CalendarController::class, 'index'])->name('calendar.index');

/*
|--------------------------------------------------------------------------
| Autentikasi Admin
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
Route::redirect('/admin/login', '/login');

/*
|--------------------------------------------------------------------------
| Panel Admin
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUD tanaman induk
    Route::get('/tanaman-induk', [AdminPlantController::class, 'index'])->name('plants.index');
    Route::get('/tanaman-induk/create', [AdminPlantController::class, 'create'])->name('plants.create');
    Route::post('/tanaman-induk', [AdminPlantController::class, 'store'])->name('plants.store');
    Route::get('/tanaman-induk/{plant}/edit', [AdminPlantController::class, 'edit'])->name('plants.edit');
    Route::put('/tanaman-induk/{plant}', [AdminPlantController::class, 'update'])->name('plants.update');
    Route::delete('/tanaman-induk/{plant}', [AdminPlantController::class, 'destroy'])->name('plants.destroy');

    // CRUD varietas bibit
    Route::get('/varietas', [AdminVarietyController::class, 'index'])->name('varieties.index');
    Route::get('/varietas/create', [AdminVarietyController::class, 'create'])->name('varieties.create');
    Route::post('/varietas', [AdminVarietyController::class, 'store'])->name('varieties.store');

    // CRUD fase tumbuh & jadwal pupuk
    Route::get('/varietas/fase/create', [AdminStageController::class, 'create'])->name('varieties.stages.create');
    Route::post('/varietas/fase', [AdminStageController::class, 'store'])->name('varieties.stages.store');
    Route::get('/varietas/fase/{stage}/edit', [AdminStageController::class, 'edit'])->name('varieties.stages.edit');
    Route::put('/varietas/fase/{stage}', [AdminStageController::class, 'update'])->name('varieties.stages.update');
    Route::delete('/varietas/fase/{stage}', [AdminStageController::class, 'destroy'])->name('varieties.stages.destroy');

    Route::get('/varietas/{variety}/edit', [AdminVarietyController::class, 'edit'])->name('varieties.edit');
    Route::put('/varietas/{variety}', [AdminVarietyController::class, 'update'])->name('varieties.update');
    Route::delete('/varietas/{variety}', [AdminVarietyController::class, 'destroy'])->name('varieties.destroy');

    // Pengaturan musim Bali
    Route::get('/pengaturan-musim', [AdminSeasonSettingController::class, 'edit'])->name('seasons.index');
    Route::put('/pengaturan-musim', [AdminSeasonSettingController::class, 'update'])->name('seasons.update');
});
