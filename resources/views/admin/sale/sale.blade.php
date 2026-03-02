@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
    <!-- Ajouter les styles pour daterangepicker -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style>
        body {
            font-family: 'Lato', sans-serif;
        }

        .table-row {
            cursor: pointer;
        }

        .modal-dialog .wide {
            width: 1800px !important;
            /* Force width with !important */
        }

        #table {
            width: 100% !important;
            table-layout: auto;
            white-space: normal;
        }

        /* Base button style */
        .dataTables_wrapper .dataTables_paginate .page-link {
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            margin: 0 2px;
            color: #495057;
            /* normal text */
            background-color: #f8f9fa;
            /* light gray */
            transition: all 0.2s ease;
            box-shadow: none !important;
            outline: none !important;
        }

        /* Hover effect */
        .dataTables_wrapper .dataTables_paginate .page-link:hover {
            background-color: #e2e6ea;
            color: #212529;
        }

        /* Active page */
        .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
            background-color: #0d6efd;
            color: #fff !important;
            font-weight: bold;
        }

        /* Disabled (prev/next at edges) */
        .dataTables_wrapper .dataTables_paginate .page-item.disabled .page-link {
            color: #adb5bd;
            background-color: #f8f9fa;
            pointer-events: none;
        }

        /* Remove focus outline */
        .dataTables_wrapper .dataTables_paginate .page-link:focus {
            box-shadow: none !important;
            outline: none !important;
        }

        #searchContainer {
            width: 70% !important;
            max-width: 70% !important;
            flex: 0 0 70% !important;
            padding: 0 15px !important;
            margin-left: 0 !important;
        }

        #searchContainer .dataTables_filter {
            width: 100% !important;
        }

        #searchContainer .dataTables_filter input {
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

        #searchContainer .dataTables_filter input:focus {
            border-color: #2a5cad !important;
            box-shadow: 0 0 0 3px rgba(59, 125, 221, 0.25) !important;
            outline: none !important;
        }

        #searchContainer .dataTables_filter input::placeholder {
            color: #6c757d !important;
            opacity: 0.8 !important;
        }

        /* Ajuster le conteneur des boutons */
        .col-md-6:nth-child(2) {
            width: 30% !important;
            max-width: 30% !important;
            flex: 0 0 30% !important;
        }
    </style>
@endsection

@section('content')
    <div class="pagetitle">
        <h1>{{ __('page.Sales History') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Sales') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row mb-3">
            <div class="row mb-3">
                <div class="col-md-12 text-end">
                    <div class="input-group justify-content-end">
                        <button type="button" class="btn btn-outline-warning me-2" id="resetFilter">
                            <i class="fa fa-refresh"></i> {{ __('page.Reset') }}
                        </button>
                        <button type="button" class="btn btn-primary" id="dashboard_date_filter">
                            <span>
                                <i class="fa fa-calendar"></i> {{ __('page.Filter By Date') }}
                            </span>
                            <i class="fa fa-caret-down"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mt-3 d-flex justify-content-between align-items-center">
                                <div>
                                    {{ __('page.List Of Sales') }}
                                    <i style="cursor: pointer; color: orange" class="fas fa-sync ms-3" title="Refresh table"
                                        onclick="location.reload()"></i>
                                </div>
                                <small>
                                    @foreach ($totalsByCurrency as $currency => $totals)
                                        <span style="color: #28a745; font-weight: bold; margin-right: 15px;">
                                            <i class="fas fa-money-bill-wave"></i> Cash:
                                            {{ number_format($totals['cash'], 2) }} {{ $currency }}
                                        </span>
                                        <span style="color: #dc3545; font-weight: bold; margin-right: 15px;">
                                            <i class="fas fa-credit-card"></i> Credit:
                                            {{ number_format($totals['credit'], 2) }} {{ $currency }}
                                        </span>
                                        <span style="color: #007bff; font-weight: bold;">
                                            <i class="fas fa-chart-line"></i> Total:
                                            {{ number_format($totals['total'], 2) }} {{ $currency }}
                                        </span>
                                        @if (!$loop->last)
                                            <br>
                                        @endif
                                    @endforeach
                                </small>
                            </h5>


                            <!-- Nouvelle section pour le filtre de date -->


                            {{-- section button print, excel... --}}
                            <div class="row">
                                <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
                                    <!-- Le champ de recherche DataTables sera inséré ici par JavaScript -->
                                </div>

                                <div class="col-md-6 mt-4 mb-4 text-end">
                                    <button id="eportPdf" class="btn btn-sm btn-outline-danger"><i
                                            class="bi bi-file-earmark-pdf"></i> PDF</button>
                                    <button id="exportExcel" class="btn btn-sm btn-outline-success"><i
                                            class="bi bi-file-earmark-excel"></i> XLSX</button>
                                    <button id="print" class="btn btn-sm btn-outline-primary"><i
                                            class="bi bi-printer"></i>
                                        PRINT</button>

                                    &nbsp;&nbsp;&nbsp;
                                    <!-- - tooltip using as help for deleting & editing shift(s) -->
                                    <span style="background-color: transparent; border: none; margin-bottom: 60px;">
                                        <i style="color: white; background-color: rgb(36, 76, 122); border-radius: 50%; padding: 5px; cursor: pointer;"
                                            data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true"
                                            title="≻ Double click on a row to EDIT it <br> ≻ Right click on a row to DELETE it">
                                            <span class="fst-italic">{{ __('page.help!') }}</span>
                                        </i>
                                    </span>
                                </div>


                            </div>

                            <!-- -set a title to rename the title of exporting form (PDF, )- -->
                            <input type="hidden" id="table-title" value="List Of Sales">
                            {{-- end section button print, excel... --}}

                            <div style="overflow-x: auto;">
                                <table id="table"
                                    style="border-collapse: collapse; width: 100%; max-width: 100%; margin-bottom: 1rem; background-color: transparent;"
                                    class="table-striped table-hover dt-responsive nowrap table dataTable"
                                    style="width:100%">

                                    <thead>
                                        <tr class="fs-6">
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.No Invoice') }} &nbsp;&nbsp;
                                            </th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Customer') }} &nbsp;&nbsp;
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Total Items') }} &nbsp;&nbsp;
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Subtotal') }} &nbsp;&nbsp;
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Tax') }}(%) &nbsp;&nbsp;
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Discount') }}(%) &nbsp;&nbsp;
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Total') }} &nbsp;&nbsp;
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center"> {{ __('page.Payment Method') }} &nbsp;&nbsp;</th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center"> {{ __('page.Invoice Date') }}</th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Submit By') }} &nbsp;&nbsp;
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($allSales as $sale)
                                            <tr class="fs-6 tb-row table-row" data-id="{{ $sale->id }}"
                                                data-bs-toggle="modal" data-bs-target="#saleDetails"
                                                data-items="{{ htmlspecialchars(json_encode($sale->items), ENT_QUOTES, 'UTF-8') }}"
                                                data-subtotal="{{ $sale->subtotal }}" data-tax="{{ $sale->tax }}"
                                                data-discount="{{ $sale->discount }}" data-total="{{ $sale->total }}"
                                                data-currency="{{ $sale->currency_abbrv }}"> <!-- Ajouter la devise -->

                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    {{ $sale->sale_code }}
                                                </td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    @if ($sale->payment_method === 'cash' || empty($sale->customer_id))
                                                        ------------------
                                                    @else
                                                        {{ $sale->first_name }} {{ $sale->last_name }}
                                                    @endif
                                                </td>
                                                <td class="text-center">{{ number_format($sale->total_items, 1) }}</td>
                                                <td class="text-center text-danger fst-italic fw-bold">
                                                    {{ number_format($sale->subtotal, 2) }} {{ $sale->currency_abbrv }}
                                                    <!-- Modifier ici -->
                                                </td>
                                                <td class="text-center">{{ number_format($sale->tax, 1) }}%</td>
                                                <td class="text-center">{{ number_format($sale->discount, 1) }}%</td>
                                                <td class="text-center text-success fst-italic fw-bold">
                                                    {{ number_format($sale->total, 2) }} {{ $sale->currency_abbrv }}
                                                    <!-- Modifier ici -->
                                                </td>
                                                <td class="text-center text-uppercase">{{ $sale->payment_method }}</td>
                                                <td class="text-center" data-sort="{{ strtotime($sale->created_at) }}">
                                                    {{ date('d M Y - h:i A', strtotime($sale->created_at)) }}
                                                </td>
                                                <td class="text-center">{{ $sale->role_name }}</td>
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

    <!-- - Sales Details Modal - -->
    <div class="modal fade" id="saleDetails" tabindex="-1" aria-labelledby="saleDetailsLabel" aria-hidden="true">
        <div class="modal-dialog" style="max-width: 1000px;">
            <div class="modal-content" style="border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5 fw-bold " id="saleDetailsLabel">
                        <i class="fas fa-receipt me-2"></i> {{ __('page.Sale Details') }}
                    </h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto; padding: 20px;">
                    <!-- Content will be inserted here by JavaScript -->
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Inclure les bibliothèques JavaScript -->
    <script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>

    <!-- -both downside cdns 'jspdf & html2canvas' are used to print the table as a screenshot in PDF format- -->
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <!-- - the below cdn is for generating the xlsx file -->
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
    <!-- - file containing the scripts to export (PDF & XLSX) & printing - -->
    <script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/print-js/1.6.0/print.min.js"></script>
    <script src="{{ asset('assets/js/admin/sale.js') }}"></script>

    <!-- Ajouter les scripts pour daterangepicker -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        // ------------- DISPLAY TOASTR MESSAGE -------------
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        // ------------- FUNCTION TO DELETE `sale` ON 'table row right click' (Including confirm dialog) -------------
        let deleteSaleUrl = "{{ route('admin.sale.delete', ['sale' => ':id']) }}";

        // ------------- FUNCTION TO DELETE `Category` ON 'table row right click' (Including confirm dialog) -
        $(".tb-row").on('contextmenu', function(e) {
            e.preventDefault();

            const saleId = $(this).data('id');
            const saleDate = $(this).find('td[data-sort]').data('sort'); // timestamp (tu l'as déjà en data-sort)
            const today = new Date();
            const todayDateStr = today.toISOString().split('T')[0]; // format YYYY-MM-DD

            // Convertir saleDate (timestamp) en YYYY-MM-DD
            const saleDateStr = new Date(saleDate * 1000).toISOString().split('T')[0];

            if (saleDateStr !== todayDateStr) {
                toastr.warning("⚠️ You can only delete today's sales !");
                return; // stop ici, pas de SweetAlert
            }

            // Si c'est bien aujourd'hui -> on affiche le SweetAlert
            Swal.fire({
                title: 'Confirmation',
                text: 'Voulez-vous vraiment supprimer cette vente ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: deleteSaleUrl.replace(':id', saleId),
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.success);
                                location.reload();
                            }
                        },
                        error: function(xhr) {
                            if (xhr.responseJSON && xhr.responseJSON.error) {
                                toastr.error(xhr.responseJSON.error);
                            } else {
                                toastr.error('Erreur lors de la suppression');
                            }
                        }
                    });
                }
            });
        });

        // ------------- INITIALISATION DU DATEPICKER -------------
        $(document).ready(function() {
            // Initialiser le daterangepicker
            $('#dashboard_date_filter').daterangepicker({
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Before Yesterday': [moment().subtract(2, 'days'), moment().subtract(2, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')],
                    'This month last year': [moment().subtract(1, 'year').startOf('month'), moment()
                        .subtract(1, 'year').endOf('month')
                    ],
                    'This Year': [moment().startOf('year'), moment().endOf('year')],
                    'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year')
                        .endOf('year')
                    ],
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
                    loadFilteredData(start, end, label);
                }
            });

            // Gestionnaire pour le bouton de réinitialisation
            $('#resetFilter').on('click', function() {
                resetData();
            });

            // Fonction pour réinitialiser les données
            function resetData() {
                // Recharger la page sans filtres
                window.location.href = "{{ route('admin.sale.sale') }}";
            }

            // Fonction pour charger les données filtrées
            function loadFilteredData(start, end, label) {
                // Afficher un indicateur de chargement
                toastr.info('Loading filtered data...');

                // Rediriger vers la route avec les paramètres de date
                const startDate = start.format('YYYY-MM-DD');
                const endDate = end.format('YYYY-MM-DD');

                window.location.href = "{{ route('admin.sale.sale') }}?start_date=" + startDate + "&end_date=" +
                    endDate;
            }

            // Initialiser DataTable avec configuration
            var table = $('.dataTable').DataTable({
                pageLength: 250,
                pagingType: "full_numbers",
                info: false,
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
                lengthChange: false,
                order: [
                    [8, 'desc']
                ], // Tri par défaut sur la 4ème colonne (index 8) en ordre décroissant
                columnDefs: [{
                    targets: 8, // Cible la colonne des dates (index 3)
                    type: 'date-eu', // Utilise le type de date européen comme base
                    render: function(data, type, row) {
                        // Pour l'affichage, on garde le format original
                        if (type === 'display' || type === 'filter') {
                            return data;
                        }

                        // Pour le tri, on convertit en format ISO
                        // Conversion du format "d F Y - h:i A" en format ISO
                        const months = {
                            'January': '01',
                            'February': '02',
                            'March': '03',
                            'April': '04',
                            'May': '05',
                            'June': '06',
                            'July': '07',
                            'August': '08',
                            'September': '09',
                            'October': '10',
                            'November': '11',
                            'December': '12',
                            'janvier': '01',
                            'février': '02',
                            'mars': '03',
                            'avril': '04',
                            'mai': '05',
                            'juin': '06',
                            'juillet': '07',
                            'août': '08',
                            'septembre': '09',
                            'octobre': '10',
                            'novembre': '11',
                            'décembre': '12'
                        };

                        try {
                            const parts = data.split(' - ');
                            const datePart = parts[0].split(' ');
                            const timePart = parts[1].split(' ');

                            const day = datePart[0].padStart(2, '0');
                            const month = months[datePart[1]];
                            const year = datePart[2];

                            const timeComponents = timePart[0].split(':');
                            let hours = parseInt(timeComponents[0]);
                            const minutes = timeComponents[1];

                            if (timePart[1] === 'PM' && hours < 12) hours += 12;
                            if (timePart[1] === 'AM' && hours === 12) hours = 0;

                            return `${year}-${month}-${day}T${hours.toString().padStart(2, '0')}:${minutes}:00`;
                        } catch (e) {
                            return data; // En cas d'erreur, retourne la valeur originale
                        }
                    }
                }],
                initComplete: function() {
                    // Aligne la pagination à droite
                    $(this.api().table().container())
                        .find('.dataTables_paginate')
                        .addClass('d-flex justify-content-end');

                    // Déplace le champ de recherche dans notre conteneur personnalisé
                    $('.dataTables_filter').appendTo('#searchContainer');

                    // Cache le label "Search:"
                    $('.dataTables_filter label').contents().filter(function() {
                        return this.nodeType === 3; // Text nodes
                    }).remove();

                    // Ajoute une classe pour le style
                    $('.dataTables_filter input').addClass('form-control');

                    // Réinitialise le padding du champ de recherche
                    $('.dataTables_filter input').css('padding-left', '');
                }
            });
        });
    </script>
@endsection
