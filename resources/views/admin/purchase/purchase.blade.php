@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/selectize.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/selectize.css') }}">

    <style>
        body {
            font-family: 'Lato', sans-serif;
        }

        tfoot tr {
            border-radius: 0 0 10px 10px;
            overflow: hidden;
        }

        .total-badge {
            transition: transform 0.2s ease;
        }

        .total-badge:hover {
            transform: translateX(5px);
        }

        tfoot td {
            border-top: 2px solid #3b3c3d74 !important;
            vertical-align: middle;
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
        <h1>{{ __('page.Purchase') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Purchase') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row mb-3">

            <div class="col-md-12 text-end">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#purchaseAdd"><i
                        class="bi bi-plus"></i>
                    <span>{{ __('page.Add Purchase') }}</span>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.List Of Purchase') }}<i style="cursor: pointer; color: orange"
                                class="fas fa-sync" title="Refresh table" onclick="location.reload()"></i></h5>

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

                        <!-- -set a title to rename the title of exporting form (PDF, )- -->
                        <input type="hidden" id="table-title" value="List Of Purchases">

                        <div style="overflow-x: auto;">
                            <table
                                style="border-collapse: collapse;	width: 100%; max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
                                class="table-striped table-hover dt-responsive nowrap dataTable" style="width:100%">
                                <thead>
                                    <tr class="fs-6">
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Supplier') }}
                                        </th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Product Name') }}
                                        </th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Quantity') }}
                                        </th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Currency') }}
                                        </th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Unit Cost') }}
                                        </th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Total Cost') }}
                                        </th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Due_date') }}
                                        </th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.type_purchase') }}
                                        </th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Payment Status') }}
                                        </th>

                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center"> {{ __('page.Date Added') }} </th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center"> {{ __('page.Action') }} </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($allPurchases as $purchase)
                                        <tr style="cursor: pointer;" class="fs-6 tb-row" data-id="{{ $purchase->id }}"
                                            data-product="{{ $purchase->product_id }}"
                                            data-supplier="{{ $purchase->supplier_id }}"
                                            data-quantity="{{ $purchase->quantity }}"
                                            data-currency="{{ $purchase->currency_id }}"
                                            data-unit_cost="{{ $purchase->unit_cost }}"
                                            data-total_cost="{{ $purchase->total_cost }}"
                                            data-due_date="{{ \Carbon\Carbon::parse($purchase->due_date)->format('Y-m-d') }}"
                                            data-type_purchase="{{ $purchase->type_purchase }}"
                                            data-is_paid="{{ $purchase->is_paid }}">

                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                data-fullname="{{ $purchase->supplier->fullname }}"
                                                title="{{ $purchase->supplier->fullname }}">
                                                @php
                                                    $names = explode(' ', $purchase->supplier->fullname);
                                                    $abbreviated = $names[0];
                                                    if (count($names) > 1) {
                                                        $abbreviated .=
                                                            ' ' .
                                                            strtoupper(substr($names[count($names) - 1], 0, 1)) .
                                                            '.';
                                                    }
                                                @endphp
                                                {{ $abbreviated }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $purchase->product->product_name }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ number_format($purchase->quantity, 2) }}
                                            </td>
                                            <td>{{ $purchase->currency->currency_abbrv ?? 'N/A' }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ number_format($purchase->unit_cost, 2) }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ number_format($purchase->total_cost, 2) }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                @if ($purchase->type_purchase == 1)
                                                    -------------------
                                                @else
                                                    {{ \Carbon\Carbon::parse($purchase->due_date)->format('Y-m-d') }}
                                                @endif
                                            </td>

                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">
                                                <span
                                                    class="badge {{ $purchase->type_purchase == 1 ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $purchase->type_purchase == 1 ? 'CASH' : 'CREDIT' }}
                                                </span>
                                            </td>
                                            <!-- Nouvelle colonne Statut Paiement -->
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">
                                                @if ($purchase->type_purchase == 1)
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle"></i> Payé
                                                    </span>
                                                @else
                                                    @if ($purchase->is_paid == 1)
                                                        <span class="badge bg-success payment-status"
                                                            data-id="{{ $purchase->id }}" style="cursor: default;">
                                                            <i class="bi bi-check-circle"></i> Payé
                                                        </span>
                                                    @else
                                                        <span class="badge bg-danger payment-status"
                                                            data-id="{{ $purchase->id }}" style="cursor: pointer;"
                                                            onclick="markAsPaid({{ $purchase->id }})">
                                                            <i class="bi bi-x-circle"></i> Non Payé
                                                        </span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">
                                                {{ date('d F Y - h:i A', strtotime($purchase->created_at)) }}
                                            </td>

                                            <td class="text-center">
                                                <a href="javascript:void(0);" class="btn-receipt" data-bs-toggle="modal"
                                                    data-bs-target="#supplierInvoiceModal"
                                                    data-fullname="{{ $purchase->supplier->fullname }}"
                                                    data-phone="{{ $purchase->supplier->phone }}"
                                                    data-email="{{ $purchase->supplier->email }}"
                                                    data-adr="{{ $purchase->supplier->address }}"
                                                    data-date="{{ now()->format('Y-m-d') }}"
                                                    data-product="{{ $purchase->product->product_name }}"
                                                    data-unit_cost="{{ $purchase->unit_cost }}"
                                                    data-quantity="{{ $purchase->quantity }}"
                                                    data-total_cost="{{ $purchase->total_cost }}">
                                                    <i class="bi bi-printer" title="Print Invoice"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach


                                </tbody>
                                <tfoot>
    @foreach ($currencies as $currency)
        @php
            $total = $totalsByCurrency[$currency->currency_abbrv] ?? 0;
            $cash = $cashByCurrency[$currency->currency_abbrv] ?? 0;
            $credit = $creditByCurrency[$currency->currency_abbrv] ?? 0;
            $creditUnpaid = $creditUnpaidByCurrency[$currency->currency_abbrv] ?? 0;
        @endphp

        @if ($total > 0 || $cash > 0 || $credit > 0)
            <tr style="background: linear-gradient(45deg, #f8f9fa, #e9ecef); border-top: 2px solid #3b3c3d74;">
                <!-- TOTAL GÉNÉRAL -->
                <td colspan="6" style="text-align: right; padding: 15px 20px; font-size: 1.1em; color: #2c3e50;">
                    🧾 {{ __('page.TOTAL GÉNÉRAL') }} ({{ $currency->currency_abbrv }}) :
                </td>
                <td style="padding: 15px 20px; font-size: 1.2em; color: #34495e; font-weight: 800;">
                    {{ number_format($total, 2) }} {{ $currency->currency_abbrv }}
                </td>
                
                <!-- DÉTAILS DES TOTAUX (CASH, CREDIT, UNPAID) -->
                <td colspan="4" style="padding: 15px 20px; text-align: center; vertical-align: middle;">
                    <div style="display: inline-block; text-align: left;">
                        <div class="total-badge" style="margin-bottom: 8px;">
                            <i class="fas fa-money-bill-wave" style="color: #27ae60; margin-right: 8px;"></i>
                            <span style="background: #27ae6020; padding: 6px 12px; border-radius: 20px; color: #27ae60;">
                                {{ number_format($cash, 2) }} {{ $currency->currency_abbrv }} {{ __('page.CASH') }}
                            </span>
                        </div>
                        <div class="total-badge" style="margin-bottom: 8px;">
                            <i class="fas fa-credit-card" style="color: #3498db; margin-right: 8px;"></i>
                            <span style="background: #3498db20; padding: 6px 12px; border-radius: 20px; color: #3498db;">
                                {{ number_format($credit, 2) }} {{ $currency->currency_abbrv }} {{ __('page.CREDIT') }}
                            </span>
                        </div>
                        <div class="total-badge">
                            <i class="fas fa-exclamation-triangle" style="color: #e74c3c; margin-right: 8px;"></i>
                            <span style="background: #e74c3c20; padding: 6px 12px; border-radius: 20px; color: #e74c3c;">
                                {{ number_format($creditUnpaid, 2) }} {{ $currency->currency_abbrv }} {{ __('page.UNPAID CREDIT') }}
                            </span>
                        </div>
                    </div>
                </td>
                
                <!-- SUPPRIMER CETTE CELLULE VIDE (était en colonne 11) -->
                <!-- <td style="background-color: #f8f9fa;"></td> -->
            </tr>
        @endif
    @endforeach
</tfoot>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        </div>

        <!-- Add Purchase Modal HTML -->
        <div class="modal fade" id="purchaseAdd" tabindex="-1" aria-labelledby="purchaseAddLabel" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
                <div class="modal-content"
                    style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-bold text-grey" id="purchaseAddLabel" style="margin: 0;">
                            {{ __('page.Add Purchase') }}</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.purchase.add') }}" method="POST" @submit.prevent="handleSubmit">
                        @csrf
                        <div class="modal-body">
                            <!-- Supplier Selection -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2">
                                <select
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                    id="supplier-id" class="selectize" name="supplier_id" required>
                                    <option value="" disabled selected>Select Supplier</option>
                                    @foreach ($allSuppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->fullname }}</option>
                                    @endforeach
                                </select>
                                <div
                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                    &#9662;</div>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                    for="supplier-id">Supplier<span class="text-danger">*</span></label>
                            </div>

                            <!-- Product Selection -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <select
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                    id="product_id" class="selectize" name="product_id" required>
                                    <option value="" disabled selected>Select Product</option>
                                    @foreach ($allProducts as $product)
                                        <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                    @endforeach
                                </select>
                                <div
                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                    &#9662;</div>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                    for="product-id">Product<span class="text-danger">*</span></label>
                            </div>
                            <!-- Currency Selection -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <select
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                    id="currency_id" name="currency_id" class="selectize" required>
                                    <option value="" disabled selected>Select Currency</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->currency_abbrv }}
                                            ({{ $currency->currency_name }})
                                        </option>
                                    @endforeach
                                </select>
                                <div
                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                    &#9662;</div>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                    for="currency_id">Currency<span class="text-danger">*</span></label>
                            </div>

                            <!-- Quantity -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <input
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                    type="number" id="quantity" name="quantity" placeholder="Enter quantity" required
                                    autocomplete="off">
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                    for="quantity">Quantity<span class="text-danger">*</span></label>

                                <!-- Ajoutez cette ligne pour afficher le stock -->
                                <small id="maxQuantityHelp" class="form-text text-muted"
                                    style="margin-top: 5px; display: block;"></small>
                            </div>


                            <!-- Unit Cost -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <input
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                    type="number" step="0.01" id="unit-cost" name="unit_cost"
                                    placeholder="Enter unit cost" required>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                    for="unit-cost">Unit Cost<span class="text-danger">*</span></label>
                            </div>
                            <!-- Payment Type -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <select
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                    id="payment-type" name="type_purchase" required>
                                    <option value="" disabled selected>Select Payment Type</option>
                                    <option value="1">Cash</option>
                                    <option value="2">Credit</option>
                                </select>
                                <div
                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                    &#9662;</div>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                    for="payment-type">Payment Type<span class="text-danger">*</span></label>
                            </div>
                            <!-- Due Date -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <input
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                    type="date" id="due-date" name="due_date">
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                    for="due-date">Due Date<span class="text-danger">*</span></label>
                            </div>



                            <!-- Error Messages -->
                            <small id="errorPurchaseAdd" class="form-text text-danger"></small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                                style="border-radius: 5px;">Cancel</button>
                            <button type="submit" class="btn btn-primary" style="border-radius: 5px;">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Purchase Modal -->
        <div class="modal fade" id="purchaseEdit" tabindex="-1" aria-labelledby="purchaseEditLabel" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
                <div class="modal-content"
                    style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 fw-bold text-grey" id="purchaseEditLabel" style="margin: 0;">Edit
                            Purchase</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editPurchaseForm" method="POST" action="{{ route('admin.purchases.update') }}">
                        @csrf

                        <input type="hidden" name="purchase_id" id="edit_purchase_id"> <!-- ID corrigé -->
                        <div class="modal-body">

                            <!-- Supplier Selection -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2">
                                <select
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                    id="edit_supplier-id" class="selectize" name="supplier_id" required>

                                    <option value="" disabled selected>Select Supplier</option>
                                    @foreach ($allSuppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->fullname }}</option>
                                    @endforeach
                                </select>
                                <div
                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                    &#9662;</div>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                    for="supplier-id">Supplier<span class="text-danger">*</span></label>
                            </div>

                            <!-- Product Selection -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <select
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                    id="edit_product_id" class="selectize" name="product_id" required>
                                    <option value="" disabled selected>Select Product</option>
                                    @foreach ($allProducts as $product)
                                        <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                    @endforeach
                                </select>
                                <div
                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                    &#9662;</div>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                    for="product-id">Product<span class="text-danger">*</span></label>
                            </div>

                            <!-- Currency Selection -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <select
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                    id="edit_currency_id" name="currency_id" class="selectize" required>
                                    <option value="" disabled selected>Select Currency</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->currency_abbrv }}
                                            ({{ $currency->currency_name }})
                                        </option>
                                    @endforeach
                                </select>
                                <div
                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                    &#9662;</div>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                    for="edit_currency_id">Currency<span class="text-danger">*</span></label>
                            </div>
                            <!-- Quantity -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <input
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                    type="number" id="edit_quantity" name="quantity" placeholder="Enter quantity"
                                    required>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                    for="quantity">Quantity<span class="text-danger">*</span></label>
                            </div>

                            <!-- Unit Cost -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <input
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                    type="number" step="0.01" id="edit_unit-cost" name="unit_cost"
                                    placeholder="Enter unit cost" required>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                    for="unit-cost">Unit Cost<span class="text-danger">*</span></label>
                            </div>
                            <!-- Payment Type -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <select
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                    id="edit_payment-type" name="type_purchase" required>
                                    <option value="" disabled selected>Select Payment Type</option>
                                    <option value="1">Cash</option>
                                    <option value="2">Credit</option>
                                </select>
                                <div
                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                    &#9662;</div>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                    for="payment-type">Payment Type<span class="text-danger">*</span></label>
                            </div>
                            <!-- Due Date -->
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                                <input
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                    type="date" id="edit_due-date" name="due_date">
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                    for="due-date">Due Date<span class="text-danger">*</span></label>
                            </div>



                            <!-- Error Messages -->
                            <small id="errorPurchaseAdd" class="form-text text-danger"></small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                                style="border-radius: 5px;">Cancel</button>
                            <button type="submit" class="btn btn-primary" style="border-radius: 5px;">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>



        <!-- Modal Invoice Supplier -->
        <div class="modal fade" id="supplierInvoiceModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" style="max-width: 900px;">
                <div class="modal-content shadow-lg">
                    <div class="modal-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="modal-title m-0">Invoice</h5>
                        <div>
                            <button type="button" class="btn btn-danger btn-sm me-2" onclick="printInvoice()">
                                <i class="bi bi-printer"></i> Print
                            </button>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                    </div>

                    <div class="modal-body" id="invoiceContent">
                        <!-- Header with supplier info and date -->
                        <div class="row">
                            <!-- Colonne 1 -->
                            <div class="col-md-12">
                                <div class="text-end">
                                    <h6><strong>Invoice Date:</strong> <span id="inv_date" class="fw-bold"></span></h6>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <div class="row">
                                <!-- Colonne 1 -->
                                <div class="col-md-6">
                                    <h6><strong>Supplier:</strong> <span id="inv_supplier"></span></h6>
                                    <h6><strong>Phone:</strong> <span id="inv_phone"></span></h6>
                                </div>
                                <div class="row">
                                    <!-- Colonne 1 -->
                                    <div class="col-md-6">
                                        <h6><strong>Email:</strong> <span id="inv_email"></span></h6>
                                        <h6><strong>Address:</strong> <span id="inv_address"></span></h6>
                                    </div>


                                </div>

                                <!-- Table -->
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-success">
                                            <tr>
                                                <th class="text-start">Item</th>
                                                <th class="text-end">Price</th>
                                                <th class="text-end">Qty</th>
                                                <th class="text-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody id="invoice_items">
                                            <!-- Row inserted by JS -->
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="3" class="text-end">Total</th>
                                                <th class="text-end" id="inv_total"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


    </section>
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
    <script src="{{ asset('assets/js/admin/purchase.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>

    <script>
        // -----------------------  DISPLAY TOASTR MESSAGE
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif



        // --------------- setting up the url in a variable, cuz it wont work directly in the shift.js

        // Nouveau code corrigé
        let deletepurchaseUrl = "{{ route('admin.purchase.delete', ['purchase' => ':id']) }}";



        document.querySelectorAll('.btn-receipt').forEach(btn => {
            btn.addEventListener('click', function() {
                // Récupérer infos fournisseur
                document.getElementById('inv_supplier').textContent = this.dataset.fullname;
                document.getElementById('inv_phone').textContent = this.dataset.phone;
                document.getElementById('inv_email').textContent = this.dataset.email;
                document.getElementById('inv_address').textContent = this.dataset.adr;
                document.getElementById('inv_date').textContent = this.dataset.date;

                // Récupérer produit
                const tbody = document.getElementById('invoice_items');
                tbody.innerHTML = '';

                const subtotal = parseFloat(this.dataset.unit_cost) * parseFloat(this.dataset.quantity);

                tbody.innerHTML = `
            <tr>
                <td class="text-start">${this.dataset.product}</td>
                <td class="text-end">${parseFloat(this.dataset.unit_cost).toFixed(2)}</td>
                <td class="text-end">${this.dataset.quantity}</td>
                <td class="text-end">${subtotal.toFixed(2)}</td>
            </tr>
        `;

                // Total
                document.getElementById('inv_total').textContent = subtotal.toFixed(2);
            });
        });

        function printInvoice() {
            const printContents = document.getElementById('invoiceContent').innerHTML;
            const originalTitle = document.title;
            const win = window.open('', '', 'width=900,height=650');

            win.document.write(`
        <html>
            <head>
                <title>Invoice - ${document.getElementById('inv_supplier').textContent}</title>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
                <style>
                    body { padding: 20px; }
                    .table { margin-top: 20px; }
                    .table-success { background-color: #d1e7dd; }
                    h6 { margin-bottom: 8px; }
                    .text-end { text-align: right; }
                    .text-start { text-align: left; }
                </style>
            </head>
            <body>
                <div class="container-fluid">
                    <div class="d-flex justify-content-between mb-4">
                        <h2 class="text-success">Invoice</h2>

                    </div>
                    ${printContents}
                </div>
            </body>
        </html>
    `);
            win.document.close();
            win.focus();
            setTimeout(() => {
                win.print();
                win.close();
            }, 500);
        }
    </script>
@endsection
