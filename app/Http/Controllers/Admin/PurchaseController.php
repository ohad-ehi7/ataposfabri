<?php

namespace App\Http\Controllers\Admin;

use App\Models\Stock;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseRequest;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        // Récupération des achats avec relations product, supplier et currency
        $allPurchases = Purchase::with(['product', 'supplier', 'currency'])->get();

        // Données nécessaires pour les filtres et formulaires
        $allSuppliers = Supplier::all();
        $allProducts = Product::with('currency')->get(); // Charger la devise avec le produit
        $currencies = Currency::all();

        // Calcul des indicateurs financiers par devise
        $totalsByCurrency = [];
        $cashByCurrency = [];
        $creditByCurrency = [];
        $creditPaidByCurrency = [];
        $creditUnpaidByCurrency = [];

        foreach ($currencies as $currency) {
            $totalsByCurrency[$currency->currency_abbrv] = Purchase::where('currency_id', $currency->id)
                ->sum('total_cost');
            
            $cashByCurrency[$currency->currency_abbrv] = Purchase::where('currency_id', $currency->id)
                ->where('type_purchase', 1)
                ->sum('total_cost');
            
            $creditByCurrency[$currency->currency_abbrv] = Purchase::where('currency_id', $currency->id)
                ->where('type_purchase', 2)
                ->sum('total_cost');
            
            $creditPaidByCurrency[$currency->currency_abbrv] = Purchase::where('currency_id', $currency->id)
                ->where('type_purchase', 2)
                ->where('is_paid', 1)
                ->sum('total_cost');
            
            $creditUnpaidByCurrency[$currency->currency_abbrv] = Purchase::where('currency_id', $currency->id)
                ->where('type_purchase', 2)
                ->where('is_paid', 0)
                ->sum('total_cost');
        }

        return view('admin.purchase.purchase', compact(
            'allPurchases',
            'allSuppliers',
            'allProducts',
            'currencies',
            'totalsByCurrency',
            'cashByCurrency',
            'creditByCurrency',
            'creditPaidByCurrency',
            'creditUnpaidByCurrency'
        ));
    }

    public function addPurchase(PurchaseRequest $request)
    {
        try {
            $validated = $request->validated();

            // Validation quantité positive
            if ($validated['quantity'] <= 0) {
                throw new \Exception('La quantité doit être supérieure à zéro');
            }

            // Récupération du produit et vérification de la devise
            $product = Product::with('currency')->findOrFail($validated['product_id']);
            $purchaseCurrency = Currency::findOrFail($validated['currency_id']);

            // VÉRIFICATION DE LA CORRESPONDANCE DES DEVISES
            if ($product->currency_id && $product->currency_id != $validated['currency_id']) {
                $productCurrency = $product->currency->currency_abbrv;
                $purchaseCurrencyName = $purchaseCurrency->currency_abbrv;
                
                throw new \Exception(
                    "La devise de l'achat ({$purchaseCurrencyName}) ne correspond pas à la devise du produit ({$productCurrency}). " .
                    "Veuillez sélectionner la devise {$productCurrency} pour cet achat."
                );
            }

            // Si le produit n'a pas encore de devise, on l'assigne
            if (!$product->currency_id) {
                $product->update(['currency_id' => $validated['currency_id']]);
            }

            // Calcul du coût total pour cet achat
            $validated['total_cost'] = $validated['quantity'] * $validated['unit_cost'];

            // Définir is_paid selon le type d'achat
            $validated['is_paid'] = ($validated['type_purchase'] == 1) ? 1 : 0;

            // Création de l'achat avec currency_id
            $purchase = Purchase::create($validated);

            // --- Calcul du nouveau coût moyen pondéré ---
            $ancienneQuantite = $product->quantity;
            $ancienCoutMoyen = $product->avrg_cost;

            $nouvelleQuantite = $ancienneQuantite + $validated['quantity'];

            // Total en valeur (ancien stock + nouvel achat)
            $totalValeur = ($ancienneQuantite * $ancienCoutMoyen) + ($validated['quantity'] * $validated['unit_cost']);

            // Nouveau coût moyen
            $nouveauCoutMoyen = $totalValeur / $nouvelleQuantite;

            // --- Mise à jour du prix de vente ---
            $nouveauPrixVente = $nouveauCoutMoyen;

            if (!is_null($product->profit_margin)) {
                $nouveauPrixVente += $nouveauPrixVente * ($product->profit_margin / 100);
            }

            if (!is_null($product->tax)) {
                $nouveauPrixVente += $nouveauPrixVente * ($product->tax / 100);
            }

            // --- Mise à jour du produit ---
            $product->update([
                'quantity' => $nouvelleQuantite,
                'avrg_cost' => $nouveauCoutMoyen,
                'price' => $nouveauPrixVente
            ]);

            // --- Enregistrement dans stocks ---
            Stock::create([
                'old_quantity' => $ancienneQuantite,
                'new_quantity' => $nouvelleQuantite,
                'price' => $nouveauPrixVente,
                'alert_threshold' => $product->alert_threshold,
                'product_id' => $product->id,
                'currency_id' => $purchaseCurrency->id
            ]);

            return response()->json(['success' => 'Achat ajouté et produit mis à jour avec succès']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 422);
        }
    }

    public function update(PurchaseRequest $request)
    {
        DB::beginTransaction();
        try {
            // Récupération de l'achat
            $purchase = Purchase::findOrFail($request->purchase_id);
            $oldProduct = Product::with('currency')->findOrFail($purchase->product_id);
            $newProduct = Product::with('currency')->findOrFail($request->product_id);
            $purchaseCurrency = Currency::findOrFail($request->currency_id);

            // VÉRIFICATION DE LA CORRESPONDANCE DES DEVISES POUR LE NOUVEAU PRODUIT
            if ($newProduct->currency_id && $newProduct->currency_id != $request->currency_id) {
                $productCurrency = $newProduct->currency->currency_abbrv;
                $purchaseCurrencyName = $purchaseCurrency->currency_abbrv;
                
                throw new \Exception(
                    "La devise de l'achat ({$purchaseCurrencyName}) ne correspond pas à la devise du produit ({$productCurrency}). " .
                    "Veuillez sélectionner la devise {$productCurrency} pour cet achat."
                );
            }

            // Si le produit n'a pas encore de devise, on l'assigne
            if (!$newProduct->currency_id) {
                $newProduct->update(['currency_id' => $request->currency_id]);
            }

            // Sauvegarde des anciennes valeurs avant modification
            $ancienneQuantiteAchat = $purchase->quantity;
            $ancienCoutUnitaire = $purchase->unit_cost;

            // Validation et calcul du nouveau total
            $validated = $request->validated();
            $validated['total_cost'] = $validated['quantity'] * $validated['unit_cost'];

            // Mise à jour de is_paid si le type change
            if ($validated['type_purchase'] == 1) { // Si change en CASH
                $validated['is_paid'] = 1;
            } elseif ($purchase->type_purchase == 1 && $validated['type_purchase'] == 2) {
                // Si change de CASH à CREDIT
                $validated['is_paid'] = 0;
            }

            // GESTION DU CHANGEMENT DE PRODUIT
            if ($oldProduct->id != $newProduct->id) {
                // 1. Retirer l'ancien achat de l'ancien produit
                $oldProduct->update([
                    'quantity' => $oldProduct->quantity - $ancienneQuantiteAchat,
                ]);

                // 2. Ajouter le nouvel achat au nouveau produit
                $newQuantity = $newProduct->quantity + $validated['quantity'];
                $newTotalValue = ($newProduct->quantity * $newProduct->avrg_cost) + ($validated['quantity'] * $validated['unit_cost']);
                $newAvgCost = $newQuantity > 0 ? $newTotalValue / $newQuantity : 0;

                // Mise à jour du prix de vente du nouveau produit
                $newSellingPrice = $newAvgCost;
                if (!is_null($newProduct->profit_margin)) {
                    $newSellingPrice += $newSellingPrice * ($newProduct->profit_margin / 100);
                }
                if (!is_null($newProduct->tax)) {
                    $newSellingPrice += $newSellingPrice * ($newProduct->tax / 100);
                }

                $newProduct->update([
                    'quantity' => $newQuantity,
                    'avrg_cost' => $newAvgCost,
                    'price' => $newSellingPrice
                ]);

                // Enregistrement dans stocks pour l'ancien produit
                Stock::create([
                    'old_quantity' => $oldProduct->quantity + $ancienneQuantiteAchat,
                    'new_quantity' => $oldProduct->quantity,
                    'price' => $oldProduct->price,
                    'alert_threshold' => $oldProduct->alert_threshold,
                    'product_id' => $oldProduct->id,
                    'currency_id' => $oldProduct->currency_id,
                    'comment' => 'Ajustement après modification d\'achat ID: ' . $purchase->id . ' (retrait)'
                ]);

                // Enregistrement dans stocks pour le nouveau produit
                Stock::create([
                    'old_quantity' => $newProduct->quantity - $validated['quantity'],
                    'new_quantity' => $newProduct->quantity,
                    'price' => $newSellingPrice,
                    'alert_threshold' => $newProduct->alert_threshold,
                    'product_id' => $newProduct->id,
                    'currency_id' => $purchaseCurrency->id,
                    'comment' => 'Ajustement après modification d\'achat ID: ' . $purchase->id . ' (ajout)'
                ]);

            } else {
                // MÊME PRODUIT
                $ancienneQuantiteProduit = $oldProduct->quantity;

                // --- Calcul du nouveau coût moyen pondéré ---
                // 1. On retire l'ancien achat du calcul
                $quantiteApresRetrait = $ancienneQuantiteProduit - $ancienneQuantiteAchat;
                $totalValeurApresRetrait = ($ancienneQuantiteProduit * $oldProduct->avrg_cost) - ($ancienneQuantiteAchat * $ancienCoutUnitaire);

                // 2. On ajoute le nouvel achat
                $nouvelleQuantite = $quantiteApresRetrait + $validated['quantity'];
                $totalValeur = $totalValeurApresRetrait + ($validated['quantity'] * $validated['unit_cost']);

                // Nouveau coût moyen
                $nouveauCoutMoyen = $nouvelleQuantite > 0 ? $totalValeur / $nouvelleQuantite : 0;

                // --- Mise à jour du prix de vente ---
                $nouveauPrixVente = $nouveauCoutMoyen;

                if (!is_null($oldProduct->profit_margin)) {
                    $nouveauPrixVente += $nouveauPrixVente * ($oldProduct->profit_margin / 100);
                }

                if (!is_null($oldProduct->tax)) {
                    $nouveauPrixVente += $nouveauPrixVente * ($oldProduct->tax / 100);
                }

                // --- Mise à jour du produit ---
                $oldProduct->update([
                    'quantity' => $nouvelleQuantite,
                    'avrg_cost' => $nouveauCoutMoyen,
                    'price' => $nouveauPrixVente
                ]);

                // --- Enregistrement dans stocks ---
                Stock::create([
                    'old_quantity' => $ancienneQuantiteProduit,
                    'new_quantity' => $nouvelleQuantite,
                    'price' => $nouveauPrixVente,
                    'alert_threshold' => $oldProduct->alert_threshold,
                    'product_id' => $oldProduct->id,
                    'currency_id' => $purchaseCurrency->id
                ]);
            }

            // Mise à jour de l'achat
            $purchase->update($validated);

            DB::commit();

            return response()->json([
                'success' => 'Achat mis à jour et produit(s) ajusté(s) avec succès'
            ]);
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json(['error' => 'Achat ou produit introuvable'], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deletePurchase(Purchase $purchase)
    {
        DB::beginTransaction();
        try {
            // Récupération du produit associé
            $product = Product::findOrFail($purchase->product_id);

            // Sauvegarde de l'ancienne quantité pour le stock
            $ancienneQuantiteProduit = $product->quantity;

            // Calcul de la nouvelle quantité après suppression de l'achat
            $nouvelleQuantite = $product->quantity - $purchase->quantity;

            // Calcul inverse du coût moyen pondéré
            // 1. Calcul du total valeur actuel
            $totalValeurActuel = $product->quantity * $product->avrg_cost;

            // 2. On retire la valeur de l'achat supprimé
            $totalValeurApresSuppression = $totalValeurActuel - ($purchase->quantity * $purchase->unit_cost);

            // 3. Calcul du nouveau coût moyen
            $nouveauCoutMoyen = $nouvelleQuantite > 0 ? $totalValeurApresSuppression / $nouvelleQuantite : 0;

            // --- Mise à jour du prix de vente ---
            $nouveauPrixVente = $nouveauCoutMoyen;

            if (!is_null($product->profit_margin)) {
                $nouveauPrixVente += $nouveauPrixVente * ($product->profit_margin / 100);
            }

            if (!is_null($product->tax)) {
                $nouveauPrixVente += $nouveauPrixVente * ($product->tax / 100);
            }

            // --- Mise à jour du produit ---
            $product->update([
                'quantity' => $nouvelleQuantite,
                'avrg_cost' => $nouveauCoutMoyen,
                'price' => $nouveauPrixVente
            ]);

            // --- Enregistrement dans stocks ---
            Stock::create([
                'old_quantity' => $ancienneQuantiteProduit,
                'new_quantity' => $nouvelleQuantite,
                'price' => $nouveauPrixVente,
                'alert_threshold' => $product->alert_threshold,
                'product_id' => $product->id,
                'currency_id' => $purchase->currency_id,
                'comment' => 'Ajustement après suppression d\'achat ID: ' . $purchase->id
            ]);

            // Suppression de l'achat
            $purchase->delete();

            DB::commit();

            return response()->json(['success' => 'Achat supprimé et produit ajusté avec succès']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Marquer un achat en crédit comme payé
     *
     * @param Request $request
     * @param Purchase $purchase
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAsPaid(Request $request, Purchase $purchase)
    {
        try {
            // Vérifier que c'est bien un achat en crédit
            if ($purchase->type_purchase != 2) {
                return response()->json([
                    'error' => 'Seuls les achats en crédit peuvent être marqués comme payés'
                ], 400);
            }

            // Vérifier si déjà payé
            if ($purchase->is_paid == 1) {
                return response()->json([
                    'error' => 'Cet achat est déjà marqué comme payé'
                ], 400);
            }

            // Marquer comme payé
            $purchase->update(['is_paid' => 1]);

            // Enregistrer dans l'historique des stocks (optionnel)
            Stock::create([
                'old_quantity' => $purchase->product->quantity,
                'new_quantity' => $purchase->product->quantity,
                'price' => $purchase->product->price,
                'alert_threshold' => $purchase->product->alert_threshold,
                'product_id' => $purchase->product_id,
                'currency_id' => $purchase->currency_id,
                'comment' => 'Paiement de l\'achat ID: ' . $purchase->id
            ]);

            return response()->json([
                'success' => 'Achat marqué comme payé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}