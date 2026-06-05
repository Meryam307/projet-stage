<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CitoyenController;
use App\Http\Controllers\ResponsableController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Redirection après login selon rôle
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    return match($role) {
        'admin'       => redirect()->route('admin.dashboard'),
        'responsable' => redirect()->route('responsable.dashboard'),
        default       => redirect()->route('citoyen.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Espace Citoyen
Route::middleware(['auth', 'role:citoyen'])->prefix('citoyen')->name('citoyen.')->group(function () {
    Route::get('/dashboard', [CitoyenController::class, 'dashboard'])->name('dashboard');
    Route::get('/reclamations', [CitoyenController::class, 'index'])->name('reclamations');
    Route::get('/reclamations/create', [CitoyenController::class, 'create'])->name('create');
    Route::post('/reclamations', [CitoyenController::class, 'store'])->name('store');
    Route::get('/reclamations/{id}', [CitoyenController::class, 'show'])->name('show');
    Route::post('/notifications/{id}/lu', [CitoyenController::class, 'marquerLu'])->name('notifications.lu');
});

// Espace Responsable
Route::middleware(['auth', 'role:responsable'])->prefix('responsable')->name('responsable.')->group(function () {
    Route::get('/dashboard', [ResponsableController::class, 'dashboard'])->name('dashboard');
    Route::get('/reclamations', [ResponsableController::class, 'index'])->name('reclamations');
    Route::get('/reclamations/{id}', [ResponsableController::class, 'show'])->name('show');
    Route::put('/reclamations/{id}/statut', [ResponsableController::class, 'updateStatut'])->name('updateStatut');
    Route::put('/reclamations/{id}/reponse', [ResponsableController::class, 'repondre'])->name('repondre');
    Route::post('/notifications/{id}/lu', [ResponsableController::class, 'marquerLu'])->name('notifications.lu');
});

// Espace Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'index'])->name('index');
    Route::get('/users/{id}/edit', [AdminController::class, 'edit'])->name('edit');
    Route::put('/users/{id}', [AdminController::class, 'update'])->name('update');
    Route::delete('/users/{id}', [AdminController::class, 'destroy'])->name('destroy');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategorie'])->name('categories.store');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategorie'])->name('categories.delete');
    Route::get('/reclamations', [AdminController::class, 'reclamations'])->name('reclamations');
    Route::post('/notifications/{id}/lu', [AdminController::class, 'marquerLu'])->name('notifications.lu');
});

require __DIR__.'/auth.php';