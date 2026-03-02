<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Models\Product;
use App\Models\Ingredient;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class StockMovementController extends Controller
{
    /**
     * Affiche la liste des mouvements de stock
     */
   public function index(Request $request)
    {
        $query = StockMovement::with(['movable', 'currency']); // ← CHANGEMENT ICI

        // Filtrage par type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        // Filtrage par movable_type (product ou ingredient)
        if ($request->has('movable_type') && $request->movable_type) {
            $query->where('movable_type', $request->movable_type);
        }

        // Filtrage par movable_id
        if ($request->has('movable_id') && $request->movable_id) {
            $query->where('movable_id', $request->movable_id);
        }

        // Filtrage par date
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $stockMovements = $query->orderBy('created_at', 'desc')->get();

        $currencies = Currency::orderBy('currency_name')->get();

        return view('admin.fabrication.stock_movements.index', compact('stockMovements', 'currencies'));
    }



    /**
     * Affiche le formulaire de création d'un mouvement de stock
     */
    public function create()
    {
        $currencies = Currency::orderBy('currency_name')->get();
        
        return view('admin.fabrication.stock_movements.create', compact('currencies'));
    }


    /**
     * Enregistre un nouveau mouvement de stock
     * Gère le calcul du coût moyen pondéré pour les achats
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'movable_type' => 'required|in:product,ingredient',
        'movable_id'   => 'required|integer',
        'type'         => 'required|in:purchase,sale,adjustment,production,return,loss',
        'quantity'     => 'required|numeric|min:0.0001',
        'unit_cost'    => 'nullable|numeric|min:0',
        'currency_id'  => 'required|exists:currencies,id',
        'exchange_rate'=> 'nullable|numeric|min:0',
        'notes'        => 'nullable|string',
    ]);

    $validated['user_id']       = Auth::id();
    $validated['exchange_rate'] = $validated['exchange_rate'] ?? 1;
    $validated['total_cost']    = ($validated['quantity'] * ($validated['unit_cost'] ?? 0)) * $validated['exchange_rate'];

    // 🔁 Remplacer 'product'/'ingredient' par le nom complet de la classe
    if ($validated['movable_type'] === 'product') {
        $movable = Product::findOrFail($validated['movable_id']);
        $validated['movable_type'] = Product::class;  // 'App\Models\Product'
    } else {
        $movable = Ingredient::findOrFail($validated['movable_id']);
        $validated['movable_type'] = Ingredient::class; // 'App\Models\Ingredient'
    }

    $validated['reference'] = $this->generateReference($validated['type']);

    \DB::beginTransaction();
    try {
        // Mise à jour du stock selon le type de mouvement
        if (in_array($validated['type'], ['purchase', 'return'])) {
            $currentStock = $movable->stock_quantity ?? 0;
            $currentCost  = $movable->cost_per_unit ?? 0;
            $newQuantity  = $validated['quantity'];
            $newCost      = $validated['unit_cost'] ?? 0;

            if ($currentStock + $newQuantity > 0) {
                $movable->cost_per_unit = (($currentStock * $currentCost) + ($newQuantity * $newCost)) / ($currentStock + $newQuantity);
            }
            $movable->stock_quantity = $currentStock + $newQuantity;
            $movable->save();

        } elseif (in_array($validated['type'], ['sale', 'loss'])) {
            $currentStock = $movable->stock_quantity ?? 0;
            $newStock = $currentStock - $validated['quantity'];
            if ($newStock < 0) {
                throw new \Exception('Stock insuffisant pour ce mouvement.');
            }
            $movable->stock_quantity = $newStock;
            $movable->save();

        } elseif ($validated['type'] === 'adjustment') {
            $movable->stock_quantity = $validated['quantity'];
            $movable->save();
        }

        // Création du mouvement
        StockMovement::create($validated);
        \DB::commit();

        return response()->json(['success' => true, 'message' => 'Mouvement enregistré avec succès.']);

    } catch (\Exception $e) {
        \DB::rollback();
        return response()->json(['error' => $e->getMessage()], 422);
    }
}

    /**
     * Affiche les détails d'un mouvement de stock
     */
    public function show(StockMovement $stockMovement)
    {
        $stockMovement->load(['movable', 'user', 'currency']);
        
        return view('admin.fabrication.stock_movements.show', compact('stockMovement'));
    }

    /**
     * Supprime un mouvement de stock (non recommandé car ça impacte les stocks)
     */
    public function destroy(Request $request, StockMovement $stockMovement)
    {
        if ($request->ajax()) {
            return response()->json(['error' => 'La suppression d\'un mouvement de stock n\'est pas autorisée.'], 422);
        }
        Session::flash('error', 'La suppression d\'un mouvement de stock n\'est pas autorisée.');
        return redirect()->route('admin.fabrication.stock_movements.index');
    }


    /**
     * Génère une référence pour le mouvement
     */
    private function generateReference(string $type): string
    {
        $prefix = match($type) {
            'purchase' => 'ACH',
            'sale' => 'VTE',
            'adjustment' => 'ADJ',
            'production' => 'PROD',
            'return' => 'RET',
            'loss' => 'PTE',
            default => 'MV',
        };

        return $prefix . '-' . date('Ymd') . '-' . strtoupper(uniqid());
    }

    /**
     * API: Retourne les produits disponibles pour un mouvement
     */
    public function getProducts(Request $request)
    {
        $search = $request->get('search', '');
        
        $products = Product::where('product_name', 'like', "%{$search}%")
            ->orWhere('barcode', 'like', "%{$search}%")
            ->limit(20)
            ->get()
            ->map(function($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->product_name,
                    'type' => 'product',
                    'stock' => $p->quantity,
                    'cost' => $p->avrg_cost,
                ];
            });

        return response()->json($products);
    }

    /**
     * API: Retourne les ingrédients disponibles pour un mouvement
     */
    public function getIngredients(Request $request)
    {
        $search = $request->get('search', '');
        
        $ingredients = Ingredient::where('name', 'like', "%{$search}%")
            ->with('unit')
            ->limit(20)
            ->get()
            ->map(function($i) {
                return [
                    'id' => $i->id,
                    'name' => $i->name,
                    'type' => 'ingredient',
                    'stock' => $i->stock_quantity,
                    'cost' => $i->cost_per_unit,
                    'unit' => $i->unit ? $i->unit->abbreviation : '',
                ];
            });

        return response()->json($ingredients);
    }
}
