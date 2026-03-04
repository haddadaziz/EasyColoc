<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ColocationController;
use App\Http\Controllers\ExpenseController;
use App\Models\Settlement;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('register');
});
// --- ROUTES DU DASHBOARD ---
Route::get('/dashboard', function () {
    $user = auth()->user();
    $colocation = $user->colocations()->first();

    $mesDettes = [];
    $onMeDoit = [];
    $totalDu = 0;
    $totalRecevoir = 0;

    if ($colocation) {
        $mesDettes = Settlement::where('user_id', $user->id)
            ->where('is_paid', false)
            ->whereHas('expense', function ($q) use ($user) {
                $q->where('user_id', '!=', $user->id);
            })
            ->with('expense.user')
            ->get();

        $onMeDoit = Settlement::where('is_paid', false)
            ->where('user_id', '!=', $user->id)
            ->whereHas('expense', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with(['expense', 'user'])
            ->get();

        // Calcul des totaux pour l'affichage rapide
        $totalDu = $mesDettes->sum('amount_due');
        $totalRecevoir = $onMeDoit->sum('amount_due');
    }

    return view('dashboard', compact('colocation', 'mesDettes', 'onMeDoit', 'totalDu', 'totalRecevoir'));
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
    Route::post('/colocation/leave', [ColocationController::class, 'leave'])->name('colocation.leave');
    Route::post('/colocation/cancel', [ColocationController::class, 'cancel'])->name('colocation.cancel');
    // Gestion des Dépenses
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses/store', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/settlements/{settlement}/pay', [ExpenseController::class, 'markAsPaid'])->name('settlements.pay');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // Profil Utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
    Route::post('/admin/users/{user}/ban', [AdminController::class, 'toggleBan'])->name('admin.user.ban');
});

require __DIR__ . '/auth.php';
