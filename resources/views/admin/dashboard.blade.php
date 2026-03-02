@extends('admin.layouts.app')

@section('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <style>
        .info-card {
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .sales-card .card-icon {
            background-color: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }

        .revenue-card .card-icon {
            background-color: rgba(13, 110, 253, 0.2);
            color: #0d6efd;
        }

        .purchase-card .card-icon {
            background-color: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }

        .customers-card .card-icon {
            background-color: rgba(111, 66, 193, 0.2);
            color: #6f42c1;
        }

        /* Styles pour les conteneurs de recherche */
        #searchContainer,
        #searchContainerRecentSales,
        #searchContainerSalesPayments {
            width: 50% !important;
            max-width: 100% !important;
            padding: 0 15px !important;
            flex: 0 0 70% !important;
            margin-left: 0 !important;
        }

        #searchContainer .dataTables_filter,
        #searchContainerRecentSales .dataTables_filter,
        #searchContainerSalesPayments .dataTables_filter {
            width: 100% !important;
        }

        #searchContainer .dataTables_filter input,
        #searchContainerRecentSales .dataTables_filter input,
        #searchContainerSalesPayments .dataTables_filter input {
            width: 100% !important;
            max-width: 100% !important;
            padding: 10px 20px !important;
            font-size: 16px !important;
            border: 2px solid #3b7ddd !important;
            border-radius: 8px !important;
            box-shadow: 0 2px 5px rgba(59, 125, 221, 0.2) !important;
            transition: all 0.3s ease !important;
            height: 42px;
        }

        #searchContainer .dataTables_filter input:focus,
        #searchContainerRecentSales .dataTables_filter input:focus,
        #searchContainerSalesPayments .dataTables_filter input:focus {
            border-color: #2a5cad !important;
            box-shadow: 0 0 0 3px rgba(59, 125, 221, 0.25) !important;
            outline: none !important;
        }

        #searchContainer .dataTables_filter input::placeholder,
        #searchContainerRecentSales .dataTables_filter input::placeholder,
        #searchContainerSalesPayments .dataTables_filter input::placeholder {
            color: #6c757d !important;
            opacity: 0.8 !important;
        }

        /* Ajuster le conteneur des boutons à droite */
        .col-md-6.text-end {
            width: 30% !important;
            max-width: 30% !important;
            flex: 0 0 30% !important;
        }
    </style>
@endsection

@section('content')
    <div class="pagetitle">
        <h1>{{ __('page.Dashboard') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Home') }}</a></li>
                <li class="breadcrumb-item active text-primary">ATA-POS</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">
            <div class="col-md-12 text-end">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    {{-- SÉLECTEUR DE DEVISE DYNAMIQUE --}}
                    <div class="btn-group" role="group" id="currencySwitch">
    {{-- HTG --}}
    <input type="radio" class="btn-check" name="currency" id="currencyHTG" value="HTG"
        autocomplete="off" {{ $defaultCurrency == 'HTG' ? 'checked' : '' }}
        {{ !$hasHTG ? 'disabled' : '' }}>
    <label class="btn btn-outline-success" for="currencyHTG"
        style="{{ !$hasHTG ? 'opacity:0.5; cursor:not-allowed;' : '' }}"
        title="{{ !$hasHTG ? 'Aucune donnée en HTG disponible' : '' }}">
        HTG
    </label>

    {{-- USD --}}
    <input type="radio" class="btn-check" name="currency" id="currencyUSD" value="USD"
        autocomplete="off" {{ $defaultCurrency == 'USD' ? 'checked' : '' }}
        {{ !$hasUSD ? 'disabled' : '' }}>
    <label class="btn btn-outline-primary" for="currencyUSD"
        style="{{ !$hasUSD ? 'opacity:0.5; cursor:not-allowed;' : '' }}"
        title="{{ !$hasUSD ? 'Aucune donnée en USD disponible' : '' }}">
        USD
    </label>
</div>

                    {{-- BOUTONS D'ACTION --}}
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-success" id="viewGlobalData">
                            <i class="fa fa-globe"></i> {{ __('page.Vue Globale') }}
                        </button>
                        <button type="button" class="btn btn-outline-warning" id="resetFilter">
                            <i class="fa fa-refresh"></i> {{ __('page.Reset') }}
                        </button>
                        <button type="button" class="btn btn-primary" id="dashboard_date_filter">
                            <span><i class="fa fa-calendar"></i> {{ __('page.Filter By Date') }}</span>
                            <i class="fa fa-caret-down"></i>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Left side columns -->
            <div class="col-lg-12 mt-4">
                <div class="row">

                    <!-- Sales Card -->
                    <div class="col-xxl-3 col-md-4">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Total Sales') }}<span> |</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-cart"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 id="totalSales">{{ number_format($totalSalesToday, 2) }} {{ $currencySymbol }}
                                        </h6>
                                        <span id="salesPercentage"
                                            class="{{ $salesPercentage >= 0 ? 'text-success' : 'text-danger' }} small pt-1 fw-bold">
                                            {{ abs($salesPercentage) }}%
                                        </span>
                                        <span id="salesLabel" class="text-muted small pt-2 ps-1">
                                            {{ $salesPercentage >= 0 ? 'increase' : 'decrease' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Sales Card -->

                    <!-- Profit Card -->
                    <div class="col-xxl-3 col-md-4">
                        <div class="card info-card revenue-card">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Total Profit') }} <span> | </span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 id="totalRevenue">{{ number_format($totalRevenueToday, 2) }}
                                            {{ $currencySymbol }}</h6>
                                        <span id="revenuePercentage"
                                            class="{{ $revenuePercentage >= 0 ? 'text-success' : 'text-danger' }} small pt-1 fw-bold">
                                            {{ abs($revenuePercentage) }}%
                                        </span>
                                        <span id="revenueLabel" class="text-muted small pt-2 ps-1">
                                            {{ $revenuePercentage >= 0 ? 'increase' : 'decrease' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Profit Card -->

                    <!-- Purchase Card -->
                    <div class="col-xxl-3 col-md-4">
                        <div class="card info-card purchase-card">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Total Purchases') }} <span> | </span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 id="totalPurchase">{{ number_format($totalPurchaseToday, 2) }}
                                            {{ $currencySymbol }}</h6>
                                        <span id="purchasePercentage"
                                            class="{{ $purchasePercentage >= 0 ? 'text-success' : 'text-danger' }} small pt-1 fw-bold">
                                            {{ abs($purchasePercentage) }}%
                                        </span>
                                        <span id="purchaseLabel" class="text-muted small pt-2 ps-1">
                                            {{ $purchasePercentage >= 0 ? 'increase' : 'decrease' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Purchase Card -->

                    <!-- Expenses Card -->
                    <div class="col-xxl-3 col-md-4">
                        <div class="card info-card customers-card">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Total Expenses') }} </h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-cash-stack text-danger"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 id="totalExpenses">{{ number_format($totalExpensesToday, 2) }}
                                            {{ $currencySymbol }}</h6>
                                        <span id="expensesPercentage"
                                            class="{{ $expensesPercentage >= 0 ? 'text-success' : 'text-danger' }} small pt-1 fw-bold">
                                            {{ abs($expensesPercentage) }}%
                                        </span>
                                        <span id="expensesLabel" class="text-muted small pt-2 ps-1">
                                            {{ $expensesPercentage >= 0 ? 'increase' : 'decrease' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Expenses Card -->

                    <!-- Cash Purchases Card -->
                    <div class="col-xxl-3 col-md-4">
                        <div class="card info-card">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Total Cash Purchases') }}<span> | </span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 id="totalPurchaseCash">{{ number_format($totalPurchaseCashToday, 2) }}
                                            {{ $currencySymbol }}</h6>
                                        <span id="purchaseCashPercentage"
                                            class="{{ $purchaseCashPercentage >= 0 ? 'text-success' : 'text-danger' }} small pt-1 fw-bold">
                                            {{ abs($purchaseCashPercentage) }}%
                                        </span>
                                        <span id="purchaseCashLabel" class="text-muted small pt-2 ps-1">
                                            {{ $purchaseCashPercentage >= 0 ? 'increase' : 'decrease' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Cash Purchases Card -->

                    <!-- Credit Purchases Card -->
                    <div class="col-xxl-3 col-md-4">
                        <div class="card info-card purchase-card">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Total Due Purchases') }} <span> | </span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 id="totalPurchaseCredit">{{ number_format($totalPurchaseCreditToday, 2) }}
                                            {{ $currencySymbol }}</h6>
                                        <span id="purchaseCreditPercentage"
                                            class="{{ $purchaseCreditPercentage >= 0 ? 'text-success' : 'text-danger' }} small pt-1 fw-bold">
                                            {{ abs($purchaseCreditPercentage) }}%
                                        </span>
                                        <span id="purchaseCreditLabel" class="text-muted small pt-2 ps-1">
                                            {{ $purchaseCreditPercentage >= 0 ? 'increase' : 'decrease' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Credit Purchases Card -->

                    <!-- Sales return Card -->
                    <div class="col-xxl-3 col-md-4">
                        <div class="card info-card">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Total Sales Return') }}<span> | </span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 id="totalSaleReturn">{{ number_format($totalSaleReturnToday, 2) }}
                                            {{ $currencySymbol }}</h6>
                                        <span id="saleReturnPercentage"
                                            class="{{ $saleReturnPercentage >= 0 ? 'text-success' : 'text-danger' }} small pt-1 fw-bold">
                                            {{ abs($saleReturnPercentage) }}%
                                        </span>
                                        <span id="saleReturnLabel" class="text-muted small pt-2 ps-1">
                                            {{ $saleReturnPercentage >= 0 ? 'increase' : 'decrease' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Sales return Card -->

                    <!-- Combined Card: Purchase Return & Employees -->
                    <div class="col-xxl-3 col-md-4">
                        <div class="card info-card purchase-card">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Stats Overview') }}</h5>
                                <div class="d-flex align-items-center">
                                    <div
                                        class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary">
                                        <i class="bi bi-people text-white"></i>
                                    </div>
                                    <div class="ps-3 flex-grow-1">
                                        <div class="row">
                                            <!-- Purchase Return Section -->
                                            <div class="col-6 border-end">
                                                <div class="text-center">
                                                    <small
                                                        class="text-muted d-block">{{ __('page.Stats Overview') }}</small>
                                                    <h6 id="totalPurchaseReturn" class="mb-0 fw-bold">
                                                        {{ $totalPurchaseReturnToday }}
                                                    </h6>
                                                    <small class="text-success">
                                                        <i class="bi bi-check-circle-fill me-1"></i>Approved
                                                    </small>
                                                </div>
                                            </div>
                                            <!-- Employees Section -->
                                            <div class="col-6">
                                                <div class="text-center">
                                                    <small class="text-muted d-block">{{ __('page.Employees') }}</small>
                                                    <h6 class="mb-0 fw-bold">{{ $totalEmp }}</h6>
                                                    <small class="text-muted">Active</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Combined Card -->

                    <!-- Reports -->
                    <div class="col-12">
                        <div class="card">
                            <div class="filter">
                                <a class="icon" href="#" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                    <li class="dropdown-header text-start">
                                        <h6>{{ __('page.Export') }}</h6>
                                    </li>
                                    <li><a class="dropdown-item" href="#" id="exportPdf">PDF</a></li>
                                </ul>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Reports') }} <span>/
                                        {{ __('page.Last 30 Days') }}</span></h5>
                                <div id="reportsChart"></div>
                            </div>
                        </div>
                    </div>
                    <!-- End Reports -->

                    <!-- Recent Sales -->
                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Recent Sales') }} <span> |
                                        {{ __('page.Today') }}</span></h5>

                                <div class="row">
                                    <div id="searchContainerRecentSales" class="col-md-6 mt-4 mb-4 text-start">
                                        <input type="search" class="form-control" id="searchInputRecentSales"
                                            placeholder="Search...">
                                    </div>

                                    <div class="col-md-6 mt-4 mb-4 text-end">
                                        <button id="eportPdf" class="btn btn-sm btn-outline-danger"><i
                                                class="bi bi-file-earmark-pdf"></i> PDF</button>
                                        <button id="exportExcel" class="btn btn-sm btn-outline-success"><i
                                                class="bi bi-file-earmark-excel"></i> XLSX</button>
                                        <button id="print" class="btn btn-sm btn-outline-primary"><i
                                                class="bi bi-printer"></i> PRINT</button>
                                    </div>
                                </div>

                                <input type="hidden" id="table-title-recent-sales" value="Recent Sales">

                                <div style="overflow-x: auto;">
                                    <table id="tableRecentSales"
                                        class="table table-striped table-hover dt-responsive nowrap">
                                        <thead>
                                            <tr class="fs-6">
                                                <th>#</th>
                                                <th>{{ __('page.Total Items') }}</th>
                                                <th>{{ __('page.Total') }}</th>
                                                <th>{{ __('page.Payment Method') }}</th>
                                                <th>{{ __('page.Date') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($recentSales as $sale)
                                                <tr style="cursor: pointer;" class="fs-6 tb-row"
                                                    data-id="{{ $sale->id }}">
                                                    <td><a href="#">{{ $sale->id }}</a></td>
                                                    <td>{{ $sale->saleItems->sum('quantity') }}</td>
                                                    <td>{{ number_format($sale->total, 2) }}
                                                        {{ $sale->currency->currency_abbrv ?? 'HTG' }}</td>
                                                    <td>{{ ucfirst($sale->payment_method) }}</td>
                                                    <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Recent Sales -->

                    <!-- Purchase Payments Due -->
                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Purchase Payments Due') }} <span>|
                                        {{ __('page.Overdue') }}</span></h5>

                                <div class="row">
                                    <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
                                        <input type="search" class="form-control" id="searchInput"
                                            placeholder="Search...">
                                    </div>

                                    <div class="col-md-6 mt-4 mb-4 text-end">
                                        <button id="exportPdfPurchasePayments" class="btn btn-sm btn-outline-danger"><i
                                                class="bi bi-file-earmark-pdf"></i> PDF</button>
                                        <button id="exportExcelPurchasePayments" class="btn btn-sm btn-outline-success"><i
                                                class="bi bi-file-earmark-excel"></i> XLSX</button>
                                        <button id="printPurchasePayments" class="btn btn-sm btn-outline-primary"><i
                                                class="bi bi-printer"></i> PRINT</button>
                                    </div>
                                </div>

                                <input type="hidden" id="table-title-purchase-payments" value="Purchase Payments Due">

                                <div style="overflow-x: auto;">
                                    <table id="tablePurchasePayments"
                                        class="table table-striped table-hover dt-responsive nowrap">
                                        <thead>
                                            <tr class="fs-6">
                                                <th>#</th>
                                                <th>{{ __('page.Product') }}</th>
                                                <th>{{ __('page.Supplier') }}</th>
                                                <th>{{ __('page.Quantity') }}</th>
                                                <th>{{ __('page.Total Cost') }}</th>
                                                <th>{{ __('page.Due Date') }}</th>
                                                <th>{{ __('page.Days Overdue') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($overduePurchases as $purchase)
                                                <tr style="cursor: pointer;" class="fs-6 tb-row"
                                                    data-id="{{ $purchase->id }}">
                                                    <td><a href="#">{{ $purchase->id }}</a></td>
                                                    <td>{{ $purchase->product->product_name }}</td>
                                                    <td>{{ $purchase->supplier->fullname }}</td>
                                                    <td>{{ $purchase->quantity }}</td>
                                                    <td>{{ number_format($purchase->total_cost, 2) }}
                                                        {{ $purchase->currency->currency_abbrv ?? 'HTG' }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($purchase->due_date)->format('d/m/Y H:i') }}
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger">
                                                            {{ now()->diffInDays($purchase->due_date) }}
                                                            {{ __('page.Days') }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Purchase Payments Due -->

                    <!-- Sales Payments Due -->
                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                <h5 class="card-title">{{ __('page.Sales Payments Due') }} <span>|
                                        {{ __('page.Overdue') }}</span></h5>

                                <div class="row">
                                    <div id="searchContainerSalesPayments" class="col-md-6 mt-4 mb-4 text-start">
                                        <input type="search" class="form-control" id="searchInputSalesPayments"
                                            placeholder="Search...">
                                    </div>

                                    <div class="col-md-6 mt-4 mb-4 text-end">
                                        <button id="exportPdfSalesPayments" class="btn btn-sm btn-outline-danger"><i
                                                class="bi bi-file-earmark-pdf"></i> PDF</button>
                                        <button id="exportExcelSalesPayments" class="btn btn-sm btn-outline-success"><i
                                                class="bi bi-file-earmark-excel"></i> XLSX</button>
                                        <button id="printSalesPayments" class="btn btn-sm btn-outline-primary"><i
                                                class="bi bi-printer"></i> PRINT</button>
                                    </div>
                                </div>

                                <input type="hidden" id="table-title-sales-payments" value="Sales Payments Due">

                                <div style="overflow-x: auto;">
                                    <table id="tableSalesPayments"
                                        class="table table-striped table-hover dt-responsive nowrap">
                                        <thead>
                                            <tr class="fs-6">
                                                <th>#</th>
                                                <th>{{ __('page.Customer') }}</th>
                                                <th>{{ __('page.Sale Code') }}</th>
                                                <th>{{ __('page.Total Amount') }}</th>
                                                <th>{{ __('page.Sold By') }}</th>
                                                <th>{{ __('page.Sale Date') }}</th>
                                                <th>{{ __('page.Days Overdue') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($overdueSales as $sale)
                                                <tr style="cursor: pointer;" class="fs-6 tb-row"
                                                    data-id="{{ $sale->id }}">
                                                    <td><a href="#">{{ $sale->id }}</a></td>
                                                    <td>{{ "{$sale->customer->first_name} {$sale->customer->last_name}" }}
                                                    </td>
                                                    <td>{{ $sale->sale_code }}</td>
                                                    <td>{{ number_format($sale->total, 2) }}
                                                        {{ $sale->currency->currency_abbrv ?? 'HTG' }}</td>
                                                    <td>{{ $sale->user->role->name }}</td>
                                                    <td>{{ $sale->created_at->format('d/m/Y') }}</td>
                                                    <td>
                                                        <span class="badge bg-danger">
                                                            {{ now()->diffInDays($sale->created_at) }}
                                                            {{ __('page.Days') }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Sales Payments Due -->

                </div>
            </div><!-- End Left side columns -->
        </div>
    </section>
@endsection

@section('scripts')
    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <!-- Daterangepicker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
    <!-- Moment et Daterangepicker JS -->
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <!-- DataTables -->
    <script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
    <!-- PDF & Excel -->
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>

  <script>
    // Variables globales passées depuis PHP
    var hasUSDTransactions = @json($hasUSD);
    var hasHTGTransactions = @json($hasHTG);
    var chart;
    var currentCurrencySymbol = '{{ $currencySymbol }}';
    var defaultCurrency = '{{ $defaultCurrency }}'; // Devise sélectionnée par défaut (HTG ou USD)

    // Configuration toastr
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };

    // Messages flash
    @if (session('success'))
        toastr.success("{{ session('success') }}");
    @endif
    @if (session('error'))
        toastr.error("{{ session('error') }}");
    @endif
    @if (session('warning'))
        toastr.warning("{{ session('warning') }}");
    @endif
    @if (session('info'))
        toastr.info("{{ session('info') }}");
    @endif
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            toastr.error("{{ $error }}");
        @endforeach
    @endif

    // Fonction utilitaire pour parser les dates françaises
    function parseFrenchDate(dateStr) {
        if (!dateStr) return 0;
        // Format possible : "d/m/Y H:i" ou "d/m/Y"
        let parts = dateStr.split(' ');
        let dateParts = parts[0].split('/');
        if (dateParts.length !== 3) return 0;
        let day = parseInt(dateParts[0], 10);
        let month = parseInt(dateParts[1], 10) - 1; // mois de 0 à 11
        let year = parseInt(dateParts[2], 10);

        if (parts.length > 1) {
            // Il y a une heure
            let timeParts = parts[1].split(':');
            if (timeParts.length === 2) {
                let hour = parseInt(timeParts[0], 10);
                let minute = parseInt(timeParts[1], 10);
                return new Date(year, month, day, hour, minute).getTime();
            }
        }
        // Sans heure
        return new Date(year, month, day).getTime();
    }

    // Fonction pour créer/mettre à jour le graphique
    function renderChart(seriesData, categories, currencySymbol) {
        currentCurrencySymbol = currencySymbol;

        const formattedSeries = [{
                name: 'Ventes',
                data: seriesData.sales
            },
            {
                name: 'Revenu',
                data: seriesData.revenue
            },
            {
                name: 'Achats Totaux',
                data: seriesData.purchases
            },
            {
                name: 'Achats Cash',
                data: seriesData.purchases_cash
            },
            {
                name: 'Achats Crédit',
                data: seriesData.purchases_credit
            }
        ];

        const allValues = formattedSeries.flatMap(s => s.data);
        const yAxisMin = Math.min(...allValues.filter(v => v !== null));
        const yAxisMax = Math.max(...allValues.filter(v => v !== null));
        const roundFactor = yAxisMax > 10000 ? 1000 : 100;
        const cleanMin = Math.floor(yAxisMin / roundFactor) * roundFactor;
        const cleanMax = Math.ceil(yAxisMax / roundFactor) * roundFactor;

        const options = {
            series: formattedSeries,
            chart: {
                height: 350,
                type: 'area',
                toolbar: {
                    show: false
                }
            },
            colors: ['#4154f1', '#2eca6a', '#000000', '#ff771d', '#ff0000'],
            yaxis: {
                min: cleanMin,
                max: cleanMax,
                labels: {
                    formatter: function(val) {
                        return val.toLocaleString('fr-FR', {
                            maximumFractionDigits: 0
                        }) + ' ' + currentCurrencySymbol;
                    }
                },
                tickAmount: 5
            },
            xaxis: {
                type: 'datetime',
                categories: categories,
                labels: {
                    formatter: function(val) {
                        return new Date(val).toLocaleDateString('fr-FR', {
                            day: '2-digit',
                            month: 'short'
                        });
                    },
                    rotate: -45,
                    hideOverlappingLabels: false
                },
                tickPlacement: 'on',
                tickAmount: 30
            },
            tooltip: {
                x: {
                    format: 'dd MMM yyyy'
                },
                y: {
                    formatter: function(val) {
                        return val.toLocaleString('fr-FR', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }) + ' ' + currentCurrencySymbol;
                    }
                }
            },
            stroke: {
                width: [2, 2, 2, 2, 2],
                curve: 'smooth'
            }
        };

        if (chart) {
            chart.updateOptions(options);
        } else {
            chart = new ApexCharts(document.querySelector("#reportsChart"), options);
            chart.render();
        }
    }

    $(document).ready(function() {
        // --- GESTION DE LA DEVISE ---
        var currentCurrency = $('input[name="currency"]:checked').val() || 'HTG';

        // Si la devise sélectionnée n'a pas de transactions, basculer vers l'autre
        if (!hasUSDTransactions && currentCurrency === 'USD') {
            $('#currencyHTG').prop('checked', true);
            currentCurrency = 'HTG';
            loadCurrencyData(currentCurrency, getCurrentRange());
        } else if (!hasHTGTransactions && currentCurrency === 'HTG') {
            $('#currencyUSD').prop('checked', true);
            currentCurrency = 'USD';
            loadCurrencyData(currentCurrency, getCurrentRange());
        }

        function getCurrentRange() {
            var picker = $('#dashboard_date_filter').data('daterangepicker');
            return picker ? picker.chosenLabel : 'Today';
        }

        function loadCurrencyData(currency, range) {
            $.ajax({
                url: "{{ route('dashboard.currency') }}",
                type: 'POST',
                data: {
                    currency: currency,
                    range: range,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    // Mise à jour des KPI
                    $('#totalSales').text(response.totalSales + ' ' + response.currencySymbol);
                    $('#totalExpenses').text(response.totalExpenses + ' ' + response.currencySymbol);
                    $('#totalRevenue').text(response.totalRevenue + ' ' + response.currencySymbol);
                    $('#totalPurchase').text(response.totalPurchase + ' ' + response.currencySymbol);
                    $('#totalPurchaseCash').text(response.totalPurchaseCash + ' ' + response.currencySymbol);
                    $('#totalPurchaseCredit').text(response.totalPurchaseCredit + ' ' + response.currencySymbol);
                    $('#totalPurchaseReturn').text(response.totalPurchaseReturn);
                    $('#totalSaleReturn').text(response.totalSaleReturn + ' ' + response.currencySymbol);

                    updatePercentage('sales', response.salesPercentage);
                    updatePercentage('expenses', response.expensesPercentage);
                    updatePercentage('revenue', response.revenuePercentage);
                    updatePercentage('purchase', response.purchasePercentage);
                    updatePercentage('purchaseCash', response.purchaseCashPercentage);
                    updatePercentage('purchaseCredit', response.purchaseCreditPercentage);
                    updatePercentage('saleReturn', response.saleReturnPercentage);

                    // Mise à jour du graphique si les données existent
                    if (response.chartData) {
                        renderChart(response.chartData, response.chartData.dates, response.currencySymbol);
                    }
                },
                error: function() {
                    toastr.error('Erreur lors du chargement des données pour la devise ' + currency);
                }
            });
        }

        // Écouteur changement devise
        $('input[name="currency"]').on('change', function() {
            currentCurrency = $(this).val();
            loadCurrencyData(currentCurrency, getCurrentRange());
        });

        // --- GESTION DU DATEPICKER ---
        $('#dashboard_date_filter').daterangepicker({
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Before Yesterday': [moment().subtract(2, 'days'), moment().subtract(2, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'This month last year': [moment().subtract(1, 'year').startOf('month'), moment().subtract(1, 'year').endOf('month')],
                'This Year': [moment().startOf('year'), moment().endOf('year')],
                'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')],
                'Reset': [moment(), moment()]
            },
            alwaysShowCalendars: true,
            opens: 'left',
            locale: {
                applyLabel: 'Apply',
                cancelLabel: 'Reset',
                fromLabel: 'From',
                toLabel: 'To',
                customRangeLabel: 'Custom'
            }
        }, function(start, end, label) {
            if (label === 'Reset') {
                resetData();
            } else {
                loadFilteredData(label);
            }
        });

        function loadFilteredData(range) {
            loadCurrencyData(currentCurrency, range);
        }

        function updatePercentage(type, percentage) {
            const isPositive = percentage >= 0;
            const percentageElement = $(`#${type}Percentage`);
            percentageElement.text(Math.abs(percentage) + '%');
            percentageElement.removeClass('text-success text-danger').addClass(isPositive ? 'text-success' : 'text-danger');
            $(`#${type}Label`).text(isPositive ? 'increase' : 'decrease');
        }

        // Fonction de réinitialisation complète (date + devise)
        function resetData() {
            var picker = $('#dashboard_date_filter').data('daterangepicker');
            var today = moment();

            // 1. Remettre les dates à aujourd'hui
            picker.setStartDate(today);
            picker.setEndDate(today);

            // 2. Forcer le label à "Today"
            picker.chosenLabel = 'Today';
            picker.updateElement(); // Met à jour l'affichage du bouton

            // 3. Réinitialiser la devise à la valeur par défaut si elle a changé
            if (currentCurrency !== defaultCurrency) {
                $('#currency' + defaultCurrency).prop('checked', true);
                currentCurrency = defaultCurrency;
            }

            // 4. Recharger les données avec la période "Today" et la devise (défaut ou courante)
            loadCurrencyData(currentCurrency, 'Today');
        }

        // Attacher la fonction reset au bouton
        $('#resetFilter').on('click', resetData);

        // --- VUE GLOBALE ---
        $('#viewGlobalData').on('click', function() {
            $('#dashboard_date_filter').prop('disabled', true);
            $('#viewGlobalData').prop('disabled', true);
            addBackToDailyButton();
            loadCurrencyData(currentCurrency, 'All');
        });

        function addBackToDailyButton() {
            if ($('#backToDaily').length === 0) {
                const backButton = $('<button>', {
                    type: 'button',
                    class: 'btn btn-outline-info me-2',
                    id: 'backToDaily',
                    html: '<i class="fa fa-calendar-day"></i> Retour au Quotidien'
                });
                backButton.insertBefore('#viewGlobalData');
                backButton.on('click', function() {
                    resetToDailyView();
                });
            }
        }

        function resetToDailyView() {
            resetData();
            $('#dashboard_date_filter').prop('disabled', false);
            $('#viewGlobalData').prop('disabled', false);
            $('#backToDaily').remove();
            $('.card-title span').text(' |');
        }

        // --- DATATABLES AVEC 100 LIGNES PAR PAGE ET TRI PERSONNALISÉ SUR LES DATES ---

        // Recent Sales
        const recentSalesTable = $('#tableRecentSales').DataTable({
            dom: 'Brt',
            ordering: true,
            pageLength: 100,
            pagingType: "full_numbers",
            info: false,
            lengthChange: false,
            language: {
                paginate: {
                    previous: "&laquo;",
                    next: "&raquo;"
                },
                search: "_INPUT_",
                searchPlaceholder: "Rechercher...",
                lengthMenu: "Afficher _MENU_ entrées",
                zeroRecords: "Aucun enregistrement correspondant trouvé",
                emptyTable: "Aucune donnée disponible dans le tableau"
            },
            order: [[4, 'desc']], // Tri par défaut sur la colonne Date (index 4)
            columnDefs: [
                {
                    targets: 4, // Colonne Date
                    type: 'date',
                    render: function(data, type, row) {
                        if (type === 'sort' || type === 'type') {
                            return parseFrenchDate(data);
                        }
                        return data; // Affichage normal
                    }
                }
            ],
            initComplete: function() {
                $(this.api().table().container())
                    .find('.dataTables_paginate')
                    .addClass('d-flex justify-content-end');
            }
        });

        // Purchase Payments Due
        const purchasePaymentsTable = $('#tablePurchasePayments').DataTable({
            dom: 'Brt',
            ordering: true,
            pageLength: 100,
            pagingType: "full_numbers",
            info: false,
            lengthChange: false,
            language: {
                paginate: {
                    previous: "&laquo;",
                    next: "&raquo;"
                },
                search: "_INPUT_",
                searchPlaceholder: "Rechercher...",
                lengthMenu: "Afficher _MENU_ entrées",
                zeroRecords: "Aucun enregistrement correspondant trouvé",
                emptyTable: "Aucune donnée disponible dans le tableau"
            },
            order: [[5, 'desc']], // Tri sur Due Date (index 5)
            columnDefs: [
                {
                    targets: 5, // Colonne Due Date
                    type: 'date',
                    render: function(data, type, row) {
                        if (type === 'sort' || type === 'type') {
                            return parseFrenchDate(data);
                        }
                        return data;
                    }
                }
            ],
            initComplete: function() {
                $(this.api().table().container())
                    .find('.dataTables_paginate')
                    .addClass('d-flex justify-content-end');
            }
        });

        // Sales Payments Due
        const salesPaymentsTable = $('#tableSalesPayments').DataTable({
            dom: 'Brt',
            ordering: true,
            pageLength: 100,
            pagingType: "full_numbers",
            info: false,
            lengthChange: false,
            language: {
                paginate: {
                    previous: "&laquo;",
                    next: "&raquo;"
                },
                search: "_INPUT_",
                searchPlaceholder: "Rechercher...",
                lengthMenu: "Afficher _MENU_ entrées",
                zeroRecords: "Aucun enregistrement correspondant trouvé",
                emptyTable: "Aucune donnée disponible dans le tableau"
            },
            order: [[5, 'desc']], // Tri sur Sale Date (index 5)
            columnDefs: [
                {
                    targets: 5, // Colonne Sale Date
                    type: 'date',
                    render: function(data, type, row) {
                        if (type === 'sort' || type === 'type') {
                            return parseFrenchDate(data);
                        }
                        return data;
                    }
                }
            ],
            initComplete: function() {
                $(this.api().table().container())
                    .find('.dataTables_paginate')
                    .addClass('d-flex justify-content-end');
            }
        });

        // Liaison des recherches personnalisées
        $('#searchInputRecentSales').on('keyup', function() {
            recentSalesTable.search(this.value).draw();
        });
        $('#searchInput').on('keyup', function() {
            purchasePaymentsTable.search(this.value).draw();
        });
        $('#searchInputSalesPayments').on('keyup', function() {
            salesPaymentsTable.search(this.value).draw();
        });

        // --- FONCTIONS D'EXPORT ---
        function generateFileName(title) {
            let curDate = new Date();
            let datePart = curDate.toDateString();
            let timePart = curDate.toTimeString().split(' ')[0];
            let comb = title + '-' + datePart + '-' + timePart;
            return comb.toLowerCase().replace(/ /g, '_');
        }

        function exportTableToPDF(tableId, titleId) {
            const { jsPDF } = window.jspdf;
            const table = document.getElementById(tableId);
            const title = document.getElementById(titleId).value;
            const fileName = generateFileName(title);
            const marginTop = 30,
                marginLeft = 20,
                marginRight = 20;
            const pdf = new jsPDF('p', 'pt', 'a4');
            pdf.setFontSize(18);
            pdf.text(marginLeft, marginTop, title);
            html2canvas(table).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const imgWidth = pdf.internal.pageSize.getWidth() - marginLeft - marginRight;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                pdf.addImage(imgData, 'PNG', marginLeft, marginTop + 30, imgWidth, imgHeight);
                pdf.save(fileName + '.pdf');
            });
        }

        function exportTableToExcel(tableId, titleId) {
            const table = document.getElementById(tableId);
            const title = document.getElementById(titleId).value;
            const fileName = generateFileName(title);
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.table_to_sheet(table);
            const cols = Array.from(table.querySelectorAll('thead th')).map(() => ({ wch: 20 }));
            ws['!cols'] = cols;
            XLSX.utils.book_append_sheet(wb, ws, title);
            XLSX.writeFile(wb, fileName + '.xlsx');
        }

        function printTable(tableId, titleId) {
            const table = document.getElementById(tableId);
            const title = document.getElementById(titleId).value;
            html2canvas(table).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const printWindow = window.open('', '', 'width=800,height=600');
                printWindow.document.write('<html><head><title>' + title + '</title>');
                printWindow.document.write(
                    '<style>body { font-family: Arial; margin: 20px; } h1 { color: #333; } img { width: 100%; }</style>'
                );
                printWindow.document.write('</head><body>');
                printWindow.document.write('<h1>' + title + '</h1>');
                printWindow.document.write('<img src="' + imgData + '"/>');
                printWindow.document.write('</body></html>');
                printWindow.document.close();
                printWindow.onload = function() {
                    printWindow.print();
                    printWindow.close();
                };
            });
        }

        // Boutons d'export pour chaque tableau
        document.getElementById('eportPdf').addEventListener('click', function() {
            exportTableToPDF('tableRecentSales', 'table-title-recent-sales');
        });
        document.getElementById('exportExcel').addEventListener('click', function() {
            exportTableToExcel('tableRecentSales', 'table-title-recent-sales');
        });
        document.getElementById('print').addEventListener('click', function() {
            printTable('tableRecentSales', 'table-title-recent-sales');
        });

        document.getElementById('exportPdfPurchasePayments').addEventListener('click', function() {
            exportTableToPDF('tablePurchasePayments', 'table-title-purchase-payments');
        });
        document.getElementById('exportExcelPurchasePayments').addEventListener('click', function() {
            exportTableToExcel('tablePurchasePayments', 'table-title-purchase-payments');
        });
        document.getElementById('printPurchasePayments').addEventListener('click', function() {
            printTable('tablePurchasePayments', 'table-title-purchase-payments');
        });

        document.getElementById('exportPdfSalesPayments').addEventListener('click', function() {
            exportTableToPDF('tableSalesPayments', 'table-title-sales-payments');
        });
        document.getElementById('exportExcelSalesPayments').addEventListener('click', function() {
            exportTableToExcel('tableSalesPayments', 'table-title-sales-payments');
        });
        document.getElementById('printSalesPayments').addEventListener('click', function() {
            printTable('tableSalesPayments', 'table-title-sales-payments');
        });

        // Initialisation du graphique avec les données PHP
        const initialSeriesData = {
            sales: @json($chartData->pluck('sales')->values()),
            revenue: @json($chartData->pluck('revenue')->values()),
            purchases: @json($chartData->pluck('purchases')->values()),
            purchases_cash: @json($chartData->pluck('purchases_cash')->values()),
            purchases_credit: @json($chartData->pluck('purchases_credit')->values())
        };
        const initialCategories = @json($dates->map(fn($date) => $date->toISOString())->values());
        renderChart(initialSeriesData, initialCategories, '{{ $currencySymbol }}');
    });

    // Fonction d'export PDF pour le graphique
    document.getElementById('exportPdf').addEventListener('click', function(e) {
        e.preventDefault();

        toastr.info('Génération du PDF en cours...', '', { timeOut: 2000 });

        setTimeout(() => {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('landscape');

            html2canvas(document.querySelector("#reportsChart"), {
                scale: 2,
                logging: false,
                useCORS: true
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png', 1.0);
                const imgWidth = doc.internal.pageSize.getWidth() - 20;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(18);
                const currencyForTitle = currentCurrencySymbol ? ' (' + currentCurrencySymbol + ')' : '';
                doc.text('Rapport des performances' + currencyForTitle, doc.internal.pageSize.getWidth() / 2, 15, { align: 'center' });

                doc.setFontSize(12);
                doc.text('30 derniers jours', doc.internal.pageSize.getWidth() / 2, 22, { align: 'center' });

                doc.addImage(imgData, 'PNG', 10, 30, imgWidth, imgHeight);

                const dateStr = new Date().toLocaleDateString('fr-FR', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
                doc.setFontSize(10);
                doc.text(`Généré le ${dateStr}`, doc.internal.pageSize.getWidth() - 15, doc.internal.pageSize.getHeight() - 10, { align: 'right' });

                doc.save(`rapport_performance_${dateStr.replace(/\//g, '-')}.pdf`);

                toastr.success('PDF généré avec succès!');
            }).catch(err => {
                console.error('Erreur génération PDF:', err);
                toastr.error('Erreur lors de la génération du PDF');
            });
        }, 500);
    });
</script>
@endsection