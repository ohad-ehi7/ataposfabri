@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/selectize.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/selectize.css') }}">
@endsection

@section('content')
    <div class="pagetitle">
        <h1>{{ __('page.Stock Inventory') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Stock Inventory') }}</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ __('page.Inventory List') }}
                            &nbsp;&nbsp;
                            <i style="cursor: pointer; color: orange" class="fas fa-sync" title="Refresh table"
                                onclick="location.reload()"></i>
                        </h5>

                        {{-- Row filtres + boutons --}}
                        <div class="row align-items-end mb-3">
                            {{-- Filtres --}}
                            <div class="col-md-2">
                                <label for="categoryFilter" class="form-label">
                                    <i class="fas fa-filter"></i> {{ __('page.Category') }}
                                </label>
                                <select id="categoryFilter" class="form-select">
                                    <option value="" selected>{{ __('page.Choose categories to filter') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="productFilter" class="form-label">
                                    <i class="fas fa-filter"></i> {{ __('page.Product') }}
                                </label>
                                <select id="productFilter" class="form-select">
                                    <option value="" selected>{{ __('page.Choose products to filter') }}</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}"
                                            data-category="{{ $product->subcategory->category->id ?? '' }}">
                                            {{ $product->product_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Boutons filtres --}}
                            <div class="col-md-2">
                                <button id="applyFilters" class="btn btn-sm btn-primary w-100">
                                    <i class="fas fa-check"></i> {{ __('page.Apply') }}
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button id="resetFilters" class="btn btn-sm btn-outline-secondary w-100">
                                    <i class="fas fa-undo"></i> {{ __('page.Reset') }}
                                </button>
                            </div>

                            {{-- Boutons export --}}
                            <div class="col-md-4 text-end">
                                <button id="exportPdf" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                </button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-file-earmark-excel"></i> XLSX
                                </button>
                                <button id="print" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-printer"></i> PRINT
                                </button>
                            </div>
                        </div>

                        {{-- Row tableau --}}
                        <div class="row">
                            <div class="col-12">
                                <table id="inventoryTable" class="table table-striped table-bordered dt-responsive nowrap"
                                    style="width:100%">
                                    <thead>
                                        <tr>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Category') }}</th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Product') }}</th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Cost Price') }}</th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Price') }}</th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Old quantity') }}</th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.New quantity') }}</th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Alert Threshold') }} </th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Updated') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($inventories as $inventory)
                                            <tr>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    {{ $inventory->product->subcategory->category->name }}</td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    {{ $inventory->product->product_name }}</td>
                                                <td
                                                    style="padding: 0.10rem; border-bottom: 1px solid #dee2e6; text-align:center; font-style:italic; font-weight:bold; color:#9c2828;">
                                                    {{ number_format($inventory->product->avrg_cost, 2) }}
                                                    {{ $inventory->product->currency->currency_abbrv }}
                                                </td>
                                                <td
                                                    style="padding: 0.10rem; border-bottom: 1px solid #dee2e6; text-align:center; font-style:italic; font-weight:bold; color:#09861e;">
                                                    {{ $inventory->price }}{{ $inventory->product->currency->currency_abbrv }}
                                                </td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    {{ $inventory->old_quantity }}</td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    {{ $inventory->new_quantity }}</td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    {{ $inventory->alert_threshold }}</td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    {{ date('d-m-y', strtotime($inventory->created_at)) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <!-- JavaScript Libraries -->
    <script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Initialisation de DataTable avec pagination côté client
            var table = $('#inventoryTable').DataTable({
                pageLength: 250, // 250 éléments par page
                pagingType: "full_numbers",
                info: false, // Désactiver l'affichage des informations
                lengthChange: false, // Désactiver le sélecteur d'entrées
                searching: true,
                order: [
                    [7, 'desc']
                ], // Tri par date de mise à jour décroissante (colonne 8 = index 7)
                language: {
                    paginate: {
                        previous: "&laquo;",
                        next: "&raquo;"
                    },
                    zeroRecords: "Aucun enregistrement correspondant trouvé",
                    emptyTable: "Aucune donnée disponible dans le tableau",
                    search: "Rechercher:"
                },
                initComplete: function() {
                    $(this.api().table().container())
                        .find('.dataTables_paginate')
                        .addClass('d-flex justify-content-end');
                }
            });
            // Filtrer les produits selon la catégorie sélectionnée
            $('#categoryFilter').on('change', function() {
                var categoryId = $(this).val();
                var productFilter = $('#productFilter');

                productFilter.val(''); // reset produit

                if (categoryId) {
                    productFilter.find('option').hide();
                    productFilter.find('option[value=""]').show(); // option vide
                    productFilter.find('option[data-category="' + categoryId + '"]').show();
                } else {
                    productFilter.find('option').show();
                }

                // Réinitialiser le selectize si utilisé
                if (productFilter[0].selectize) {
                    productFilter[0].selectize.clear();
                }
            });

            // Appliquer les filtres
            $('#applyFilters').on('click', function() {
                var categoryId = $('#categoryFilter').val();
                var productId = $('#productFilter').val();

                // Réinitialiser tous les filtres
                table.columns().search('').draw();

                // Appliquer les filtres colonne par colonne
                if (categoryId) {
                    var categoryName = $('#categoryFilter option:selected').text().trim();
                    table.column(0).search(categoryName, true, false).draw();
                }

                if (productId) {
                    var productName = $('#productFilter option:selected').text().trim();
                    table.column(1).search(productName, true, false).draw();
                }

                toastr.success('Filtres appliqués avec succès');
            });

            // Réinitialiser les filtres
            $('#resetFilters').on('click', function() {
                $('#categoryFilter').val('');
                $('#productFilter').val('');
                $('#productFilter').find('option').show();

                // Réinitialiser les selectize si utilisés
                if ($('#categoryFilter')[0].selectize) {
                    $('#categoryFilter')[0].selectize.clear();
                }
                if ($('#productFilter')[0].selectize) {
                    $('#productFilter')[0].selectize.clear();
                }

                table.columns().search('').draw();
                toastr.info('Filtres réinitialisés');
            });

            // Initialisation des selectize (optionnel mais recommandé)
            $('#categoryFilter, #productFilter').selectize({
                create: false,
                sortField: 'text',
                placeholder: 'Choisir...'
            });

            // Toastr messages
            @if (session('success'))
                toastr.success('{{ session('success') }}');
            @endif
            @if (session('error'))
                toastr.error('{{ session('error') }}');
            @endif
        });
    </script>
@endsection
