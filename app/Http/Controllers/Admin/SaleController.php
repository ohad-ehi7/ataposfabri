<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SaleController extends Controller
{
    /**
     * Affiche la liste des ventes avec option de filtrage par date.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Récupérer les dates envoyées depuis le formulaire de filtrage
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Construire une requête de base pour récupérer les ventes
        $query = DB::table('sales')
            ->select(
                'sales.*',
                'roles.name as role_name',
                'customers.first_name',
                'customers.last_name',
                'currencies.currency_abbrv'
            )
            ->join('users', 'users.id', '=', 'sales.user_id')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->leftJoin('customers', 'customers.id', '=', 'sales.customer_id')
            ->join('currencies', 'currencies.id', '=', 'sales.currency_id');

        // Si des dates de début et fin sont fournies, on filtre sur cette période
        if ($startDate && $endDate) {
            $query->whereBetween('sales.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        } else {
            // ⚡ Par défaut -> filtrer sur aujourd'hui
            $query->whereDate('sales.created_at', now()->toDateString());
            $startDate = now()->toDateString();
            $endDate = now()->toDateString();
        }

        // Exécuter la requête et récupérer toutes les ventes
        $allSales = $query->get();

        // Calculer les totaux cash et crédit par devise
        $totalsByCurrency = [];

        foreach ($allSales as $sale) {
            $currency = $sale->currency_abbrv;
            $paymentMethod = strtolower($sale->payment_method);

            if (!isset($totalsByCurrency[$currency])) {
                $totalsByCurrency[$currency] = [
                    'cash' => 0,
                    'credit' => 0,
                    'total' => 0
                ];
            }

            $amount = (float) $sale->total;

            if ($paymentMethod === 'cash') {
                $totalsByCurrency[$currency]['cash'] += $amount;
            } elseif ($paymentMethod === 'credit') {
                $totalsByCurrency[$currency]['credit'] += $amount;
            }

            $totalsByCurrency[$currency]['total'] += $amount;
        }

        // Pour chaque vente, récupérer les produits ET services associés
        foreach ($allSales as $sale) {
            // Récupérer les produits
            $products = DB::table('sale_items')
                ->select(
                    'products.barcode',
                    'products.product_name as name',
                    'sale_items.quantity',
                    'sale_items.unit_price',
                    'sale_items.converted_price',
                    'sale_items.rate_sale_used',
                    'sale_items.rate_buying_used',
                    'currencies.currency_abbrv',
                    'currencies.id as currency_id',
                    DB::raw("'product' as type")
                )
                ->join('products', 'products.id', '=', 'sale_items.product_id')
                ->join('currencies', 'currencies.id', '=', 'products.currency_id')
                ->where('sale_items.sale_id', $sale->id)
                ->whereNotNull('sale_items.product_id')
                ->get();

            // Récupérer les services
            $services = DB::table('sale_items')
                ->select(
                    'services.service_code as barcode',
                    'services.name',
                    'sale_items.quantity',
                    'sale_items.unit_price',
                    'sale_items.converted_price',
                    'sale_items.rate_sale_used',
                    'sale_items.rate_buying_used',
                    'currencies.currency_abbrv',
                    'currencies.id as currency_id',
                    DB::raw("'service' as type")
                )
                ->join('services', 'services.id', '=', 'sale_items.service_id')
                ->join('currencies', 'currencies.id', '=', 'services.currency_id')
                ->where('sale_items.sale_id', $sale->id)
                ->whereNotNull('sale_items.service_id')
                ->get();

            // Fusionner les produits et services
            $items = $products->merge($services);
            $sale->items = $items;
        }

        // Retourner la vue avec toutes les données nécessaires
        return view('admin.sale.sale', compact('allSales', 'startDate', 'endDate', 'totalsByCurrency'));
    }

    /**
     * Génère un rapport journalier pour l'utilisateur connecté.
     * Inclut le total des ventes, transactions, articles vendus, etc.
     *
     * @return \Illuminate\Http\JsonResponse
     */

    public function dailyReport()
    {
        try {
            $today = now()->format('Y-m-d');

            // Inclure la relation currency
            $sales = Sale::whereDate('created_at', $today)
                ->where('user_id', Auth::id())
                ->with([
                    'user.employee',
                    'saleItems.product',
                    'saleItems.service',
                    'customer',
                    'currency', // relation currency
                ])
                ->orderBy('created_at', 'desc')
                ->get();

            $formattedSales = $sales->map(function ($sale) {
                $items = $sale->saleItems;
                $totalItems = $items->sum('quantity');

                $productDetails = $items->map(function ($item) {
                    $details = [
                        'id' => $item->id,
                        'quantity' => $item->quantity,
                        'price' => $item->unit_price,
                        'unit_price' => $item->unit_price,
                        'converted_price' => $item->converted_price,
                        'type' => $item->product_id ? 'product' : 'service',
                    ];

                    if ($item->product_id && $item->product) {
                        $details['product_name'] = $item->product->product_name;
                        $details['name'] = $item->product->product_name;
                        $details['currency_id'] = $item->product->currency_id ?? 1;
                    } elseif ($item->service_id && $item->service) {
                        $details['name'] = $item->service->name;
                        $details['product_name'] = $item->service->name;
                        $details['currency_id'] = $item->service->currency_id ?? 1;
                    }

                    return $details;
                });

                $user = $sale->user;
                $fullName = $user->name;

                if ($user->employee) {
                    $fullName = $user->employee->fname . ' ' . $user->employee->lname;
                }

                // Récupérer la devise de la vente
                $saleCurrency = $sale->currency ? $sale->currency->currency_abbrv : 'HTG';

                return [
                    'sale_code' => $sale->sale_code,
                    'clerk_name' => $fullName,
                    'customer_name' => $sale->customer ?
                        $sale->customer->first_name . ' ' . $sale->customer->last_name :
                        '.....',
                    'total_items' => $totalItems,
                    'subtotal' => $sale->subtotal,
                    'tax' => $sale->tax,
                    'discount' => $sale->discount,
                    'total' => $sale->total,
                    'tendered_amount' => $sale->tendered_amount,
                    'payment_method' => $sale->payment_method,
                    'created_at' => $sale->created_at,
                    'product_details' => $productDetails,
                    'sale_currency' => $saleCurrency, // devise de la vente
                    'currency_id' => $sale->currency_id, // ID de la devise
                ];
            });

            // Totaux globaux (toutes devises confondues)
            $totalTransactions = $sales->count();
            $totalSales = $sales->sum('total');
            $totalItems = $sales->sum('total_items');
            $totalDiscount = $sales->sum('discount');
            $totalTax = $sales->sum('tax');
            $averageTransaction = $totalTransactions > 0 ? $totalSales / $totalTransactions : 0;

            // Totaux par devise
            $totalsByCurrency = [];
            foreach ($sales as $sale) {
                $currencyAbbrv = $sale->currency ? $sale->currency->currency_abbrv : 'HTG';
                if (!isset($totalsByCurrency[$currencyAbbrv])) {
                    $totalsByCurrency[$currencyAbbrv] = [
                        'total_transactions' => 0,
                        'total_sales' => 0,
                        'total_items' => 0,
                        'total_discount' => 0,
                        'total_tax' => 0,
                    ];
                }
                $totalsByCurrency[$currencyAbbrv]['total_transactions']++;
                $totalsByCurrency[$currencyAbbrv]['total_sales'] += $sale->total;
                $totalsByCurrency[$currencyAbbrv]['total_items'] += $sale->total_items;
                $totalsByCurrency[$currencyAbbrv]['total_discount'] += $sale->discount;
                $totalsByCurrency[$currencyAbbrv]['total_tax'] += $sale->tax;
            }

            // Calcul de la moyenne par devise
            foreach ($totalsByCurrency as $currency => &$totals) {
                $totals['average_transaction'] = $totals['total_transactions'] > 0
                    ? $totals['total_sales'] / $totals['total_transactions']
                    : 0;
            }

            $user = Auth::user();
            $fullName = $user->name;

            if ($user->employee) {
                $fullName = $user->employee->fname . ' ' . $user->employee->lname;
            }

            return response()->json([
                'success' => true,
                'data' => $formattedSales,
                'summary' => [
                    'total_transactions' => $totalTransactions,
                    'total_sales' => $totalSales,
                    'total_items' => $totalItems,
                    'total_discount' => $totalDiscount,
                    'total_tax' => $totalTax,
                    'average_transaction' => $averageTransaction,
                    'full_name' => $fullName,
                    'role_name' => $user->role->name ?? 'Vendeur',
                ],
                'summary_by_currency' => $totalsByCurrency,
                'message' => 'Rapport journalier récupéré avec succès',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du rapport: ' . $e->getMessage(),
            ], 500);
        }
    }
    /**
     * Supprimer une vente (et ses éléments associés grâce à la contrainte FK en DB).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteSale(Sale $sale)
    {
        try {
            // Vérifier si la vente a des retours
            $hasReturns = SaleReturn::where('sale_id', $sale->id)->exists();

            if ($hasReturns) {
                return response()->json([
                    'error' => 'This sale cannot be deleted because it contains product returns.',
                ], 422);
            }

            $customer = Customer::find($sale->customer_id);

            // Restaurer le crédit client si c'est une vente à crédit
            if ($customer && $sale->payment_method === 'Credit') {
                // Montant total dû dans la devise du client (converti si nécessaire)
                $totalDue = $sale->amount_in_customer_currency ?? $sale->total;
                // Montant déjà payé dans la devise du client
                $totalPaid = $sale->paid_in_customer_currency ?? 0;
                // Solde restant dû (ce qui n'a pas encore été payé)
                $remainingDue = $totalDue - $totalPaid;

                // Restaurer la limite du client du montant restant dû
                $customer->limit_sale += $remainingDue;
                $customer->save();
            }

            // Restaurer les quantités des produits vendus
            foreach ($sale->saleItems as $item) {
                $product = $item->product;
                if ($product) {
                    $product->quantity += $item->quantity;
                    $product->save();
                }
            }

            $sale->delete();

            return response()->json(['success' => 'Vente supprimée et stock/restauration du crédit effectués avec succès']);
        } catch (\Exception $e) {
            Log::error('Erreur suppression vente: ' . $e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
