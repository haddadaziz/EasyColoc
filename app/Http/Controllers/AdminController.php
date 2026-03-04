<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        if (auth()->user()->role_global !== 'admin') {
            abort(403, "Accès interdit : Vous n'êtes pas l'administrateur.");
        }

        $users = User::all();

        return view('admin.users', compact('users'));
    }

    public function toggleBan(User $user)
    {
        if (auth()->user()->role_global !== 'admin') {
            abort(403);
        }
        $user->is_banned = !$user->is_banned;
        $user->save();

        return back()->with('success', 'Le statut de ' . $user->name . ' a été mis à jour.');
    }
}
