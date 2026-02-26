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
        // Lier l'utilisateur comme owner dans la table pivot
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

        $invitation->delete();

        return redirect()->route('dashboard')->with('success', 'Bienvenue ! Vous avez rejoint la colocation avec succès.');
    }
}
