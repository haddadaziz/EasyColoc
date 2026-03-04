<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Settlement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function create()
    {
        $user = auth()->user();
        $colocation = $user->colocations()->wherePivot('left_at', null)->first();

        // VERROU : Si la coloc est annulée, on redirige avec une erreur
        if (!$colocation || $colocation->status === 'cancelled') {
            return redirect()->route('dashboard')->with('error', 'Action impossible : cette colocation est en cours de fermeture.');
        }

        return view('expenses.create', compact('colocation'));
    }

    public function store(Request $request)
    {
        $colocation = Auth::user()->colocations()->wherePivot('left_at', null)->first();

        if(!$colocation || $colocation->status ==='cancelled'){
            return redirect()->route('dashboard')->with('error', 'Action impossible : cette colocation est fermée.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'category_id' => 'required|exists:categories,id', // Changé ici
            'expense_date' => 'required|date',
            'paid_by' => 'required|exists:users,id',
        ]);

        $expense = Expense::create([
            'colocation_id' => $colocation->id,
            'user_id' => $request->paid_by,
            'title' => $request->title,
            'amount' => $request->amount,
            'category_id' => $request->category_id, // Changé ici
            'expense_date' => $request->expense_date,
        ]);

        $members = $colocation->users;
        $memberCount = $members->count();

        if ($memberCount > 0) {
            $share = $request->amount / $memberCount;

            foreach ($members as $member) {
                Settlement::create([
                    'expense_id' => $expense->id,
                    'user_id' => $member->id,
                    'amount_due' => $share,
                    'is_paid' => ($member->id == $request->paid_by),
                ]);
            }
        }

        return redirect()->route('expenses.index')->with('success', 'Dépense enregistrée et répartie !');
    }
    public function index(Request $request)
    {
        $user = auth()->user();
        $colocation = $user->colocations()->first();

        if (!$colocation) {
            return redirect()->route('dashboard')->with('error', 'Rejoignez une coloc d\'abord !');
        }

        $query = $colocation->expenses()->with(['user', 'category']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->get();

        $categories = $colocation->categories;
        $members = $colocation->users;

        return view('expenses.index', compact('expenses', 'colocation', 'categories', 'members'));
    }
    public function markAsPaid(Settlement $settlement)
    {
        if ($settlement->expense->user_id !== auth()->id()) {
            return back()->with('error', 'Seul celui qui a payé peut valider le remboursement.');
        }

        $settlement->update(['is_paid' => true]);
        $settlement->expense->user->increment('reputation_score', 1);
        return back()->with('success', 'Remboursement validé !');
    }
    public function destroy(Expense $expense)
    {
        if ($expense->user_id !== auth()->id()) {
            return back()->with('error', 'Tu ne peux pas supprimer une dépense que tu n\'as pas payée.');
        }

        $expense->delete();
        return back()->with('success', 'Dépense supprimée avec succès.');
    }
}
