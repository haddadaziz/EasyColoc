<?php

namespace App\Http\Controllers;

use App\Models\Colocation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Mail\ColocationInvitation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use App\Models\Invitation;
use App\Models\Settlement;
use App\Models\User;

class ColocationController extends Controller
{

    public function create()
    {
        if (Auth::user()->colocations()->exists()) {
            return redirect()->route('dashboard')->with('error', 'Vous faites déjà partie d\'une colocation.');
        }

        return view('colocation.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $colocation = Colocation::create([
            'name' => $request->name,
            'invitation_token' => Str::random(10),
            'status' => 'active',
        ]);
        $colocation->users()->attach(Auth::id(), ['role' => 'owner']);
        return redirect()->route('dashboard')->with('success', 'Colocation créée avec succès !');
    }
    public function index()
    {
        $colocation = Auth::user()->colocations()->first();

        if (!$colocation) {
            return redirect()->route('dashboard')->with('error', 'Vous ne faites partie d\'aucune colocation.');
        }
        return view('colocation.index', compact('colocation'));
    }

    public function invite(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);
        $colocation = Auth::user()->colocations()->first();
        $token = Str::random(32);

        Invitation::create([
            'colocation_id' => $colocation->id,
            'email' => $request->email,
            'token' => $token,
            'status' => 'pending',
        ]);

        $url = URL::to('/colocation/accept/' . $token);
        Mail::to($request->email)->send(new ColocationInvitation($colocation, $url));

        return back()->with('success', 'Invitation envoyée avec succèes à ' . $request->email);
    }
    public function acceptInvitation($token)
    {
        $invitation = Invitation::where('token', $token)->firstOrFail();

        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Veuillez vous connecter pour rejoindre la colocation.');
        }

        $user = Auth::user();

        if ($user->email !== $invitation->email) {
            return redirect()->route('dashboard')->with('error', 'Cet email ne correspond pas à l\'invitation reçue.');
        }

        if ($user->colocations()->exists()) {
            return redirect()->route('dashboard')->with('error', 'Vous faites déjà partie d\'une colocation.');
        }

        $user->colocations()->attach($invitation->colocation_id, ['role' => 'member']);

        $invitation->update(['status' => 'accepted']);

        return redirect()->route('dashboard')->with('success', 'Bienvenue ! Vous avez rejoint la colocation avec succès.');
    }
    public function leave()
    {
        $user = auth()->user();
        $colocation = $user->colocations()->wherePivot('left_at', null)->first();

        if (!$colocation) {
            abort(403, 'Vous n\'êtes pas dans une colocation active.');
        }
        //reucper les dettes non payées de l'utilisateur
        $hasDebts = Settlement::where('user_id', $user->id)->where('is_paid', false)->exists();

        // si c true -1 score si c false +1
        $hasDebts ? $user->decrement('reputation_score') : $user->increment('reputation_score');

        $user->colocations()->updateExistingPivot($colocation->id, ['left_at' => now()]);

        return redirect()->route('dashboard')->with('success', "Vous avez quitté la colocation.");
    }

    public function cancel()
    {
        $owner = auth()->user();
        $colocation = $owner->colocations()->wherePivot('role', 'owner')->where('status', 'active')->first();

        if (!$colocation) {
            abort(403, 'Vous n\'êtes pas owner de cette colocation.');
        }
        // Recup toutes les dettes non payées de la coloc
        $debts = Settlement::where('is_paid', false)
            ->whereHas('expense', fn($q) => $q->where('colocation_id', $colocation->id))
            ->get();

        foreach ($debts as $debt) {
            $debt->update(['user_id' => $owner->id]);
        }
        // calcul reputation owner selon les dettes restantes
        $debts->count() > 0 ? $owner->decrement('reputation_score') : $owner->increment('reputation_score');

        // fermer la coloc
        $colocation->update(['status' => 'cancelled']);
        $colocation->users()->updateExistingPivot($colocation->users->pluck('id'), ['left_at' => now()]);

        return redirect()->route('dashboard')->with('success', "Colocation annulée. Dettes imputées à l'owner.");
    }
}
