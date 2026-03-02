<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Unit;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class IngredientController extends Controller
{
    /**
     * Affiche la liste des ingrédients
     */
    public function index()
    {
        $ingredients = Ingredient::with(['unit', 'currency'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $units = Unit::orderBy('name')->get();
        $currencies = Currency::orderBy('currency_name')->get();

            
        return view('admin.fabrication.ingredients.index', compact('ingredients', 'units', 'currencies'));
    }


    /**
     * Affiche le formulaire de création d'un ingrédient
     */
    public function create()
    {
        $units = Unit::orderBy('name')->get();
        $currencies = Currency::orderBy('currency_name')->get();
        
        return view('admin.fabrication.ingredients.create', compact('units', 'currencies'));
    }


    /**
     * Enregistre un nouvel ingrédient
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit_id' => 'required|exists:units,id',
            'currency_id' => 'required|exists:currencies,id',
            'cost_per_unit' => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'alert_threshold' => 'required|numeric|min:0',
        ]);

        Ingredient::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => 'Ingrédient créé avec succès.']);
        }

        Session::flash('success', 'Ingrédient créé avec succès.');
        return redirect()->route('admin.fabrication.ingredients.index');
    }


    /**
     * Affiche le formulaire d'édition d'un ingrédient
     */
    public function edit(Ingredient $ingredient)
    {
        $units = Unit::orderBy('name')->get();
        $currencies = Currency::orderBy('currency_name')->get();
        
        return view('admin.fabrication.ingredients.edit', compact('ingredient', 'units', 'currencies'));
    }


    /**
     * Met à jour un ingrédient
     */
    public function update(Request $request, Ingredient $ingredient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit_id' => 'required|exists:units,id',
            'currency_id' => 'required|exists:currencies,id',
            'cost_per_unit' => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'alert_threshold' => 'required|numeric|min:0',
        ]);

        $ingredient->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => 'Ingrédient mis à jour avec succès.']);
        }

        Session::flash('success', 'Ingrédient mis à jour avec succès.');
        return redirect()->route('admin.fabrication.ingredients.index');
    }

    /**
     * Supprime un ingrédient
     */
    public function destroy(Request $request, Ingredient $ingredient)
    {
        // Vérifier si l'ingrédient est utilisé dans des recettes
        if ($ingredient->recipes()->count() > 0) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Impossible de supprimer cet ingrédient car il est utilisé dans des recettes.'], 422);
            }
            Session::flash('error', 'Impossible de supprimer cet ingrédient car il est utilisé dans des recettes.');
            return redirect()->route('admin.fabrication.ingredients.index');
        }

        $ingredient->delete();

        if ($request->ajax()) {
            return response()->json(['success' => 'Ingrédient supprimé avec succès.']);
        }

        Session::flash('success', 'Ingrédient supprimé avec succès.');
        return redirect()->route('admin.fabrication.ingredients.index');
    }


    /**
     * Affiche les détails d'un ingrédient
     */
    public function show(Ingredient $ingredient)
    {
        $ingredient->load(['unit', 'currency', 'stockMovements']);
        
        return view('admin.fabrication.ingredients.show', compact('ingredient'));
    }
}
