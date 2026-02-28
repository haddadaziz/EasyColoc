<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $colocation = Auth::user()->colocations()->first();

        if (!$colocation) {
            return redirect()->route('dashboard')->with('error', 'Rejoignez une colocation d\'abord.');
        }

        $categories = $colocation->categories;

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $colocation = Auth::user()->colocations()->first();

        Category::create([
            'colocation_id' => $colocation->id,
            'name' => $request->name,
        ]);

        return back()->with('success', 'Catégorie "' . $request->name . '" ajoutée !');
    }

    public function destroy(Category $category)
    {
        $colocation = Auth::user()->colocations()->first();

        if ($category->colocation_id !== $colocation->id) {
            return back()->with('error', 'Action non autorisée.');
        }

        $category->delete();
        return back()->with('success', 'Catégorie supprimée.');
    }
}
