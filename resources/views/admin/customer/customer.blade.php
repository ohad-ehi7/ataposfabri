@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
    <style>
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

        /* Correction du z-index pour les modals */
        .modal {
            z-index: 1060;
        }

        .modal-backdrop {
            z-index: 1050;
        }

        /* Assurer que le modal de paiement a un z-index plus élevé */
        #paymentModal {
            z-index: 1070 !important;
        }

        #paymentModal .modal-dialog {
            z-index: 1071;
        }

        /* Style pour les boutons de statut */
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        /* Ajoutez ceci dans votre section style */
        #customerDetails .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom: none;
        }

        #customerDetails .modal-title {
            font-weight: 600;
            font-size: 1.25rem;
        }

        .search-export-container {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
        }

        .search-box {
            position: relative;
        }

        .search-box .form-control {
            padding-left: 40px;
            border: 2px solid #e9ecef;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .search-box .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 5;
        }

        .export-buttons .btn {
            margin-left: 8px;
            border-radius: 6px;
            font-weight: 500;
        }

        .customer-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .summary-item {
            text-align: center;
            padding: 10px;
        }

        .summary-item .value {
            font-size: 1.5rem;
            font-weight: 600;
            display: block;
        }

        .summary-item .label {
            font-size: 0.875rem;
            opacity: 0.9;
        }
    </style>
@endsection
@section('content')
    <div class="pagetitle">
        <h1>{{ __('page.Customer') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Customer') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row mb-3">
            <div class="col-md-12 text-end">
                <a data-bs-toggle="modal" data-bs-target="#customerAdd" class="btn btn-success"><i class="bi bi-plus"></i>
                    <span>{{ __('page.Add Customer') }}</span></a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.List Of Customers ') }} <i style="cursor: pointer; color: orange"
                                class="fas fa-sync" title="Refresh table" onclick="location.reload()"></i> </h5>

                        <div class="row">
                            <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
                                <!-- Le champ de recherche DataTables sera inséré ici par JavaScript -->
                            </div>

                            <div class="col-md-6 mt-4 mb-4 text-end">
                                <button id="exportPdf" class="btn btn-sm btn-outline-danger"><i
                                        class="bi bi-file-earmark-pdf"></i> PDF</button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success"><i
                                        class="bi bi-file-earmark-excel"></i> XLSX</button>
                                <button id="print" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i>
                                    PRINT
                                </button>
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

                        <!-- -set a title to rename the title of exporting form (PDF, XLSX)- -->
                        <input type="hidden" id="table-title" value="List Of Customers">

                        <div style="overflow-x: auto;">
                            <table
                                style="border-collapse: collapse;	width: 100%; max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
                                class="dataTable table-striped table-hover dt-responsive nowrap" style="width:100%">
                                <thead>
                                    <tr class="fs-6">
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Submit By') }}
                                        </th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Full Name') }}
                                        </th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">{{ __('page.Phone') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">{{ __('page.Address') }}</th>

                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">{{ __('page.Limit Sales') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">{{ __('page.Status') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">{{ __('page.Created_Date') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">{{ __('page.Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($allCustomers as $fetchCustomer)
                                        <tr class="customerRow" data-id="{{ $fetchCustomer->id }}"
                                            data-firstname="{{ $fetchCustomer->first_name }}"
                                            data-lastname="{{ $fetchCustomer->last_name }}"
                                            data-nifcin="{{ $fetchCustomer->nif_cin }}" data-phone="{{ $fetchCustomer->phone }}"
                                            data-address="{{ $fetchCustomer->address }}"
                                            data-limitsale="{{ $fetchCustomer->limit_sale }}"
                                            data-status="{{ $fetchCustomer->is_active }}"
                                            data-currencyid="{{ $fetchCustomer->currency_id }}">
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $fetchCustomer->user->role->name }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $fetchCustomer->full_name }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $fetchCustomer->phone }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $fetchCustomer->address }}
                                            </td>
                                            <td class="text-center">
                                                <div class="input-group mx-auto" style="width: 70%">
                                                    <input data-original="{{ $fetchCustomer->limit_sale }}" type="number"
                                                        class="form-control text-center editable-input"
                                                        value="{{ $fetchCustomer->limit_sale }}" disabled>
                                                    @php
                                                        $currencyClass = match ($fetchCustomer->currency_id) {
                                                            1 => 'text-danger',   // HTG
                                                            2 => 'text-primary',  // USD
                                                            default => 'text-dark'
                                                        };
                                                    @endphp

                                                    <span class="input-group-text {{ $currencyClass }}">
                                                        {{ $fetchCustomer->currency->currency_abbrv ?? '' }}
                                                    </span>

                                                </div>
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                @if ($fetchCustomer->is_active == 1)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $fetchCustomer->created_at }}
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-primary edit-btn bi bi-pencil-square"
                                                    title="Edit"></button>
                                                <button type="button" class="btn btn-success save-btn bi bi-save"
                                                    style="display: none;" title="Update"></button>
                                                <button type="button" class="btn btn-danger cancel-btn bi bi-x-square"
                                                    style="display: none;" title="Cancel"></button>
                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                    data-bs-target="#customerDetails" data-customerid="{{ $fetchCustomer->id }}"
                                                    class="btn btn-info customerDetailBtn">
                                                    <i class="bi bi-eye"></i>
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




    {{-- Add customer modal --}}
    <div class="modal fade" id="customerAdd" tabindex="-1" aria-labelledby="customerAddLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="customerAddLabel" style="margin: 0;">
                        Add Customer
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.customer.add') }}" id="customerAddForm" method="post">
                    @csrf
                    <input type="number" value="{{ Auth()->user()->id }}" name="user_id" hidden>
                    <div class="modal-body">

                        <!-- First & Last Name -->
                        <div style="display: flex; gap: 20px; justify-content: center; align-items: center;">
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <input type="text" name="first_name" placeholder="Enter First Name"
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
                                    First Name<span class="text-danger">*</span>
                                </label>
                                <small class="text-danger d-block" id="error-first_name"></small>
                            </div>
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <input type="text" name="last_name" placeholder="Enter Last Name"
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
                                    Last Name<span class="text-danger">*</span>
                                </label>
                                <small class="text-danger d-block" id="error-last_name"></small>
                            </div>
                        </div>

                        <!-- Nif/Cin & Phone -->
                        <div style="display: flex; justify-content: center; align-content: center; gap: 20px">
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <input type="number" name="nif_cin" placeholder="Enter Nif or Cin"
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
                                    Cin or Nif
                                </label>
                                <small class="text-danger d-block" id="error-nif_cin"></small>
                            </div>
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <input type="number" name="phone" placeholder="Enter phone number"
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
                                    Phone Number<span class="text-danger">*</span>
                                </label>
                                <small class="text-danger d-block" id="error-phone"></small>
                            </div>
                        </div>

                        <!-- Currency & Status -->
                        <div style="display: flex; justify-content: center; align-content: center; gap: 20px">
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <select name="currency_id"
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
                                    <option value="">Select Currency</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->currency_name }}
                                            ({{ $currency->currency_abbrv }})
                                        </option>
                                    @endforeach
                                </select>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
                                    Currency<span class="text-danger">*</span>
                                </label>
                                <small class="text-danger d-block" id="error-currency_id"></small>
                            </div>
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <select name="is_active"
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
                                    <option value="0">Inactive</option>
                                    <option value="1" selected>Active</option>
                                </select>
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
                                    Status<span class="text-danger">*</span>
                                </label>
                                <small class="text-danger d-block" id="error-is_active"></small>
                            </div>
                        </div>

                        <!-- ADDRESS – corrigé : largeur 620px, aligné à gauche -->
                        <div style="display: flex; justify-content: flex-start; margin-left: 0;">
                            <div style="position: relative; margin: 10px 0; width: 620px;" class="mb-4">
                                <input type="text" name="address" placeholder="Enter address"
                                    style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
                                <label
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
                                    Address<span class="text-danger">*</span>
                                </label>
                                <small class="text-danger d-block" id="error-address"></small>
                            </div>
                        </div>

                    </div> <!-- /.modal-body -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                            style="border-radius: 5px;">Cancel</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 5px;">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- Edit customer modal --}}
    <div class="modal fade" id="customerUpd" tabindex="-1" aria-labelledby="customerUpdLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="customerUpdLabel" style="margin: 0;">Edit Customer
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.customer.edit') }}" id="customerUpdForm" method="post">
                    @csrf
                    <input type="number" value="{{ Auth()->user()->id }}" name="user_id" hidden>
                    <input type="number" id="CustomerId" name="id" hidden>
                    <div class="modal-body">

                        <!-- First & Last Name -->
                        <div style="display: flex; gap: 20px; justify-content: center; align-items: center;">
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <input type="text" id="first-name" name="first_name" placeholder="Enter First Name"
                                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
                                <label for="first-name"
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">First
                                    Name<span class="text-danger">*</span></label>
                                <small class="text-danger d-block" id="error-update-first_name"></small>
                            </div>
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <input type="text" id="last-name" name="last_name" placeholder="Enter Last Name"
                                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
                                <label for="last-name"
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Last
                                    Name<span class="text-danger">*</span></label>
                                <small class="text-danger d-block" id="error-update-last_name"></small>
                            </div>
                        </div>

                        <!-- Nif/Cin & Phone -->
                        <div style="display: flex; justify-content: center; align-content: center; gap: 20px">
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
    <input type="text" id="nif_cin" name="nif_cin" placeholder="Enter Nif or Cin"
           style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
    <label for="nif_cin" 
           style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
        Cin or Nif<span class="text-danger">*</span>
    </label>
    <small class="text-danger d-block" id="error-update-nif_cin"></small>
</div>
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <input type="number" id="phone" name="phone" placeholder="Enter phone number"
                                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
                                <label for="phone"
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Phone
                                    Number<span class="text-danger">*</span></label>
                                <small class="text-danger d-block" id="error-update-phone"></small>
                            </div>
                        </div>

                        <!-- Currency & Status -->
                        <div style="display: flex; justify-content: center; align-content: center; gap: 20px">
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <select name="currency_id" id="currency_id"
                                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
                                    <option value="">Select Currency</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->currency_name }}
                                            ({{ $currency->currency_abbrv }})
                                        </option>
                                    @endforeach
                                </select>
                                <label for="currency_id"
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
                                    Currency<span class="text-danger">*</span>
                                </label>
                                <small class="text-danger d-block" id="error-update-currency_id"></small>
                            </div>
                            <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                <select name="is_active" id="status"
                                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
                                    <option value="0">Inactive</option>
                                    <option value="1">Active</option>
                                </select>
                                <label for="status"
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Status<span
                                        class="text-danger">*</span></label>
                                <small class="text-danger d-block" id="error-update-is_active"></small>
                            </div>
                        </div>

                        <!-- ADDRESS – corrigé : largeur 620px, aligné à gauche -->
                        <div style="display: flex; justify-content: flex-start; margin-left: 0;">
                            <div style="position: relative; margin: 10px 0; width: 620px;" class="mb-4">
                                <input type="text" id="address" name="address" placeholder="Enter address"
                                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
                                <label for="address"
                                    style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Address<span
                                        class="text-danger">*</span></label>
                                <small class="text-danger d-block" id="error-update-address"></small>
                            </div>
                        </div>

                    </div> <!-- /.modal-body -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                            style="border-radius: 5px;">Cancel</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 5px;">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>





    {{-- Details customer modal --}}
    <div class="modal fade" id="customerDetails" tabindex="-1" aria-labelledby="customerDetailsLabel" aria-hidden="true"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-xl" style="max-width: 95vw; width: 95vw;">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold" id="customerDetailsLabel" style="margin: 0;">
                        <i class="bi bi-person-badge me-2"></i>Customer Details
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Customer Summary -->
                    <div class="customer-summary">
                        <div class="row text-center">
                            <div class="col-md-3 summary-item">
                                <span class="value" id="totalSales">0</span>
                                <span class="label">Total Sales</span>
                            </div>
                            <div class="col-md-3 summary-item">
                                <span class="value" id="totalAmount">$0.00</span>
                                <span class="label">Total Amount</span>
                            </div>
                            <div class="col-md-3 summary-item">
                                <span class="value" id="totalPaid">$0.00</span>
                                <span class="label">Total Paid</span>
                            </div>
                            <div class="col-md-3 summary-item">
                                <span class="value" id="totalBalance">$0.00</span>
                                <span class="label">Total Balance</span>
                            </div>
                        </div>
                    </div>

                    <!-- Search and Export Container -->
                    <div class="search-export-container">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="search-box">
                                    <i class="bi bi-search"></i>
                                    <input type="text" class="form-control" id="customerDetailsSearch"
                                        placeholder="Search in sales...">
                                </div>
                            </div>
                            <div class="col-md-6 text-end">
                                <div class="export-buttons">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="resetSearch">
                                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" id="exportDetailsPdf">
                                        <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success" id="exportDetailsExcel">
                                        <i class="bi bi-file-earmark-excel me-1"></i>Excel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sales Table -->
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-bordered table-hover align-middle" id="customerDetailsTable">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Sale Code</th>
                                    <th>Total Items</th>
                                    <th>Total Amount</th>
                                    <th>Payment Method</th>
                                    <th>Status</th>
                                    <th>Amount Paid</th>
                                    <th>Balance</th>
                                    <th>Created Date</th>
                                </tr>
                            </thead>
                            <tbody id="customerDetailTbody">
                                <!-- Data will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>

                    <!-- No Results Message -->
                    <div id="noResults" class="text-center py-4" style="display: none;">
                        <i class="bi bi-search display-4 text-muted"></i>
                        <p class="text-muted mt-2">No sales found matching your search criteria.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment Modal --}}
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true"
        data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="paymentModalLabel">
                        <i class="fas fa-credit-card me-2"></i>Payment Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="paymentForm">
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Payment Summary</h6>
                            <div class="row">
                                <div class="col-6">
                                    <small>Total Amount:</small>
                                    <div class="fw-bold">$<span id="paymentTotal">0.00</span></div>
                                </div>
                                <div class="col-6">
                                    <small>Already Paid:</small>
                                    <div class="fw-bold">$<span id="alreadyPaid">0.00</span></div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <small>Remaining Amount:</small>
                                    <div class="fw-bold text-primary">$<span id="paymentRemaining">0.00</span></div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="payment_type" class="form-label">Payment Method <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="payment_type" name="payment_type" required>
                                <option value="">Select payment method</option>
                                <option value="cash">Cash</option>
                                <option value="cheque">Cheque</option>
                                <option value="virement">Virement</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="amount_paid" class="form-label">Amount to Pay <span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="amount_paid" name="amount_paid" step="0.01"
                                min="0.01" required>
                            <small class="text-muted">Enter the amount you want to pay now</small>
                        </div>

                        <div class="mb-3" id="payment_details_group" style="display: none;">
                            <label for="payment_details" class="form-label">Payment Details <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="payment_details" name="payment_details" rows="3"
                                placeholder="Bank details, check number, reference, etc."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Save Payment
                        </button>
                    </div>
                </form>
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
    <script src="{{ asset('assets/js/admin/customer.js') }}"></script>


    <!-- -both downside cdns 'jspdf & html2canvas' are used to print the table as a screenshot in PDF format- -->
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <!-- - the below cdn is for generating the xlsx file -->
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
    <!-- - file containing the scripts to export (PDF & XLSX) & printing - -->
    <script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>

    <!-- Dans la section scripts -->
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>

    <script>
        // ------------- DISPLAY TOASTR MESSAGE
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif


        // Variables globales depuis Blade
        let deleteCusUrl = "{{ route('admin.customer.del') }}";
       let customerDetailUrlBase = "{{ url('customer/details') }}";

    </script>
@endsection