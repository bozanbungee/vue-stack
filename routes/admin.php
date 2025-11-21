
<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\AdminController;




/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Routes for the admin area. Public admin auth routes live outside the
| protected group. All other admin routes are protected by `auth` and
| an `admin` middleware (adjust middleware names to your app).
|
*/
 // Protected admin area

Route::prefix('admin')->name('admin.')->group(function () {
    // Authentication (public)
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

    // Protected admin area
    Route::middleware(['auth'])->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');

        // // Resourceful controllers for common admin entities
        // Route::resource('users', UserController::class)->names('users');
        // Route::resource('roles', RoleController::class)->except(['show'])->names('roles');

        // // Settings
        // Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        // Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});