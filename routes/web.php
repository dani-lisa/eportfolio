<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CVItemController;
use App\Http\Controllers\Public\CVController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Public CV Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/cv', [CVController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Admin Login Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (Request $request) {
    $credentials = $request->only('username', 'password');

    if ($credentials['username'] === 'admin' && $credentials['password'] === '12345') {
        session(['is_admin' => true]);
        return redirect()->route('admin.cv_items.index');
    }

    return redirect()->back()->with('error', 'Invalid credentials');
})->name('admin.login.submit');

Route::get('/admin/logout', function () {
    session()->forget('is_admin');
    return redirect('/admin/login');
})->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Protected Admin CRUD Routes
|--------------------------------------------------------------------------
| Using middleware class AdminAuth
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('admin.auth')->group(function () {
    Route::resource('cv_items', CVItemController::class)->names([
        'index' => 'admin.cv_items.index',
        'create' => 'admin.cv_items.create',
        'store' => 'admin.cv_items.store',
        'edit' => 'admin.cv_items.edit',
        'update' => 'admin.cv_items.update',
        'destroy' => 'admin.cv_items.destroy',
    ]);
});
