<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Settlement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    /**
     * Affiche le formulaire de création de dépense
     */
    public function create()
    {
        $colocation = Auth::user()->colocations()->first();

        if (!$colocation) {
            return redirect()->route('dashboard')->with('error', 'Vous devez faire partie d\'une colocation pour ajouter une dépense.');
        }
        return view('expenses.create', compact('colocation'));
    }

    /**
     * Enregistre la dépense et divise la part entre les membres
     */
    public function store(Request $request)
    {
        $colocation = Auth::user()->colocations()->first();

        if (!$colocation) {
            abort(403, 'Colocation introuvable.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'category' => 'required|string',
            'expense_date' => 'required|date',
            'paid_by' => 'required|exists:users,id',
        ]);
        $expense = Expense::create([
            'colocation_id' => $colocation->id,
            'user_id' => $request->paid_by,
            'title' => $request->title,
            'amount' => $request->amount,
            'category' => $request->category,
            'expense_date' => $request->expense_date,
        ]);

        $members = $colocation->users;
        $memberCount = $members->count();

        if ($memberCount > 0) {
            $share = $request->amount / $memberCount;

            foreach ($members as $member) {
                if ($member->id != $request->paid_by) {
                    Settlement::create([
                        'expense_id' => $expense->id,
                        'user_id' => $member->id,
                        'amount_due' => $share,
                        'is_paid' => false,
                    ]);
                }
            }
        }

        return redirect()->route('dashboard')->with('success', 'Dépense enregistrée et répartie !');
    }
    public function index()
    {
        $colocation = auth()->user()->colocations()->first();

        if (!$colocation) {
            return redirect()->route('dashboard')->with('error', 'Rejoignez une coloc d\'abord !');
        }

        $expenses = $colocation->expenses()->with('user')->orderBy('created_at', 'desc')->get();

        return view('expenses.index', compact('expenses', 'colocation'));
    }
}
