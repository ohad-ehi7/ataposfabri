@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">

    <style>
        #searchContainer {
            width: 50% !important;
            max-width: 100% !important;
            padding: 0 15px !important;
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

        @media print {
            .ticket-page {
                width: 72mm;
                margin: 0;
                padding: 5mm;
                font-family: Arial, sans-serif;
                font-size: 12px;
                text-align: center;
            }

            .barcode-img {
                max-width: 100%;
                height: auto;
            }

            .ticket-info {
                margin-bottom: 10px;
            }

            .no-print {
                display: none !important;
            }

            body * {
                visibility: hidden;
            }

            #printContent,
            #printContent * {
                visibility: visible;
            }

            #printContent {
                position: absolute;
                left: 0;
                top: 0;
                width: 72mm;
            }
        }

        /* Style pour le modal de code-barres */
        .modal-dialog-centered {
            max-width: 500px !important;
        }

        /* Style pour l'affichage du code-barres */
        #barcodeContainer img {
            max-height: 120px;
            width: auto;
            margin: 0 auto;
            display: block;
            background: white;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }

        /* Style pour le numéro de code-barres */
        #modalProductBarcode {
            font-family: 'Courier New', monospace;
            font-size: 1.1rem;
            letter-spacing: 2px;
            background: #f8f9fa;
            padding: 8px 15px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 10px;
        }

        /* Style pour la prévisualisation dans le modal */
        .modal-body h4 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
        }

        .modal-body .text-success {
            font-size: 1.2rem;
            font-weight: 600;
        }

        /* Style pour l'impression */
        @media print {
            body * {
                visibility: hidden;
            }

            .ticket-page,
            .ticket-page * {
                visibility: visible;
            }

            .ticket-page {
                position: absolute;
                left: 0;
                top: 0;
                width: 72mm !important;
                padding: 5mm !important;
            }
        }

        /* Style pour le champ de copies */
        #barcodeCopies {
            text-align: center;
            font-weight: bold;
        }

        #copiesHelp {
            font-size: 0.85rem;
        }

        #copiesError {
            background-color: #f8d7da;
            border-radius: 4px;
            padding: 5px 10px;
            border: 1px solid #f5c6cb;
        }

        #setMaxCopies {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
        }

        /* Style pour le badge de quantité */
        .badge.bg-info {
            padding: 8px 12px;
            font-size: 0.9rem;
        }
    </style>
@endsection



@section('content')
    <div class="pagetitle">
        <h1>{{ __('page.Product') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Product') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row mb-3">
            <div class="col-md-12 text-end mb-3 me-2">
                <a href="{{ route('admin.currency.index') }}" class="btn btn-info">
                    <i class="fas fa-coins"></i>
                    <span>{{ __('page.List Currencies') }}</span>
                </a>

                <a href="{{ route('admin.product.addView') }}" class="btn btn-success"><i class="bi bi-plus"></i>
                    <span>{{ __('page.Add Product') }}</span></a>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                {{ __('page.List Of Products') }}
                                <i style="cursor: pointer; color: orange; margin-left: 8px;" class="fas fa-sync"
                                    title="Refresh table" onclick="location.reload()"></i>
                                <span class="float-end badge bg-danger text_white">{{ $totalProducts }}</span>
                            </h5>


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
                                            title="≻ Double click on a row to EDIT it <br> ≻ Right click on a row to DELETE it"><span
                                                class="fst-italic">{{ __('page.help!') }}</span></i>
                                    </span>
                                </div>
                            </div>

                            <!-- -set a title to rename the title of exporting form (PDF, XLSX)- -->
                            <input type="hidden" id="table-title" value="List Of Products">

                            <div style="overflow-x: auto;">
                                <table id="table"
                                    style="border-collapse: collapse;	width: 100%; max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
                                    class="table-striped table-hover dt-responsive nowrap dataTable" style="width:100%">
                                    <thead>
                                        <tr class="fs-6">
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Barcode') }}</th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Subcategory') }}</th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Product Name') }}</th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center"> {{ __('page.Qty In Stock') }}</th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Cost Price') }}</th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">{{ __('page.Price') }} </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">{{ __('page.Currency') }} </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">{{ __('page.Date Added') }}</th>
                                            <th
                                                style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                                {{ __('page.Action') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($allProducts as $product)
                                            <tr style="cursor: pointer;" class="fs-6 tb-row" data-id="{{ $product->id }}">
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    {{ $product->barcode }}</td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    {{ $product->subcategory->name }}</td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    {{ $product->product_name }}</td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                    class="text-center text-danger fst-italic fw-bold">
                                                    {{ number_format($product->quantity) }}</td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                    class="text-center text-primary fst-italic fw-bold">
                                                    {{ number_format($product->avrg_cost, 2) }}
                                                    {{ $product->currency->currency_abbrv }}
                                                </td>

                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                    class="text-center text-success fst-italic fw-bold">
                                                    {{ number_format($product->price, 2) }}
                                                    {{ $product->currency->currency_abbrv }}</td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                    class="text-center text-secondary fst-italic fw-bold">
                                                    {{ $product->Currency->currency_name }},
                                                    [{{ $product->Currency->currency_abbrv }}]</td>
                                                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                    class="text-center">
                                                    {{ date('d F Y - h:i A', strtotime($product->created_at)) }}
                                                </td>
                                                <td class="text-center"
                                                    style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                    <a href="#" class="btn btn-sm btn-outline-info btn-view-product"
                                                        data-bs-toggle="modal" data-bs-target="#productBarcodeModal"
                                                        data-product-id="{{ $product->id }}">
                                                        <i class="bi bi-printer"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>



    <!-- Modal pour afficher le code-barres -->
    <div class="modal fade" id="productBarcodeModal" tabindex="-1" aria-labelledby="productBarcodeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productBarcodeModalLabel">Prévisualisation du code-barres</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <!-- Nom du produit (comme "robe" dans l'image) -->
                        <h4 id="modalProductName" class="mb-2 text-primary"></h4>

                        <!-- Prix du produit (comme "Prix: 2,755.26 USD" dans l'image) -->
                        <div class="mb-3">
                            <strong>Prix:</strong>
                            <span id="modalProductPrice" class="fw-bold text-success"></span>
                        </div>

                        <!-- Image du code-barres au centre -->
                        <div id="barcodeContainer" class="mb-3">
                            <!-- L'image du code-barres sera insérée ici -->
                        </div>

                        <!-- Numéro du code-barres (comme "000002114930" dans l'image) -->
                        <div id="modalProductBarcode" class="text-muted"
                            style="font-family: monospace; font-size: 1.1rem; letter-spacing: 2px;">
                            <!-- Le numéro sera inséré ici -->
                        </div>

                        <!-- Quantité en stock -->
                        <div class="mt-3">
                            <span class="badge bg-info">
                                <i class="bi bi-box-seam"></i> Quantité en stock:
                                <span id="modalProductQuantity" class="fw-bold"></span>
                            </span>
                        </div>

                        <!-- Champ pour le nombre de copies -->
                        <div class="mt-4">
                            <div class="input-group input-group-sm" style="max-width: 200px; margin: 0 auto;">
                                <span class="input-group-text">
                                    <i class="bi bi-printer"></i>
                                </span>
                                <input type="number" id="barcodeCopies" class="form-control" min="1"
                                    value="1" placeholder="Nombre de copies">
                                <button class="btn btn-outline-secondary" type="button" id="setMaxCopies">
                                    Max
                                </button>
                            </div>
                            <small class="text-muted d-block mt-1" id="copiesHelp">
                                Maximum: <span id="maxCopies"></span> copies
                            </small>
                            <div class="text-danger small mt-1" id="copiesError" style="display: none;">
                                <i class="bi bi-exclamation-triangle"></i>
                                <span id="errorMessage"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button id="printBarcodeBtn" class="btn btn-primary">
                        <i class="bi bi-printer"></i> Imprimer
                    </button>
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
    <!-- -both downside cdns 'jspdf & html2canvas' are used to print the table as a screenshot in PDF format- -->
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <!-- - the below cdn is for generating the xlsx file -->
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
    <!-- - file containing the scripts to export (PDF & XLSX) & printing - -->
    <script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>
    <script src="{{ asset('assets/js/admin/product.js') }}"></script>



    <script>
        // ------------- DISPLAY TOASTR MESSAGE
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif
        $(document).ready(function() {
            var table = $('.dataTable').DataTable({
                pageLength: 100,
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
                    [7, 'desc']
                ],
                columnDefs: [{
                    targets: 3,
                    type: 'date-eu',
                    render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') return data;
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
                            let hours = parseInt(timePart[0].split(':')[0]);
                            const minutes = timePart[0].split(':')[1];
                            if (timePart[1] === 'PM' && hours < 12) hours += 12;
                            if (timePart[1] === 'AM' && hours === 12) hours = 0;
                            return `${year}-${month}-${day}T${hours.toString().padStart(2,'0')}:${minutes}:00`;
                        } catch (e) {
                            return data;
                        }
                    }
                }],
                initComplete: function() {
                    $(this.api().table().container())
                        .find('.dataTables_paginate')
                        .addClass('d-flex justify-content-end');
                    $('.dataTables_filter').appendTo('#searchContainer');
                    $('.dataTables_filter label').contents().filter(function() {
                        return this.nodeType === 3;
                    }).remove();
                    $('.dataTables_filter input').addClass('form-control');
                }
            });

            // ✅ Utilisation de event delegation pour le double-clic
            $('.dataTable tbody').on('dblclick', 'tr.tb-row', function() {
                let prodId = $(this).data('id');
                if (prodId) {
                    window.location.href = "{{ route('admin.product.editView', ':prodId') }}".replace(
                        ':prodId', prodId);
                }
            });

            // Suppression au clic droit également avec delegation
            $('.dataTable tbody').on('contextmenu', 'tr.tb-row', function(e) {
                e.preventDefault();
                let prodId = $(this).data('id');
                Swal.fire({
                    title: 'Confirmation',
                    text: 'Voulez-vous vraiment supprimer ce produit ?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui',
                    cancelButtonText: 'Non'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '{{ route('admin.product.delete') }}?prodId=' +
                            prodId;
                    }
                });
            });
        });


        $(document).ready(function() {
            var currentProductId = null;
            var currentBarcodePNG = null;
            var currentProductQuantity = 0;

            // Quand on clique sur le bouton pour voir le code-barres
            $(document).on('click', '.btn-view-product', function() {
                currentProductId = $(this).data('product-id');

                // Charger les données du produit via AJAX
                $.ajax({
                    url: "{{ route('admin.product.barcodeData', '') }}/" + currentProductId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Remplir le modal avec les données
                            $('#modalProductName').text(response.product_name);
                            $('#modalProductPrice').text(response.price + ' ' + response
                                .currency);
                            $('#modalProductBarcode').text(response.barcode);
                            $('#modalProductQuantity').text(response.quantity);
                            $('#maxCopies').text(response.quantity);

                            // Afficher l'image du code-barres
                            $('#barcodeContainer').html(
                                '<img src="data:image/png;base64,' + response.barcode_png +
                                '" alt="Barcode" class="img-fluid" style="max-height: 120px; width: auto;">'
                            );

                            // Stocker les données
                            currentBarcodePNG = response.barcode_png;
                            currentProductQuantity = response.quantity;

                            // Réinitialiser le champ de copies
                            $('#barcodeCopies').val(1);
                            $('#copiesError').hide();
                        }
                    },
                    error: function() {
                        toastr.error('Erreur lors du chargement des données du produit');
                    }
                });
            });

            // Bouton pour mettre la valeur maximale
            $('#setMaxCopies').click(function() {
                $('#barcodeCopies').val(currentProductQuantity);
            });

            // Validation en temps réel du champ de copies
            $('#barcodeCopies').on('input', function() {
                validateCopies();
            });

            // Fonction de validation
            function validateCopies() {
                var copies = parseInt($('#barcodeCopies').val()) || 0;
                var maxCopies = currentProductQuantity;

                $('#copiesError').hide();

                if (copies <= 0) {
                    showError('Le nombre de copies doit être au moins 1');
                    return false;
                }

                if (copies > maxCopies) {
                    showError('Vous ne pouvez pas imprimer plus de ' + maxCopies + ' copies (quantité en stock)');
                    return false;
                }

                return true;
            }

            function showError(message) {
                $('#errorMessage').text(message);
                $('#copiesError').show();
            }

            // Fonction pour imprimer le ticket
            $('#printBarcodeBtn').click(function() {
                // Valider le nombre de copies
                if (!validateCopies()) {
                    toastr.error('Veuillez corriger le nombre de copies');
                    return;
                }

                var copies = parseInt($('#barcodeCopies').val()) || 1;

                // Contenu à imprimer exactement comme dans l'image
                var printContent = '';
                for (var i = 0; i < copies; i++) {
                    printContent += `
                <div class="ticket-page" style="width: 72mm; padding: 5mm; text-align: center; font-family: Arial, sans-serif; page-break-after: always;">
                    <!-- Nom du produit (robe) -->
                    <div style="font-size: 16px; font-weight: bold; margin-bottom: 5px;">
                        ${$('#modalProductName').text()}
                    </div>
                    
                    <!-- Prix (Prix: 2,755.26 USD) -->
                    <div style="font-size: 14px; margin-bottom: 15px;">
                        <strong>Prix:</strong> ${$('#modalProductPrice').text()}
                    </div>
                    
                    <!-- Code-barres -->
                    <div style="margin: 10px 0;">
                        <img src="data:image/png;base64,${currentBarcodePNG}" 
                             alt="Barcode" 
                             style="max-width: 100%; height: 60px;">
                    </div>
                    
                    <!-- Numéro du code-barres -->
                    <div style="font-family: monospace; font-size: 12px; letter-spacing: 2px; margin-top: 5px;">
                        ${$('#modalProductBarcode').text()}
                    </div>
                    
                    
                </div>
            `;
                }

                // Créer une fenêtre d'impression
                var printWindow = window.open('', '_blank');
                printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Impression Code-barres - ${$('#modalProductName').text()}</title>
                <style>
                    @page {
                        size: 72mm auto;
                        margin: 0;
                        padding: 0;
                    }
                    
                    body {
                        margin: 0;
                        padding: 0;
                        font-family: Arial, sans-serif;
                        font-size: 12px;
                    }
                    
                    .ticket-page {
                        width: 72mm;
                        padding: 5mm;
                        text-align: center;
                    }
                    
                    @media print {
                        body {
                            margin: 0;
                            padding: 0;
                        }
                        
                        .ticket-page {
                            width: 72mm;
                            height: auto;
                            margin: 0;
                            padding: 5mm;
                        }
                        
                        .ticket-page:last-child {
                            page-break-after: avoid;
                        }
                    }
                </style>
            </head>
            <body>
                ${printContent}
                <script>
                    // Auto-impression après chargement
                    window.onload = function() {
                        setTimeout(function() {
                            window.print();
                            // Fermer la fenêtre après impression
                            setTimeout(function() {
                                window.close();
                            }, 500);
                        }, 500);
                    };
                <\/script>
            </body>
            </html>
        `);

                printWindow.document.close();

                // Fermer le modal après avoir lancé l'impression
                setTimeout(function() {
                    $('#productBarcodeModal').modal('hide');
                }, 500);
            });

            // Réinitialiser les données quand le modal est fermé
            $('#productBarcodeModal').on('hidden.bs.modal', function() {
                currentProductId = null;
                currentBarcodePNG = null;
                currentProductQuantity = 0;
                $('#modalProductName').text('');
                $('#modalProductPrice').text('');
                $('#modalProductBarcode').text('');
                $('#modalProductQuantity').text('');
                $('#barcodeContainer').html('');
                $('#barcodeCopies').val(1);
                $('#copiesError').hide();
            });
        });
    </script>
@endsection
