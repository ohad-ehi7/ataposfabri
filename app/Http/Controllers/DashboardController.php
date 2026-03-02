<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Expense;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\Sale;
use App\Models\SaleItems;
use App\Models\SaleReturn;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // DASHBOARD
    public function index()
{
    // Récupérer les IDs des devises HTG et USD
    $htgCurrency = Currency::where('currency_abbrv', 'HTG')->first();
    $usdCurrency = Currency::where('currency_abbrv', 'USD')->first();

    // Déterminer si chaque devise possède des transactions
    $hasHTG = false;
    $hasUSD = false;

    if ($htgCurrency) {
        $htgSalesCount = Sale::where('currency_id', $htgCurrency->id)->count();
        $htgPurchasesCount = Purchase::where('currency_id', $htgCurrency->id)->count();
        $hasHTG = ($htgSalesCount + $htgPurchasesCount) > 0;
    }

    if ($usdCurrency) {
        $usdSalesCount = Sale::where('currency_id', $usdCurrency->id)->count();
        $usdPurchasesCount = Purchase::where('currency_id', $usdCurrency->id)->count();
        $hasUSD = ($usdSalesCount + $usdPurchasesCount) > 0;
    }

    // Définir la devise sélectionnée par défaut
    if ($hasUSD && !$hasHTG) {
        $defaultCurrency = 'HTG';
    } else {
        $defaultCurrency = 'USD'; // Cas par défaut (HTG seul ou les deux)
    }

    // Récupérer l'ID et le symbole de la devise sélectionnée
    $selectedCurrency = Currency::where('currency_abbrv', $defaultCurrency)->first();
    $selectedCurrencyId = $selectedCurrency ? $selectedCurrency->id : null;
    $currencySymbol = $selectedCurrency ? $selectedCurrency->currency_abbrv : 'HTG';

    // ------------------------------------------------------------
    // Recalculer tous les totaux avec la devise sélectionnée
    // (copier/coller du code existant en remplaçant $currencyId)
    // ------------------------------------------------------------
    $today = now()->format('Y-m-d');
    $yesterday = now()->subDay()->format('Y-m-d');

    // Totaux pour aujourd'hui
    $totalEmp = User::where('role_id', '!=', 1)->count();
    $totalExpensesToday = Expense::whereDate('created_at', $today)->sum('amount');

    $totalSalesRaw = Sale::whereDate('created_at', $today)
        ->where('currency_id', $selectedCurrencyId)
        ->sum('total');
    $totalSalesToday = $totalSalesRaw - $totalExpensesToday;

    $totalRevenueToday = Sale::whereDate('created_at', $today)
        ->where('currency_id', $selectedCurrencyId)
        ->sum('total_profit');
    $totalPurchaseToday = Purchase::whereDate('created_at', $today)
        ->where('currency_id', $selectedCurrencyId)
        ->sum('total_cost');
    $totalPurchaseCashToday = Purchase::whereDate('created_at', $today)
        ->where('currency_id', $selectedCurrencyId)
        ->where('type_purchase', 1)
        ->sum('total_cost');
    $totalPurchaseCreditToday = Purchase::whereDate('created_at', $today)
        ->where('currency_id', $selectedCurrencyId)
        ->where('type_purchase', 2)
        ->sum('total_cost');
    $totalPurchaseReturnToday = PurchaseReturn::whereDate('created_at', $today)
        ->where('status', 'approved')
        ->where('payment_method', 'cash')
        ->count();
    $totalSaleReturnToday = SaleReturn::whereDate('created_at', $today)
        ->where('status', 1)
        ->sum('total');

    // Totaux pour hier (pour les pourcentages)
    $totalSalesYesterdayRaw = Sale::whereDate('created_at', $yesterday)
        ->where('currency_id', $selectedCurrencyId)
        ->sum('total') ?: 0;
    $totalExpensesYesterday = Expense::whereDate('created_at', $yesterday)->sum('amount') ?: 0;
    $totalSalesYesterday = $totalSalesYesterdayRaw - $totalExpensesYesterday;

    $totalRevenueYesterday = Sale::whereDate('created_at', $yesterday)
        ->where('currency_id', $selectedCurrencyId)
        ->sum('total_profit') ?: 0;
    $totalPurchaseYesterday = Purchase::whereDate('created_at', $yesterday)
        ->where('currency_id', $selectedCurrencyId)
        ->sum('total_cost') ?: 0;
    $totalPurchaseCashYesterday = Purchase::whereDate('created_at', $yesterday)
        ->where('currency_id', $selectedCurrencyId)
        ->where('type_purchase', 1)
        ->sum('total_cost') ?: 0;
    $totalPurchaseCreditYesterday = Purchase::whereDate('created_at', $yesterday)
        ->where('currency_id', $selectedCurrencyId)
        ->where('type_purchase', 2)
        ->sum('total_cost') ?: 0;
    $totalSaleReturnYesterday = SaleReturn::whereDate('created_at', $yesterday)
        ->where('status', 1)
        ->sum('total') ?: 0;

    // Pourcentages
    $salesPercentage = $this->calculatePercentage($totalSalesToday, $totalSalesYesterday);
    $revenuePercentage = $this->calculatePercentage($totalRevenueToday, $totalRevenueYesterday);
    $purchasePercentage = $this->calculatePercentage($totalPurchaseToday, $totalPurchaseYesterday);
    $purchaseCashPercentage = $this->calculatePercentage($totalPurchaseCashToday, $totalPurchaseCashYesterday);
    $purchaseCreditPercentage = $this->calculatePercentage($totalPurchaseCreditToday, $totalPurchaseCreditYesterday);
    $saleReturnPercentage = $this->calculatePercentage($totalSaleReturnToday, $totalSaleReturnYesterday);
    $expensesPercentage = $this->calculatePercentage($totalExpensesToday, $totalExpensesYesterday);

    // Données du graphique sur 30 jours (filtrées par devise sélectionnée)
    $startDate = now()->subDays(29)->startOfDay();
    $dates = collect();
    for ($i = 0; $i < 30; $i++) {
        $dates->push($startDate->copy()->addDays($i));
    }

    $chartData = $dates->mapWithKeys(function ($date) use ($selectedCurrencyId) {
        return [
            $date->format('Y-m-d') => [
                'sales' => Sale::where('currency_id', $selectedCurrencyId)->whereDate('created_at', $date)->sum('total'),
                'revenue' => Sale::where('currency_id', $selectedCurrencyId)->whereDate('created_at', $date)->sum('total_profit'),
                'purchases' => Purchase::where('currency_id', $selectedCurrencyId)->whereDate('created_at', $date)->sum('total_cost'),
                'purchases_cash' => Purchase::where('currency_id', $selectedCurrencyId)->whereDate('created_at', $date)->where('type_purchase', 1)->sum('total_cost'),
                'purchases_credit' => Purchase::where('currency_id', $selectedCurrencyId)->whereDate('created_at', $date)->where('type_purchase', 2)->sum('total_cost'),
            ],
        ];
    });

    // Récupération des ventes récentes (toutes devises, ou filtrer ? On laisse toutes)
    $recentSales = Sale::with(['user', 'saleItems.product', 'currency'])
        ->orderBy('created_at', 'desc')
        ->take(10)
        ->get();

    // Achats en retard
    $overduePurchases = Purchase::where('type_purchase', 2)
        ->where('due_date', '<', now())
        ->with(['product', 'supplier', 'currency'])
        ->orderBy('due_date')
        ->get();

    // Ventes en retard
    $overdueSales = Sale::where('is_paid', 0)
        ->whereHas('customer', function ($query) {
            $query->where('limit_sale', '>', 0);
        })
        ->with(['customer', 'user', 'currency'])
        ->orderBy('created_at')
        ->get();

    return view('admin.dashboard', compact(
        'totalEmp',
        'totalExpensesToday',
        'totalSalesToday',
        'totalRevenueToday',
        'totalPurchaseToday',
        'dates',
        'chartData',
        'recentSales',
        'overduePurchases',
        'overdueSales',
        'totalPurchaseCashToday',
        'totalPurchaseCreditToday',
        'totalPurchaseReturnToday',
        'currencySymbol',
        'defaultCurrency',
        'totalSaleReturnToday',
        'salesPercentage',
        'revenuePercentage',
        'purchasePercentage',
        'purchaseCashPercentage',
        'purchaseCreditPercentage',
        'saleReturnPercentage',
        'expensesPercentage',
        'hasUSD',
        'hasHTG'   // ← Ajout pour la vue
    ));
}
    

    // FILTER DATA (Ajax)
    public function filterData(Request $request)
    {
        $range = $request->input('range');
        $now = Carbon::now();

        // Définition des dates selon le range sélectionné
        switch ($range) {
            case 'Today':
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                $previousStart = $now->copy()->subDay()->startOfDay();
                $previousEnd = $now->copy()->subDay()->endOfDay();
                break;
            case 'Yesterday':
                $start = $now->copy()->subDay()->startOfDay();
                $end = $now->copy()->subDay()->endOfDay();
                $previousStart = $now->copy()->subDays(2)->startOfDay();
                $previousEnd = $now->copy()->subDays(2)->endOfDay();
                break;
            case 'Before Yesterday':
                $start = $now->copy()->subDays(2)->startOfDay();
                $end = $now->copy()->subDays(2)->endOfDay();
                $previousStart = $now->copy()->subDays(3)->startOfDay();
                $previousEnd = $now->copy()->subDays(3)->endOfDay();
                break;
            case 'Last 7 Days':
                $start = $now->copy()->subDays(6)->startOfDay();
                $end = $now->copy()->endOfDay();
                $previousStart = $now->copy()->subDays(13)->startOfDay();
                $previousEnd = $now->copy()->subDays(7)->endOfDay();
                break;
            case 'Last 30 Days':
                $start = $now->copy()->subDays(29)->startOfDay();
                $end = $now->copy()->endOfDay();
                $previousStart = $now->copy()->subDays(59)->startOfDay();
                $previousEnd = $now->copy()->subDays(30)->endOfDay();
                break;
            case 'This Month':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                $previousStart = $now->copy()->subMonth()->startOfMonth();
                $previousEnd = $now->copy()->subMonth()->endOfMonth();
                break;
            case 'Last Month':
                $start = $now->copy()->subMonth()->startOfMonth();
                $end = $now->copy()->subMonth()->endOfMonth();
                $previousStart = $now->copy()->subMonths(2)->startOfMonth();
                $previousEnd = $now->copy()->subMonths(2)->endOfMonth();
                break;
            case 'This month last year':
                $start = $now->copy()->subYear()->startOfMonth();
                $end = $now->copy()->subYear()->endOfMonth();
                $previousStart = $now->copy()->subYears(2)->startOfMonth();
                $previousEnd = $now->copy()->subYears(2)->endOfMonth();
                break;
            case 'This Year':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfYear();
                $previousStart = $now->copy()->subYear()->startOfYear();
                $previousEnd = $now->copy()->subYear()->endOfYear();
                break;
            case 'Last Year':
                $start = $now->copy()->subYear()->startOfYear();
                $end = $now->copy()->subYear()->endOfYear();
                $previousStart = $now->copy()->subYears(2)->startOfYear();
                $previousEnd = $now->copy()->subYears(2)->endOfYear();
                break;
            case 'Reset':
            default:
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                $previousStart = $now->copy()->subDay()->startOfDay();
                $previousEnd = $now->copy()->subDay()->endOfDay();
                break;
        }

        // Totaux pour la période sélectionnée (avec ajustement dépenses)
        $totalSalesRaw = Sale::whereBetween('created_at', [$start, $end])->sum('total');
        $totalExpenses = Expense::whereBetween('created_at', [$start, $end])->sum('amount');
        $totalSales = $totalSalesRaw - $totalExpenses;

        $totalRevenue = Sale::whereBetween('created_at', [$start, $end])->sum('total_profit');
        $totalPurchase = Purchase::whereBetween('created_at', [$start, $end])->sum('total_cost');
        $totalPurchaseCash = Purchase::whereBetween('created_at', [$start, $end])
            ->where('type_purchase', 1)
            ->sum('total_cost');
        $totalPurchaseCredit = Purchase::whereBetween('created_at', [$start, $end])
            ->where('type_purchase', 2)
            ->sum('total_cost');
        $totalPurchaseReturn = PurchaseReturn::whereBetween('created_at', [$start, $end])
            ->where('status', 'approved')
            ->where('payment_method', 'cash')
            ->count();
        $totalSaleReturn = SaleReturn::whereBetween('created_at', [$start, $end])
            ->where('status', 1)
            ->sum('total');

        // Totaux pour la période précédente (avec ajustement dépenses)
        $totalSalesPrevRaw = Sale::whereBetween('created_at', [$previousStart, $previousEnd])->sum('total') ?: 0;
        $totalExpensesPrev = Expense::whereBetween('created_at', [$previousStart, $previousEnd])->sum('amount') ?: 0;
        $totalSalesPrev = $totalSalesPrevRaw - $totalExpensesPrev;

        $totalRevenuePrev = Sale::whereBetween('created_at', [$previousStart, $previousEnd])->sum('total_profit') ?: 0;
        $totalPurchasePrev = Purchase::whereBetween('created_at', [$previousStart, $previousEnd])->sum('total_cost') ?: 0;
        $totalPurchaseCashPrev = Purchase::whereBetween('created_at', [$previousStart, $previousEnd])
            ->where('type_purchase', 1)
            ->sum('total_cost') ?: 0;
        $totalPurchaseCreditPrev = Purchase::whereBetween('created_at', [$previousStart, $previousEnd])
            ->where('type_purchase', 2)
            ->sum('total_cost') ?: 0;
        $totalSaleReturnPrev = SaleReturn::whereBetween('created_at', [$previousStart, $previousEnd])
            ->where('status', 1)
            ->sum('total') ?: 0;

        // Calcul des pourcentages
        $salesPercentage = $this->calculatePercentage($totalSales, $totalSalesPrev);
        $revenuePercentage = $this->calculatePercentage($totalRevenue, $totalRevenuePrev);
        $purchasePercentage = $this->calculatePercentage($totalPurchase, $totalPurchasePrev);
        $purchaseCashPercentage = $this->calculatePercentage($totalPurchaseCash, $totalPurchaseCashPrev);
        $purchaseCreditPercentage = $this->calculatePercentage($totalPurchaseCredit, $totalPurchaseCreditPrev);
        $saleReturnPercentage = $this->calculatePercentage($totalSaleReturn, $totalSaleReturnPrev);
        $expensesPercentage = $this->calculatePercentage($totalExpenses, $totalExpensesPrev);

        return response()->json([
            'totalSales' => number_format($totalSales, 2),
            'totalExpenses' => number_format($totalExpenses, 2),
            'totalRevenue' => number_format($totalRevenue, 2),
            'totalPurchase' => number_format($totalPurchase, 2),
            'totalPurchaseCash' => number_format($totalPurchaseCash, 2),
            'totalPurchaseCredit' => number_format($totalPurchaseCredit, 2),
            'totalPurchaseReturn' => $totalPurchaseReturn,
            'totalSaleReturn' => number_format($totalSaleReturn, 2),
            'salesPercentage' => $salesPercentage,
            'revenuePercentage' => $revenuePercentage,
            'purchasePercentage' => $purchasePercentage,
            'purchaseCashPercentage' => $purchaseCashPercentage,
            'purchaseCreditPercentage' => $purchaseCreditPercentage,
            'saleReturnPercentage' => $saleReturnPercentage,
            'expensesPercentage' => $expensesPercentage,
        ]);
    }

    // GET GLOBAL DATA (Totaux cumulés)
    public function getGlobalData()
    {
        // Devise principale
        $currency = Currency::where('user_id', 1)->first();
        $currencySymbol = $currency ? $currency->currency_abbrv : 'HTG';

        // Totaux globaux (depuis le début)
        $totalEmp = User::where('role_id', '!=', 1)->count();
        $totalExpenses = Expense::sum('amount');

        // Ventes totales ajustées avec dépenses (globales)
        $totalSalesRaw = Sale::sum('total');
        $totalSales = $totalSalesRaw - $totalExpenses;

        $totalRevenue = Sale::sum('total_profit');
        $totalPurchase = Purchase::sum('total_cost');
        $totalPurchaseCash = Purchase::where('type_purchase', 1)->sum('total_cost');
        $totalPurchaseCredit = Purchase::where('type_purchase', 2)->sum('total_cost');
        $totalPurchaseReturn = PurchaseReturn::where('status', 'approved')
            ->where('payment_method', 'cash')
            ->count();
        $totalSaleReturn = SaleReturn::where('status', 1)->sum('total');

        return response()->json([
            'totalSales' => number_format($totalSales, 2),
            'totalExpenses' => number_format($totalExpenses, 2),
            'totalRevenue' => number_format($totalRevenue, 2),
            'totalPurchase' => number_format($totalPurchase, 2),
            'totalPurchaseCash' => number_format($totalPurchaseCash, 2),
            'totalPurchaseCredit' => number_format($totalPurchaseCredit, 2),
            'totalPurchaseReturn' => $totalPurchaseReturn,
            'totalSaleReturn' => number_format($totalSaleReturn, 2),
            'currencySymbol' => $currencySymbol,
            'message' => 'Données globales chargées',
        ]);
    }

    // NOUVELLE MÉTHODE : GET DATA PAR DEVISE
    public function getCurrencyData(Request $request)
    {
        $currencyAbbr = $request->input('currency', 'HTG');
        $range = $request->input('range', 'Today');

        // Récupérer l'ID de la devise
        $currency = Currency::where('currency_abbrv', $currencyAbbr)->first();
        if (! $currency) {
            return response()->json(['error' => 'Devise non trouvée'], 404);
        }
        $currencyId = $currency->id;
        $currencySymbol = $currencyAbbr;

        $now = Carbon::now();

        // Définir les plages selon le range
        switch ($range) {
            case 'Today':
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                $previousStart = $now->copy()->subDay()->startOfDay();
                $previousEnd = $now->copy()->subDay()->endOfDay();
                break;
            case 'Yesterday':
                $start = $now->copy()->subDay()->startOfDay();
                $end = $now->copy()->subDay()->endOfDay();
                $previousStart = $now->copy()->subDays(2)->startOfDay();
                $previousEnd = $now->copy()->subDays(2)->endOfDay();
                break;
            case 'Before Yesterday':
                $start = $now->copy()->subDays(2)->startOfDay();
                $end = $now->copy()->subDays(2)->endOfDay();
                $previousStart = $now->copy()->subDays(3)->startOfDay();
                $previousEnd = $now->copy()->subDays(3)->endOfDay();
                break;
            case 'Last 7 Days':
                $start = $now->copy()->subDays(6)->startOfDay();
                $end = $now->copy()->endOfDay();
                $previousStart = $now->copy()->subDays(13)->startOfDay();
                $previousEnd = $now->copy()->subDays(7)->endOfDay();
                break;
            case 'Last 30 Days':
                $start = $now->copy()->subDays(29)->startOfDay();
                $end = $now->copy()->endOfDay();
                $previousStart = $now->copy()->subDays(59)->startOfDay();
                $previousEnd = $now->copy()->subDays(30)->endOfDay();
                break;
            case 'This Month':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                $previousStart = $now->copy()->subMonth()->startOfMonth();
                $previousEnd = $now->copy()->subMonth()->endOfMonth();
                break;
            case 'Last Month':
                $start = $now->copy()->subMonth()->startOfMonth();
                $end = $now->copy()->subMonth()->endOfMonth();
                $previousStart = $now->copy()->subMonths(2)->startOfMonth();
                $previousEnd = $now->copy()->subMonths(2)->endOfMonth();
                break;
            case 'This month last year':
                $start = $now->copy()->subYear()->startOfMonth();
                $end = $now->copy()->subYear()->endOfMonth();
                $previousStart = $now->copy()->subYears(2)->startOfMonth();
                $previousEnd = $now->copy()->subYears(2)->endOfMonth();
                break;
            case 'This Year':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfYear();
                $previousStart = $now->copy()->subYear()->startOfYear();
                $previousEnd = $now->copy()->subYear()->endOfYear();
                break;
            case 'Last Year':
                $start = $now->copy()->subYear()->startOfYear();
                $end = $now->copy()->subYear()->endOfYear();
                $previousStart = $now->copy()->subYears(2)->startOfYear();
                $previousEnd = $now->copy()->subYears(2)->endOfYear();
                break;
            case 'All':
                $start = null;
                $end = null;
                $previousStart = null;
                $previousEnd = null;
                break;
            default:
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                $previousStart = $now->copy()->subDay()->startOfDay();
                $previousEnd = $now->copy()->subDay()->endOfDay();
                break;
        }

        // Requêtes avec filtre devise et dates
        $salesQuery = Sale::where('currency_id', $currencyId);
        $purchasesQuery = Purchase::where('currency_id', $currencyId);
        $expensesQuery = Expense::query();

        if ($start && $end) {
            $salesQuery->whereBetween('created_at', [$start, $end]);
            $purchasesQuery->whereBetween('created_at', [$start, $end]);
            $expensesQuery->whereBetween('created_at', [$start, $end]);
        }

        $totalSalesRaw = $salesQuery->sum('total');
        $totalExpenses = $expensesQuery->sum('amount');
        $totalSales = $totalSalesRaw - $totalExpenses;

        $totalRevenue = $salesQuery->sum('total_profit');
        $totalPurchase = $purchasesQuery->sum('total_cost');
        $totalPurchaseCash = (clone $purchasesQuery)->where('type_purchase', 1)->sum('total_cost');
        $totalPurchaseCredit = (clone $purchasesQuery)->where('type_purchase', 2)->sum('total_cost');

        $totalPurchaseReturn = PurchaseReturn::where('status', 'approved')
            ->where('payment_method', 'cash')
            ->when($start && $end, fn ($q) => $q->whereBetween('created_at', [$start, $end]))
            ->count();

        $totalSaleReturn = SaleReturn::where('status', 1)
            ->when($start && $end, fn ($q) => $q->whereBetween('created_at', [$start, $end]))
            ->sum('total');

        // Période précédente (sauf pour All)
        if ($start && $end && $previousStart && $previousEnd) {
            $salesPrevQuery = Sale::where('currency_id', $currencyId)->whereBetween('created_at', [$previousStart, $previousEnd]);
            $expensesPrevQuery = Expense::whereBetween('created_at', [$previousStart, $previousEnd]);
            $purchasesPrevQuery = Purchase::where('currency_id', $currencyId)->whereBetween('created_at', [$previousStart, $previousEnd]);

            $totalSalesPrevRaw = $salesPrevQuery->sum('total') ?: 0;
            $totalExpensesPrev = $expensesPrevQuery->sum('amount') ?: 0;
            $totalSalesPrev = $totalSalesPrevRaw - $totalExpensesPrev;

            $totalRevenuePrev = $salesPrevQuery->sum('total_profit') ?: 0;
            $totalPurchasePrev = $purchasesPrevQuery->sum('total_cost') ?: 0;
            $totalPurchaseCashPrev = (clone $purchasesPrevQuery)->where('type_purchase', 1)->sum('total_cost') ?: 0;
            $totalPurchaseCreditPrev = (clone $purchasesPrevQuery)->where('type_purchase', 2)->sum('total_cost') ?: 0;
            $totalSaleReturnPrev = SaleReturn::where('status', 1)
                ->whereBetween('created_at', [$previousStart, $previousEnd])
                ->sum('total') ?: 0;
        } else {
            $totalSalesPrev = 0;
            $totalRevenuePrev = 0;
            $totalPurchasePrev = 0;
            $totalPurchaseCashPrev = 0;
            $totalPurchaseCreditPrev = 0;
            $totalSaleReturnPrev = 0;
            $totalExpensesPrev = 0;
        }

        // Calcul des pourcentages
        $salesPercentage = $this->calculatePercentage($totalSales, $totalSalesPrev);
        $revenuePercentage = $this->calculatePercentage($totalRevenue, $totalRevenuePrev);
        $purchasePercentage = $this->calculatePercentage($totalPurchase, $totalPurchasePrev);
        $purchaseCashPercentage = $this->calculatePercentage($totalPurchaseCash, $totalPurchaseCashPrev);
        $purchaseCreditPercentage = $this->calculatePercentage($totalPurchaseCredit, $totalPurchaseCreditPrev);
        $saleReturnPercentage = $this->calculatePercentage($totalSaleReturn, $totalSaleReturnPrev);
        $expensesPercentage = $this->calculatePercentage($totalExpenses, $totalExpensesPrev);

        // Données du graphique (30 derniers jours) pour la devise sélectionnée
        $startDate = now()->subDays(29)->startOfDay();
        $dates = collect();
        for ($i = 0; $i < 30; $i++) {
            $dates->push($startDate->copy()->addDays($i));
        }

        $chartData = $dates->mapWithKeys(function ($date) use ($currencyId) {
            return [
                $date->format('Y-m-d') => [
                    'sales' => Sale::where('currency_id', $currencyId)->whereDate('created_at', $date)->sum('total'),
                    'revenue' => Sale::where('currency_id', $currencyId)->whereDate('created_at', $date)->sum('total_profit'),
                    'purchases' => Purchase::where('currency_id', $currencyId)->whereDate('created_at', $date)->sum('total_cost'),
                    'purchases_cash' => Purchase::where('currency_id', $currencyId)->whereDate('created_at', $date)->where('type_purchase', 1)->sum('total_cost'),
                    'purchases_credit' => Purchase::where('currency_id', $currencyId)->whereDate('created_at', $date)->where('type_purchase', 2)->sum('total_cost'),
                ],
            ];
        });

        return response()->json([
            'totalSales' => number_format($totalSales, 2),
            'totalExpenses' => number_format($totalExpenses, 2),
            'totalRevenue' => number_format($totalRevenue, 2),
            'totalPurchase' => number_format($totalPurchase, 2),
            'totalPurchaseCash' => number_format($totalPurchaseCash, 2),
            'totalPurchaseCredit' => number_format($totalPurchaseCredit, 2),
            'totalPurchaseReturn' => $totalPurchaseReturn,
            'totalSaleReturn' => number_format($totalSaleReturn, 2),
            'salesPercentage' => $salesPercentage,
            'revenuePercentage' => $revenuePercentage,
            'purchasePercentage' => $purchasePercentage,
            'purchaseCashPercentage' => $purchaseCashPercentage,
            'purchaseCreditPercentage' => $purchaseCreditPercentage,
            'saleReturnPercentage' => $saleReturnPercentage,
            'expensesPercentage' => $expensesPercentage,
            'currencySymbol' => $currencySymbol,
            // Données du graphique
            'chartData' => [
                'sales' => $chartData->pluck('sales')->values(),
                'revenue' => $chartData->pluck('revenue')->values(),
                'purchases' => $chartData->pluck('purchases')->values(),
                'purchases_cash' => $chartData->pluck('purchases_cash')->values(),
                'purchases_credit' => $chartData->pluck('purchases_credit')->values(),
                'dates' => $dates->map(fn ($d) => $d->toISOString())->values(),
            ],
        ]);
    }
    
    // CALCUL POURCENTAGE
    private function calculatePercentage($currentValue, $previousValue)
    {
        if ($previousValue == 0) {
            return $currentValue > 0 ? 100 : 0;
        }

        $change = $currentValue - $previousValue;
        $percentage = ($change / $previousValue) * 100;

        return round($percentage, 2);
    }
}
