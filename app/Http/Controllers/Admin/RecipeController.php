<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Models\Product;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    /**
     * Affiche la liste des recettes
     */
    public function index()
    {
        $recipes = Recipe::with(['product', 'ingredient'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $products = Product::where('product_type', 'manufactured')
            ->orderBy('product_name')
            ->get();
            
        $ingredients = Ingredient::orderBy('name')->get();
            
        return view('admin.fabrication.recipes.index', compact('recipes', 'products', 'ingredients'));
    }


    /**
     * Affiche le formulaire de création d'une recette
     * Pour un produit manufactured existant
     */
    public function create(Request $request)
    {
        $productId = $request->get('product_id');
        
        // Liste des produits manufactured
        $manufacturedProducts = Product::where('product_type', 'manufactured')
            ->orderBy('product_name')
            ->get();
            
        // Si un produit est sélectionné, récupérer ses ingrédients
        $selectedProduct = null;
        $ingredients = collect();
        
        if ($productId) {
            $selectedProduct = Product::with('recipes.ingredient')->find($productId);
            if ($selectedProduct) {
                // Ingrédients déjà utilisés dans la recette
                $usedIngredientIds = $selectedProduct->recipes->pluck('ingredient_id')->toArray();
                
                // Tous les ingrédients sauf ceux déjà dans la recette
                $ingredients = Ingredient::where('is_active', true)
                    ->whereNotIn('id', $usedIngredientIds)
                    ->with('unit')
                    ->orderBy('name')
                    ->get();
            }
        }
        
        return view('admin.fabrication.recipes.create', compact('manufacturedProducts', 'selectedProduct', 'ingredients', 'productId'));
    }

    /**
     * Enregistre une nouvelle recette (ajoute un ingrédient à un produit)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'ingredient_id' => 'required|exists:ingredients,id',
            'quantity' => 'required|numeric|min:0.0001',
        ]);

        // Vérifier que le produit est de type manufactured
        $product = Product::findOrFail($validated['product_id']);
        if ($product->product_type !== 'manufactured') {
            if ($request->ajax()) {
                return response()->json(['error' => 'Seuls les produits de type manufactured peuvent avoir des recettes.'], 422);
            }
            Session::flash('error', 'Seuls les produits de type "manufactured" peuvent avoir des recettes.');
            return redirect()->route('admin.fabrication.recipes.index');
        }

        // Vérifier si l'ingrédient n'est pas déjà dans la recette
        $exists = Recipe::where('product_id', $validated['product_id'])
            ->where('ingredient_id', $validated['ingredient_id'])
            ->exists();
            
        if ($exists) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Cet ingrédient est déjà dans la recette de ce produit.'], 422);
            }
            Session::flash('error', 'Cet ingrédient est déjà dans la recette de ce produit.');
            return redirect()->route('admin.fabrication.recipes.index');
        }

        Recipe::create([
            'product_id' => $validated['product_id'],
            'ingredient_id' => $validated['ingredient_id'],
            'quantity' => $validated['quantity'],
        ]);


        if ($request->ajax()) {
            return response()->json(['success' => 'Recette créée avec succès.']);
        }

        Session::flash('success', 'Recette créée avec succès.');
        return redirect()->route('admin.fabrication.recipes.index');
    }


    /**
     * Affiche le formulaire d'édition d'une recette
     */
    public function edit(Recipe $recipe)
    {
        $recipe->load(['product', 'ingredient']);
        
        $ingredients = Ingredient::where('is_active', true)
            ->with('unit')
            ->orderBy('name')
            ->get();
            
        return view('admin.fabrication.recipes.edit', compact('recipe', 'ingredients'));
    }

    /**
     * Met à jour une recette
     */
    public function update(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0.0001',
        ]);

        $recipe->update(['quantity' => $validated['quantity']]);

        if ($request->ajax()) {
            return response()->json(['success' => 'Recette mise à jour avec succès.']);
        }

        Session::flash('success', 'Recette mise à jour avec succès.');
        return redirect()->route('admin.fabrication.recipes.index');
    }


    /**
     * Supprime une recette (retire un ingrédient de la recette)
     */
    public function destroy(Request $request, Recipe $recipe)
    {
        $recipe->delete();

        if ($request->ajax()) {
            return response()->json(['success' => 'Recette supprimée avec succès.']);
        }

        Session::flash('success', 'Recette supprimée avec succès.');
        return redirect()->route('admin.fabrication.recipes.index');
    }


    /**
     * Affiche les détails d'une recette pour un produit
     */
    public function show(Product $product)
    {
        $product->load(['recipes.ingredient.unit', 'recipes.ingredient.currency']);
        
        if ($product->product_type !== 'manufactured') {
            Session::flash('error', 'Ce produit n\'est pas de type manufactured.');
            return redirect()->route('admin.fabrication.recipes.index');
        }
        
        $totalCost = $product->calculateManufacturingCost();
        
        return view('admin.fabrication.recipes.show', compact('product', 'totalCost'));
    }

    /**
     * API: Retourne les ingrédients disponibles pour un produit
     */
    public function getAvailableIngredients(Request $request)
    {
        $productId = $request->get('product_id');
        
        if (!$productId) {
            return response()->json([]);
        }
        
        // Ingrédients déjà utilisés
        $usedIngredientIds = Recipe::where('product_id', $productId)
            ->pluck('ingredient_id')
            ->toArray();
        
        $ingredients = Ingredient::where('is_active', true)
            ->whereNotIn('id', $usedIngredientIds)
            ->with('unit')
            ->orderBy('name')
            ->get();
            
        return response()->json($ingredients);
    }
}
