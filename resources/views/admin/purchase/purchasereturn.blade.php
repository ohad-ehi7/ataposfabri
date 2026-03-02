@extends('admin.layouts.app')

@section('style')
<!-- Inclure les mêmes styles que pour purchase.blade.php -->
<link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/selectize.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/selectize.css') }}">

<style>
    /* Styles similaires à purchase.blade.php */
    body {
        font-family: 'Lato', sans-serif;
    }

    .status-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-weight: bold;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .status-approved {
        background-color: #d4edda;
        color: #155724;
    }

    .status-rejected {
        background-color: #f8d7da;
        color: #721c24;
    }

    .payment-paid {
        background-color: #d4edda;
        color: #155724;
    }

    .payment-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .payment-cancelled {
        background-color: #f8d7da;
        color: #721c24;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
    }

    .bg-warning {
        background-color: #ffc107;
        color: #000;
    }

    .bg-success {
        background-color: #28a745;
        color: #fff;
    }

    .bg-danger {
        background-color: #dc3545;
        color: #fff;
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
    <h1>{{ __('page.Purchase Return') }}</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
            <li class="breadcrumb-item active">{{ __('page.Purchase Return') }}</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row mb-3">
        <div class="col-md-12 text-end">
            <a href="{{ route('admin.purchase.purchasereturnadd') }}" class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#purchaseReturnAdd">
                <i class="bi bi-plus"></i>
                <span>{{ __('page.Add Purchase Return') }}</span>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ __('page.List Of Returns') }}<i style="cursor: pointer; color: orange"
                            class="fas fa-sync" title="{{ __('page.Refresh table') }}" onclick="location.reload()"></i></h5>

                    <div class="row">
                        <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
                                <!-- Le champ de recherche DataTables sera inséré ici par JavaScript -->
                            </div>

                        <div class="col-md-6 mt-4 mb-4 text-end">
                            <button id="exportPdf" class="btn btn-sm btn-outline-danger"><i
                                    class="bi bi-file-earmark-pdf"></i> PDF</button>
                            <button id="exportExcel" class="btn btn-sm btn-outline-success"><i
                                    class="bi bi-file-earmark-excel"></i>XLSX</button>
                            <button id="print" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i>
                                PRINT</button>

                            &nbsp;&nbsp;&nbsp;
                            <!-- - tooltip using as help for deleting & editing shift(s) -->
                            <span style="background-color: transparent; border: none; margin-bottom: 60px;">
                                <i style="color: white; background-color: rgb(36, 76, 122); border-radius: 50%; padding: 5px; cursor: pointer;"
                                    data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true"
                                    title="{{ __('page.≻ Double click on a row to EDIT it <br> ≻ Right click on a row to DELETE it') }}"><span
                                        class="fst-italic">{{ __('page.help!') }}</span></i>
                            </span>
                        </div>
                    </div>

                    <input type="hidden" id="table-title" value="{{ __('page.List Of Purchase Returns') }}">

                    <div style="overflow-x: auto;">
                        <table class="dataTable table-striped table-hover dt-responsive nowrap" style="width:100%">
                            <thead>
                                <tr class="fs-6">
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Code') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Supplier') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Product') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Purchase') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Quantity') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Unit Cost') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Total Cost') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Return Date') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Reason') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Status') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Payment Method') }}</th>
                                    <th
                                        style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                        {{ __('page.Date') }}</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($allPurchaseReturns as $purchaseReturn)
                                <tr style="cursor: pointer;" class="fs-6 tb-row" data-id="{{ $purchaseReturn->id }}"
                                    data-quantity="{{ $purchaseReturn->quantity }}"
                                    data-unit-cost="{{ $purchaseReturn->unit_cost }}"
                                    data-total-cost="{{ $purchaseReturn->total_cost }}"
                                    data-return-date="{{ \Carbon\Carbon::parse($purchaseReturn->return_date)->format('Y-m-d') }}"
                                    data-reason="{{ $purchaseReturn->reason }}"
                                    data-status="{{ $purchaseReturn->status }}"
                                    data-payment-method="{{ $purchaseReturn->payment_method }}"
                                    data-supplier-id="{{ $purchaseReturn->supplier_id }}"
                                    data-product-id="{{ $purchaseReturn->product_id }}">
                                    <td>{{ $purchaseReturn->purchasereturn_code }}</td>
                                    <td>{{ $purchaseReturn->supplier->fullname }}</td>
                                    <td>{{ $purchaseReturn->product->product_name }}</td>
                                    <td>
                                        #{{ $purchaseReturn->purchase->id }}
                                        ({{ $purchaseReturn->purchase->created_at->format('d M Y') }})
                                        -
                                        {{ $purchaseReturn->purchase->product->product_name }}
                                    </td>
                                    <td>{{ number_format($purchaseReturn->quantity, 2) }}</td>
                                    <td>{{ number_format($purchaseReturn->unit_cost, 2) }} </td>
                                    <td>{{ number_format($purchaseReturn->total_cost, 2) }} </td>
                                    <td>{{ \Carbon\Carbon::parse($purchaseReturn->return_date)->format('Y-m-d') }}</td>
                                    <td>{{ $purchaseReturn->reason ?? __('page.N/A') }}</td>
                                    <td>
                                        @if ($purchaseReturn->status === 'pending')
                                        <span class="badge bg-warning">{{ __('page.Pending') }}</span>
                                        @elseif($purchaseReturn->status === 'approved')
                                        <span class="badge bg-success">{{ __('page.Approved') }}</span>
                                        @else
                                        <span class="badge bg-danger">{{ __('page.Rejected') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($purchaseReturn->payment_method === 'cash')
                                        <span class="badge bg-primary">{{ __('page.Cash') }}</span>
                                        @else
                                        <span class="badge bg-info">{{ __('page.Credit') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $purchaseReturn->created_at->format('d F Y - h:i A') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Add Purchase Return Modal -->
    <div class="modal fade" id="purchaseReturnAdd" tabindex="-1" aria-labelledby="purchaseReturnAddLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="purchaseReturnAddLabel" style="margin: 0;">
                        {{ __('page.Add Purchase Return') }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.purchase.purchasereturnadd') }}" method="POST" id="addPurchaseReturnForm">
                    @csrf

                    <div class="modal-body">
                        <!-- Purchases Selection -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-3">
                            <select
                                id="purchase_id" class="selectize" name="purchase_id" required>
                                <option value="" disabled selected>{{ __('page.Select Purchase') }}</option>
                                @foreach ($allPurchase as $purchase)
                                <option value="{{ $purchase->id }}" data-product-id="{{ $purchase->product_id }}"
                                    data-supplier-id="{{ $purchase->supplier_id }}"
                                    data-unit-cost="{{ $purchase->unit_cost }}">
                                    {{ __('page.Purchase') }} #{{ $purchase->id }} - {{ $purchase->product->product_name }}
                                    ({{ $purchase->quantity }})
                                </option>
                                @endforeach
                            </select>
                            <div
                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                &#9662;</div>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                for="purchase_id">{{ __('page.Purchase') }}<span class="text-danger">*</span></label>
                        </div>

                        <!-- Supplier (auto-filled) -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="text" id="supplier_name" readonly>
                            <input type="hidden" id="supplier_id" name="supplier_id">
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="supplier_name">{{ __('page.Supplier') }}</label>
                        </div>

                        <!-- Product (auto-filled) -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="text" id="product_name" readonly>
                            <input type="hidden" id="product_id" name="product_id">
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="product_name">{{ __('page.Product') }}</label>
                        </div>

                        <!-- Quantity -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="number" id="quantity" name="quantity" placeholder="{{ __('page.Enter quantity') }}" required>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="quantity">{{ __('page.Quantity') }}<span class="text-danger">*</span></label>
                            <small id="maxQuantityHelp" class="form-text text-muted"></small>
                        </div>

                        <!-- Unit Cost -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="number" step="0.01" id="unit_cost" name="unit_cost" placeholder="{{ __('page.Enter unit cost') }}"
                                required>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="unit_cost">{{ __('page.Unit Cost') }}<span class="text-danger">*</span></label>
                        </div>

                        <!-- Total Cost (auto-calculated) -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="number" step="0.01" id="total_cost" name="total_cost" readonly>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="total_cost">{{ __('page.Total Cost') }}</label>
                        </div>

                        <!-- Return Date -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="date" id="return_date" name="return_date" required>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="return_date">{{ __('page.Return Date') }}<span class="text-danger">*</span></label>
                        </div>

                        <!-- Status -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <select
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                id="status" name="status" required>
                                <option value="" disabled selected>{{ __('page.Select Status') }}</option>
                                <option value="pending">{{ __('page.Pending') }}</option>
                                <option value="approved">{{ __('page.Approved') }}</option>
                                <option value="rejected">{{ __('page.Rejected') }}</option>
                            </select>
                            <div
                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                &#9662;</div>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                for="status">{{ __('page.Status') }}<span class="text-danger">*</span></label>
                        </div>

                        <!-- Payment Method -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <select
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                id="payment_method" name="payment_method" required>
                                <option value="" disabled selected>{{ __('page.Select Payment Method') }}</option>
                                <option value="cash">{{ __('page.Cash') }}</option>
                                <option value="credit">{{ __('page.Credit') }}</option>
                            </select>
                            <div
                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                &#9662;</div>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                for="payment_method">{{ __('page.Payment Method') }}<span class="text-danger">*</span></label>
                        </div>

                        <!-- Reason -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <textarea
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                id="reason" name="reason" placeholder="{{ __('page.Enter reason') }}"></textarea>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="reason">{{ __('page.Reason') }}</label>
                        </div>

                        <!-- Error Messages -->
                        <small id="errorPurchaseReturnAdd" class="form-text text-danger"></small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                            style="border-radius: 5px;">{{ __('page.Cancel') }}</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 5px;">{{ __('page.Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Purchase Return Modal -->
    <div class="modal fade" id="purchaseReturnEdit" tabindex="-1" aria-labelledby="purchaseReturnEditLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="purchaseReturnEditLabel" style="margin: 0;">
                        {{ __('page.Edit Purchase Return') }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.purchase.purchasereturnupdate') }}" method="POST"
                    id="editPurchaseReturnForm">
                    @csrf
                    <input type="hidden" id="edit_id" name="id">
                    <!-- AJOUT DE CES CHAMPS CACHÉS -->
                    <input type="hidden" id="edit_supplier_id" name="supplier_id">
                    <input type="hidden" id="edit_product_id" name="product_id">
                    <input type="hidden" id="edit_purchase_id" name="purchase_id">
                    <input type="hidden" id="edit_unit_cost_hidden" name="unit_cost">
                    <div class="modal-body">
                        <!-- Purchase Info (readonly) -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="text" id="edit_purchase_info" readonly>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="edit_purchase_info">{{ __('page.Purchase') }}</label>
                        </div>

                        <!-- Supplier (readonly) -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="text" id="edit_supplier_name" readonly>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="edit_supplier_name">{{ __('page.Supplier') }}</label>
                        </div>

                        <!-- Product (readonly) -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="text" id="edit_product_name" readonly>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="edit_product_name">{{ __('page.Product') }}</label>
                        </div>

                        <!-- Quantity -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="number" id="edit_quantity" name="quantity" required>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="edit_quantity">{{ __('page.Quantity') }}<span class="text-danger">*</span></label>
                        </div>

                        <!-- Unit Cost (readonly) -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="number" step="0.01" id="edit_unit_cost" readonly>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="edit_unit_cost">{{ __('page.Unit Cost') }}</label>
                        </div>

                        <!-- Total Cost (auto-calculated) -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="number" step="0.01" id="edit_total_cost" name="total_cost" readonly>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="edit_total_cost">{{ __('page.Total Cost') }}</label>
                        </div>

                        <!-- Return Date -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <input
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                type="date" id="edit_return_date" name="return_date" required>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="edit_return_date">{{ __('page.Return Date') }}<span class="text-danger">*</span></label>
                        </div>

                        <!-- Status -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <select
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                id="edit_status" name="status" required>
                                <option value="pending">{{ __('page.Pending') }}</option>
                                <option value="approved">{{ __('page.Approved') }}</option>
                                <option value="rejected">{{ __('page.Rejected') }}</option>
                            </select>
                            <div
                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                &#9662;</div>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                for="edit_status">{{ __('page.Status') }}<span class="text-danger">*</span></label>
                        </div>

                        <!-- Payment Method -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <select
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                id="edit_payment_method" name="payment_method" required>
                                <option value="cash">{{ __('page.Cash') }}</option>
                                <option value="credit">{{ __('page.Credit') }}</option>
                            </select>
                            <div
                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                &#9662;</div>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                for="edit_payment_method">{{ __('page.Payment Method') }}<span class="text-danger">*</span></label>
                        </div>

                        <!-- Reason -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <textarea
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                id="edit_reason" name="reason" placeholder="{{ __('page.Enter reason') }}"></textarea>
                            <label
                                style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                for="edit_reason">{{ __('page.Reason') }}</label>
                        </div>

                        <!-- Error Messages -->
                        <small id="errorPurchaseReturnEdit" class="form-text text-danger"></small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                            style="border-radius: 5px;">{{ __('page.Cancel') }}</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 5px;">{{ __('page.Update') }}</button>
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
<script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
<script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>
<script src="{{ asset('assets/js/admin/purchaseReturn.js') }}"></script>

<script>
    // -----------------------  DISPLAY TOASTR MESSAGE
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        // Variable pour l'URL
let deletePurchaseReturnUrl = "{{ route('admin.purchaseReturn.delete', ['purchaseReturn' => ':id']) }}";
</script>
@endsection