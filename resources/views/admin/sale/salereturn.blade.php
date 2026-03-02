@extends('admin.layouts.app')

@section('style')
    <!-- Inclure les mêmes styles que pour purchase.blade.php -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">

    <style>
        /* Styles similaires à purchase.blade.php */
        body {
            font-family: 'Lato', sans-serif;
        }

        #returnItemsTable {
            font-size: 14px;
        }

        #returnItemsTable th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .return-quantity {
            width: 80px;
        }

        /* Add this to your CSS file */
        #sale_search_results {
            position: absolute;
            z-index: 1000;
            width: 100%;
            background: white;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .sale-results-container {
            max-height: 300px;
            overflow-y: auto;
        }

        .sale-result-item {
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-bottom: 1px solid #eee;
        }

        .sale-result-item:hover {
            background-color: #f8f9fa;
        }

        .sale-result-item:last-child {
            border-bottom: none;
        }

        /* Responsive table */
        @media (max-width: 768px) {
            #returnItemsTable {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }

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
    </style>
@endsection

@section('content')
    <div class="pagetitle">
        <h1>Sale Return</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">Sale Return</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row mb-3">

            <div class="col-md-12 text-end">
                <a href="{{ route('admin.sale.salereturnadd') }}" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#saleReturnAdd">
                    <i class="bi bi-plus"></i>
                    <span>Add Sale Return</span>
                </a>



            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.List Of Sale Returns') }}<i
                                style="cursor: pointer; color: orange" class="fas fa-sync" title="Refresh table"
                                onclick="location.reload()"></i></h5>

                        <div class="row">
                            <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
                                <!-- Le champ de recherche DataTables sera inséré ici par JavaScript -->
                            </div>

                            <div class="col-md-6 mt-4 mb-4 text-end">
                                <button id="eportPdf" class="btn btn-sm btn-outline-danger"><i
                                        class="bi bi-file-earmark-pdf"></i> PDF</button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success"><i
                                        class="bi bi-file-earmark-excel"></i> XLSX</button>
                                <button id="print" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i>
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

                        <input type="hidden" id="table-title" value="List Of Purchase Returns">

                        <div style="overflow-x: auto;">
                            <table id="table" class="table-striped table-hover dt-responsive nowrap dataTable"
                                style="width:100%">
                                <thead>
                                    <tr class="fs-6">
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Code Sale Return</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Customer</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Sale</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Items</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Total</th>

                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Status</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Payment Method</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Date</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Actions</th>
                                    </tr>

                                </thead>
                                <tbody>

                                    @foreach ($allSaleReturns as $saleReturn)
                                        <tr>
                                            <td>{{ $saleReturn->sale_return_code }}</td>
                                            <td>{{ $saleReturn->customer->fullname ?? '.....................' }}</td>
                                            <td>#{{ $saleReturn->sale->sale_code }}</td>
                                            <td>{{ $saleReturn->total_items }}</td>
                                            <td>{{ number_format($saleReturn->total, 2) }}</td>
                                            <td>
                                                @if ($saleReturn->status === 0)
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($saleReturn->status === 1)
                                                    <span class="badge bg-success">Approved</span>
                                                @else
                                                    <span class="badge bg-danger">Rejected</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($saleReturn->payment_method === 'cash')
                                                    <span class="badge bg-primary">Cash</span>
                                                @else
                                                    <span class="badge bg-info">Credit</span>
                                                @endif
                                            </td>
                                            <td>{{ $saleReturn->created_at->format('d F Y - h:i A') }}</td>

                                            <!-- action buttons -->
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">
                                                <a style="display: inline-block; font-weight: bold; color: #007f5c; cursor: pointer; user-select: none; border: 0; padding: 0; background: none; font-size: 1.2rem; line-height: 1.5; transition: color 0.15s ease-in-out;"
                                                    class="btn-edit" data-bs-toggle="modal" data-bs-target="#saleReturnEdit"
                                                    data-id="{{ $saleReturn->id }}"
                                                    data-sale-id="{{ $saleReturn->sale_id }}"
                                                    data-customer-id="{{ $saleReturn->customer_id }}"
                                                    data-customer-name="{{ $saleReturn->customer->fullname ?? 'Aucun client' }}"
                                                    data-sale-code="{{ $saleReturn->sale->sale_code }}">
                                                    <!-- AJOUT du sale_code -->
                                                    <i class="bi bi-pencil-square" title="Edit"></i>
                                                </a>
                                                <a class="delete-saleReturn" data-id="{{ $saleReturn->id }}"
                                                    style="cursor: pointer; color: #c90016;">
                                                    <i class="bi bi-trash" title="Supprimer ce retour"></i>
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




        <!-- Add Sale Return Modal -->
        <div class="modal fade" id="saleReturnAdd" tabindex="-1" aria-labelledby="saleReturnAddLabel" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog" style="max-width: 1000px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-bold text-grey" id="saleReturnAddLabel">
                            {{ __('page.Add Sale Return') }}
                        </h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.sale.salereturnadd') }}" method="POST" id="addSaleReturnForm">
                        @csrf
                        <input type="hidden" name="total_items" value="0">
                        <input type="hidden" name="subtotal" id="subtotal" value="0">
                        <input type="hidden" name="total" id="total" value="0">

                        <div class="modal-body">
                            <!-- Sale Search -->
                            <div class="mb-3">
                                <label for="sale_search" class="form-label">Rechercher une vente <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="sale_search"
                                        placeholder="Entrez le code ou ID de la vente..." autocomplete="off">
                                    <button class="btn btn-primary" type="button" id="validate_search">
                                        <i class="fas fa-search"></i> Valider
                                    </button>
                                </div>
                                <input type="hidden" id="sale_id" name="sale_id" required>
                                <div id="sale_search_results" class="mt-2 d-none">
                                    <div class="list-group sale-results-container"></div>
                                </div>
                                <small class="text-muted">Vous pouvez rechercher par code de vente (ex: 2493700) ou
                                    ID</small>
                            </div>

                            <!-- Customer (auto-filled) -->
                            <div class="mb-3">
                                <label for="customer_name" class="form-label">Client</label>
                                <input type="text" class="form-control" id="customer_name" readonly>
                                <input type="hidden" id="customer_id" name="customer_id">
                            </div>

                            <!-- Return Items Table -->
                            <div class="mb-3">
                                <label class="form-label">Articles retournés <span class="text-danger">*</span></label>
                                <div class="table-responsive">
                                    <table class="table table-bordered dataTable" id="returnItemsTable">
                                        <thead>
                                            <tr>
                                                <th>Produit</th>
                                                <th>Prix Unitaire</th>
                                                <th>Stock</th>
                                                <th>Quantité</th>
                                                <th>Remise</th>
                                                <th>Taxe</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Items will be added dynamically -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Totals -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="amount" class="form-label">Montant reçu</label>
                                    <input type="number" step="0.01" class="form-control" id="amount"
                                        name="amount" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="tax" class="form-label">Taxe Totale</label>
                                    <input type="number" step="0.01" class="form-control" id="tax"
                                        name="tax" value="0">
                                </div>
                                <div class="col-md-4">
                                    <label for="discount" class="form-label">Remise Totale</label>
                                    <input type="number" step="0.01" class="form-control" id="discount"
                                        name="discount" value="0">
                                </div>
                            </div>

                            <!-- Return Reason (General) -->
                            <div class="mb-3">
                                <label for="return_reason" class="form-label">Raison principale du retour <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="return_reason" name="return_reason" rows="3" required></textarea>

                            </div>

                            <!-- Status -->
                            <div class="mb-3">
                                <label for="status" class="form-label">Statut <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="0" selected>En attente</option>
                                    <option value="1">Approuvé</option>
                                    <option value="2">Rejeté</option>
                                </select>
                            </div>

                            <!-- Hidden fields for items -->
                            <div id="itemsContainer"></div>

                            <!-- Error Messages -->
                            <div id="errorSaleReturnAdd"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Sale Return Modal -->
        <div class="modal fade" id="saleReturnEdit" tabindex="-1" aria-labelledby="saleReturnEditLabel"
            aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog" style="max-width: 1000px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-bold text-grey" id="saleReturnEditLabel">
                            Modifier le Retour de Vente
                        </h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.sale.salereturnupdate') }}" method="POST" id="editSaleReturnForm">
                        @csrf
                        <input type="hidden" name="id" id="edit_return_id">
                        <!-- AJOUT DE CES CHAMPS CACHÉS OBLIGATOIRES -->
                        <input type="hidden" name="sale_id" id="edit_sale_id">
                        <input type="hidden" name="customer_id" id="edit_customer_id">
                        <input type="hidden" name="total_items" value="0">
                        <input type="hidden" name="subtotal" id="edit_subtotal" value="0">
                        <input type="hidden" name="total" id="edit_total" value="0">

                        <div class="modal-body">
                            <!-- Sale Information (readonly) -->
                            <div class="mb-3">
                                <label class="form-label">Vente associée</label>
                                <input type="text" class="form-control" id="edit_sale_info" readonly>
                            </div>

                            <!-- Customer (auto-filled) -->
                            <div class="mb-3">
                                <label for="edit_customer_name" class="form-label">Client</label>
                                <input type="text" class="form-control" id="edit_customer_name" readonly>
                            </div>

                            <!-- Return Items Table -->
                            <div class="mb-3">
                                <label class="form-label">Articles retournés <span class="text-danger">*</span></label>
                                <div class="table-responsive">
                                    <table class="table table-bordered dataTable" id="editReturnItemsTable">
                                        <thead>
                                            <tr>
                                                <th>Produit</th>
                                                <th>Prix Unitaire</th>
                                                <th>Quantité Vendue</th>
                                                <th>Déjà Retourné</th>
                                                <th>Quantité Retour</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Items will be added dynamically -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Totals -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="edit_amount" class="form-label">Montant reçu</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_amount"
                                        name="amount" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="edit_tax" class="form-label">Taxe Totale</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_tax"
                                        name="tax" value="0">
                                </div>
                                <div class="col-md-4">
                                    <label for="edit_discount" class="form-label">Remise Totale</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_discount"
                                        name="discount" value="0">
                                </div>
                            </div>

                            <!-- Return Reason -->
                            <div class="mb-3">
                                <label for="edit_return_reason" class="form-label">Raison du retour <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="edit_return_reason" name="return_reason" rows="3" required></textarea>
                            </div>

                            <!-- Status -->
                            <div class="mb-3">
                                <label for="edit_status" class="form-label">Statut <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="edit_status" name="status" required>
                                    <option value="0">En attente</option>
                                    <option value="1">Approuvé</option>
                                    <option value="2">Rejeté</option>
                                </select>
                            </div>

                            <!-- Hidden fields for items -->
                            <div id="editItemsContainer"></div>

                            <!-- Error Messages -->
                            <div id="errorSaleReturnEdit"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>



    </section>
@endsection

@section('scripts')
    <script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>
    <script src="{{ asset('assets/js/admin/saleReturn.js') }}"></script>


    <script>
        // =================================================================================
        // GESTION COMPLÈTE DES RETOURS DE VENTE - AJOUT ET ÉDITION
        // =================================================================================

        $(document).ready(function() {
            // =================================================================================
            // 1. INITIALISATION ET DÉCLARATIONS
            // =================================================================================

            // 1.1. Sélecteurs pour l'AJOUT
            const saleSearchInput = $('#sale_search');
            const saleSearchResults = $('#sale_search_results');
            const saleResultsContainer = $('.sale-results-container');
            const saleIdInput = $('#sale_id');
            const customerNameInput = $('#customer_name');
            const customerIdInput = $('#customer_id');
            const returnItemsTable = $('#returnItemsTable tbody');
            const itemsContainer = $('#itemsContainer');
            const validateSearchBtn = $('#validate_search');
            const taxInput = $('#tax');
            const discountInput = $('#discount');
            const subtotalInput = $('#subtotal');
            const totalInput = $('#total');
            const amountInput = $('#amount');
            let returnItems = [];

            // 1.2. Sélecteurs pour l'ÉDITION
            const editModal = $('#saleReturnEdit');
            const editForm = $('#editSaleReturnForm');
            const editItemsContainer = $('#editItemsContainer');
            const editReturnItemsTable = $('#editReturnItemsTable tbody');
            let editReturnItems = [];

            // =================================================================================
            // 2. FONCTIONS DE CALCUL AUTOMATIQUE - AJOUT
            // =================================================================================

            // 2.1. Calcul des totaux pour l'ajout
            function calculateTotals() {
                let totalItems = 0;
                let subtotal = 0;

                returnItems.forEach(item => {
                    if (item.quantity > 0) {
                        totalItems += item.quantity;
                        subtotal += item.quantity * item.unit_price;
                    }
                });

                const tax = parseFloat(taxInput.val()) || 0;
                const discount = parseFloat(discountInput.val()) || 0;
                const total = subtotal + tax - discount;

                $('input[name="total_items"]').val(totalItems);
                $('#subtotal').val(subtotal.toFixed(2));
                $('#total').val(total.toFixed(2));
                amountInput.val(total.toFixed(2));

                console.log('Calcul Ajout - Articles:', totalItems, 'Subtotal:', subtotal, 'Total:', total);
            }

            // =================================================================================
            // 3. FONCTIONS DE CALCUL AUTOMATIQUE - ÉDITION
            // =================================================================================

            // 3.1. Calcul des totaux pour l'édition
            function calculateEditTotals() {
                let totalItems = 0;
                let subtotal = 0;

                $('.edit-return-quantity').each(function() {
                    const qty = parseInt($(this).val()) || 0;
                    if (qty > 0) {
                        totalItems += qty;
                        const unitPrice = parseFloat($(this).closest('tr').find('td:eq(1)').text().replace(
                            ' HTG', '')) || 0;
                        subtotal += qty * unitPrice;
                    }
                });

                const tax = parseFloat($('#edit_tax').val()) || 0;
                const discount = parseFloat($('#edit_discount').val()) || 0;
                const total = subtotal + tax - discount;

                $('input[name="total_items"]').val(totalItems);
                $('#edit_subtotal').val(subtotal.toFixed(2));
                $('#edit_total').val(total.toFixed(2));
                $('#edit_amount').val(total.toFixed(2));

                console.log('Calcul Édition - Articles:', totalItems, 'Subtotal:', subtotal, 'Total:', total);
            }

            // =================================================================================
            // 4. FONCTIONS DE RECHERCHE ET AFFICHAGE - AJOUT
            // =================================================================================

            // 4.1. Recherche de ventes
            function searchSales(term) {
                $.get("{{ route('admin.sales.get-for-returns') }}", {
                        search: term
                    })
                    .done(function(data) {
                        if (data.length > 0) {
                            renderSaleResults(data);
                            saleSearchResults.removeClass('d-none');
                        } else {
                            saleSearchResults.addClass('d-none');
                            toastr.warning('Aucune vente trouvée');
                        }
                    })
                    .fail(handleAjaxError);
            }

            // 4.2. Affichage des résultats de recherche
            function renderSaleResults(sales) {
                saleResultsContainer.empty();
                sales.forEach(sale => {
                    const customer = sale.customer ?
                        `${sale.customer.first_name} ${sale.customer.last_name}` : 'Client inconnu';
                    const html = `
            <a href="#" class="list-group-item list-group-item-action sale-result-item"
               data-sale-id="${sale.id}" data-customer-id="${sale.customer_id}" data-customer-name="${customer}">
                <div class="d-flex justify-content-between">
                    <strong>Vente #${sale.sale_code}</strong>
                    <small>${sale.created_at}</small>
                </div>
                <p class="mb-0">Client : ${customer}</p>
                <small>Total : ${sale.total} HTG</small>
            </a>`;
                    saleResultsContainer.append(html);
                });
            }

            // 4.3. Chargement des articles d'une vente
            function loadSaleItems(saleId) {
                $.get(`/salereturn/sale-details/${saleId}`, function(response) {
                    if (!response.sale_items || response.sale_items.length === 0) {
                        toastr.warning('Cette vente ne contient aucun article');
                        returnItemsTable.html(
                            '<tr><td colspan="8" class="text-center">Aucun article trouvé</td></tr>');
                        return;
                    }

                    returnItems = response.sale_items.map(item => ({
                        product_id: item.product_id,
                        product_name: item.product_name || 'Produit inconnu',
                        quantity: 1,
                        max_quantity: item.quantity,
                        unit_price: parseFloat(item.unit_price),
                        stock: item.product_stock || 0
                    }));

                    updateReturnItemsTable();
                }).fail(handleAjaxError);
            }

            // 4.4. Mise à jour du tableau des articles (ajout)
            function updateReturnItemsTable() {
                returnItemsTable.empty();
                itemsContainer.empty();

                returnItems.forEach((item, index) => {
                    const total = (item.quantity * item.unit_price).toFixed(2);
                    const row = `
            <tr>
                <td>${item.product_name}</td>
                <td>${item.unit_price.toFixed(2)} HTG</td>
                <td>${item.stock}</td>
                <td>
                    <input type="number" class="form-control return-quantity mb-1" min="1" max="${item.max_quantity}"
                           data-index="${index}" value="${item.quantity}">
                    <small class="text-muted">Max: ${item.max_quantity}</small>
                </td>
                <td>0</td>
                <td>0</td>
                <td class="item-total">${total} HTG</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-item" data-index="${index}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>`;
                    returnItemsTable.append(row);

                    itemsContainer.append(`
            <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
            <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            <input type="hidden" name="items[${index}][unit_price]" value="${item.unit_price}">
        `);
                });

                calculateTotals();
            }

            // =================================================================================
            // 5. FONCTIONS DE GESTION - ÉDITION
            // =================================================================================

            // 5.1. Chargement d'un retour pour édition
            function loadSaleReturnForEdit(returnId) {
                console.log('Chargement du retour ID:', returnId);

                editReturnItemsTable.html('<tr><td colspan="7" class="text-center">Chargement...</td></tr>');

                $.ajax({
                    url: `/salereturn/sale-return-details/${returnId}`,
                    method: 'GET',
                    success: function(response) {
                        console.log('Données reçues:', response);
                        populateEditForm(response);
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur chargement:', error);
                        toastr.error('Erreur lors du chargement des données');
                        editReturnItemsTable.html(
                            '<tr><td colspan="7" class="text-center text-danger">Erreur de chargement</td></tr>'
                            );
                    }
                });
            }

            // 5.2. Remplissage du formulaire d'édition
            // 5.2. Remplissage du formulaire d'édition - VERSION CORRIGÉE
            function populateEditForm(data) {
                const saleReturn = data.sale_return;

                // Remplir les champs de base
                $('#edit_return_id').val(saleReturn.id);
                $('#edit_sale_id').val(saleReturn.sale_id);

                // Gérer le customer_id qui peut être null
                if (saleReturn.customer_id) {
                    $('#edit_customer_id').val(saleReturn.customer_id);
                } else {
                    $('#edit_customer_id').val(''); // Vide si null
                }

                // Afficher le CODE de vente au lieu de l'ID
                $('#edit_sale_info').val(`Vente #${data.sale_code}`);

                // Informations client - gérer le cas null
                let customerName = 'Aucun client';
                if (saleReturn.customer) {
                    customerName = `${saleReturn.customer.first_name} ${saleReturn.customer.last_name}`;
                } else if (saleReturn.customer_id) {
                    customerName = 'Client inconnu';
                }
                $('#edit_customer_name').val(customerName);

                // Champs financiers
                $('#edit_tax').val(saleReturn.tax || 0);
                $('#edit_discount').val(saleReturn.discount || 0);
                $('#edit_return_reason').val(saleReturn.return_reason || '');
                $('#edit_status').val(saleReturn.status || 0);

                // Mettre à jour les totaux
                $('#edit_subtotal').val(saleReturn.subtotal || 0);
                $('#edit_total').val(saleReturn.total || 0);
                $('#edit_amount').val(saleReturn.amount || 0);
                $('input[name="total_items"]').val(saleReturn.total_items || 0);

                // Afficher SEULEMENT les articles retournés
                displayEditItems(data.returned_items);

                // Ouvrir le modal
                editModal.modal('show');
            }
            // 5.3. Affichage des articles dans le tableau d'édition - VERSION AMÉLIORÉE

            // 5.3. Affichage des articles retournés SEULEMENT
            function displayEditItems(returnedItems) {
                editReturnItemsTable.empty();
                editItemsContainer.empty();

                if (!returnedItems || returnedItems.length === 0) {
                    editReturnItemsTable.html(
                        '<tr><td colspan="7" class="text-center">Aucun article retourné</td></tr>');
                    return;
                }

                let itemIndex = 0;

                returnedItems.forEach((item) => {
                    // Vérifier si l'article peut encore être retourné
                    const isReturnable = item.max_returnable > 0;

                    const row = `
            <tr class="${!isReturnable ? 'table-secondary' : ''}">
                <td>${item.product_name}</td>
                <td>${parseFloat(item.unit_price).toFixed(2)} HTG</td>
                <td>${item.quantity_sold}</td>
                <td>${item.returned_quantity}</td>
                <td>
                    <input type="number" class="form-control edit-return-quantity" 
                           min="0" max="${item.max_returnable}" 
                           data-index="${itemIndex}" 
                           data-product-id="${item.product_id}"
                           value="${item.current_return_quantity}"
                           ${!isReturnable ? 'disabled' : ''}>
                    <small class="text-muted">Max: ${item.max_returnable}</small>
                    ${!isReturnable ? '<br><small class="text-danger">Non retournable</small>' : ''}
                </td>
                <td class="edit-item-total">${(item.current_return_quantity * item.unit_price).toFixed(2)} HTG</td>
                <td>
                    ${isReturnable ? `
                        <button type="button" class="btn btn-danger btn-sm remove-edit-item" 
                                data-index="${itemIndex}">
                            <i class="fas fa-trash"></i>
                        </button>
                        ` : '<span class="text-muted">-</span>'}
                </td>
            </tr>
        `;

                    editReturnItemsTable.append(row);

                    // Ajouter les champs cachés
                    editItemsContainer.append(`
            <input type="hidden" name="items[${itemIndex}][product_id]" value="${item.product_id}">
            <input type="hidden" name="items[${itemIndex}][quantity]" value="${item.current_return_quantity}">
            <input type="hidden" name="items[${itemIndex}][unit_price]" value="${item.unit_price}">
        `);

                    itemIndex++;
                });

                calculateEditTotals();
            }

            // =================================================================================
            // 6. GESTION DES ÉVÉNEMENTS - RECHERCHE ET SÉLECTION (AJOUT)
            // =================================================================================

            // 6.1. Recherche lors du clic sur le bouton
            validateSearchBtn.on('click', function() {
                const term = saleSearchInput.val().trim();
                if (term) {
                    searchSales(term);
                } else {
                    toastr.warning('Veuillez entrer un code de vente');
                }
            });

            // 6.2. Recherche automatique à l'appui de la touche Entrée
            saleSearchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    validateSearchBtn.click();
                    return false;
                }
            });

            // 6.3. Sélection d'une vente dans les résultats
            $(document).on('click', '.sale-result-item', function(e) {
                e.preventDefault();

                const saleId = $(this).data('sale-id');
                const customerId = $(this).data('customer-id');
                const customerName = $(this).data('customer-name');

                saleIdInput.val(saleId);
                customerIdInput.val(customerId);
                customerNameInput.val(customerName);
                saleSearchInput.val(`Vente #${saleId} - ${customerName}`);
                saleSearchResults.addClass('d-none');

                loadSaleItems(saleId);
            });

            // =================================================================================
            // 7. GESTION DES ÉVÉNEMENTS - QUANTITÉS ET CALCULS (AJOUT)
            // =================================================================================

            // 7.1. Modification de quantité (ajout)
            $(document).on('change', '.return-quantity', function() {
                const index = $(this).data('index');
                let qty = parseInt($(this).val());

                if (qty < 1) qty = 1;
                if (qty > returnItems[index].max_quantity) {
                    qty = returnItems[index].max_quantity;
                    $(this).val(qty);
                    toastr.warning(`Quantité maximale: ${qty}`);
                }

                returnItems[index].quantity = qty;
                $(`input[name="items[${index}][quantity]"]`).val(qty);

                $(this).closest('tr').find('.item-total').text((qty * returnItems[index].unit_price)
                    .toFixed(2) + ' HTG');

                calculateTotals();
            });

            // 7.2. Suppression d'article (ajout)
            $(document).on('click', '.remove-item', function() {
                const index = $(this).data('index');
                returnItems.splice(index, 1);
                updateReturnItemsTable();
                toastr.info('Article retiré du retour');
            });

            // =================================================================================
            // 8. GESTION DES ÉVÉNEMENTS - QUANTITÉS ET CALCULS (ÉDITION)
            // =================================================================================

            // 8.1. Modification de quantité (édition)
            $(document).on('change', '.edit-return-quantity', function() {
                const index = $(this).data('index');
                let quantity = parseInt($(this).val()) || 0;
                const maxQuantity = parseInt($(this).attr('max')) || 0;

                if (quantity < 0) quantity = 0;
                if (quantity > maxQuantity) {
                    quantity = maxQuantity;
                    $(this).val(quantity);
                    toastr.warning(`Quantité maximale: ${maxQuantity}`);
                }

                $(`input[name="items[${index}][quantity]"]`).val(quantity);
                calculateEditTotals();
            });

            // 8.2. Suppression d'article (édition)
            $(document).on('click', '.remove-edit-item', function() {
                const index = $(this).data('index');

                $(`input[name="items[${index}][quantity]"]`).val(0);
                $(`.edit-return-quantity[data-index="${index}"]`).val(0);
                calculateEditTotals();

                toastr.info('Article retiré du retour');
            });

            // =================================================================================
            // 9. GESTION DES ÉVÉNEMENTS - OUVERTURE MODAL ÉDITION
            // =================================================================================

            // 9.1. Ouverture du modal d'édition - VERSION CORRIGÉE
            // 9.1. Ouverture du modal d'édition - VERSION FINALE
            $(document).on('click', '.btn-edit', function(e) {
                e.preventDefault();

                const returnId = $(this).data('id');
                console.log('Ouverture modal édition pour retour ID:', returnId);

                // Remplir les champs de base directement depuis les data-attributes
                $('#edit_return_id').val(returnId);
                $('#edit_sale_id').val($(this).data('sale-id'));
                $('#edit_customer_id').val($(this).data('customer-id'));
                $('#edit_customer_name').val($(this).data('customer-name'));
                $('#edit_sale_info').val(`Vente #${$(this).data('sale-code')}`); // Utiliser le code

                // Charger TOUTES les données via AJAX (y compris les articles)
                loadSaleReturnForEdit(returnId);
            });

            // Nouvelle fonction pour charger les articles
            function loadSaleReturnItemsForEdit(returnId) {
                console.log('Chargement des articles pour le retour ID:', returnId);

                editReturnItemsTable.html(
                    '<tr><td colspan="7" class="text-center">Chargement des articles...</td></tr>');

                $.ajax({
                    url: `/salereturn/sale-return-details/${returnId}`,
                    method: 'GET',
                    success: function(response) {
                        console.log('Articles reçus:', response);
                        displayEditItems(response.sale_items, response.return_items);
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur chargement articles:', error);
                        toastr.error('Erreur lors du chargement des articles');
                        editReturnItemsTable.html(
                            '<tr><td colspan="7" class="text-center text-danger">Erreur de chargement</td></tr>'
                            );
                    }
                });
            }

            // =================================================================================
            // 10. CALCUL AUTOMATIQUE DES TOTAUX
            // =================================================================================

            // 10.1. Calcul automatique quand la taxe ou la remise change (ajout)
            taxInput.add(discountInput).on('input', calculateTotals);

            // 10.2. Calcul automatique quand la taxe ou la remise change (édition)
            $('#edit_tax, #edit_discount').on('input', calculateEditTotals);

            // 10.3. Empêcher la modification manuelle du montant reçu
            amountInput.on('focus', function() {
                $(this).blur();
                toastr.info('Le montant reçu est calculé automatiquement');
            });

            $('#edit_amount').on('focus', function() {
                $(this).blur();
                toastr.info('Le montant reçu est calculé automatiquement');
            });

            // =================================================================================
            // 11. SOUMISSION DES FORMULAIRES
            // =================================================================================

            // 11.1. Soumission du formulaire d'ajout
            $('#addSaleReturnForm').on('submit', function(e) {
                e.preventDefault();

                if (returnItems.length === 0) {
                    toastr.warning('Aucun article à retourner');
                    return;
                }

                const totalItems = returnItems.reduce((sum, item) => sum + item.quantity, 0);
                if (totalItems === 0) {
                    toastr.warning('Veuillez sélectionner au moins un article à retourner');
                    return;
                }

                $.post($(this).attr('action'), $(this).serialize())
                    .done(function(response) {
                        if (response.success) {
                            toastr.success(response.success);
                            setTimeout(() => location.reload(), 1500);
                        }
                    })
                    .fail(handleAjaxError);
            });


            // 11.2. Soumission du formulaire d'édition
            // 11.2. Soumission du formulaire d'édition - VERSION CORRIGÉE
            editForm.on('submit', function(e) {
                e.preventDefault();

                const formData = $(this).serialize();
                console.log('Données soumises:', formData);

                // Validation améliorée - customer_id est OPTIONNEL
                const totalItems = parseInt($('input[name="total_items"]').val()) || 0;
                const saleId = $('#edit_sale_id').val();

                if (!saleId) {
                    toastr.error('La vente associée est obligatoire');
                    return;
                }



                if (totalItems === 0) {
                    toastr.warning('Veuillez sélectionner au moins un article à retourner');
                    return;
                }

                // Désactiver le bouton pendant la soumission
                const submitBtn = $(this).find('button[type="submit"]');
                submitBtn.prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i> Mise à jour...');

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.success);
                            editModal.modal('hide');
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Erreur lors de la mise à jour';

                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMessage = xhr.responseJSON.error;
                        } else if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            errorMessage = Object.values(errors).flat().join('<br>');
                        }

                        toastr.error(errorMessage);
                        console.error('Erreur soumission:', xhr.responseText);
                    },
                    complete: function() {
                        // Réactiver le bouton
                        submitBtn.prop('disabled', false).html('Mettre à jour');
                    }
                });
            });

            // =================================================================================
            // 12. SUPPRESSION DES RETOURS DE VENTE
            // =================================================================================

            // 12.1. Suppression d'un retour de vente
            $(document).on('click', '.delete-saleReturn', function() {
                let returnId = $(this).data('id');

                Swal.fire({
                    title: 'Confirmation',
                    text: "Voulez-vous vraiment supprimer ce retour de vente ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.salereturn.del') }}",
                            method: 'POST',
                            data: {
                                id: returnId,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                Swal.fire('Supprimé', response.success, 'success');
                                setTimeout(() => {
                                    location.reload();
                                }, 1000);
                            },
                            error: function(xhr) {
                                let errorMsg = xhr.responseJSON?.error ||
                                    'Erreur inconnue';
                                Swal.fire('Erreur', errorMsg, 'error');
                            }
                        });
                    }
                });
            });

            // =================================================================================
            // 13. NETTOYAGE DES MODALS
            // =================================================================================

            // 13.1. Nettoyage du modal d'édition à la fermeture
            editModal.on('hidden.bs.modal', function() {
                editForm[0].reset();
                editReturnItemsTable.empty();
                editItemsContainer.empty();
                $('#edit_return_id').val('');
                editReturnItems = [];
            });

            // =================================================================================
            // 14. FONCTIONS UTILITAIRES
            // =================================================================================

            // 14.1. Gestion des erreurs AJAX
            function handleAjaxError(xhr, status, error) {
                console.error("AJAX Error:", xhr.responseText);
                let msg = 'Une erreur est survenue.';

                if (xhr.responseJSON && xhr.responseJSON.error) {
                    msg = xhr.responseJSON.error;
                } else if (xhr.responseJSON && typeof xhr.responseJSON === 'object') {
                    msg = Object.values(xhr.responseJSON).join('<br>');
                } else if (xhr.status === 422 && xhr.responseText) {
                    try {
                        const json = JSON.parse(xhr.responseText);
                        if (json.errors) {
                            msg = Object.values(json.errors).flat().join('<br>');
                        }
                    } catch (e) {
                        msg = xhr.responseText;
                    }
                }

                toastr.error(msg);
            }

            // =================================================================================
            // 15. INITIALISATION DATATABLE
            // =================================================================================

            // 15.1. Configuration DataTable
            var table = $('#table').DataTable({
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
                    targets: 7,
                    type: 'date-eu',
                    render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return data;
                        }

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
                    $('.dataTables_filter input').css('padding-left', '');
                }
            });

            // =================================================================================
            // 16. TOASTR MESSAGES INITIALES
            // =================================================================================

            @if (session('success'))
                toastr.success('{{ session('success') }}');
            @endif

            @if (session('error'))
                toastr.error('{{ session('error') }}');
            @endif

            // =================================================================================
            // 17. FONCTIONS DE DÉBOGAGE
            // =================================================================================

            // 17.1. Test manuel du modal d'édition
            window.testEditModal = function(returnId) {
                console.log('Test du modal d\'édition pour retour ID:', returnId);
                loadSaleReturnForEdit(returnId);
            };

            // 17.2. Affichage des données actuelles
            window.showCurrentData = function() {
                console.log('Return Items (Ajout):', returnItems);
                console.log('Edit Return Items (Édition):', editReturnItems);
            };

            console.log('JavaScript des retours de vente chargé avec succès');
        });

        // 17.3. Test de débogage des données - VERSION AMÉLIORÉE
        window.debugEditData = function(returnId) {
            console.log('=== DÉBOGAGE ÉDITION ===');
            $.get(`/salereturn/sale-return-details/${returnId}`, function(response) {
                console.log('Réponse complète:', response);
                console.log('Sale Return:', response.sale_return);
                console.log('Sale ID:', response.sale_return.sale_id);
                console.log('Customer ID:', response.sale_return.customer_id);
                console.log('Customer est null?:', response.sale_return.customer_id === null);
                console.log('Customer object:', response.sale_return.customer);
                console.log('Total Items:', response.sale_return.total_items);
                console.log('Sale Items:', response.sale_items);
                console.log('Return Items:', response.return_items);

                // Vérifier si les articles ont des quantités > 0
                const itemsWithQuantity = response.sale_items.filter(item => {
                    const returnItem = response.return_items.find(ri => ri.product_id === item
                        .product_id);
                    return returnItem && returnItem.quantity > 0;
                });
                console.log('Articles avec quantités retournées:', itemsWithQuantity);

            }).fail(function(xhr) {
                console.error('Erreur API:', xhr.responseText);
            });
        };
    </script>
@endsection
