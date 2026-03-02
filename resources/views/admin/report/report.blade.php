@extends('admin.layouts.app')

@section('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #1abc9c;
            --light-bg: #f8f9fa;
            --success-color: #27ae60;
            --border-color: #e0e6ed;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: #f5f7fa;
            color: #34495e;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: none;
            margin-bottom: 24px;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid var(--border-color);
            padding: 20px 25px;
            border-radius: 12px 12px 0 0 !important;
            font-weight: 700;
            color: var(--primary-color);
        }

        .card-body {
            padding: 30px;
        }

        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin-bottom: 1.5rem;
        }

        .breadcrumb-item a {
            color: var(--secondary-color);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: #7f8c8d;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 10px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--accent-color);
            border-radius: 3px;
        }

        .filter-section {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }

        .filter-header {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .filter-header i {
            margin-right: 10px;
            color: var(--accent-color);
        }

        .form-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            font-weight: 600;
            padding: 8px 16px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #95a5a6;
            border-color: #95a5a6;
            font-weight: 600;
            padding: 8px 16px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
            border-color: #7f8c8d;
            transform: translateY(-2px);
        }

        .alert-info {
            background-color: #e1f0fa;
            border-color: #b9e0f5;
            color: #2c6da0;
            border-radius: 8px;
            padding: 15px 20px;
            margin-top: 20px;
        }

        .table-container {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #f8fafc;
            color: var(--primary-color);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .table tbody td {
            padding: 14px 20px;
            vertical-align: middle;
            border-top: 1px solid var(--border-color);
        }

        .table tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.05);
        }

        .table tfoot td {
            font-weight: 700;
            background-color: #f1f8ff;
            padding: 15px 20px;
            border-top: 2px solid var(--border-color);
        }

        .progress-container {
            height: 10px;
            background-color: #edf2f7;
            border-radius: 5px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background-color: var(--accent-color);
            border-radius: 5px;
        }

        .summary-card {
            background: linear-gradient(135deg, #2c3e50, #4a6491);
            color: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .summary-card .title {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-bottom: 5px;
        }

        .summary-card .value {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #a0aec0;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state h5 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .sales-value {
            font-weight: 700;
            color: var(--success-color);
        }

        .date-badge {
            background-color: #e1f0fa;
            color: #2c6da0;
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .unit-badge {
            background-color: #e8f4ff;
            color: #3498db;
            border-radius: 50px;
            padding: 4px 10px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-date {
            background-color: #e1f0fa;
            color: #2c6da0;
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .currency-badge {
            background-color: #f0f4c3;
            color: #7d8c1e;
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }
    </style>
@endsection

@section('content')
    @php
        // Calcul dynamique du nombre de colonnes pour DataTable (CORRIGÉ)
        if (request('filter') == 'product' || request('filter') == 'service') {
            $columnCount = 7; // Date + 3 colonnes spécifiques + Units + Sales + Market share
        } elseif (in_array(request('filter'), ['category', 'subcategory', 'casher'])) {
            $columnCount = 5; // Date + 1 colonne spécifique + Units + Sales + Market share
        } else {
            $columnCount = 8; // Date + 4 colonnes par défaut + Units + Sales + Market share
        }
    @endphp

    <div class="pagetitle">
        <h1>{{ __('page.Reports') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Reports') }}</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-body">

                        <!-- Filters -->
                        <form action="{{ route('admin.report.report') }}" method="GET" class="row g-3 align-items-end">
                            <div class="col-md-2">
                                <label class="form-label">{{ __('page.Filter by') }}</label>
                                <select class="form-select" id="filter" name="filter">
                                    <option value="">{{ __('page.Select a filter') }}</option>
                                    <option value="product" {{ request('filter') == 'product' ? 'selected' : '' }}>Products
                                    </option>
                                    <option value="service" {{ request('filter') == 'service' ? 'selected' : '' }}>Services
                                    </option>
                                    <option value="category" {{ request('filter') == 'category' ? 'selected' : '' }}>
                                        Categories</option>
                                    <option value="subcategory" {{ request('filter') == 'subcategory' ? 'selected' : '' }}>
                                        Subcategories</option>
                                    <option value="casher" {{ request('filter') == 'casher' ? 'selected' : '' }}>Employees
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">{{ __('page.Quick period') }}</label>
                                <select class="form-select" id="filter-date" name="filter_date">
                                    <option value="">{{ __('page.Select a period') }}</option>
                                    <option value="today" {{ request('filter_date') == 'today' ? 'selected' : '' }}>Today
                                    </option>
                                    <option value="yesterday"
                                        {{ request('filter_date') == 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                                    <option value="before_yesterday"
                                        {{ request('filter_date') == 'before_yesterday' ? 'selected' : '' }}>Day before
                                        yesterday</option>
                                    <option value="last_7_days"
                                        {{ request('filter_date') == 'last_7_days' ? 'selected' : '' }}>Last 7 days
                                    </option>
                                    <option value="last_30_days"
                                        {{ request('filter_date') == 'last_30_days' ? 'selected' : '' }}>Last 30 days
                                    </option>
                                    <option value="this_month"
                                        {{ request('filter_date') == 'this_month' ? 'selected' : '' }}>This month</option>
                                    <option value="last_month"
                                        {{ request('filter_date') == 'last_month' ? 'selected' : '' }}>Last month</option>
                                    <option value="this_month_last_year"
                                        {{ request('filter_date') == 'this_month_last_year' ? 'selected' : '' }}>This month
                                        last year</option>
                                    <option value="this_year"
                                        {{ request('filter_date') == 'this_year' ? 'selected' : '' }}>This year</option>
                                    <option value="last_year"
                                        {{ request('filter_date') == 'last_year' ? 'selected' : '' }}>Last year</option>
                                </select>
                            </div>

                            <!-- Nouveau filtre devise -->
                            <div class="col-md-1">
                                <label class="form-label">{{ __('page.Currency') }}</label>
                                <select class="form-select" name="currency">
                                    <option value="all" {{ request('currency') == 'all' ? 'selected' : '' }}>All
                                    </option>
                                    <option value="HTG" {{ request('currency') == 'HTG' ? 'selected' : '' }}>HTG
                                    </option>
                                    <option value="USD" {{ request('currency') == 'USD' ? 'selected' : '' }}>USD
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="startdate" class="form-label">{{ __('page.From') }}</label>
                                <input type="date" class="form-control" id="startdate" name="startdate"
                                    value="{{ request('startdate') }}">
                            </div>

                            <div class="col-md-2">
                                <label for="endate" class="form-label">{{ __('page.To') }}</label>
                                <input type="date" class="form-control" id="endate" name="endate"
                                    value="{{ request('endate') }}">
                            </div>

                            <div class="col-md-3 d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-50">{{ __('page.Apply') }}</button>
                                <a href="{{ route('admin.report.report') }}"
                                    class="btn btn-secondary w-50">{{ __('page.Reset') }}</a>
                            </div>
                        </form>

                        <hr>

                        @if (request('filter_date') || (request('startdate') && request('endate')))
                            <div class="alert alert-info d-flex align-items-center">
                                <i class="bi bi-calendar-check me-3 fs-5"></i>
                                <div>
                                    <strong>{{ __('page.Selected period') }}:</strong>
                                    @if (request('filter_date'))
                                        <span
                                            class="date-badge">{{ ucwords(str_replace('_', ' ', request('filter_date'))) }}</span>
                                    @else
                                        <span class="date-badge">{{ request('startdate') }}</span> {{ __('page.To') }}
                                        <span class="date-badge">{{ request('endate') }}</span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Summary cards par devise -->
                        @foreach ($totalsByCurrency as $curr => $amount)
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="summary-card">
                                        <div class="title">{{ __('page.Number of products sold') }} ({{ $curr }})
                                        </div>
                                        <div class="value">{{ $unitsByCurrency[$curr] ?? 0 }}</div>
                                        <div class="mt-2"><i
                                                class="bi bi-arrow-up-right me-1"></i>{{ __('page.12% vs last month') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="summary-card"
                                        style="background: linear-gradient(135deg, {{ $curr == 'USD' ? '#2c3e50' : '#3498db' }}, {{ $curr == 'USD' ? '#4a6491' : '#5dade2' }});">
                                        <div class="title">{{ __('page.Total Sales') }} ({{ $curr }})</div>
                                        <div class="value">{{ number_format($amount, 2) }} {{ $curr }}</div>
                                        <div class="mt-2"><i
                                                class="bi bi-arrow-up-right me-1"></i>{{ __('page.8% vs last month') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="summary-card"
                                        style="background: linear-gradient(135deg, #1abc9c, #2ecc71);">
                                        <div class="title">{{ __('page.Unique products sold') }} ({{ $curr }})
                                        </div>
                                        <div class="value">{{ $uniqueProductsByCurrency[$curr] ?? 0 }}</div>
                                        <div class="mt-2"><i
                                                class="bi bi-arrow-down-right me-1"></i>{{ __('page.3% vs last month') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Barre de recherche et exports -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div class="input-group input-group-sm" style="width: 300px;">
                                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                                    <input type="text" class="form-control" id="tableSearch"
                                        placeholder="Rechercher...">
                                    <button class="btn btn-outline-secondary" type="button" id="clearSearch"><i
                                            class="bi bi-x"></i></button>
                                </div>
                                <div class="ms-3">
                                    <select class="form-select form-select-sm" id="perPageSelect" style="width: 140px;">
                                        <option value="10">10 par page</option>
                                        <option value="25">25 par page</option>
                                        <option value="50">50 par page</option>
                                        <option value="100">100 par page</option>
                                        <option value="500" selected>500 par page</option>
                                        <option value="-1">Tout afficher</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <button id="exportPdf" class="btn btn-sm btn-outline-danger me-2"><i
                                        class="bi bi-file-earmark-pdf"></i> PDF</button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success me-2"><i
                                        class="bi bi-file-earmark-excel"></i> XLSX</button>
                                <button id="print" class="btn btn-sm btn-outline-primary"><i
                                        class="bi bi-printer"></i>{{ __('page.PRINT') }}</button>
                            </div>
                        </div>

                        <input type="hidden" id="table-title" value="Reports List">

                        <!-- Tableau avec les corrections -->
                        <div class="table-responsive mt-3">
                            <table id="reportTable" class="table table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>{{ __('page.Date') }}</th>

                                        @if (request('filter') == 'category')
                                            <th>{{ __('page.Category') }}</th>
                                        @elseif(request('filter') == 'product')
                                            <th>{{ __('page.Product') }}</th>
                                            <th class="text-center">{{ __('page.Barcode') }}</th>
                                            <th class="text-center">{{ __('page.Unit price') }}</th>
                                        @elseif(request('filter') == 'service')
                                            <th>{{ __('page.Service') }}</th>
                                            <th class="text-center">{{ __('page.Service Code') }}</th>
                                            <th class="text-center">{{ __('page.Unit price') }}</th>
                                        @elseif(request('filter') == 'subcategory')
                                            <th>{{ __('page.Subcategory') }}</th>
                                        @elseif(request('filter') == 'casher')
                                            <th>{{ __('page.Employee') }}</th>
                                        @else
                                            <th>{{ __('page.Item') }}</th>
                                            <th class="text-center">{{ __('page.Type') }}</th>
                                            <th class="text-center">{{ __('page.Code') }}</th>
                                            <th class="text-center">{{ __('page.Unit price') }}</th>
                                        @endif

                                        <th class="text-center">{{ __('page.Units sold') }}</th>
                                        <th class="text-center">{{ __('page.Sales') }}</th>
                                        <th class="text-center">{{ __('page.Market share') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($bestSellersByProd->isEmpty())
                                        <tr>
                                            <td colspan="{{ $columnCount }}" class="text-center py-5">
                                                <div class="empty-state">
                                                    <i class="bi bi-database-exclamation"></i>
                                                    <h5>{{ __('page.No data available') }}</h5>
                                                    <p>{{ __('page.No data was found for the selected filters') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @else
                                        @foreach ($bestSellersByProd as $bestSeller)
                                            <tr>
                                                <td>
                                                    <span class="badge-date">
                                                        {{ \Carbon\Carbon::parse($bestSeller->sale_date)->format('d/m/Y') }}
                                                    </span>
                                                </td>

                                                @if (request('filter') == 'category')
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-light rounded p-2 me-3">
                                                                <i class="bi bi-tag fs-4 text-primary"></i>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $bestSeller->cat_name }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                @elseif(request('filter') == 'subcategory')
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-light rounded p-2 me-3">
                                                                <i class="bi bi-tags fs-4 text-primary"></i>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $bestSeller->subcat_name }}</div>
                                                                <small
                                                                    class="text-muted">{{ $bestSeller->cat_name }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                @elseif(request('filter') == 'product')
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-light rounded p-2 me-3">
                                                                <i class="bi bi-box-seam fs-4 text-primary"></i>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $bestSeller->product_name }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $bestSeller->barcode }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ number_format($bestSeller->unit_price, 2) }}
                                                        {{ $bestSeller->product_currency ?? 'HTG' }}
                                                    </td>
                                                @elseif(request('filter') == 'service')
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-light rounded p-2 me-3">
                                                                <i class="bi bi-gear fs-4 text-success"></i>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $bestSeller->service_name }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $bestSeller->service_code }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ number_format($bestSeller->unit_price, 2) }}
                                                        {{ $bestSeller->product_currency ?? 'HTG' }}
                                                    </td>
                                                @elseif(request('filter') == 'casher')
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-light rounded p-2 me-3">
                                                                <i class="bi bi-person fs-4 text-primary"></i>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $bestSeller->fname }}
                                                                    {{ $bestSeller->lname }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                @else
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-light rounded p-2 me-3">
                                                                @if ($bestSeller->item_type == 'service')
                                                                    <i class="bi bi-gear fs-4 text-success"></i>
                                                                @else
                                                                    <i class="bi bi-box-seam fs-4 text-primary"></i>
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold">{{ $bestSeller->item_name }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <span
                                                            class="badge {{ $bestSeller->item_type == 'service' ? 'bg-success' : 'bg-primary' }}">
                                                            {{ ucfirst($bestSeller->item_type) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">{{ $bestSeller->code }}</td>
                                                    <td class="text-center">
                                                        {{ number_format($bestSeller->unit_price, 2) }}
                                                        {{ $bestSeller->product_currency ?? 'HTG' }}
                                                    </td>
                                                @endif

                                                <td class="text-center">
                                                    <span
                                                        class="unit-badge">{{ number_format($bestSeller->units, 1) }}</span>
                                                </td>
                                                <td class="text-center sales-value">
                                                    {{ number_format($bestSeller->sales, 2) }} {{ $bestSeller->currency }}
                                                </td>
                                                <td>
                                                    @if ($grandTotalSales > 0)
                                                        @php
                                                            $percentage = ($bestSeller->sales / $grandTotalSales) * 100;
                                                        @endphp
                                                        <div class="d-flex align-items-center">
                                                            <div class="me-2 small text-muted">
                                                                {{ number_format($percentage, 1) }}%</div>
                                                            <div class="progress-container flex-grow-1">
                                                                <div class="progress-bar"
                                                                    style="width: {{ $percentage }}%"></div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="text-muted small">N/A</div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>

                                @if (!$bestSellersByProd->isEmpty())
                                    <tfoot>
                                        <tr>
                                            <td colspan="{{ $columnCount - 2 }}" class="text-end fw-bold">
                                                {{ __('page.Grand total per currency') }}:
                                            </td>
                                            <td class="text-center fw-bold fs-5">
                                                @foreach ($totalsByCurrency as $curr => $amount)
                                                    <div>{{ number_format($amount, 2) }} {{ $curr }}</div>
                                                @endforeach
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>


    <script>
        $(document).ready(function() {
            @if (session('success'))
                toastr.success("{{ session('success') }}");
            @endif
            @if (session('error'))
                toastr.error("{{ session('error') }}");
            @endif

            // Initialisation de DataTable avec configuration simplifiée et stable
            var table = $('#reportTable').DataTable({
                dom: '<"table-responsive"t><"row mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                paging: true,
                searching: true,
                info: true,
                lengthChange: false,
                order: [
                    [0, 'desc']
                ],
                pageLength: 500,
                lengthMenu: [10, 25, 50, 100, 500, -1],
                autoWidth: false,
                language: {
                    search: "",
                    searchPlaceholder: "Rechercher...",
                    emptyTable: "Aucune donnée disponible",
                    zeroRecords: "Aucun résultat trouvé",
                    info: "Affichage de _START_ à _END_ sur _TOTAL_ éléments",
                    infoEmpty: "Affichage de 0 à 0 sur 0 éléments",
                    infoFiltered: "(filtré sur _MAX_ éléments)",
                    paginate: {
                        first: "Premier",
                        last: "Dernier",
                        next: "Suivant",
                        previous: "Précédent"
                    }
                },
                initComplete: function() {
                    $('.dataTables_filter').hide();
                    $('.dataTables_paginate').addClass('pagination pagination-sm justify-content-end');
                    $('.paginate_button').addClass('page-item');
                    $('.paginate_button a').addClass('page-link');
                    $('.dataTables_length').hide();
                }
            });

            // Gestion du changement de nombre d'éléments par page
            $('#perPageSelect').on('change', function() {
                var val = $(this).val();
                var len = val == '-1' ? -1 : parseInt(val);
                table.page.len(len).draw();

                if (val == '-1') {
                    $(this).val('-1');
                } else {
                    $(this).val(len);
                }
            });

            // Recherche avec debounce
            var searchTimeout;
            $('#tableSearch').on('keyup', function() {
                clearTimeout(searchTimeout);
                var searchTerm = $(this).val();
                searchTimeout = setTimeout(function() {
                    table.search(searchTerm).draw();
                }, 300);
            });

            // Effacer la recherche
            $('#clearSearch').on('click', function() {
                $('#tableSearch').val('');
                table.search('').draw();
            });

            // Synchroniser le select avec la longueur actuelle
            table.on('length.dt', function(e, settings, len) {
                $('#perPageSelect').val(len === -1 ? '-1' : len);
            });

            // Exports
            $('#exportPdf').on('click', function() {
                exportToPDF('#reportTable');
            });

            $('#exportExcel').on('click', function() {
                exportToExcel('#reportTable');
            });

            $('#print').on('click', function() {
                printTable('#reportTable');
            });
        });

        // Fonctions d'export simplifiées
        function exportToPDF(tableSelector) {
            const title = $('#table-title').val() || 'Rapport';
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF('landscape');

            doc.autoTable({
                html: tableSelector,
                startY: 20,
                theme: 'striped',
                styles: {
                    fontSize: 8,
                    cellPadding: 2
                },
                headStyles: {
                    fillColor: [41, 128, 185],
                    textColor: 255
                },
                margin: {
                    top: 30
                }
            });

            doc.text(title, 14, 15);
            doc.text(`Généré le : ${new Date().toLocaleDateString()}`, 14, 22);
            doc.save(`${title.replace(/\s+/g, '_')}.pdf`);
        }

        function exportToExcel(tableSelector) {
            const title = $('#table-title').val() || 'Rapport';
            const wb = XLSX.utils.table_to_book(document.querySelector(tableSelector), {
                sheet: "Rapport"
            });
            XLSX.writeFile(wb, `${title.replace(/\s+/g, '_')}.xlsx`);
        }

        function printTable(tableSelector) {
            const title = $('#table-title').val() || 'Rapport';
            const printWindow = window.open('', '_blank');
            const html = $(tableSelector).clone().wrap('<div>').parent().html();

            printWindow.document.write(`
                <html>
                <head>
                    <title>${title}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        h1 { font-size: 18px; }
                        .date { font-size: 12px; color: #666; margin-bottom: 20px; }
                        table { border-collapse: collapse; width: 100%; font-size: 11px; }
                        th { background-color: #2c3e50; color: white; padding: 8px; text-align: left; }
                        td { border: 1px solid #ddd; padding: 6px; }
                        tr:nth-child(even) { background-color: #f9f9f9; }
                        .footer { margin-top: 20px; font-size: 10px; text-align: center; color: #999; }
                    </style>
                </head>
                <body>
                    <h1>${title}</h1>
                    <div class="date">Généré le : ${new Date().toLocaleDateString()}</div>
                    ${html}
                    <div class="footer">Rapport généré automatiquement</div>
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.focus();
            setTimeout(() => printWindow.print(), 250);
        }
    </script>
@endsection
