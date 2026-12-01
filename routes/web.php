
<?php

use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('dashboard', CalendarController::class)->name('dashboard');

    Route::resource('courses', CourseController::class)
        ->except(['index', 'show']);

    // Gestion des groupes
    Route::middleware('can:manage-groups')
        ->prefix('admin/groups')
        ->name('admin.groups.')
        ->group(function () {
            Route::get('/', [GroupController::class, 'index'])->name('index');
            Route::post('/', [GroupController::class, 'store'])->name('store');
            Route::get('{group}/edit', [GroupController::class, 'edit'])->name('edit');
            Route::put('{group}', [GroupController::class, 'update'])->name('update');
            Route::delete('{group}', [GroupController::class, 'destroy'])->name('destroy');
        });

    // Consultation des salles fermées
    Route::middleware('can:manage-groups')->group(function () {
        Route::get('/admin/closed-rooms', [RoomController::class, 'index'])
            ->name('admin.closed-rooms');
    });
});

require __DIR__.'/settings.php';
