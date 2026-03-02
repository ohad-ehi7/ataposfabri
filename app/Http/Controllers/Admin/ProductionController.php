<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Production;
use App\Models\ProductionIngredient;
use App\Models\Product;
use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProductionController extends Controller
{
    /**
     * Affiche la liste des productions
     */
    public function index()
    {
        $productions = Production::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Produits manufacturés avec recettes pour le formulaire
        $products = Product::where('product_type', 'manufactured')
            ->whereHas('recipes')
            ->with('recipes')
            ->orderBy('product_name')
            ->get();
            
        // Recipes groupées par produit et nom de recette
        $recipes = \App\Models\Recipe::with(['product', 'ingredient'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function($recipe) {
                return $recipe->product_id . '-' . $recipe->name;
            });
            
        return view('admin.fabrication.productions.index', compact('productions', 'products', 'recipes'));
    }



    /**
     * Affiche le formulaire de création d'une production
     */
    public function create()
    {
        // Produits manufacturés avec recettes
        $products = Product::where('product_type', 'manufactured')
            ->whereHas('recipes') // Uniquement ceux qui ont une recette
            ->with('recipes.ingredient.unit')
            ->orderBy('product_name')
            ->get();
            
        return view('admin.fabrication.productions.create', compact('products'));
    }

    /**
     * Enregistre une nouvelle production
     * Utilise une transaction pour garantir la cohérence
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'recipe_name' => 'required|string|max:255',
            'quantity_produced' => 'required|numeric|min:0.0001',
            'notes' => 'nullable|string',
            'update_finished_stock' => 'nullable|in:0,1',
        ]);

        // Convertir la valeur en boolean
        $validated['update_finished_stock'] = $request->input('update_finished_stock') == '1';
        $validated['user_id'] = Auth::id();

        // Vérifier que le produit a une recette avec ce nom
        $recipes = \App\Models\Recipe::where('product_id', $validated['product_id'])
            ->where('name', $validated['recipe_name'])
            ->with('ingredient.unit')
            ->get();
        
        if ($recipes->isEmpty()) {
            Session::flash('error', 'Ce produit n\'a pas de recette définie avec ce nom.');
            return redirect()->route('admin.fabrication.productions.index');
        }

        $product = Product::findOrFail($validated['product_id']);

        // Calculer les quantités d'ingrédients nécessaires
        $ingredientsNeeded = [];
        $totalCost = 0;
        
        foreach ($recipes as $recipe) {
            $quantityNeeded = $recipe->quantity * $validated['quantity_produced'];
            $ingredient = $recipe->ingredient;
            
            // Vérifier la disponibilité en stock
            if ($ingredient->stock_quantity < $quantityNeeded) {
                Session::flash('error', 'Stock insuffisant pour l\'ingrédient: ' . $ingredient->name . 
                    '. Disponible: ' . $ingredient->stock_quantity . ' ' . $ingredient->unit->abbreviation . 
                    ', Requis: ' . $quantityNeeded);
                return redirect()->route('admin.fabrication.productions.index');
            }
            
            $cost = $quantityNeeded * $ingredient->cost_per_unit;
            $totalCost += $cost;
            
            $ingredientsNeeded[] = [
                'ingredient' => $ingredient,
                'quantity_needed' => $quantityNeeded,
                'unit_cost' => $ingredient->cost_per_unit,
                'total_cost' => $cost,
            ];
        }

        // Transaction pour garantir la cohérence
        DB::beginTransaction();
        try {
            // Créer l'enregistrement de production
            $production = Production::create([
                'product_id' => $validated['product_id'],
                'recipe_name' => $validated['recipe_name'],
                'quantity_produced' => $validated['quantity_produced'],
                'total_cost' => $totalCost,
                'notes' => $validated['notes'],
                'update_finished_stock' => $validated['update_finished_stock'],
                'user_id' => $validated['user_id'],
            ]);

            // Enregistrer les ingrédients utilisés et déduire du stock
            foreach ($ingredientsNeeded as $item) {
                // Créer l'enregistrement production_ingredient
                ProductionIngredient::create([
                    'production_id' => $production->id,
                    'ingredient_id' => $item['ingredient']->id,
                    'quantity_used' => $item['quantity_needed'],
                    'unit_cost' => $item['unit_cost'],
                    'total_cost' => $item['total_cost'],
                ]);

                // Déduire du stock de l'ingrédient
                $item['ingredient']->stock_quantity -= $item['quantity_needed'];
                $item['ingredient']->save();

                // Enregistrer le mouvement de stock
                StockMovement::create([
                    'reference' => 'PROD-' . $production->id . '-' . time(),
                    'type' => 'production',
                    'movable_type' => 'ingredient',
                    'movable_id' => $item['ingredient']->id,
                    'quantity' => $item['quantity_needed'],
                    'unit_cost' => $item['unit_cost'],
                    'total_cost' => $item['total_cost'],
                    'user_id' => $validated['user_id'],
                    'currency_id' => $item['ingredient']->currency_id,
                    'exchange_rate' => 1,
                    'notes' => 'Production: ' . $product->product_name . ' - ' . $validated['recipe_name'] . ' (qty: ' . $validated['quantity_produced'] . ')',
                ]);
            }

            // Optionnel: Augmenter le stock du produit fini
            if ($validated['update_finished_stock']) {
                $product->quantity += $validated['quantity_produced'];
                $product->save();

                // Enregistrer le mouvement de stock pour le produit
                StockMovement::create([
                    'reference' => 'PROD-' . $production->id . '-FINI',
                    'type' => 'production',
                    'movable_type' => 'product',
                    'movable_id' => $product->id,
                    'quantity' => $validated['quantity_produced'],
                    'unit_cost' => $totalCost / $validated['quantity_produced'],
                    'total_cost' => $totalCost,
                    'user_id' => $validated['user_id'],
                    'currency_id' => $product->currency_id,
                    'exchange_rate' => 1,
                    'notes' => 'Production terminée: ' . $product->product_name . ' - ' . $validated['recipe_name'],
                ]);
            }

            DB::commit();

            Session::flash('success', 'Production enregistrée avec succès. Coût total: ' . number_format($totalCost, 2));
            return redirect()->route('admin.fabrication.productions.index');

        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Erreur lors de l\'enregistrement de la production: ' . $e->getMessage());
            return redirect()->route('admin.fabrication.productions.index');
        }
    }

    /**
     * Affiche les détails d'une production
     */
    public function show(Production $production)
    {
        $production->load(['product', 'user', 'productionIngredients.ingredient.unit']);
        
        return view('admin.fabrication.productions.index', compact('production'));
    }

    /**
     * Affiche le formulaire d'édition d'une production
     */
    public function edit(Production $production)
    {
        // Les productions ne devraient pas être modifiées après création
        // Pour simplifier, on redirige vers show
        return redirect()->route('admin.fabrication.productions.index', $production->id);
    }

    /**
     * Met à jour une production (non implémenté pour le moment)
     */
    public function update(Request $request, Production $production)
    {
        Session::flash('error', 'La modification d\'une production n\'est pas autorisée.');
        return redirect()->route('admin.fabrication.productions.index', $production->id);
    }

    /**
     * Supprime une production (non recommandé car ça implique de restaurer les stocks)
     */
    public function destroy(Production $production)
    {
        Session::flash('error', 'La suppression d\'une production n\'est pas autorisée.Contactez l\'administrateur si nécessaire.');
        return redirect()->route('admin.fabrication.productions.index');
    }

    /**
     * API: Retourne les détails de la recette d'un produit
     */
    public function getRecipeDetails(Request $request)
    {
        $productId = $request->get('product_id');
        $quantity = floatval($request->get('quantity', 1));
        
        if (!$productId) {
            return response()->json(['error' => 'Produit non spécifié'], 400);
        }

        $product = Product::with('recipes.ingredient.unit')
            ->find($productId);

        if (!$product) {
            return response()->json(['error' => 'Produit non trouvé'], 404);
        }

        if ($product->recipes->isEmpty()) {
            return response()->json(['error' => 'Ce produit n\'a pas de recette'], 400);
        }

        $ingredients = [];
        $totalCost = 0;
        $canProduce = true;
        $messages = [];

        foreach ($product->recipes as $recipe) {
            $quantityNeeded = $recipe->quantity * $quantity;
            $ingredient = $recipe->ingredient;
            $cost = $quantityNeeded * $ingredient->cost_per_unit;
            $totalCost += $cost;

            $available = $ingredient->stock_quantity;
            $isAvailable = $available >= $quantityNeeded;

            if (!$isAvailable) {
                $canProduce = false;
                $messages[] = 'Stock insuffisant pour ' . $ingredient->name . 
                    ': disponible ' . $available . ', requis ' . $quantityNeeded;
            }

            $ingredients[] = [
                'id' => $ingredient->id,
                'name' => $ingredient->name,
                'unit' => $ingredient->unit->abbreviation,
                'quantity_needed' => $quantityNeeded,
                'available' => $available,
                'unit_cost' => $ingredient->cost_per_unit,
                'total_cost' => $cost,
                'is_available' => $isAvailable,
            ];
        }

        // Générer le HTML pour l'affichage dans le modal
        $ingredientsHtml = '<table class="table table-sm table-bordered"><thead><tr><th>Ingrédient</th><th>Requis</th><th>Disponible</th><th>Coût Unit.</th><th>Coût Total</th></tr></thead><tbody>';
        foreach ($ingredients as $ing) {
            $statusClass = $ing['is_available'] ? 'text-success' : 'text-danger';
            $ingredientsHtml .= '<tr>';
            $ingredientsHtml .= '<td>' . $ing['name'] . '</td>';
            $ingredientsHtml .= '<td>' . number_format($ing['quantity_needed'], 4) . ' ' . $ing['unit'] . '</td>';
            $ingredientsHtml .= '<td class="' . $statusClass . '">' . number_format($ing['available'], 4) . ' ' . $ing['unit'] . '</td>';
            $ingredientsHtml .= '<td>' . number_format($ing['unit_cost'], 4) . '</td>';
            $ingredientsHtml .= '<td>' . number_format($ing['total_cost'], 2) . '</td>';
            $ingredientsHtml .= '</tr>';
        }
        $ingredientsHtml .= '</tbody></table>';

        return response()->json([
            'success' => true,
            'product' => $product->product_name,
            'quantity' => $quantity,
            'ingredients' => $ingredients,
            'ingredients_html' => $ingredientsHtml,
            'total_cost' => number_format($totalCost, 2),
            'can_produce' => $canProduce,
            'messages' => $messages,
        ]);
    }

}
