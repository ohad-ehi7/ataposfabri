<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display the register report.
     */
      public function index(Request $request)
    {
        $filter     = $request->input('filter');
        $filterDate = $request->input('filter_date', 'today');
        $startDate  = $request->input('startdate');
        $endDate    = $request->input('endate');
        $currency   = $request->input('currency', 'all'); // Filtre devise

        $data = $this->bestSellersByProduct($filter, $filterDate, $startDate, $endDate, $currency);

        return view('admin.report.report', [
            'bestSellersByProd'       => $data['bestSellersByProd'],
            'grandTotalSales'         => $data['grandTotalSales'],
            'totalsByCurrency'        => $data['totalsByCurrency'],
            'unitsByCurrency'         => $data['unitsByCurrency'],
            'uniqueProductsByCurrency' => $data['uniqueProductsByCurrency'],
            'totalUnits'              => $data['totalUnits'],
            'uniqueProducts'          => $data['uniqueProducts'],
            'totalItems'              => $data['totalItems'],
            'filter'                  => $filter,
            'filterDate'              => $filterDate,
            'startDate'               => $startDate,
            'endDate'                 => $endDate,
            'selectedCurrency'        => $currency,
        ]);
    }

    /**
     * Applique les filtres de date à une requête.
     */
    private function applyDateFilters($query, $filterDate, $startDate, $endDate, $table = 'sales')
    {
        $today = Carbon::today();
        if ($filterDate) {
            switch ($filterDate) {
                case 'today':
                    $query->whereDate($table . '.created_at', $today);
                    break;
                case 'yesterday':
                    $query->whereDate($table . '.created_at', $today->copy()->subDay());
                    break;
                case 'before_yesterday':
                    $query->whereDate($table . '.created_at', $today->copy()->subDays(2));
                    break;
                case 'last_7_days':
                    $query->whereBetween($table . '.created_at', [$today->copy()->subDays(6), $today]);
                    break;
                case 'last_30_days':
                    $query->whereBetween($table . '.created_at', [$today->copy()->subDays(29), $today]);
                    break;
                case 'this_month':
                    $query->whereMonth($table . '.created_at', $today->month)
                          ->whereYear($table . '.created_at', $today->year);
                    break;
                case 'last_month':
                    $query->whereMonth($table . '.created_at', $today->copy()->subMonth()->month)
                          ->whereYear($table . '.created_at', $today->copy()->subMonth()->year);
                    break;
                case 'this_month_last_year':
                    $query->whereMonth($table . '.created_at', $today->month)
                          ->whereYear($table . '.created_at', $today->copy()->subYear()->year);
                    break;
                case 'this_year':
                    $query->whereYear($table . '.created_at', $today->year);
                    break;
                case 'last_year':
                    $query->whereYear($table . '.created_at', $today->copy()->subYear()->year);
                    break;
            }
        }

        if ($startDate && $endDate) {
            $query->whereBetween($table . '.created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        }
    }

    /**
     * Récupère les meilleures ventes selon le filtre principal.
     */
 public function bestSellersByProduct($filter = null, $filterDate = null, $startDate = null, $endDate = null, $currency = 'all')
{
    // ID de la devise si un filtre spécifique est demandé
    $currencyId = null;
    if ($currency !== 'all') {
        $currencyId = DB::table('currencies')->where('currency_abbrv', $currency)->value('id');
    }

    // --- Requête principale (détail) ---
    $query = DB::table('sale_items')
        ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
        ->join('currencies', 'currencies.id', '=', 'sales.currency_id');

    if ($currencyId) {
        $query->where('sales.currency_id', $currencyId);
    }

    $this->applyDateFilters($query, $filterDate, $startDate, $endDate, 'sale_items');

    // Construction de la requête selon le filtre principal
    if ($filter === 'category') {
        $query->join('products', 'products.id', '=', 'sale_items.product_id')
            ->join('sub_categories', 'sub_categories.id', '=', 'products.subcategory_id')
            ->join('categories', 'categories.id', '=', 'sub_categories.category_id')
            ->whereNotNull('sale_items.product_id');

        $groupBy = 'categories.id, categories.name, DATE(sale_items.created_at), currencies.currency_abbrv';
        $query->select(
            'categories.id as category_id',
            'categories.name as cat_name',
            DB::raw('DATE(sale_items.created_at) as sale_date'),
            'currencies.currency_abbrv as currency',
            DB::raw('SUM(sale_items.quantity) AS units'),
            DB::raw('SUM(sale_items.converted_price) AS sales'),
            DB::raw('SUM(sale_items.quantity * sale_items.unit_price) / SUM(sale_items.quantity) as unit_price')
        );

    } elseif ($filter === 'subcategory') {
        $query->join('products', 'products.id', '=', 'sale_items.product_id')
            ->join('sub_categories', 'sub_categories.id', '=', 'products.subcategory_id')
            ->join('categories', 'categories.id', '=', 'sub_categories.category_id')
            ->whereNotNull('sale_items.product_id');

        $groupBy = 'sub_categories.id, sub_categories.name, categories.name, DATE(sale_items.created_at), currencies.currency_abbrv';
        $query->select(
            'sub_categories.id as subcategory_id',
            'sub_categories.name as subcat_name',
            'categories.name as cat_name',
            DB::raw('DATE(sale_items.created_at) as sale_date'),
            'currencies.currency_abbrv as currency',
            DB::raw('SUM(sale_items.quantity) AS units'),
            DB::raw('SUM(sale_items.converted_price) AS sales'),
            DB::raw('SUM(sale_items.quantity * sale_items.unit_price) / SUM(sale_items.quantity) as unit_price')
        );

    } elseif ($filter === 'casher') {
        $query->join('users', 'users.id', '=', 'sales.user_id')
            ->join('employees', 'employees.user_id', '=', 'users.id');

        $groupBy = 'employees.id, employees.fname, employees.lname, DATE(sale_items.created_at), currencies.currency_abbrv';
        $query->select(
            'employees.id as employee_id',
            'employees.fname',
            'employees.lname',
            DB::raw('DATE(sale_items.created_at) as sale_date'),
            'currencies.currency_abbrv as currency',
            DB::raw('SUM(sale_items.quantity) AS units'),
            DB::raw('SUM(sale_items.converted_price) AS sales'),
            DB::raw('SUM(sale_items.quantity * sale_items.unit_price) / SUM(sale_items.quantity) as unit_price')
        );

    } elseif ($filter === 'service') {
        $query->join('services', 'services.id', '=', 'sale_items.service_id')
            ->whereNotNull('sale_items.service_id');

        $groupBy = 'services.id, services.service_code, services.name, DATE(sale_items.created_at), currencies.currency_abbrv';
        $query->select(
            'services.id as service_id',
            'services.service_code',
            'services.name as service_name',
            DB::raw('sale_items.unit_price as unit_price'),
            DB::raw('(SELECT currency_abbrv FROM currencies WHERE id = services.currency_id) as product_currency'),
            DB::raw('DATE(sale_items.created_at) as sale_date'),
            'currencies.currency_abbrv as currency',
            DB::raw('SUM(sale_items.quantity) AS units'),
            DB::raw('SUM(sale_items.converted_price) AS sales')
        );

    } elseif ($filter === 'product') {
        $query->join('products', 'products.id', '=', 'sale_items.product_id')
            ->whereNotNull('sale_items.product_id');

        $groupBy = 'products.id, products.barcode, products.product_name, DATE(sale_items.created_at), currencies.currency_abbrv';
        
        $query->select(
            'products.id as product_id',
            'products.barcode',
            'products.product_name',
            DB::raw('sale_items.unit_price as unit_price'),
            DB::raw('(SELECT currency_abbrv FROM currencies WHERE id = products.currency_id) as product_currency'),
            DB::raw('DATE(sale_items.created_at) as sale_date'),
            'currencies.currency_abbrv as currency',
            DB::raw('SUM(sale_items.quantity) AS units'),
            DB::raw('SUM(sale_items.converted_price) AS sales')
        );

    } else {
        // Cas par défaut : produits et services mélangés
        $subQuery = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->join('currencies', 'currencies.id', '=', 'sales.currency_id')
            ->leftJoin('products', 'products.id', '=', 'sale_items.product_id')
            ->leftJoin('services', 'services.id', '=', 'sale_items.service_id')
            ->select(
                DB::raw('COALESCE(products.id, services.id) as item_id'),
                DB::raw('COALESCE(products.barcode, services.service_code) as code'),
                DB::raw('COALESCE(products.product_name, services.name) as item_name'),
                DB::raw('CASE WHEN sale_items.product_id IS NOT NULL THEN "product" ELSE "service" END as item_type'),
                DB::raw('sale_items.unit_price as unit_price'),
                DB::raw('CASE 
                    WHEN sale_items.product_id IS NOT NULL THEN 
                        (SELECT currency_abbrv FROM currencies WHERE id = products.currency_id)
                    ELSE 
                        (SELECT currency_abbrv FROM currencies WHERE id = services.currency_id)
                END as product_currency'),
                DB::raw('DATE(sale_items.created_at) as sale_date'),
                'currencies.currency_abbrv as currency',
                'sale_items.quantity',
                'sale_items.converted_price'
            );

        if ($currencyId) {
            $subQuery->where('sales.currency_id', $currencyId);
        }
        $this->applyDateFilters($subQuery, $filterDate, $startDate, $endDate, 'sale_items');

        // Requête principale avec agrégation
        $query = DB::table(DB::raw("({$subQuery->toSql()}) as sub"))
            ->mergeBindings($subQuery)
            ->select(
                'item_id',
                'code',
                'item_name',
                'item_type',
                DB::raw('SUM(unit_price * quantity) / SUM(quantity) as unit_price'),
                'product_currency',
                DB::raw('DATE(sale_date) as sale_date'),
                'currency',
                DB::raw('SUM(quantity) AS units'),
                DB::raw('SUM(converted_price) AS sales')
            )
            ->groupBy(
                'item_id',
                'code',
                'item_name',
                'item_type',
                'product_currency',
                'sale_date',
                'currency'
            )
            ->orderBy('sales', 'DESC');
    }

    // Exécuter la requête
    if ($filter !== null && $filter !== '' && !in_array($filter, ['product', 'service', 'category', 'subcategory', 'casher'])) {
        $query->groupBy(DB::raw($groupBy));
    }
    $bestSellersByProd = $query->get();

    // --- Calculer les totaux par devise à partir des données détaillées ---
    $totalsByCurrency = [];
    $unitsByCurrency = [];
    $uniqueProductsByCurrency = [];

    foreach ($bestSellersByProd as $item) {
        $curr = $item->currency;
        
        // Totaux des ventes
        if (!isset($totalsByCurrency[$curr])) {
            $totalsByCurrency[$curr] = 0;
        }
        $totalsByCurrency[$curr] += $item->sales;
        
        // Unités vendues
        if (!isset($unitsByCurrency[$curr])) {
            $unitsByCurrency[$curr] = 0;
        }
        $unitsByCurrency[$curr] += $item->units;

        // Produits uniques
        if (!isset($uniqueProductsByCurrency[$curr])) {
            $uniqueProductsByCurrency[$curr] = [];
        }
        
        // Déterminer un identifiant unique selon le filtre
        $itemId = null;
        if (isset($item->item_id)) {
            $itemId = $item->item_id;
        } elseif (isset($item->product_id)) {
            $itemId = $item->product_id;
        } elseif (isset($item->service_id)) {
            $itemId = $item->service_id;
        } elseif (isset($item->category_id)) {
            $itemId = $item->category_id;
        } elseif (isset($item->subcategory_id)) {
            $itemId = $item->subcategory_id;
        } elseif (isset($item->employee_id)) {
            $itemId = $item->employee_id;
        }

        if ($itemId) {
            $uniqueProductsByCurrency[$curr][$itemId] = true;
        }
    }

    // Convertir les tableaux d'IDs en compteurs
    foreach ($uniqueProductsByCurrency as $curr => $items) {
        $uniqueProductsByCurrency[$curr] = count($items);
    }

    $grandTotalSales = array_sum($totalsByCurrency);
    $totalUnits = array_sum($unitsByCurrency);
    $uniqueProducts = array_sum($uniqueProductsByCurrency);
    $totalItems = $bestSellersByProd->count();

    return [
        'bestSellersByProd'       => $bestSellersByProd,
        'grandTotalSales'         => $grandTotalSales,
        'totalsByCurrency'        => $totalsByCurrency,
        'unitsByCurrency'         => $unitsByCurrency,
        'uniqueProductsByCurrency' => $uniqueProductsByCurrency,
        'totalUnits'               => $totalUnits,
        'uniqueProducts'           => $uniqueProducts,
        'totalItems'               => $totalItems,
    ];
}

 public function registerReport(Request $request)
{
    $date = $request->input('date') ?? now()->toDateString();

    // 1. Transactions groupées par date, méthode de paiement et devise
    $transactions = DB::table('sales')
        ->join('currencies', 'currencies.id', '=', 'sales.currency_id')
        ->select(
            DB::raw('DATE(sales.created_at) as sale_date'),
            'sales.payment_method',
            'currencies.currency_abbrv as currency',
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(sales.total) as total')
        )
        ->whereDate('sales.created_at', $date)
        ->groupBy(DB::raw('DATE(sales.created_at)'), 'sales.payment_method', 'currencies.currency_abbrv')
        ->orderBy('sale_date', 'asc')
        ->get();

    // 2. Profit total par devise
    $profitsByCurrency = DB::table('sale_items')
        ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
        ->join('products', 'sale_items.product_id', '=', 'products.id')
        ->join('currencies', 'currencies.id', '=', 'sales.currency_id')
        ->select(
            'currencies.currency_abbrv as currency',
            DB::raw('SUM((sale_items.unit_price - products.avrg_cost) * sale_items.quantity * (1 - sales.discount / sales.subtotal)) as profit')
        )
        ->whereDate('sales.created_at', $date)
        ->groupBy('currencies.currency_abbrv')
        ->get()
        ->keyBy('currency')
        ->map(function ($item) {
            return $item->profit;
        })
        ->toArray();

    // 3. Totaux des ventes par devise (pour le pied)
    $totalsByCurrency = [];
    foreach ($transactions as $t) {
        if (!isset($totalsByCurrency[$t->currency])) {
            $totalsByCurrency[$t->currency] = 0;
        }
        $totalsByCurrency[$t->currency] += $t->total;
    }

    $totalTransactions = $transactions->sum('count');

    return view('admin.report.register', [
        'transactions'       => $transactions,
        'date'               => $date,
        'totalTransactions'  => $totalTransactions,
        'totalsByCurrency'   => $totalsByCurrency,
        'profitsByCurrency'  => $profitsByCurrency, // Nouveau
    ]);
}

    public function purchaseSaleReport(Request $request)
    {
        $startDate = null;
        $endDate = null;
        $filter = $request->input('filter');

        // Gestion des nouveaux filtres
        if ($filter && ! $request->has('start_date')) {
            $now = now();
            switch ($filter) {
                case 'this_month_last_year':
                    $startDate = $now->subYear()->startOfMonth();
                    $endDate = $now->copy()->endOfMonth();
                    break;
                case 'this_year':
                    $startDate = $now->startOfYear();
                    $endDate = $now;
                    break;
                case 'last_year':
                    $startDate = $now->subYear()->startOfYear();
                    $endDate = $now->copy()->subYear()->endOfYear();
                    break;
            }
        } else {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
        }

        // Purchases
        $purchases = DB::table('purchases')
            ->join('suppliers', 'purchases.supplier_id', '=', 'suppliers.id')
            ->join('products', 'purchases.product_id', '=', 'products.id')
            ->select(
                'purchases.*',
                'suppliers.fullname as supplier_name',
                'products.product_name as product_name'
            )
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('purchases.created_at', [$startDate, $endDate]);
            })
            ->get();

        // Sales - Simplifiée sans détails produits
        $sales = DB::table('sales')
            ->join('customers', 'sales.customer_id', '=', 'customers.id')
            ->select(
                'sales.id',
                'sales.sale_code as invoice_no',
                'sales.created_at',
                'sales.total_items',
                'sales.subtotal',
                'sales.tax',
                'sales.discount',
                'sales.total',
                'sales.payment_method'
            )
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('sales.created_at', [$startDate, $endDate]);
            })
            ->get();

        return view('admin.report.purchase_sale', compact('purchases', 'sales', 'startDate', 'endDate'));
    }

    public function supplierCustomerReport()
    {
        // Suppliers with detailed purchase info
        $suppliers = DB::table('suppliers')
            ->select(
                'suppliers.id',
                'suppliers.fullname',
                'suppliers.phone',
                DB::raw('COUNT(purchases.id) as total_purchases'),
                DB::raw('COALESCE(SUM(purchases.total_cost), 0) as total_value'),
                DB::raw('SUM(CASE WHEN purchases.type_purchase = 1 THEN purchases.quantity ELSE 0 END) as cash_quantity'),
                DB::raw('SUM(CASE WHEN purchases.type_purchase = 2 THEN purchases.quantity ELSE 0 END) as credit_quantity'),
                DB::raw('SUM(purchases.quantity) as total_quantity')
            )
            ->leftJoin('purchases', 'suppliers.id', '=', 'purchases.supplier_id')
            ->groupBy('suppliers.id', 'suppliers.fullname', 'suppliers.phone')
            ->get();

        // Customers with spending and limit info
        $customers = DB::table('customers')
            ->select(
                'customers.id',
                DB::raw('CONCAT(first_name, " ", last_name) as name'),
                'customers.phone',
                'customers.limit_sale',
                'customers.balance',
                DB::raw('COUNT(sales.id) as total_purchases'),
                DB::raw('COALESCE(SUM(sales.total), 0) as total_spent')
            )
            ->leftJoin('sales', 'customers.id', '=', 'sales.customer_id')
            ->groupBy('customers.id', 'customers.first_name', 'customers.last_name', 'customers.phone', 'customers.limit_sale', 'customers.balance')
            ->get();

        // Top supplier calculation
        $topSupplier = $suppliers->sortByDesc('total_quantity')->first();

        // Top customer calculation
        $topCustomer = $customers->sortByDesc('total_spent')->first();

        return view('admin.report.supplier_customer', compact('suppliers', 'customers', 'topSupplier', 'topCustomer'));
    }

    public function customerDetail($id)
    {
        $customer = DB::table('customers')
            ->select(
                'customers.*',
                DB::raw('(SELECT COALESCE(SUM(sales.total), 0) FROM sales WHERE sales.customer_id = customers.id) as total_spent')
            )
            ->where('customers.id', $id)
            ->first();

        $transactions = DB::table('sales')
            ->select(
                'sales.sale_code',
                'sales.total',
                'sales.payment_method',
                'sales.created_at',
                'users.name as cashier',
                'sales.is_paid'
            )
            ->join('users', 'sales.user_id', '=', 'users.id')
            ->where('sales.customer_id', $id)
            ->get();

        // Récupérer l'historique du solde (si disponible)
        $balanceHistory = DB::table('customer_balance_histories')
            ->where('customer_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.report.supplier_customer', compact('customer', 'transactions', 'balanceHistory'));
    }

    public function productCurrencyReport(Request $request)
{
    $selectedCurrency = $request->input('currency_id');

    // Taux de change actuels (vente)
    $exchangeRates = DB::table('exchange_rates')
        ->pluck('rate_sale', 'currency_id');

    // Statistiques produits par devise
    $productStats = DB::table('currencies')
        ->leftJoin('products', 'currencies.id', '=', 'products.currency_id')
        ->select(
            'currencies.id',
            'currencies.currency_name',
            'currencies.currency_abbrv',
            DB::raw('COUNT(products.id) as products_count'),
            DB::raw('AVG(products.price) as avg_product_price'),
            DB::raw('MIN(products.price) as min_product_price'),
            DB::raw('MAX(products.price) as max_product_price'),
            DB::raw('SUM(products.quantity * products.avrg_cost) as product_stock_value')
        )
        ->groupBy('currencies.id', 'currencies.currency_name', 'currencies.currency_abbrv')
        ->get();

    // Statistiques services par devise
    $serviceStats = DB::table('currencies')
        ->leftJoin('services', 'currencies.id', '=', 'services.currency_id')
        ->select(
            'currencies.id',
            'currencies.currency_abbrv',
            DB::raw('COUNT(services.id) as services_count'),
            DB::raw('AVG(services.price) as avg_service_price'),
            DB::raw('MIN(services.price) as min_service_price'),
            DB::raw('MAX(services.price) as max_service_price'),
            DB::raw('SUM(services.quantity * services.cost_price) as service_stock_value')
        )
        ->groupBy('currencies.id', 'currencies.currency_abbrv')
        ->get()
        ->keyBy('id');

    // Total des ventes par devise (en HTG) basé sur converted_price
    $salesByCurrency = DB::table('sale_items')
        ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
        ->join('currencies', 'sales.currency_id', '=', 'currencies.id')
        ->select(
            'currencies.id',
            DB::raw('SUM(sale_items.converted_price * sale_items.quantity) as total_sales_htg')
        )
        ->groupBy('currencies.id')
        ->get()
        ->keyBy('id');

    // Fusion des stats et conversion en HTG si nécessaire
    $currencies = $productStats->map(function ($productStat) use ($serviceStats, $salesByCurrency, $exchangeRates) {
        $currencyId = $productStat->id;
        $serviceStat = $serviceStats->get($currencyId);
        $sales = $salesByCurrency->get($currencyId);
        $rate = $exchangeRates[$currencyId] ?? 1;

        if ($productStat->currency_abbrv !== 'HTG') {
            $productStat->avg_product_price *= $rate;
            $productStat->min_product_price *= $rate;
            $productStat->max_product_price *= $rate;
            $productStat->product_stock_value *= $rate;
            if ($serviceStat) {
                $serviceStat->avg_service_price *= $rate;
                $serviceStat->min_service_price *= $rate;
                $serviceStat->max_service_price *= $rate;
                $serviceStat->service_stock_value *= $rate;
            }
        }

        // Ajout des données services
        $productStat->services_count = $serviceStat->services_count ?? 0;
        $productStat->avg_service_price = $serviceStat->avg_service_price ?? 0;
        $productStat->min_service_price = $serviceStat->min_service_price ?? 0;
        $productStat->max_service_price = $serviceStat->max_service_price ?? 0;
        $productStat->service_stock_value = $serviceStat->service_stock_value ?? 0;
        $productStat->total_sales_htg = $sales->total_sales_htg ?? 0;

        return $productStat;
    });

    // Liste combinée (produits + services) avec pagination
    $productsSub = DB::table('products')
        ->join('currencies', 'products.currency_id', '=', 'currencies.id')
        ->select(
            'products.id',
            'products.product_name as name',
            DB::raw("'product' as type"),
            'currencies.id as currency_id',
            'currencies.currency_abbrv',
            'products.price as original_price',
            'products.quantity',
            'products.avrg_cost as cost',
            DB::raw('(SELECT COALESCE(SUM(quantity), 0) FROM sale_items WHERE product_id = products.id) as quantity_sold')
        );

    $servicesSub = DB::table('services')
        ->join('currencies', 'services.currency_id', '=', 'currencies.id')
        ->select(
            'services.id',
            'services.name as name',
            DB::raw("'service' as type"),
            'currencies.id as currency_id',
            'currencies.currency_abbrv',
            'services.price as original_price',
            'services.quantity',
            'services.cost_price as cost',
            DB::raw('(SELECT COALESCE(SUM(quantity), 0) FROM sale_items WHERE service_id = services.id) as quantity_sold')
        );

    $unionQuery = $productsSub->union($servicesSub);
    $items = DB::table(DB::raw("({$unionQuery->toSql()}) as items"))
        ->mergeBindings($unionQuery)
        ->when($selectedCurrency, function ($query, $currencyId) {
            return $query->where('currency_id', $currencyId);
        })
        ->paginate(10)
        ->through(function ($item) use ($exchangeRates) {
            $rate = $exchangeRates[$item->currency_id] ?? 1;
            $item->exchange_rate = $rate;
            if ($item->currency_abbrv !== 'HTG') {
                $item->price_htg = $item->original_price * $rate;
                $item->stock_value_htg = $item->quantity * $item->cost * $rate;
            } else {
                $item->price_htg = $item->original_price;
                $item->stock_value_htg = $item->quantity * $item->cost;
            }
            return $item;
        });

    // Top devises vendues (quantité)
    $topCurrencies = DB::table('sale_items')
        ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
        ->join('currencies', 'sales.currency_id', '=', 'currencies.id')
        ->select(
            'currencies.currency_abbrv',
            DB::raw('SUM(sale_items.quantity) as total_sold')
        )
        ->groupBy('currencies.currency_abbrv')
        ->orderByDesc('total_sold')
        ->get();

    $currencyList = DB::table('currencies')->get();

    return view('admin.report.product_currency', compact(
        'currencies',
        'items',
        'currencyList',
        'selectedCurrency',
        'topCurrencies'
    ));
}

    public function activityLog()
    {
        $activities = DB::table('activity_log')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.report.activity_log', compact('activities'));
    }
}
