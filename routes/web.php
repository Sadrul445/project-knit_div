<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StyleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::group(['middleware' => ['auth']], function () {
    Route::resource('roles', RoleController::class)->middleware('role:Admin');
    Route::resource('users', UserController::class)->middleware('role:Admin,HR');
    Route::resource('brands', BrandController::class)->middleware('role:Admin');
    Route::resource('styles', StyleController::class)->middleware('role:Admin,HR,R&D,Merchandiser,Buyer');
});
Route::middleware(['auth'])->get('/dashboard', function () {

    $user = auth()->user();

    if ($user->hasRole('Admin')) return redirect()->route('users.index');
    if ($user->hasRole('HR')) return redirect()->route('users.index');
    if ($user->hasRole('R&D')) return redirect()->route('styles.index');
    if ($user->hasRole('Merchandiser')) return redirect()->route('styles.index');
    if ($user->hasRole('Buyer')) return redirect()->route('buyer.styles');
    if ($user->hasRole('Management')) return redirect()->route('styles.index');

    return abort(403);

})->name('dashboard');





/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// // Landing page
// Route::get('/', function () {
//     return redirect()->route('login');
// });

// /*
// |--------------------------------------------------------------------------
// | Auth Routes (Breeze automatically registers these)
// |--------------------------------------------------------------------------
// */
// require __DIR__.'/auth.php';


// /*
// |--------------------------------------------------------------------------
// | Dashboard (role-based)
// |--------------------------------------------------------------------------
// */
// Route::get('/dashboard', function () {

//     // Redirect automatically depending on role
//     $user = auth()->user();

//     if (auth()->user()->hasRole('Admin')) {
//         return redirect()->route('admin.dashboard');
//     }

//     if ($user->hasRole('HR')) {
//         return redirect()->route('brands.index');
//     }

//     if ($user->hasRole('R&D')) {
//         return redirect()->route('styles.index');
//     }

//     if ($user->hasRole('Merchandiser')) {
//         return redirect()->route('styles.index');
//     }

//     if ($user->hasRole('Buyer')) {
//         return redirect()->route('buyer.styles');
//     }

//     if ($user->hasRole('Management')) {
//         return redirect()->route('styles.index');
//     }

//     return abort(403);

// })->middleware(['auth'])->name('dashboard');


// /*
// |--------------------------------------------------------------------------
// | ADMIN ROUTES
// |--------------------------------------------------------------------------
// */
// Route::middleware(['auth', 'role:Admin'])->prefix('admin')->group(function () {

//     Route::get('/dashboard', function () {
//         return view('admin.dashboard');
//     })->name('admin.dashboard');

//     // Users CRUD
//     Route::resource('users', UserController::class);

//     // Roles CRUD
//     Route::resource('roles', RoleController::class);

//     // Brands CRUD
//     Route::resource('brands', BrandController::class);

//     // Styles CRUD
//     Route::resource('styles', StyleController::class);

// });


// /*
// |--------------------------------------------------------------------------
// | HR ROUTES
// |--------------------------------------------------------------------------
// */
// // HR can access limited user + brand
// Route::middleware(['auth', 'role:HR'])->group(function () {

//     Route::resource('brands', BrandController::class)->only(['index', 'show']);
//     Route::resource('users', UserController::class)->only(['index', 'show']);

// });


// /*
// |--------------------------------------------------------------------------
// | R&D ROUTES (brand restricted)
// |--------------------------------------------------------------------------
// */
// Route::middleware(['auth', 'role:R&D'])->group(function () {

//     // Only styles belonging to their brand
//     Route::get('/rnd/styles', [StyleController::class, 'index'])
//         ->name('rnd.styles');

//     Route::resource('styles', StyleController::class)->only(['index', 'show', 'create', 'store']);

// });


// /*
// |--------------------------------------------------------------------------
// | MERCHANDISER ROUTES
// |--------------------------------------------------------------------------
// */
// Route::middleware(['auth', 'role:Merchandiser'])->group(function () {

//     Route::resource('styles', StyleController::class)->only(['index', 'show', 'edit', 'update']);

// });


// /*
// |--------------------------------------------------------------------------
// | BUYER ROUTES (Brand-Wise)
// |--------------------------------------------------------------------------
// */
// Route::middleware(['auth', 'role:Buyer'])->group(function () {

//     Route::get('/buyer/styles', [StyleController::class, 'buyerStyles'])
//         ->name('buyer.styles');

// });


// /*
// |--------------------------------------------------------------------------
// | MANAGEMENT ROUTES (Read-Only)
// |--------------------------------------------------------------------------
// */
// Route::middleware(['auth', 'role:Management'])->group(function () {

//     Route::resource('styles', StyleController::class)->only(['index', 'show']);

// });


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
