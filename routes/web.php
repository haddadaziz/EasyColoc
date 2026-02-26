<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ColocationController;
use App\Http\Controllers\ExpenseController;
use App\Models\Settlement; // Import nécessaire pour le dashboard

Route::get('/', function () {
    return view('welcome');
});

// --- ROUTES DU DASHBOARD ---
Route::get('/dashboard', function () {
    $user = auth()->user();
    $colocation = $user->colocations()->first();
    
    $mesDettes = [];
    $onMeDoit = [];

    if ($colocation) {
        // Ce que je dois aux autres
        $mesDettes = Settlement::where('user_id', $user->id)
            ->where('is_paid', false)
            ->with('expense')
            ->get();

        // Ce que les autres me doivent
        $onMeDoit = Settlement::whereHas('expense', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('user_id', '!=', $user->id)
            ->where('is_paid', false)
            ->with(['expense', 'user'])
            ->get();
    }

    return view('dashboard', compact('colocation', 'mesDettes', 'onMeDoit'));
})->middleware(['auth', 'verified'])->name('dashboard');

// --- TOUTES LES ROUTES AUTHENTIFIÉES ---
Route::middleware('auth')->group(function () {
    
    // Gestion de la Colocation
    Route::get('/my-colocation', [ColocationController::class, 'index'])->name('colocation.index');
    Route::get('/colocation/create', [ColocationController::class, 'create'])->name('colocation.create');
    Route::post('/colocation/store', [ColocationController::class, 'store'])->name('colocation.store');
    
    // Système d'Invitation (Email)
    Route::post('/colocation/invite', [ColocationController::class, 'invite'])->name('colocation.invite');
    Route::get('/colocation/accept/{token}', [ColocationController::class, 'acceptInvitation'])->name('colocation.accept');

    // Gestion des Dépenses
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses/store', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');

    // Profil Utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';