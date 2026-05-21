<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DisasterController;
use App\Http\Controllers\PreparednessController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Disaster Management Portal
|--------------------------------------------------------------------------
| Unit II  : Basic Routing, Routing Parameters, Responses
| Unit III : Named Routes, Route Groups, Prefixing, Middleware, Resource Controllers
|--------------------------------------------------------------------------
*/

// ─── Home / Landing ───────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard')->middleware('auth');

// ─── Authentication Routes (Unit III – Controller Routing) ───────────────────
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
    Route::post('/logout',  [AuthController::class, 'logout'])->name('logout')->middleware('auth');
});

// ─── Disaster Types – RESTful Resource Controller (Unit III) ─────────────────
// GET  /disasters            → index   (list all disaster types)
// GET  /disasters/create     → create  (admin: show add form)
// POST /disasters            → store   (admin: save new disaster)
// GET  /disasters/{id}       → show    (public: disaster detail)
// GET  /disasters/{id}/edit  → edit    (admin: edit form)
// PUT  /disasters/{id}       → update  (admin: save edits)
// DEL  /disasters/{id}       → destroy (admin: delete)
Route::resource('disasters', DisasterController::class)->names('disasters');

// ─── Preparedness Guides ──────────────────────────────────────────────────────
Route::prefix('preparedness')->name('preparedness.')->group(function () {
    Route::get('/',          [PreparednessController::class, 'index'])->name('index');
    Route::get('/checklist', [PreparednessController::class, 'checklist'])->name('checklist');
    Route::get('/{type}',    [PreparednessController::class, 'guide'])->name('guide')
         ->where('type', '[a-z\-]+');   // Unit III – Parameter Constraints
});

// ─── Alerts (public read, admin write) ───────────────────────────────────────
Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
Route::get('/alerts/{alert}', [AlertController::class, 'show'])->name('alerts.show');

// ─── Admin Routes – Grouped with Middleware & Prefix (Unit III) ──────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard',         [AdminController::class, 'index'])->name('dashboard');

    // Alert management
    Route::get('/alerts/create',     [AlertController::class, 'create'])->name('alerts.create');
    Route::post('/alerts',           [AlertController::class, 'store'])->name('alerts.store');
    Route::delete('/alerts/{alert}', [AlertController::class, 'destroy'])->name('alerts.destroy');
});

// ─── Contact & Email (Unit IV) ────────────────────────────────────────────────
Route::get('/contact',  [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// ─── Locale Switching (Unit IV – Localization) ───────────────────────────────
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'hi'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// ─── JSON Response Demo (Unit II – JSON Response) ────────────────────────────
Route::get('/api/disasters/json', function () {
    $disasters = \App\Models\Disaster::select('id', 'name', 'severity', 'category')->get();
    return response()->json([
        'status'  => 'success',
        'data'    => $disasters,
        'message' => 'Disaster types retrieved successfully',
    ])->header('X-Portal', 'SIH1462');
})->name('disasters.json');

// ─── Redirect Examples (Unit II – Redirections) ──────────────────────────────
Route::get('/awareness', function () {
    // Redirecting to named route
    return redirect()->route('preparedness.index');
})->name('awareness');

Route::get('/emergency-kit', function () {
    // Redirecting to controller action
    return redirect()->action([PreparednessController::class, 'checklist']);
})->name('emergency-kit');
