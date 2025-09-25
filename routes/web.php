<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Owner\FlatController;
use App\Http\Controllers\Owner\BillController;
use App\Http\Controllers\Auth\DemoLoginController;

/*
|--------------------------------------------------------------------------
| Landing
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authentication (always enabled)
|--------------------------------------------------------------------------
*/
Route::get('/login',  [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Local-only demo login (guarded by feature flag)
| Enable by setting ENABLE_DEMO_ROUTES=true in .env and clearing config cache.
|--------------------------------------------------------------------------
*/
if (config('app.enable_demo_routes')) {
    Route::view('/demo', 'demo-login')->name('demo.page');
    Route::get('/demo/login-owner', [DemoLoginController::class, 'owner'])->name('demo.login.owner');
    Route::get('/demo/login-admin', [DemoLoginController::class, 'admin'])->name('demo.login.admin');
    Route::get('/demo/logout',      [DemoLoginController::class, 'logout'])->name('demo.logout');
}

/*
|--------------------------------------------------------------------------
| Admin routes (authenticated)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['web', 'auth'])->group(function () {
    Route::resource('owners', OwnerController::class);
    Route::resource('tenants', TenantController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::post('assign-tenant/{tenant}', [TenantController::class, 'assign'])->name('tenants.assign');
});

/*
|--------------------------------------------------------------------------
| Owner routes (authenticated + owner role)
|--------------------------------------------------------------------------
*/
Route::prefix('owner')->name('owner.')->middleware(['web', 'auth', 'owner'])->group(function () {
    Route::resource('flats', FlatController::class);
    Route::resource('bills', BillController::class);
    Route::post('bills/{bill}/pay', [BillController::class, 'pay'])->name('bills.pay');
});

/*
|--------------------------------------------------------------------------
| Optional: redirect guests who hit protected paths
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/owner/{any?}', fn () => redirect()->route('login'))->where('any', '.*');
    Route::get('/admin/{any?}', fn () => redirect()->route('login'))->where('any', '.*');
});
