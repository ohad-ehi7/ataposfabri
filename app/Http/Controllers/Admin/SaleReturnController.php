<?php

namespace App\Http\Controllers\Admin;

use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;
use App\Models\SaleReturn;
use Illuminate\Http\Request;
use App\Models\SaleReturnItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaleReturnRequest;

class SaleReturnController extends Controller
{
    /**
     * Affichage de la liste des retours de vente
     */
    public function index()
    {
        $allSaleReturns = SaleReturn::with(['customer', 'user', 'sale', 'saleReturnItems.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        $sales = Sale::with(['customer', 'saleItems.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.sale.salereturn', compact('allSaleReturns', 'sales'));
    }

    /**
     * Récupération des détails d'un retour de vente pour édition
     */
    public function getSaleReturnDetails($returnId)
    {
        try {
            $saleReturn = SaleReturn::with([
                'sale.saleItems.product',
                'saleReturnItems.product',
                'customer'
            ])->findOrFail($returnId);

            // Récupérer seulement les articles QUI ONT ÉTÉ RETOURNÉS dans ce retour
            $returnedItems = $saleReturn->saleReturnItems->map(function ($returnItem) use ($saleReturn) {
                // Trouver l'article correspondant dans la vente originale
                $saleItem = $saleReturn->sale->saleItems
                    ->where('product_id', $returnItem->product_id)
                    ->first();

                // Calculer la quantité déjà retournée (tous retours confondus)
                $totalReturnedQty = SaleReturnItem::where('product_id', $returnItem->product_id)
                    ->whereHas('saleReturn', function ($q) use ($saleReturn) {
                        $q->where('sale_id', $saleReturn->sale_id);
                    })
                    ->sum('quantity');

                return [
                    'product_id' => $returnItem->product_id,
                    'product_name' => $returnItem->product ? $returnItem->product->product_name : 'Produit inconnu',
                    'quantity_sold' => $saleItem ? $saleItem->quantity : 0, // Quantité vendue initialement
                    'unit_price' => $returnItem->unit_price,
                    'returned_quantity' => $totalReturnedQty - $returnItem->quantity, // Déjà retourné dans autres retours
                    'current_return_quantity' => $returnItem->quantity, // Quantité dans CE retour
                    'max_returnable' => $saleItem ? ($saleItem->quantity - ($totalReturnedQty - $returnItem->quantity)) : 0
                ];
            });

            return response()->json([
                'sale_return' => $saleReturn,
                'returned_items' => $returnedItems, // SEULEMENT les articles retournés
                'sale_code' => $saleReturn->sale->sale_code // Code de vente
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur getSaleReturnDetails: ' . $e->getMessage());
            return response()->json(['error' => 'Retour non trouvé'], 404);
        }
    }

    /**
     * Récupération des détails d'une vente
     */
    public function getSaleDetails($saleId)
    {
        try {
            $sale = Sale::with(['customer', 'saleItems.product'])->findOrFail($saleId);

            return response()->json([
                'sale' => $sale,
                'sale_items' => $sale->saleItems->map(function ($item) {
                    return [
                        'product_id'   => $item->product_id,
                        'product_name' => $item->product ? $item->product->product_name : 'Produit inconnu',
                        'quantity'     => $item->quantity,
                        'unit_price'   => $item->unit_price,
                        'product_stock' => $item->product ? $item->product->quantity : 0
                    ];
                }),
                'customer' => $sale->customer ? [
                    'id'         => $sale->customer->id,
                    'first_name' => $sale->customer->first_name,
                    'last_name'  => $sale->customer->last_name,
                    'full_name'  => $sale->customer->first_name . ' ' . $sale->customer->last_name
                ] : null
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur getSaleDetails: ' . $e->getMessage());
            return response()->json(['error' => 'Vente non trouvée'], 404);
        }
    }

    /**
     * Recherche des ventes pour retour
     */
    public function getSalesForReturns(Request $request)
    {
        try {
            $search = $request->input('search');

            $query = Sale::with(['customer', 'saleItems.product'])
                ->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('sale_code', 'like', "%$search%")
                        ->orWhere('id', $search)
                        ->orWhereHas('customer', function ($q) use ($search) {
                            $q->where('first_name', 'like', "%$search%")
                                ->orWhere('last_name', 'like', "%$search%")
                                ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', "%$search%");
                        });
                });
            }

            $sales = $query->limit(10)->get()->map(function ($sale) {
                return [
                    'id' => $sale->id,
                    'sale_code' => $sale->sale_code,
                    'customer_id' => $sale->customer_id,
                    'customer' => $sale->customer ? [
                        'id' => $sale->customer->id,
                        'name' => $sale->customer->first_name . ' ' . $sale->customer->last_name,
                        'first_name' => $sale->customer->first_name,
                        'last_name' => $sale->customer->last_name
                    ] : null,
                    'created_at' => $sale->created_at->format('d/m/Y H:i'),
                    'total' => number_format($sale->total, 2),
                    'sale_items' => $sale->saleItems->map(function ($item) {
                        return [
                            'product_id' => $item->product_id,
                            'product' => $item->product,
                            'quantity' => $item->quantity,
                            'unit_price' => $item->unit_price
                        ];
                    })
                ];
            });

            return response()->json($sales);
        } catch (\Exception $e) {
            Log::error('Erreur getSalesForReturns: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la recherche'], 500);
        }
    }

    /**
     * Génération d'un code de retour unique
     */
    public static function generateReturnCode()
    {
        $returnCount = SaleReturn::count() + 1;
        $timestamp = now()->format('His');
        return (int)(str_pad($returnCount, 6, '0', STR_PAD_LEFT) . $timestamp);
    }

    /**
     * Ajout d'un retour de vente
     */
    public function addSaleReturn(SaleReturnRequest $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $sale = Sale::with(['saleItems.product'])->findOrFail($validated['sale_id']);

            // Calcul automatique du total des articles et du subtotal
            $totalItems = 0;
            $subtotal = 0;

            foreach ($request->items as $item) {
                if ($item['quantity'] <= 0) continue;

                $totalItems += $item['quantity'];
                $subtotal += $item['quantity'] * $item['unit_price'];
            }

            // Vérifier qu'au moins un article a été retourné
            if ($totalItems === 0) {
                throw new \Exception('Au moins un article doit être retourné');
            }

            // Calcul automatique du total avec taxe et remise
            $tax = $validated['tax'] ?? 0;
            $discount = $validated['discount'] ?? 0;
            $total = $subtotal + $tax - $discount;

            // Création du retour de vente
            $saleReturn = SaleReturn::create([
                'sale_return_code' => self::generateReturnCode(),
                'sale_id' => $sale->id,
                'customer_id' => $sale->customer_id, // Peut être null
                'user_id' => auth()->id(),
                'total_items' => $totalItems,
                'tax' => $tax,
                'discount' => $discount,
                'subtotal' => $subtotal,
                'total' => $total,
                'amount' => $validated['amount'],
                'status' => $validated['status'],
                'return_reason' => $validated['return_reason'],
            ]);

            // Traitement des articles retournés
            foreach ($request->items as $item) {
                if ($item['quantity'] <= 0) continue;

                $saleItem = $sale->saleItems()->where('product_id', $item['product_id'])->first();
                if (!$saleItem) {
                    throw new \Exception('Produit non trouvé dans la vente originale');
                }

                // Vérifier la quantité maximale retournable
                $alreadyReturnedQty = SaleReturnItem::where('product_id', $item['product_id'])
                    ->whereHas('saleReturn', function ($q) use ($sale) {
                        $q->where('sale_id', $sale->id);
                    })
                    ->sum('quantity');

                $maxReturnable = $saleItem->quantity - $alreadyReturnedQty;

                if ($item['quantity'] > $maxReturnable) {
                    throw new \Exception("La quantité retournée ne peut pas dépasser {$maxReturnable} pour le produit {$saleItem->product->product_name}");
                }

                // Création de l'article retourné
                SaleReturnItem::create([
                    'sale_return_id' => $saleReturn->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);

                // Mise à jour du stock si le retour est approuvé
                if ($validated['status'] == 1) {
                    $product = Product::find($item['product_id']);
                    if ($product) {
                        $product->increment('quantity', $item['quantity']);
                    }

                    // Mise à jour de la quantité dans la table sale_items
                    $saleItem->decrement('quantity', $item['quantity']);
                }
            }

            // Mise à jour des totaux de la vente
            $this->updateSaleTotals($sale->id);

            DB::commit();

            Log::info("Retour de vente créé - ID: {$saleReturn->id}, Code: {$saleReturn->sale_return_code}");
            return response()->json(['success' => 'Retour de vente enregistré avec succès']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur addSaleReturn: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Mise à jour d'un retour de vente
     */
    public function updateSaleReturn(SaleReturnRequest $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $returnId = $request->input('id');

            $saleReturn = SaleReturn::with(['saleReturnItems', 'sale.saleItems'])->findOrFail($returnId);

            // Restaurer les quantités originales avant mise à jour si le retour était approuvé
            if ($saleReturn->status == 1) {
                foreach ($saleReturn->saleReturnItems as $returnItem) {
                    // Restaurer le stock
                    $product = Product::find($returnItem->product_id);
                    if ($product) {
                        $product->decrement('quantity', $returnItem->quantity);
                    }

                    // Restaurer la quantité dans sale_items
                    $saleItem = $saleReturn->sale->saleItems()
                        ->where('product_id', $returnItem->product_id)
                        ->first();
                    if ($saleItem) {
                        $saleItem->increment('quantity', $returnItem->quantity);
                    }
                }
            }

            // Supprimer les anciens items
            $saleReturn->saleReturnItems()->delete();

            // Calcul automatique des nouveaux totaux
            $totalItems = 0;
            $subtotal = 0;

            foreach ($validated['items'] as $item) {
                if ($item['quantity'] <= 0) continue;

                $saleItem = $saleReturn->sale->saleItems()
                    ->where('product_id', $item['product_id'])
                    ->first();

                if (!$saleItem) {
                    throw new \Exception('Produit non trouvé dans la vente originale');
                }

                // Vérifier la quantité maximale retournable
                $alreadyReturnedQty = SaleReturnItem::where('product_id', $item['product_id'])
                    ->whereHas('saleReturn', function ($q) use ($saleReturn) {
                        $q->where('sale_id', $saleReturn->sale_id)
                            ->where('id', '!=', $saleReturn->id);
                    })
                    ->sum('quantity');

                $maxReturnable = $saleItem->quantity + $alreadyReturnedQty;

                if ($item['quantity'] > $maxReturnable) {
                    throw new \Exception("La quantité retournée ne peut pas dépasser {$maxReturnable} pour le produit {$saleItem->product->product_name}");
                }

                $totalItems += $item['quantity'];
                $subtotal += $item['quantity'] * $item['unit_price'];

                // Créer les nouveaux items
                SaleReturnItem::create([
                    'sale_return_id' => $saleReturn->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);

                // Appliquer les nouvelles quantités si approuvé
                if ($validated['status'] == 1) {
                    $product = Product::find($item['product_id']);
                    if ($product) {
                        $product->increment('quantity', $item['quantity']);
                    }

                    $saleItem->decrement('quantity', $item['quantity']);
                }
            }

            // Vérifier qu'au moins un article a été retourné
            if ($totalItems === 0) {
                throw new \Exception('Au moins un article doit être retourné');
            }

            // Calcul automatique du total
            $tax = $validated['tax'] ?? 0;
            $discount = $validated['discount'] ?? 0;
            $total = $subtotal + $tax - $discount;

            // Mettre à jour le retour
            $saleReturn->update([
                'total_items' => $totalItems,
                'tax' => $tax,
                'discount' => $discount,
                'subtotal' => $subtotal,
                'total' => $total,
                'amount' => $validated['amount'],
                'status' => $validated['status'],
                'return_reason' => $validated['return_reason'],
                // customer_id reste inchangé car il vient de la vente originale
            ]);

            // Mettre à jour les totaux de la vente
            $this->updateSaleTotals($saleReturn->sale_id);

            DB::commit();

            Log::info("Retour de vente mis à jour - ID: {$saleReturn->id}, Code: {$saleReturn->sale_return_code}");
            return response()->json(['success' => 'Retour de vente mis à jour avec succès']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur updateSaleReturn: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Mise à jour des totaux de la vente
     */
    private function updateSaleTotals($saleId)
    {
        try {
            $sale = Sale::with('saleItems')->find($saleId);
            if ($sale) {
                // Calcul du nouveau total_items (somme des quantités restantes)
                $totalItems = $sale->saleItems->sum('quantity');

                // Calcul du nouveau subtotal
                $subtotal = $sale->saleItems->sum(function ($item) {
                    return $item->quantity * $item->unit_price;
                });

                // Calcul du nouveau total
                $total = $subtotal + $sale->tax - $sale->discount;

                // Mise à jour de la vente avec le nouveau total_items
                $sale->update([
                    'total_items' => $totalItems,
                    'subtotal' => $subtotal,
                    'total' => $total
                ]);

                Log::info("Vente #{$saleId} mise à jour - Total Items: {$totalItems}, Subtotal: {$subtotal}, Total: {$total}");
            }
        } catch (\Exception $e) {
            Log::error('Erreur updateSaleTotals: ' . $e->getMessage());
        }
    }

    /**
     * Suppression d'un retour de vente
     */
    public function delSaleReturn(Request $request)
    {
        try {
            $returnId = $request->input('id');

            DB::beginTransaction();

            $saleReturn = SaleReturn::with(['saleReturnItems', 'sale.saleItems'])->findOrFail($returnId);

            // Restaurer les quantités si le retour était approuvé
            if ($saleReturn->status == 1) {
                foreach ($saleReturn->saleReturnItems as $returnItem) {
                    // Restaurer le stock
                    $product = Product::find($returnItem->product_id);
                    if ($product) {
                        $product->decrement('quantity', $returnItem->quantity);
                    }

                    // Restaurer la quantité dans sale_items
                    $saleItem = $saleReturn->sale->saleItems()
                        ->where('product_id', $returnItem->product_id)
                        ->first();
                    if ($saleItem) {
                        $saleItem->increment('quantity', $returnItem->quantity);
                    }
                }

                // Mettre à jour les totaux de la vente
                $this->updateSaleTotals($saleReturn->sale_id);
            }

            // Supprimer le retour (les items seront supprimés par cascade)
            $saleReturn->delete();

            DB::commit();

            Log::info("Retour de vente supprimé - ID: {$returnId}");
            return response()->json(['success' => 'Retour de vente supprimé avec succès.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur delSaleReturn: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la suppression : ' . $e->getMessage()], 500);
        }
    }

    /**
     * Méthode de débogage pour vérifier les totaux
     */
    public function debugSale($saleId)
    {
        try {
            $sale = Sale::with('saleItems')->find($saleId);

            if (!$sale) {
                return response()->json(['error' => 'Vente non trouvée'], 404);
            }

            $totalItems = $sale->saleItems->sum('quantity');
            $subtotal = $sale->saleItems->sum(function ($item) {
                return $item->quantity * $item->unit_price;
            });

            return response()->json([
                'sale_id' => $sale->id,
                'sale_code' => $sale->sale_code,
                'current_total_items' => $sale->total_items,
                'calculated_total_items' => $totalItems,
                'current_subtotal' => $sale->subtotal,
                'calculated_subtotal' => $subtotal,
                'current_total' => $sale->total,
                'calculated_total' => $subtotal + $sale->tax - $sale->discount,
                'sale_items' => $sale->saleItems->map(function ($item) {
                    return [
                        'product_id' => $item->product_id,
                        'product_name' => $item->product ? $item->product->product_name : 'Inconnu',
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'total' => $item->quantity * $item->unit_price
                    ];
                })
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur debugSale: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur de débogage'], 500);
        }
    }

    /**
     * Récupération des statistiques des retours de vente
     */
    public function getReturnStats()
    {
        try {
            $totalReturns = SaleReturn::count();
            $pendingReturns = SaleReturn::where('status', 0)->count();
            $approvedReturns = SaleReturn::where('status', 1)->count();
            $rejectedReturns = SaleReturn::where('status', 2)->count();

            $totalReturnAmount = SaleReturn::where('status', 1)->sum('total');

            return response()->json([
                'total_returns' => $totalReturns,
                'pending_returns' => $pendingReturns,
                'approved_returns' => $approvedReturns,
                'rejected_returns' => $rejectedReturns,
                'total_return_amount' => $totalReturnAmount
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur getReturnStats: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la récupération des statistiques'], 500);
        }
    }

    /**
     * Export des retours de vente
     */
    public function exportSaleReturns(Request $request)
    {
        try {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $status = $request->input('status');

            $query = SaleReturn::with(['customer', 'sale', 'saleReturnItems.product'])
                ->orderBy('created_at', 'desc');

            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }

            if ($status !== null) {
                $query->where('status', $status);
            }

            $saleReturns = $query->get();

            return response()->json([
                'sale_returns' => $saleReturns,
                'export_date' => now()->format('d/m/Y H:i'),
                'filters' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'status' => $status
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur exportSaleReturns: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de l\'export'], 500);
        }
    }
}
