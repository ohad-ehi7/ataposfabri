<?php

namespace App\Http\Controllers\Admin;

use Toastr;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\PurchaseReturn;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseReturnRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class PurchaseReturnController extends Controller
{
  public function index()
    {
        $allPurchaseReturns = PurchaseReturn::with(['product', 'supplier', 'purchase'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalReturns = PurchaseReturn::sum('total_cost');
        $totalPending = PurchaseReturn::where('status', PurchaseReturn::STATUS_PENDING)->sum('total_cost');
        $totalApproved = PurchaseReturn::where('status', PurchaseReturn::STATUS_APPROVED)->sum('total_cost');
        $allSuppliers = Supplier::all();
        $allProducts = Product::all();
        $allPurchase = Purchase::all();

        return view('admin.purchase.purchasereturn', compact(
            'allPurchaseReturns',
            'totalReturns',
            'totalPending',
            'totalApproved',
            'allSuppliers',
            'allProducts',
            'allPurchase'
        ));
    }

    public function addPurchaseReturn(PurchaseReturnRequest $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $purchase = Purchase::with(['product', 'supplier'])->findOrFail($validated['purchase_id']);

            // Vérification de la quantité
            if ($validated['quantity'] > $purchase->quantity) {
                throw new \Exception('La quantité retournée ne peut pas dépasser la quantité achetée');
            }

            // Création du retour
            $purchaseReturn = PurchaseReturn::create([
                'purchasereturn_code' => PurchaseReturn::generateReturnCode(),
                'purchase_id' => $purchase->id,
                'product_id' => $purchase->product_id,
                'supplier_id' => $purchase->supplier_id,
                'quantity' => $validated['quantity'],
                'unit_cost' => $purchase->unit_cost,
                'total_cost' => $validated['quantity'] * $purchase->unit_cost,
                'return_date' => $validated['return_date'],
                'reason' => $validated['reason'],
                'status' => $validated['status'],
                'payment_method' => $validated['payment_method']
            ]);

            // Si le retour est approuvé
            if ($validated['status'] === PurchaseReturn::STATUS_APPROVED) {
                // Mise à jour du stock
                $product = Product::find($purchase->product_id);
                $product->decrement('quantity', $validated['quantity']);

                // Mise à jour de l'achat original
                $purchase->decrement('quantity', $validated['quantity']);
                $purchase->total_cost = $purchase->quantity * $purchase->unit_cost;
                $purchase->save();

                // Si paiement cash, enregistrer la transaction
                if ($validated['payment_method'] === PurchaseReturn::PAYMENT_CASH) {
                    // Ici vous pourriez appeler un service de transaction financière
                }
            }

            DB::commit();
            return response()->json(['success' => 'Retour d\'achat ajouté avec succès']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function getPurchaseDetails($id)
    {
        try {
            $purchase = Purchase::with(['product', 'supplier'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'supplier_id' => $purchase->supplier_id,
                'supplier_name' => $purchase->supplier->fullname,
                'product_id' => $purchase->product_id,
                'product_name' => $purchase->product->product_name,
                'unit_cost' => $purchase->unit_cost,
                'max_quantity' => $purchase->quantity
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase not found or error occurred'
            ], 404);
        }
    }


public function updatePurchaseReturn(PurchaseReturnRequest $request)
{
    try {
        DB::beginTransaction();

        // Récupération du retour existant
        $purchaseReturn = PurchaseReturn::with(['purchase', 'product'])->findOrFail($request->id);
        $originalStatus = $purchaseReturn->status;
        $originalQuantity = $purchaseReturn->quantity;

        // Validation des données
        $validated = $request->validated();

        // Vérification de la quantité
        $purchase = $purchaseReturn->purchase;
        $availableQuantity = $purchase->quantity + $originalQuantity;

        if ($validated['quantity'] > $availableQuantity) {
            return response()->json([
                'error' => "La quantité retournée ($validated[quantity]) ne peut pas dépasser la quantité disponible ($availableQuantity)"
            ], 422);
        }

        // Mise à jour du retour
        $purchaseReturn->update([
            'quantity' => $validated['quantity'],
            'total_cost' => $validated['quantity'] * $purchaseReturn->unit_cost,
            'return_date' => $validated['return_date'],
            'reason' => $validated['reason'],
            'status' => $validated['status'],
            'payment_method' => $validated['payment_method']
        ]);

        // Gestion des changements d'état et de quantité
        if ($originalStatus !== $validated['status'] || $originalQuantity != $validated['quantity']) {
            $product = $purchaseReturn->product;
            $quantityDiff = $originalQuantity - $validated['quantity'];

            // Cas 1: Statut change vers approved
            if ($originalStatus !== 'approved' && $validated['status'] === 'approved') {
                $product->decrement('quantity', $validated['quantity']);
                $purchase->decrement('quantity', $validated['quantity']);
            }
            // Cas 2: Statut change depuis approved
            elseif ($originalStatus === 'approved' && $validated['status'] !== 'approved') {
                $product->increment('quantity', $originalQuantity);
                $purchase->increment('quantity', $originalQuantity);
            }
            // Cas 3: Quantité modifiée sur un retour approuvé
            elseif ($originalStatus === 'approved' && $validated['status'] === 'approved') {
                if ($quantityDiff > 0) {
                    $product->increment('quantity', $quantityDiff);
                    $purchase->increment('quantity', $quantityDiff);
                } else {
                    $product->decrement('quantity', abs($quantityDiff));
                    $purchase->decrement('quantity', abs($quantityDiff));
                }
            }

            // Mise à jour du coût total de l'achat original
            $purchase->total_cost = $purchase->quantity * $purchase->unit_cost;
            $purchase->save();
        }

        DB::commit();
        return response()->json(['success' => 'Retour d\'achat mis à jour avec succès']);

    } catch (ModelNotFoundException $e) {
        DB::rollBack();
        return response()->json(['error' => 'Retour d\'achat introuvable'], 404);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
public function deletePurchaseReturn(PurchaseReturn $purchaseReturn)
{
    try {
        DB::beginTransaction();

        $product = $purchaseReturn->product;
        $purchase = $purchaseReturn->purchase;

        // Si le retour était approuvé, on remet la quantité au stock et à l'achat
        if ($purchaseReturn->status === 'approved') {
            $product->increment('quantity', $purchaseReturn->quantity);
            $purchase->increment('quantity', $purchaseReturn->quantity);

            // Mise à jour du coût total de l'achat
            $purchase->total_cost = $purchase->quantity * $purchase->unit_cost;
            $purchase->save();
        }

        $purchaseReturn->delete();

        DB::commit();
        return response()->json(['success' => 'Retour d\'achat supprimé avec succès']);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

}
