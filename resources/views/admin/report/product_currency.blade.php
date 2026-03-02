@extends('admin.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/daterangepicker.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">

<style>
    .total-badge {
        display: block;
        padding: 5px 10px;
        border-radius: 4px;
        text-align: center;
        margin-bottom: 5px;
    }

    .sales-badge {
        background: linear-gradient(45deg, #6c5ce7, #a29bfe);
        color: white;
        font-weight: bold;
    }

    .custom-table-header th {
        padding: 0.75rem;
        border-top: 1px solid #dee2e6;
        border-bottom: 2px solid #3b3c3d74;
    }

    .table-container {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
    }

    .table-title {
        background: linear-gradient(45deg, #83add8, #359756);
        color: white;
        padding: 15px 20px;
        margin: 0;
        font-weight: 600;
    }

    .total-row {
        background: linear-gradient(45deg, #f8f9fa, #e9ecef);
        font-weight: 700;
    }

    .bg-light-blue {
        background-color: #e3f2fd;
    }

    .stat-card {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card-header {
        padding: 15px;
        background: linear-gradient(45deg, #1a237e, #283593);
        color: white;
        font-weight: 600;
    }

    .stat-card-body {
        padding: 20px;
        background: white;
    }

    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a237e;
    }

    .progress-container {
        height: 8px;
        background: #e0e0e0;
        border-radius: 4px;
        margin-top: 10px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        background: linear-gradient(45deg, #4caf50, #8bc34a);
    }

    /* Nouveau style pour le bouton Top Devises */
    .btn-top-devises {
        background: linear-gradient(45deg, #6a11cb, #2575fc);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-top-devises:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Style pour la modal */
    .top-devises-modal .modal-content {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .top-devises-modal .modal-header {
        background: linear-gradient(45deg, #2c3e50, #4a6491);
        color: white;
        border-bottom: none;
    }

    .top-devises-modal .modal-body {
        padding: 25px;
    }

    .progress-container {
        height: 10px;
        background: #e0e0e0;
        border-radius: 5px;
        margin-top: 10px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        background: linear-gradient(45deg, #4caf50, #8bc34a);
    }

    .equivalent-badge {
        background: linear-gradient(45deg, #ff9a9e, #fad0c4);
        color: #333;
        font-weight: bold;
        padding: 3px 8px;
        border-radius: 4px;
        display: inline-block;
        margin-top: 5px;
    }

    .badge-product {
        background-color: #007bff;
        color: white;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
    }

    .badge-service {
        background-color: #28a745;
        color: white;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
    }
</style>
@endsection

@section('content')
<div class="pagetitle">
    <h1>Rapport Devises - Produits & Services</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Devises (Produits & Services)</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Filtrer par devise</h5>
                    <form method="GET" action="{{ route('admin.report.product_currency') }}" class="mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <select name="currency_id" class="form-select">
                                    <option value="">Toutes les devises</option>
                                    @foreach($currencyList as $curr)
                                    <option value="{{ $curr->id }}" {{ $selectedCurrency==$curr->id ? 'selected' : '' }}>
                                        {{ $curr->currency_abbrv }} ({{ $curr->currency_name }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-filter"></i> Appliquer
                                </button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ route('admin.report.product_currency') }}" class="btn btn-danger w-100">
                                    <i class="bi bi-arrow-counterclockwise"></i> Réinitialiser
                                </a>
                            </div>
                        </div>
                    </form>

                    {{-- 1. Statistiques Produits par devise --}}
                    <div class="table-container mb-5">
                        <h5 class="table-title">Statistiques Produits par devise (converties en HTG)</h5>
                        @if($currencies->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr class="custom-table-header">
                                        <th>Devise</th>
                                        <th>Produits</th>
                                        <th>Prix Moyen</th>
                                        <th>Prix Min</th>
                                        <th>Prix Max</th>
                                        <th>Valeur Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($currencies as $currency)
                                    <tr>
                                        <td>
                                            <strong>{{ $currency->currency_abbrv }}</strong>
                                            ({{ $currency->currency_name }})
                                        </td>
                                        <td>{{ $currency->products_count }}</td>
                                        <td>{{ number_format($currency->avg_product_price, 2) }} HTG</td>
                                        <td>{{ number_format($currency->min_product_price, 2) }} HTG</td>
                                        <td>{{ number_format($currency->max_product_price, 2) }} HTG</td>
                                        <td>{{ number_format($currency->product_stock_value, 2) }} HTG</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="alert alert-warning m-3">Aucune donnée produit</div>
                        @endif
                    </div>

                    {{-- 2. Statistiques Services par devise --}}
                    <div class="table-container mb-5">
                        <h5 class="table-title">Statistiques Services par devise (converties en HTG)</h5>
                        @if($currencies->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr class="custom-table-header">
                                        <th>Devise</th>
                                        <th>Services</th>
                                        <th>Prix Moyen</th>
                                        <th>Prix Min</th>
                                        <th>Prix Max</th>
                                        <th>Valeur Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($currencies as $currency)
                                    <tr>
                                        <td>
                                            <strong>{{ $currency->currency_abbrv }}</strong>
                                            ({{ $currency->currency_name }})
                                        </td>
                                        <td>{{ $currency->services_count }}</td>
                                        <td>{{ number_format($currency->avg_service_price, 2) }} HTG</td>
                                        <td>{{ number_format($currency->min_service_price, 2) }} HTG</td>
                                        <td>{{ number_format($currency->max_service_price, 2) }} HTG</td>
                                        <td>{{ number_format($currency->service_stock_value, 2) }} HTG</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="alert alert-warning m-3">Aucune donnée service</div>
                        @endif
                    </div>

                    {{-- 3. Liste des articles (produits et services) --}}
                    <div class="table-container mb-5">
                        <h5 class="table-title">Liste des articles (prix en HTG)</h5>
                        @if($items->isNotEmpty())
                        <div class="row mx-0 px-3 pt-3 bg-light-blue">
                            <div class="col-md-6 mb-3">
                                <input type="search" class="form-control" id="searchInput" placeholder="Rechercher...">
                            </div>
                            <div class="col-md-6 mb-3 text-end">
                                <button id="exportPdf" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                </button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-file-earmark-excel"></i> XLSX
                                </button>
                                <button id="print" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-printer"></i> Imprimer
                                </button>
                                <button type="button" class="btn btn-sm btn-top-devises ms-2" data-bs-toggle="modal"
                                    data-bs-target="#topDevisesModal">
                                    <i class="bi bi-graph-up"></i> Top Devises
                                </button>
                            </div>
                        </div>

                        <input type="hidden" id="table-title" value="Liste des Articles par Devise">

                        <div class="table-responsive">
                            <table class="dataTable table table-hover">
                                <thead>
                                    <tr class="custom-table-header">
                                        <th>Type</th>
                                        <th>Nom</th>
                                        <th>Prix Unitaire (HTG)</th>
                                        <th>Prix d'origine</th>
                                        <th>Devise</th>
                                        <th>Stock</th>
                                        <th>Valeur Stock (HTG)</th>
                                        <th>Ventes (unités)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                    <tr>
                                        <td>
                                            @if($item->type == 'product')
                                                <span class="badge-product">Produit</span>
                                            @else
                                                <span class="badge-service">Service</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ number_format($item->price_htg, 2) }} HTG</td>
                                        <td>
                                            @if($item->currency_abbrv !== 'HTG')
                                                {{ number_format($item->original_price, 2) }} {{ $item->currency_abbrv }}
                                                <small class="text-muted d-block">(1 {{ $item->currency_abbrv }} = {{ $item->exchange_rate }} HTG)</small>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $item->currency_abbrv }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->stock_value_htg, 2) }} HTG</td>
                                        <td class="text-success fw-bold">{{ $item->quantity_sold ?? 0 }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-3 bg-light">
                            <div class="text-muted">
                                Affichage de {{ $items->firstItem() }} à {{ $items->lastItem() }}
                                sur {{ $items->total() }} éléments
                            </div>
                            <div>
                                {{ $items->links() }}
                            </div>
                        </div>
                        @else
                        <div class="alert alert-warning m-3">Aucun article trouvé</div>
                        @endif
                    </div>

                    {{-- 4. Total des ventes toutes devises --}}
                    <div class="table-container mb-5">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tfoot>
                                    <tr class="total-row">
                                        <td colspan="5" class="text-end fw-bold">TOTAL VENTES (HTG) :</td>
                                        <td class="fw-bold text-success">{{ number_format($currencies->sum('total_sales_htg'), 2) }} HTG</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal pour Top Devises Vendues -->
<div class="modal fade top-devises-modal" id="topDevisesModal" tabindex="-1" aria-labelledby="topDevisesModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" style="max-width: 900px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="topDevisesModalLabel">
                    <i class="bi bi-graph-up me-2"></i>Top Devises Vendues
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if($topCurrencies->isNotEmpty())
                <div class="row">
                    <div class="col-md-8">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr class="custom-table-header">
                                        <th>#</th>
                                        <th>Devise</th>
                                        <th>Quantité vendue</th>
                                        <th>Pourcentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $totalSold = $topCurrencies->sum('total_sold');
                                    @endphp
                                    @foreach($topCurrencies as $index => $top)
                                    <tr>
                                        <td class="fw-bold">{{ $index + 1 }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $top->currency_abbrv }}</span>
                                        </td>
                                        <td>{{ number_format($top->total_sold, 0) }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($totalSold > 0)
                                                {{ number_format(($top->total_sold / $totalSold) * 100, 1) }}%
                                                @else
                                                0%
                                                @endif
                                                <div class="progress-container ms-3 flex-grow-1">
                                                    <div class="progress-bar"
                                                        style="width: {{ $totalSold > 0 ? ($top->total_sold / $totalSold) * 100 : 0 }}%">
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card h-100">
                            <div class="stat-card-header d-flex align-items-center">
                                <i class="bi bi-currency-exchange me-3"></i>Statistiques des Ventes
                            </div>
                            <div class="stat-card-body">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <div class="text-muted small">Total des ventes</div>
                                        <div class="stat-value">{{ number_format($totalSold, 0) }}</div>
                                    </div>
                                    <div class="icon-circle bg-primary text-white">
                                        <i class="bi bi-cart-check fs-4"></i>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-muted small mb-2">Devise la plus vendue</div>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-primary me-2">1</span>
                                        <div class="fw-bold">{{ $topCurrencies->first()->currency_abbrv ?? '-' }}</div>
                                        @if($topCurrencies->isNotEmpty())
                                        <div class="ms-auto text-success fw-bold">
                                            {{ $totalSold > 0 ? number_format(($topCurrencies->first()->total_sold /
                                            $totalSold) * 100, 1) : 0 }}%
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <div class="text-muted small mb-2">Répartition</div>
                                    @foreach($topCurrencies as $index => $top)
                                    @if($index < 3) {{-- Afficher les 3 premières --}}
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="me-2 fw-bold">{{ $index + 1 }}.</div>
                                        <div class="me-2">{{ $top->currency_abbrv }}</div>
                                        <div class="progress-container flex-grow-1">
                                            <div class="progress-bar"
                                                style="width: {{ $totalSold > 0 ? ($top->total_sold / $totalSold) * 100 : 0 }}%">
                                            </div>
                                        </div>
                                        <div class="ms-2 small fw-bold">
                                            {{ $totalSold > 0 ? number_format(($top->total_sold / $totalSold) * 100, 1) : 0 }}%
                                        </div>
                                    </div>
                                    @endif
                                    @endforeach
                                </div>

                                <div class="mt-4 text-center">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>Unités vendues toutes devises confondues
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-warning text-center py-4">
                    <i class="bi bi-exclamation-circle fs-1"></i>
                    <p class="mt-3 mb-0">Pas de ventes enregistrées</p>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/daterangepicker.js') }}"></script>
<script src="{{ asset('assets/js/cdn/chart.js') }}"></script>
<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
<script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>

<script>
    @if (session('success'))
        toastr.success('{{ session('success') }}');
    @endif
    @if (session('error'))
        toastr.error('{{ session('error') }}');
    @endif

    $(document).ready(function() {
        // Recherche personnalisée sur le tableau des articles
        $('#searchInput').on('keyup', function() {
            const value = $(this).val().toLowerCase();
            $('.dataTable tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Initialisation de la DataTable (uniquement pour la pagination, pas pour la recherche)
        var table = $('.dataTable').DataTable({
            pagingType: "full_numbers",
            info: false,
            language: {
                paginate: {
                    previous: "&laquo;",
                    next: "&raquo;"
                }
            },
            lengthChange: false,
            searching: false,    // Désactive la barre de recherche par défaut
            initComplete: function () {
                $(this.api().table().container())
                    .find('.dataTables_paginate')
                    .addClass('d-flex justify-content-end');
            }
        });
    });
</script>
@endsection