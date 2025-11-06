<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| MAIN (Landing Page)
|--------------------------------------------------------------------------
*/
Route::controller(MainController::class)->group(function () {
    Route::get('/', [MainController::class, 'index'])->name('main.index');
    Route::get('/about', [MainController::class, 'about'])->name('main.about');
    Route::get('/service', [MainController::class, 'service'])->name('main.service');
    Route::get('/menu', [MainController::class, 'menu'])->name('main.menu');
    Route::get('/booking', [MainController::class, 'booking'])->name('main.booking');
    Route::get('/team', [MainController::class, 'team'])->name('main.team');
    Route::get('/testimonial', [MainController::class, 'testimonial'])->name('main.testimonial');
    Route::get('/contact', [MainController::class, 'contact'])->name('main.contact');
});

/*
|--------------------------------------------------------------------------
| ADMIN (Login + Dashboard)
|--------------------------------------------------------------------------
*/

// Halaman login admin
Route::get('/login', [AdminController::class, 'login'])->name('admin.login');

// Group admin routes (bisa ditambah middleware auth nanti)
Route::prefix('admin')->controller(AdminController::class)->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/calendar', [AdminController::class, 'calendar'])->name('admin.calendar');
    Route::get('/form-elements', [AdminController::class, 'formElements'])->name('admin.form-elements');
    Route::get('/tables-datatable', [AdminController::class, 'tablesDatatable'])->name('admin.tables-datatable');
    Route::get('/sweet-alert', 'sweetAlert')->name('admin.sweetalert');
});

