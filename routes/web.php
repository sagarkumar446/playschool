<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AdmissionController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/admission', [PublicController::class, 'admissionForm'])->name('admission');
Route::post('/admission', [PublicController::class, 'admissionSubmit'])->name('admission.submit');
Route::get('/activities', [PublicController::class, 'activities'])->name('activities');
Route::get('/events', [PublicController::class, 'events'])->name('events');
Route::get('/results', [PublicController::class, 'results'])->name('results');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'contactSubmit'])->name('contact.submit');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/admissions', [AdmissionController::class, 'index'])->name('admissions.index');
    Route::post('/admissions/{admission}/approve', [AdmissionController::class, 'approve'])->name('admissions.approve');
    Route::post('/admissions/{admission}/reject', [AdmissionController::class, 'reject'])->name('admissions.reject');

    Route::resource('students', StudentController::class)->except(['show']);

    Route::get('/fees', [FeeController::class, 'index'])->name('fees.index');
    Route::get('/fees/{student}/edit', [FeeController::class, 'edit'])->name('fees.edit');
    Route::put('/fees/{student}', [FeeController::class, 'update'])->name('fees.update');

    Route::resource('results', ResultController::class)->except(['show']);
    Route::resource('activities', ActivityController::class)->except(['show']);
    Route::resource('events', EventController::class)->except(['show']);
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});
