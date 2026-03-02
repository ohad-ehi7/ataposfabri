<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\ExchangeCurrency;
use App\Models\ExchangeRate;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItems;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Station;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PosController extends Controller
{
    /**
     * Page principale du POS
     * Affiche les produits, catégories, clients, ventes quotidiennes, taux de change, etc.
     */
    public function index(Request $request)
    {
        $allCurrency = Currency::all();
        $hasSettings = Setting::exists();
        $hasStations = Station::exists();

        if (!$hasSettings || !$hasStations) {
            return redirect()->route('admin.dashboard')->with(
                'info',
                '⚠️ Please configure company settings and add a station before accessing the POS.'
            );
        }

        // Charger tous les produits avec leurs sous-catégories et la devise associée
        $itemLookupData = Product::with('subcategory.category', 'currency')->get();
        $itemServices = Service::with('currency')->get();

        // Récupérer toutes les catégories et sous-catégories
        $categories = Category::all();
        $subcategories = SubCategory::with('category')->get();

        // Récupérer tous les clients actifs
       $allCustomers = Customer::with('currency')->where('is_active', 1)->get();

        // Récupérer le dernier taux de change
        $exchangeRate = ExchangeRate::latest()->value('rate_sale');

        // Récupérer l'utilisateur connecté et sa station actuelle
        $user = auth()->user();
        $currentUserIp = $request->ip();
        $station = Station::where('ip_address', $currentUserIp)->first();
        $stationNumber = $station ? $station->station_number : null;

        // Date actuelle
        $currentDate = Carbon::now()->toDateString();

        // Récupérer toutes les ventes du jour pour cet utilisateur
        // AJOUT: Inclure la relation currency
        $AllDailySales = Sale::where('user_id', $user->id)
            ->whereDate('created_at', $currentDate)
            ->with([
                'saleItems.product',
                'saleItems.service',
                'user.employee',
                'customer',
                'currency', // AJOUT: relation currency
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        // Transformer les ventes pour le frontend
        $salesData = $AllDailySales->map(function ($sale) {
            $productDetails = $sale->saleItems->map(function ($item) {
                $itemDetails = [
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'converted_price' => $item->converted_price,
                    'price' => $item->unit_price,
                ];

                if ($item->product) {
                    $itemDetails['type'] = 'product';
                    $itemDetails['product_name'] = $item->product->product_name ?? 'Produit inconnu';
                    $itemDetails['name'] = $item->product->product_name ?? 'Produit inconnu';
                    $itemDetails['id'] = $item->product_id;
                    $itemDetails['currency_id'] = $item->product->currency_id ?? 1;
                } elseif ($item->service) {
                    $itemDetails['type'] = 'service';
                    $itemDetails['product_name'] = $item->service->name ?? 'Service inconnu';
                    $itemDetails['name'] = $item->service->name ?? 'Service inconnu';
                    $itemDetails['id'] = $item->service_id;
                    $itemDetails['currency_id'] = $item->service->currency_id ?? 1;
                } else {
                    $itemDetails['type'] = 'unknown';
                    $itemDetails['product_name'] = 'Article supprimé';
                    $itemDetails['name'] = 'Article supprimé';
                    $itemDetails['id'] = null;
                    $itemDetails['currency_id'] = 1;
                }

                return $itemDetails;
            });

            // Calculer le nombre total d'articles
            $totalItems = $productDetails->sum('quantity');

            // AJOUT: Récupérer la devise de la vente
            $saleCurrency = $sale->currency ? $sale->currency->currency_abbrv : 'HTG';

            return [
                'sale_code' => $sale->sale_code,
                'created_at' => $sale->created_at,
                'total_items' => $totalItems,
                'clerk_name' => $sale->user && $sale->user->employee
                    ? $sale->user->employee->fname . ' ' . $sale->user->employee->lname
                    : ($sale->user->name ?? '...'),
                'total' => $sale->total,
                'tax' => $sale->tax,
                'discount' => $sale->discount,
                'subtotal' => $sale->subtotal,
                'tendered_amount' => $sale->tendered_amount,
                'payment_method' => $sale->payment_method,
                'customer_name' => $sale->customer
                    ? $sale->customer->first_name . ' ' . $sale->customer->last_name
                    : '.....',
                'product_details' => $productDetails,
                'sale_currency' => $saleCurrency, // AJOUT: devise de la vente
                'currency_id' => $sale->currency_id, // AJOUT: ID de la devise
            ];
        });

        // -- Sending the exchange currency data to the frontend in a structed array
        $allExchangeCurrency = ExchangeCurrency::with(['user.employee', 'currency', 'exchangeRate'])
            ->whereDate('created_at', $currentDate)
            ->get();

        $exchangeData = $allExchangeCurrency->map(function ($exchange) {
            $isBuying = $exchange->type_exchange == 1;

            return [
                'code' => $exchange->code,
                'created_at' => $exchange->created_at,
                'customer_fullname' => $exchange->customer_fullname ?? 'N/A',
                'type_exchange' => $exchange->type_exchange,
                'exchange_amount' => $exchange->exchange_amount,
                'equivalent_amount' => $exchange->equivalent_amount,
                'user_name' => $exchange->user && $exchange->user->employee
                    ? $exchange->user->employee->fname . ' ' . $exchange->user->employee->lname
                    : ($exchange->user->name ?? 'Unknown'),
                'currency_name' => $exchange->currency->currency_name ?? 'Unknown',
                'currency_code' => $exchange->currency->currency_abbrv ?? 'N/A',
                'exchange_rate_value' => $exchange->exchangeRate
                    ? ($isBuying
                        ? $exchange->exchangeRate->rate_buying
                        : $exchange->exchangeRate->rate_sale)
                    : null,
                'rate_currency_abbrv' => 'HTG',
                'amount_currency_abbrv' => $isBuying ? $exchange->currency->currency_abbrv : 'HTG',
                'equivalent_currency_abbrv' => $isBuying ? 'HTG' : $exchange->currency->currency_abbrv,
            ];
        });

        // Récupérer la devise sélectionnée depuis la session
        $saleCurrency = session()->get('sale_currency', 'HTG');
        $saleCurrencyId = Currency::where('currency_abbrv', $saleCurrency)->first()->id ?? 1;

        return view('admin.pos.index', array_merge(compact(
            'itemLookupData',
            'salesData',
            'allCustomers',
            'exchangeRate',
            'categories',
            'subcategories',
            'user',
            'stationNumber',
            'allCurrency',
            'exchangeData',
            'itemServices',
            'saleCurrency',
            'saleCurrencyId'
        )));
    }

    /**
     * Récupère tous les produits avec une quantité disponible > 0
     */
    public function allProducts()
    {
        $products = Product::where('quantity', '>', 0)->get();
        $services = Service::all(); // CHANGEMENT ICI: inclure les services

        return response()->json([
            'success' => true,
            'products' => $products,
            'services' => $services, // CHANGEMENT ICI: inclure les services
        ]);
    }

    /**
     * Génère un code unique pour une vente
     */
    private function generateUniqueSaleCode()
    {
        // Génère un code aléatoire à 8 chiffres
        $saleCode = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);

        // Vérifie si le code existe déjà
        if (Sale::where('sale_code', $saleCode)->exists()) {
            return $this->generateUniqueSaleCode(); // Génère un nouveau code si déjà utilisé
        }

        return $saleCode;
    }





/**
 * Insère une vente (invoice) dans la base de données.
 */
public function insertInvoice(Request $request)
{
    try {
        // 🔒 Vérification du token unique
        $paymentToken = $request->input('payment_token');
        if ($paymentToken && Sale::where('payment_token', $paymentToken)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cette transaction a déjà été traitée.',
                'sale_code' => Sale::where('payment_token', $paymentToken)->first()->sale_code ?? null,
            ], 409);
        }

        $cartData = $request->input('cartData');
        $paymentMethod = $request->input('payment_method');
        $subtotal = (float) $request->input('subtotal', 0);
        $total = (float) $request->input('total', 0);
        $tax = (float) $request->input('tax', 0);
        $discount = (float) $request->input('discount', 0);
        $customerId = $request->input('customer_id', null);
        $tendered_amount = $request->input('tendered_amount', null);
        $saleCurrency = $request->input('sale_currency', 'HTG');

        // ✅ FORCER CLIENT OBLIGATOIRE POUR CRÉDIT
        if ($paymentMethod === 'Credit' && !$customerId) {
            return response()->json([
                'success' => false,
                'message' => 'Un client est obligatoire pour une vente à crédit.'
            ], 400);
        }

        // Récupérer la devise de vente
        $currency = Currency::where('currency_abbrv', $saleCurrency)->first();
        if (!$currency) {
            return response()->json(['success' => false, 'message' => 'Devise de vente invalide.'], 400);
        }
        $currencyId = $currency->id;

        $settings = Setting::first();
        $user = auth()->user();
        $employee = $user->employee;
        $employeeName = $employee ? $employee->fname . ' ' . $employee->lname : $user->name;

        // --- Validation cash ---
        if ($paymentMethod === 'Cash' && $tendered_amount < $total) {
            return response()->json([
                'success' => false,
                'message' => 'Montant insuffisant. Minimum requis : ' . number_format($total, 2) . ' ' . $saleCurrency,
            ], 400);
        }

        // --- Calcul du montant dans la devise du client ---
        $customer = null;
        $amountInCustomerCurrency = null;
        $rateUsedCustomer = null;
        $customerCurrency = null; // pour les logs

        if ($customerId) {
            $customer = Customer::with('currency')->find($customerId);
            if (!$customer) {
                return response()->json(['success' => false, 'message' => 'Client introuvable.'], 400);
            }

            // Vérifier que le client a une devise
            if (!$customer->currency) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le client n\'a pas de devise associée.'
                ], 400);
            }

            $customerCurrency = $customer->currency->currency_abbrv;
            $limit = (float) $customer->limit_sale;

            // Même devise
            if ($customerCurrency === $saleCurrency) {
                $amountInCustomerCurrency = $total;
                $rateUsedCustomer = 1;
            } else {
                // Récupérer le taux de change USD (currency_id = 2)
                $exchangeRate = ExchangeRate::where('currency_id', 2)->latest()->first();
                if (!$exchangeRate) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Taux de change non disponible.',
                    ], 400);
                }

                $rateSale = (float) $exchangeRate->rate_sale;   // USD → HTG
                $rateBuying = (float) $exchangeRate->rate_buying; // HTG → USD

                // ✅ CORRECTION : USD → HTG = multiplication par rate_sale
                if ($customerCurrency === 'USD' && $saleCurrency === 'HTG') {
                    // Vente HTG, client USD → total HTG ÷ rate_buying
                    $amountInCustomerCurrency = $total / $rateBuying;
                    $rateUsedCustomer = $rateBuying;
                } elseif ($customerCurrency === 'HTG' && $saleCurrency === 'USD') {
                    // Vente USD, client HTG → total USD × rate_sale
                    $amountInCustomerCurrency = $total * $rateSale;
                    $rateUsedCustomer = $rateSale;
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Conversion non supportée.'
                    ], 400);
                }

                // Vérifier que le calcul a réussi
                if ($amountInCustomerCurrency === null || $amountInCustomerCurrency <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Erreur de calcul du montant converti.'
                    ], 400);
                }
            }

            // ✅ VALIDATION CRÉDIT CORRIGÉE
            if ($paymentMethod === 'Credit') {
                if ($customerCurrency === $saleCurrency) {
                    if ($limit < $total) {
                        return response()->json([
                            'success' => false,
                            'message' => "Limite insuffisante. Disponible : {$limit} {$customerCurrency}",
                        ], 400);
                    }
                } else {
                    // Convertir la limite du client dans la devise de vente
                    if ($customerCurrency === 'USD' && $saleCurrency === 'HTG') {
                        // Client USD, vente HTG : limite client (USD) * rate_sale = équivalent HTG
                        $limitInSaleCurrency = $limit * $rateSale;
                    } elseif ($customerCurrency === 'HTG' && $saleCurrency === 'USD') {
                        // Client HTG, vente USD : limite client (HTG) / rate_buying = équivalent USD
                        $limitInSaleCurrency = $limit / $rateBuying;
                    } else {
                        $limitInSaleCurrency = 0;
                    }

                    if ($limitInSaleCurrency < $total) {
                        return response()->json([
                            'success' => false,
                            'message' => "Limite insuffisante après conversion. Équivalent : " .
                                         round($limitInSaleCurrency, 2) . " {$saleCurrency}",
                        ], 400);
                    }
                }
            }
        }

        // 🔍 LOG DE DÉBOGAGE
        Log::info('DEBUG CONVERSION', [
            'customer_id' => $customerId,
            'sale_currency' => $saleCurrency,
            'customer_currency' => $customerCurrency ?? null,
            'total' => $total,
            'amount_in_customer_currency' => $amountInCustomerCurrency,
            'rate_used_customer' => $rateUsedCustomer,
        ]);

        DB::beginTransaction();

        $saleCode = $this->generateUniqueSaleCode();
        $totalQuantity = array_sum(array_column($cartData, 'quantity'));
        $totalProfit = 0.0;

        $sale = Sale::create([
            'sale_code'      => $saleCode,
            'payment_token'  => $paymentToken,
            'total_items'    => $totalQuantity,
            'tax'            => $tax,
            'discount'       => $discount,
            'subtotal'       => $subtotal,
            'total'          => $total,
            'tendered_amount'=> $tendered_amount,
            'customer_id'    => $customerId,
            'payment_method' => $paymentMethod,
            'user_id'        => auth()->id(),
            'is_paid'        => $paymentMethod === 'Credit' ? 0 : 1,
            'currency_id'    => $currencyId,
            // Nouveaux champs
            'amount_in_customer_currency' => $amountInCustomerCurrency,
            'paid_in_customer_currency'   => 0,
            'rate_used_customer'          => $rateUsedCustomer,
        ]);

        // Mise à jour du crédit (montant déjà en devise client)
        if ($paymentMethod === 'Credit' && $customer) {
            $customer->limit_sale -= $amountInCustomerCurrency;
            $customer->save();
        }

        $getExchangeRate = function () {
            return ExchangeRate::where('currency_id', 2)->latest()->first();
        };

        foreach ($cartData as $item) {
            $rateSaleUsed = null;
            $rateBuyingUsed = null;
            $profitItem = 0.0;
            $convertedPrice = 0.0;

            if ($item['type'] === 'product') {
                $product = Product::with('currency')->find($item['id']);
                if (!$product) continue;

                $pricePerUnit = (float) $item['price'];
                $quantity = (float) $item['quantity'];
                $avgCost = (float) ($product->avrg_cost ?? 0);
                $itemCurrency = $product->currency->currency_abbrv;

                if ($itemCurrency !== $saleCurrency) {
                    $exchangeRate = $getExchangeRate();
                    if ($exchangeRate) {
                        $rateSaleUsed = (float) $exchangeRate->rate_sale;
                        $rateBuyingUsed = (float) $exchangeRate->rate_buying;

                        if ($itemCurrency === 'USD' && $saleCurrency === 'HTG') {
                            $convertedUnitPrice = $pricePerUnit * $rateSaleUsed;
                            $convertedPrice = $convertedUnitPrice * $quantity;
                        } elseif ($itemCurrency === 'HTG' && $saleCurrency === 'USD') {
                            if ($rateBuyingUsed > 0) {
                                $convertedUnitPrice = $pricePerUnit / $rateBuyingUsed;
                                $convertedPrice = $convertedUnitPrice * $quantity;
                            } else {
                                $convertedUnitPrice = $pricePerUnit;
                                $convertedPrice = $pricePerUnit * $quantity;
                            }
                        }
                    } else {
                        $convertedPrice = $pricePerUnit * $quantity;
                    }
                } else {
                    $convertedPrice = $pricePerUnit * $quantity;
                }

                if ($itemCurrency === $saleCurrency) {
                    $profitItem = ($pricePerUnit - $avgCost) * $quantity;
                } else {
                    if ($itemCurrency === 'USD' && $saleCurrency === 'HTG') {
                        $costInSaleCurrency = $avgCost * $rateBuyingUsed;
                        $profitItem = (($pricePerUnit * $rateSaleUsed) - $costInSaleCurrency) * $quantity;
                    } elseif ($itemCurrency === 'HTG' && $saleCurrency === 'USD') {
                        $costInSaleCurrency = $avgCost / $rateSaleUsed;
                        $profitItem = (($pricePerUnit / $rateBuyingUsed) - $costInSaleCurrency) * $quantity;
                    } else {
                        $profitItem = 0.0;
                    }
                }

                $totalProfit += $profitItem;

                SaleItems::create([
                    'sale_id'          => $sale->id,
                    'product_id'       => $product->id,
                    'quantity'         => $quantity,
                    'unit_price'       => $pricePerUnit,
                    'rate_sale_used'   => $rateSaleUsed,
                    'rate_buying_used' => $rateBuyingUsed,
                    'converted_price'  => $convertedPrice,
                    'profit'           => $profitItem,
                ]);

                $product->quantity -= $quantity;
                $product->save();
            }
            // Service...
            elseif ($item['type'] === 'service') {
                $service = Service::with('currency')->find($item['id']);
                if (!$service) continue;

                $pricePerUnit = (float) $item['price'];
                $quantity = (float) $item['quantity'];
                $costPrice = (float) ($service->cost_price ?? 0);
                $itemCurrency = $service->currency->currency_abbrv;

                if ($itemCurrency !== $saleCurrency) {
                    $exchangeRate = $getExchangeRate();
                    if ($exchangeRate) {
                        $rateSaleUsed = (float) $exchangeRate->rate_sale;
                        $rateBuyingUsed = (float) $exchangeRate->rate_buying;

                        if ($itemCurrency === 'USD' && $saleCurrency === 'HTG') {
                            $convertedUnitPrice = $pricePerUnit * $rateSaleUsed;
                            $convertedPrice = $convertedUnitPrice * $quantity;
                        } elseif ($itemCurrency === 'HTG' && $saleCurrency === 'USD') {
                            if ($rateBuyingUsed > 0) {
                                $convertedUnitPrice = $pricePerUnit / $rateBuyingUsed;
                                $convertedPrice = $convertedUnitPrice * $quantity;
                            } else {
                                $convertedUnitPrice = $pricePerUnit;
                                $convertedPrice = $pricePerUnit * $quantity;
                            }
                        }
                    } else {
                        $convertedPrice = $pricePerUnit * $quantity;
                    }
                } else {
                    $convertedPrice = $pricePerUnit * $quantity;
                }

                if ($itemCurrency === $saleCurrency) {
                    $profitItem = ($pricePerUnit - $costPrice) * $quantity;
                } else {
                    if ($itemCurrency === 'USD' && $saleCurrency === 'HTG') {
                        $costInSaleCurrency = $costPrice * $rateBuyingUsed;
                        $profitItem = (($pricePerUnit * $rateSaleUsed) - $costInSaleCurrency) * $quantity;
                    } elseif ($itemCurrency === 'HTG' && $saleCurrency === 'USD') {
                        $costInSaleCurrency = $costPrice / $rateSaleUsed;
                        $profitItem = (($pricePerUnit / $rateBuyingUsed) - $costInSaleCurrency) * $quantity;
                    } else {
                        $profitItem = 0.0;
                    }
                }

                $totalProfit += $profitItem;

                SaleItems::create([
                    'sale_id'          => $sale->id,
                    'service_id'       => $service->id,
                    'quantity'         => $quantity,
                    'unit_price'       => $pricePerUnit,
                    'rate_sale_used'   => $rateSaleUsed,
                    'rate_buying_used' => $rateBuyingUsed,
                    'converted_price'  => $convertedPrice,
                    'profit'           => $profitItem,
                ]);
            }
        }

        $sale->total_profit = $totalProfit;
        $sale->save();

        DB::commit();

        return response()->json([
            'success'          => true,
            'message'          => 'Vente complétée',
            'sale_code'        => $saleCode,
            'payment_token'    => $paymentToken,
            'user'             => $employeeName,
            'settings'         => $settings,
            'payment_method'   => $paymentMethod,
            'sale_currency'    => $saleCurrency,
            'customer_name'    => $customer ? $customer->first_name . ' ' . $customer->last_name : null,
            'customer_id'      => $customer ? $customer->id : null,
            'new_limit_sale'   => $customer ? $customer->limit_sale : null,
            'cart_data'        => $cartData,
            'subtotal'         => $subtotal,
            'tax'              => $tax,
            'discount'         => $discount,
            'total'            => $total,
            'tendered_amount'  => $tendered_amount,
            'total_profit'     => $totalProfit,
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Erreur insertInvoice: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la vente',
            'error'   => $e->getMessage(),
        ], 500);
    }
}
    public function fetchedCustomer(Request $request)
    {
        $customerId = $request->query('id');
        $customer = Customer::find($customerId);

        if ($customer) {
            return response()->json([
                'success' => true,
                'customer' => $customer,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Customer not found',
        ]);
    }

    /**
     * Récupère les paramètres de l'entreprise
     */
    public function fetchedSettings()
    {
        $settings = Setting::first();

        return response()->json($settings);
    }

    /**
     * Récupère le taux de change pour une devise donnée
     */
    public function fetchExchange(Request $request)
    {
        $currencyId = $request->currency_id;

        $exchangeRate = ExchangeRate::where('currency_id', $currencyId)
            ->orderByDesc('created_at')
            ->first();

        if (!$exchangeRate) {
            return response()->json([
                'error' => 'Exchange rate not found.',
            ], 404);
        }

        return response()->json([
            'rate_sale' => $exchangeRate->rate_sale,
            'rate_buying' => $exchangeRate->rate_buying,
        ]);
    }

    public function setSaleCurrency(Request $request)
    {
        try {
            $currency = $request->input('currency');

            // Valider que la devise est valide
            $validCurrencies = ['HTG', 'USD'];
            if (!in_array($currency, $validCurrencies)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Devise invalide',
                ], 400);
            }

            // Stocker la devise dans la session
            session(['sale_currency' => $currency]);

            return response()->json([
                'success' => true,
                'message' => 'Devise de vente mise à jour',
                'currency' => $currency,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la devise',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
