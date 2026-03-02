<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/icons/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/icons/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('assets/icons/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/icons/apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="MyWebSite" />
    <link rel="manifest" href="{{ asset('assets/icons/.webmanifest') }}" />
    <title>POS</title>

    <!-- CSS files -->
    <link href="{{ asset('assets/css/tabler.css') }}" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/glasse.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <!-- Include Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="{{ asset('assets/keyboard/keyboard.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/keyboard/jQKeyboard.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/selectize.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/selectize.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


    <style>
        @import url('https://rsms.me/inter/inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }

        .table-responsive {
            position: relative;
            padding-top: 37px;
            background: #d8d6d5;
            width: 100%;
            overflow-y: scroll;
        }

        .input-number {
            width: 80px;
            padding: 0 12px;
            vertical-align: top;
            text-align: center;
            outline: none;
        }

        .input-number,
        .input-number-decrement,
        .input-number-increment {
            border: 1px solid #ccc;
            height: 40px;
        }

        .input-number-decrement,
        .input-number-increment {
            display: inline-block;
            width: 30px;
            line-height: 38px;
            background: #f1f1f1;
            color: #444;
            text-align: center;
            font-weight: bold;
            cursor: pointer;
        }

        .input-number-decrement:active,
        .input-number-increment:active {
            background: #ddd;
        }

        .input-number-decrement {
            border-right: none;
            border-radius: 4px 0 0 4px;
        }

        .input-number-increment {
            border-left: none;
            border-radius: 0 4px 4px 0;
        }

        .btn i {
            margin-right: 5px;
        }

        /* --------------- receipt CSS */
        #receiptContent {
            border-radius: 4px;
            font-size: 20px;
            line-height: 1.4;
            white-space: normal;
            letter-spacing: 0.5px;
        }

        .prod-name {
            font-weight: 600;
            font-size: 12px;
        }

        .separator-one,
        .separator-two {
            border-top: 1px dashed #999;
            margin: 4px 0;
        }

        .summary span {
            font-size: 18px;
        }


        /* END */

        #tendered_amount_keyboard {
            background-color: #f6f8fb;
            padding: 2rem;
            border-radius: 12px;
            width: 100vw;
            /* Takes full width of the viewport */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            top: 50vh;
            bottom: 0px;
            /* Keeps the element's top position relative to the viewport height */
            align-items: center;
            justify-content: center;
        }


        .ui-keyboard-keyset-normal {
            background-color: #e7e9ec;
            border-radius: 10px;
            width: 90%;
            padding: 1rem;

        }

        .ui-keyboard-button {
            background-color: #0054a6;
            color: #fff;
            font-weight: bold;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: .8rem;
            width: 30%;
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
        }

        .ui-keyboard-button:hover {
            background-color: #026ad3;
            border-color: #026ad3;
            transform: scale(1.1);
        }

        .ui-keyboard-button:active {
            background-color: #777;
            border-color: #999;
            transform: scale(0.95);
        }

        .ui-keyboard-button.ui-keyboard-actionkey {
            background-color: #d9534f;
            color: #fff;
            font-weight: bold;
        }

        .ui-keyboard-button.ui-keyboard-bksp {
            background-color: #d9534f;
        }

        .ui-keyboard-button.ui-keyboard-accept {
            background-color: #5cb85c;
        }

        .pausedTitle {
            font-size: 2rem;
            color: #777;
            margin-bottom: 30px;
            letter-spacing: 5px;
            font-weight: bolder;
            font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif
        }


        /* Styles personnalisés */
        .bg-purple {
            background-color: #6f42c1 !important;
        }

        .text-purple {
            color: #6f42c1 !important;
        }

        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #6c757d;
            padding: 0.75rem 1rem;
        }

        .nav-tabs .nav-link.active {
            border-bottom: 3px solid #0d6efd;
            color: #0d6efd;
            background-color: transparent;
        }

        .nav-tabs .nav-link:hover {
            border-color: transparent;
            color: #0d6efd;
        }

        .list-steps {
            list-style: none;
            padding-left: 0;
            counter-reset: step-counter;
        }

        .list-steps>li {
            counter-increment: step-counter;
            margin-bottom: 0.5rem;
            padding-left: 2rem;
            position: relative;
        }

        .list-steps>li:before {
            content: counter(step-counter);
            background-color: #0d6efd;
            color: white;
            border-radius: 50%;
            width: 1.5rem;
            height: 1.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            left: 0;
            top: 0;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .card {
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        /* end Styles personnalisés */

        /* Styles pour la calculatrice */
        .calculator-modal .modal-content {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .calculator {
            background-color: #f8f9fa;
        }

        .calculator-display {
            padding: 15px;
            background-color: #343a40;
        }

        #calculatorInput {
            height: 60px;
            font-size: 28px;
            text-align: right;
            background-color: #343a40;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 0 15px;
        }

        .calculator-buttons {
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .calculator-expression {
            height: 25px;
            font-size: 14px;
            text-align: right;
            color: #adb5bd;
            padding: 0 15px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .calculator-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .calculator-btn {
            flex: 1;
            height: 60px;
            border: none;
            border-radius: 10px;
            font-size: 20px;
            font-weight: 500;
            transition: all 0.2s;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .calculator-btn:active {
            transform: translateY(2px);
            box-shadow: 0 2px 3px rgba(0, 0, 0, 0.1);
        }

        .calculator-btn.number {
            background-color: white;
            color: #333;
        }

        .calculator-btn.number.zero {
            flex: 2.2;
        }

        .calculator-btn.operator {
            background-color: #ffc107;
            color: #333;
        }

        .calculator-btn.function {
            background-color: #6c757d;
            color: white;
        }

        .calculator-btn.equals {
            background-color: #007bff;
            color: white;
        }

        .calculator-btn:hover {
            opacity: 0.9;
        }

        /* Customer Bootstrap css */

        .bg-primary-transparent {
            background-color: rgba(13, 145, 253, 0.205);
            color: black;
        }

        .bg-warning-transparent {
            background-color: rgba(237, 253, 13, 0.205);
            color: black;
        }

        /* Style pour DataTables */
        .dataTables_filter {
            float: right;
            margin-bottom: 15px;
        }

        .dataTables_filter input {
            margin-left: 5px;
            border-radius: 4px;
            border: 1px solid #ced4da;
            padding: 5px 10px;
        }

        .dataTables_length {
            float: left;
            margin-bottom: 15px;
        }

        .dataTables_info {
            margin-top: 15px;
        }

        .dataTables_paginate {
            margin-top: 15px;
        }

        /* Style pour les badges de quantité */
        .badge {
            font-size: 0.85em;
            padding: 0.35em 0.65em;
        }

        /* Style pour le bouton de réinitialisation */
        #resetFilters:hover {
            background-color: #6c757d;
            color: white;
        }

        /* Style pour les en-têtes de colonne */
        #itemLookupTable thead th {
            position: sticky;
            top: 0;
            background-color: #66707a;
            color: white;
            z-index: 10;
        }

        /* Style pour les lignes du tableau */
        #itemLookupTable tbody tr {
            cursor: pointer;
            transition: background-color 0.2s;
        }

        #itemLookupTable tbody tr:hover {
            background-color: #f8f9fa;
        }

        /* ===== RESPONSIVE STYLES ===== */
        @media (max-width: 1024px) {

            /* Tablet Styles */
            .navbar-brand img {
                width: 40px !important;
                height: 30px !important;
            }

            .navbar-nav.sm-icons .btn span {
                display: none !important;
            }

            .navbar-nav.sm-icons .btn {
                padding: 8px 12px !important;
                margin: 2px !important;
            }

            .page-body {
                padding: 5px !important;
            }

            .col-lg-7,
            .col-lg {
                width: 100% !important;
                margin-bottom: 10px;
            }

            .info-card {
                position: static !important;
                width: 100% !important;
                margin-top: 20px !important;
            }
        }

        @media (max-width: 768px) {

            /* Mobile Styles */
            .navbar-collapse {
                background-color: #0d6efd;
                padding: 10px;
                margin-top: 10px;
                border-radius: 5px;
            }

            .navbar-nav.mx-auto {
                text-align: center;
                margin: 10px 0 !important;
            }

            .navbar-nav.sm-icons {
                flex-direction: row !important;
                justify-content: center !important;
                flex-wrap: wrap;
            }

            .navbar-nav.sm-icons .btn {
                margin: 3px !important;
                padding: 6px 10px !important;
                font-size: 0.8rem;
            }

            .btn span {
                font-size: 0.7rem !important;
            }

            /* Modal adjustments for mobile */
            .modal-mobile .modal-content {
                margin: 10px;
                width: auto !important;
            }

            .modal-mobile .modal-dialog {
                max-width: 95% !important;
                margin: 10px auto !important;
            }

            /* Hide virtual keyboard on mobile */
            .ui-keyboard {
                display: none !important;
            }

            #tendered_amount_keyboard {
                display: none !important;
            }

            /* Adjust button sizes */
            .glass-button {
                padding: 10px 5px !important;
            }

            .glass-button img {
                width: 30px !important;
                height: 30px !important;
            }

            /* Cart table adjustments */
            .table-responsive {
                font-size: 0.8rem;
            }

            .table-responsive th,
            .table-responsive td {
                padding: 4px !important;
            }

            /* Numeric keypad adjustments */
            .numeric-keypad .btn {
                padding: 8px 4px !important;
                font-size: 1.5rem !important;
            }
        }

        @media (max-width: 480px) {

            /* Small Mobile Styles */
            .navbar-brand {
                font-size: 0.9rem !important;
            }

            #current-time {
                font-size: 0.8rem !important;
            }

            .modal-header h1 {
                font-size: 1.2rem !important;
            }

            .btn-lg {
                padding: 8px 12px !important;
                font-size: 0.9rem !important;
            }

            /* Stack buttons vertically in payment modal */
            .moda-prefooter .row {
                flex-direction: column;
            }

            .moda-prefooter .col {
                margin-bottom: 5px;
            }
        }

        /* Touch-friendly button states */
        .btn-active {
            transform: scale(0.95) !important;
            opacity: 0.8 !important;
        }

        /* Modal mobile class */
        .modal-mobile {
            padding: 0 !important;
        }

        /* Ensure virtual keyboard is hidden on mobile by default */
        .mobile-keyboard-hidden {
            display: none !important;
        }

        /* Improve touch targets */
        @media (max-width: 768px) {

            .btn,
            a.btn {
                min-height: 44px !important;
                min-width: 44px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }

            input,
            select,
            textarea {
                font-size: 16px !important;
                /* Prevents zoom on iOS */
            }
        }

        /* Style pour DataTables des clients */
        #customersTable_wrapper {
            margin-top: 15px;
        }

        #customersTable_filter input {
            border-radius: 4px;
            border: 1px solid #ced4da;
            padding: 5px 10px;
            margin-bottom: 10px;
        }

        .dataTables_length select {
            border-radius: 4px;
            border: 1px solid #ced4da;
            padding: 3px;
        }

        .dataTables_paginate .paginate_button {
            padding: 5px 10px;
            margin: 0 2px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }

        .dataTables_paginate .paginate_button.current {
            background: #0d6efd;
            color: white !important;
            border-color: #0d6efd;
        }

        /* Styles pour l'affichage compact */
        .credit-compact-safe {
            border-color: #28a745 !important;
            background-color: rgba(40, 167, 69, 0.1) !important;
            color: #28a745 !important;
        }

        .credit-compact-warning {
            border-color: #ffc107 !important;
            background-color: rgba(255, 193, 7, 0.1) !important;
            color: #856404 !important;
        }

        .credit-compact-danger {
            border-color: #dc3545 !important;
            background-color: rgba(220, 53, 69, 0.1) !important;
            color: #dc3545 !important;
        }
    </style>
</head>

<body>
    <!-- including the `daily sales` Modal -->
    @include('admin.modals.dailysales')
    <!-- including the `Admin Account Check` Modal -->
    @include('admin.modals.adm_check')

    @include('admin.modals.factures')

    {{-- --including the exchange receipt modal-- --}}
    @include('admin.modals.exchange_modal')
    {{-- --including the exchange receipt modal-- --}}
    @include('admin.modals.exchCurrReceipt')
    <!-- Ajoutez le modal de sélection de devise -->
    @include('admin.modals.currency_selection')


    <div class="page">
        <nav class="navbar navbar-expand-md navbar-dark bg-primary">
            <div class="container-fluid">
                {{-- <a class="navbar-brand fw-bold " href="{{ route('admin.dashboard') }}">ATA-POS</a> --}}
                <a class="navbar-brand fw-bold " href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('assets/img/logo-white.png') }}" width="50px" height="40px">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item ">
                            <a class="nav-link nav-icon active fw-bold" title="Calculator" data-bs-toggle="modal"
                                data-bs-target="#calculateModalpos">
                                <img src="{{ asset('assets/icons/calculator.png') }}"
                                    style="width: 40px; height: 35px;">
                            </a>

                        </li>



                        <!-- NAV ITEM TIME -->
                        <li class="nav-item">
                            <a id="current-time" class="nav-link active fw-bold" href="#" style="font-size: 18px;"></a>
                        </li>

                       <!-- Dans la navbar, après l'horloge -->
                        <li class="nav-item" style="margin-left: 20px">
                            <a style="font-size: 18px;" class="nav-link active fw-bold" href="#"
                                data-bs-toggle="modal" data-bs-target="#currencySelectionModal">
                                <i class="fas fa-exchange-alt me-2"></i>
                                Currency: <span id="currentSaleCurrency" style="color: white;"
                                    class="badge bg-success ms-2">{{ $saleCurrency }}</span>
                            </a>
                        </li>


                        <!-- NAV ITEM ECHNAGE RATE -->
                        <li class="nav-item" style="margin-left: 50px">
                            <a style="font-size: 18px;" class="nav-link active fw-bold" data-bs-toggle="modal"
                                data-bs-target="#help">
                                {{ __('page.Current Rate') }}:&nbsp;
                                <span id="activeExchange" class="text-success">
                                    {{ $exchangeRate ?? 0 }}
                                </span>
                            </a>
                        </li>


                    </ul>
                    <ul class="navbar-nav sm-icons">
                        <a href="#tabs-home-3" class="btn btn-warning fw-bold glass-button me-3" title="Caisse"
                            data-bs-toggle="tab" id="CurrentActiveStation">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-desktop"
                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M3 5a1 1 0 0 1 1 -1h16a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-16a1 1 0 0 1 -1 -1v-10z" />
                                <path d="M7 20h10" />
                                <path d="M9 16v4" />
                                <path d="M15 16v4" />
                            </svg>
                            {{ $stationNumber }}
                        </a>


                        <a href="#" class="btn btn-info fw-bold glass-button me-3" data-bs-toggle="modal"
                            data-bs-target="#help" title="Documentation">
                            <img src="{{ asset('assets/icons/research.png') }}">
                        </a>
                        <a href="#" class="btn btn-success fw-bold glass-button me-3" data-bs-toggle="modal"
                            data-bs-target="#reportDay" title="Reports">
                            <img src="{{ asset('assets/icons/report.png') }}">
                        </a>
                        <a href="{{ route('logout') }}" class="btn btn-danger fw-bold glass-button" title="Logout"
                            onclick="event.preventDefault();	document.getElementById('logout-form').submit();">
                            <img src="{{ asset('assets/icons/power-button.png') }}">
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- END NAV -->

        <div class="page-wrapper">
            <!-- Page body -->
            <div class="page-body">
                <div class="container-fluid">
                    <div class="row row-cards">
                        <!-- start  -->
                        <div class="col-lg-7">
                            <div class="card">
                                <div class="row">
                                    <!-- Colonne pour le champ select -->
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <input id="barcodeInput" style="padding: 12px;" type="number"
                                                class="form-control mousetrap mb-3"
                                                placeholder="{{ __('page.Product Barcode...') }}" autofocus
                                                name="barcode">
                                            <div class="input-group-append">
                                                <a href="" class="btn btn-azure glass-button"><i
                                                        class="fas fa-search"></i>
                                                    <span>{{ __('page.Search') }}</span></a>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ----------------- CART TABLE ------------ -->
                                <input type="hidden" id="currentUserRole" value="{{ Auth::user()->role_id }}">
                                <div class="table-responsive" style="max-height: 50vh; overflow-y:auto;">
                                    <table class="table table-vcenter card-table">
                                        <thead>
                                            <th>#</th>
                                            <th>{{ __('page.Item') }}</th>
                                            <th>{{ __('page.Quantity') }}</th>
                                            <th>{{ __('page.Price') }}</th>
                                            <th>{{ __('page.Total Price') }}</th>
                                            <th>{{ __('page.Action') }}</th>
                                            <th class="w-1"></th>
                                        </thead>
                                        <tbody id="cartBody"></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="info-card fixed-bottom col-md-7">
                                <div class="row">
                                    <div class="col-6">
                                        <h1>{{ __('page.Item') }}(s) : <span id="itemCount"></span></h1>
                                    </div>
                                    <div class="col-6">
                                        <h1>{{ __('page.Subtotal') }}: <span id="subTotal"></span></h1>
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <div class="d-flex">
                                                <span class="fw-bold fs-1">{{ __('page.Tax') }}(%):</span>
                                                <input style="width:100px; height:30px; -moz-appearance: textfield;"
                                                    type="number" class="form-control mousetrap mb-3 ms-2" id="tax"
                                                    name="tax" step="any" readonly>
                                            </div>
                                        </div>

                                        <div class="col">
                                            <div class="d-flex">
                                                <span class="fw-bold fs-1">{{ __('page.Discount') }}(%):</span>
                                                <input style="width:100px; height:30px; -moz-appearance: textfield;" c
                                                    type="number" class="form-control mousetrap mb-3 ms-2" id="discount"
                                                    name="discount" step="any" readonly>
                                            </div>
                                        </div>

                                        <div class="col">
                                            <div class="d-flex align-items-center">
                                                <span class="fw-bold fs-1">{{ __('page.TOTAL') }}: </span>
                                                &nbsp;&nbsp;
                                                <small id="grandTotal" style="font-size: 1.5rem;">$0.00</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- bouton  -->
                        <div class="col-lg">
                            <div class="card flex-grow-1" style="padding: 10px;">
                                <div class="row mt-4">
                                    <div class="col-md-3 mb-3">
                                        <a href="#" id="empty-btn"
                                            class="btn btn-red w-100 glass-button d-flex flex-column align-items-center justify-content-center empty-cart"
                                            style="height: 100px;">
                                            <img src="{{ asset('assets/icons/pos/empty_cart.png') }}">
                                            <span>{{ __('page.Empty Cart') }}</span>
                                        </a>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#dailySales"
                                            class="btn btn-yellow w-100 glass-button d-flex flex-column align-items-center justify-content-center"
                                            style="height: 100px;">
                                            <img src="{{ asset('assets/icons/pos/daily_sale.png') }}">
                                            <span>{{ __('page.Daily Sales') }}</span>
                                        </a>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <a href="#"
                                            class="btn btn-azure w-100 glass-button d-flex flex-column align-items-center justify-content-center"
                                            style="height: 100px;" data-bs-toggle="modal" data-bs-target="#itemLookup">
                                            <img src="{{ asset('assets/icons/pos/item_lookup.png') }}">
                                            <span>{{ __('page.Product') }}</span>
                                        </a>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <a href="#"
                                            class="btn btn-green w-100 glass-button d-flex flex-column align-items-center justify-content-center"
                                            style="height: 100px;" data-bs-toggle="modal" data-bs-target="#itemService">
                                            <img src="{{ asset('assets/icons/pos/services.png') }}">
                                            <span>{{ __('page.Service') }}</span>
                                        </a>
                                    </div>
                                </div>

                                <div class="text-center row">
                                    <div class="col-md-3  mb-3">
                                        <a href="#" id="proforma-btn"
                                            class="btn btn-warning w-100 glass-button d-flex flex-column align-items-center justify-content-center"
                                            style="height: 100px;">
                                            <img src="{{ asset('assets/icons/pos/proforma.png') }}">
                                            <span>{{ __('page.Proforma') }}</span>
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="#" id="exchangeCurrency-btn"
                                            class="btn btn-blue w-100 glass-button d-flex flex-column align-items-center justify-content-center"
                                            style="height: 100px;">
                                            <img src="{{ asset('assets/icons/pos/proforma.png') }}">
                                            <span>{{ __('page.Exchange') }}</span>
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="#" id="pauseBtn"
                                            class="btn btn-red w-100 glass-button d-flex flex-column align-items-center justify-content-center"
                                            style="height: 100px;">
                                            <img src="{{ asset('assets/icons/pos/pause.png') }}" height="40" width="40">
                                            <span>{{ __('page.Pause') }}</span>
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="#"
                                            class="btn btn-blue w-100 glass-button d-flex flex-column align-items-center justify-content-center"
                                            style="height: 100px;" data-bs-toggle="modal"
                                            data-bs-target="#admAccountCheck">
                                            <img src="{{ asset('assets/icons/pos/customer.png') }}">
                                            <span>{{ __('page.Customer') }}</span>
                                        </a>
                                    </div>
                                </div>

                                <div class="row ">
                                    <div class="col-md-12 mb-3">
                                        <a href="#"
                                            class="btn btn-green  glass-button d-flex flex-column align-items-center justify-content-center"
                                            id="cash-btn" style="height: 100px; width: 100%" data-bs-toggle="modal"
                                            data-bs-target="#PaymentModal">
                                            <img src="{{ asset('assets/icons/pos/cash.png') }}">
                                            <span>{{ __('page.PAY') }}</span>
                                        </a>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card bg-light">
                                                <div class="row numeric-keypad " style="padding: 10px">
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">1</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">2</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">3</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-red w-100 glass-button btn-square">C</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">4</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">5</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">6</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-red w-100 glass-button btn-square">CE</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">7</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">8</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">9</a>
                                                    </div>

                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">0</a>
                                                    </div>
                                                    <div class="col-3 p-1">
                                                        <a style="font-size: 2.5rem;" href="#"
                                                            class="btn btn-green w-100 glass-button btn-square">00</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ITEM LOOKUP MODAL HTML -->
    <div class="modal fade" id="itemLookup" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="max-width: 1200px;">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title" id="exampleModalLabel" style="font-weight: bold; font-size: 20px;">
                        {{ __('page.ITEM LOOKUP') }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div style="height: 100vh; overflow-y: auto;" class="card">
                    <div class="card-body">
                        <!-- En-tête du tableau avec filtres -->
                        <div
                            class="table-header mb-3 p-3 bg-light rounded d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                <select class="form-select" id="categoryFilter" style="width: 200px;">
                                    <option value="">{{ __('page.All Categories') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <select class="form-select" id="subcategoryFilter" style="width: 200px;">
                                    <option value="">{{ __('page.All Subcategories') }}</option>
                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}"
                                            data-category="{{ $subcategory->category_id }}">{{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button id="resetFilters" class="btn btn-outline-danger">
                                <i class="fas fa-sync-alt"></i>{{ __('page.Reset') }}
                            </button>
                        </div>

                        <!-- Tableau des produits -->
                        <table id="itemLookupTable" class="table table-striped table-bordered" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('page.Barre Code') }}</th>
                                    <th>{{ __('page.Product') }}</th>
                                    <th>{{ __('page.Price') }}</th>
                                    <th>{{ __('page.Quantity') }}</th>
                                    <th>{{ __('page.Alert Threshold') }}</th>
                                    <th>{{ __('page.Category') }}</th>
                                    <th>{{ __('page.Subcategory') }}</th>
                                    <th>{{ __('page.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($itemLookupData as $itemLookup_prod)
                                    @if ($itemLookup_prod->quantity > 0)
                                        <tr data-barcode="{{ $itemLookup_prod->barcode }}">
                                            <td>{{ $itemLookup_prod->barcode }}</td>
                                            <td>{{ $itemLookup_prod->product_name }}</td>
                                            <td>
                                                {{ number_format($itemLookup_prod->price, 2) }}
                                                {{ $itemLookup_prod->currency->symbol ?? $itemLookup_prod->currency->currency_abbrv }}
                                            </td>
                                            <td>
                                                <span class="badge bg-success">{{ $itemLookup_prod->quantity }}</span>
                                            </td>
                                            <td>{{ $itemLookup_prod->alert_threshold }}</td>
                                            <td>{{ $itemLookup_prod->subcategory->category->name }}</td>
                                            <td>{{ $itemLookup_prod->subcategory->name }}</td>
                                            <td>
                                                <button data-barcode="{{ $itemLookup_prod->barcode }}"
                                                    class="btn btn-info btn-sm add-to-cart text-center">
                                                    <i class="fas fa-cart-plus"></i>{{ __('page.Add to cart') }}
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    >
    <!-- SERVICE LOOKUP MODAL HTML -->
    <div class="modal fade" id="itemService" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="max-width: 1200px;">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h1 class="modal-title" id="serviceModalLabel" style="font-weight: bold; font-size: 20px;">
                        {{ __('page.SERVICE LOOKUP') }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div style="height: 100vh; overflow-y: auto;" class="card">
                    <div class="card-body">
                        <!-- Tableau des services -->
                        <table id="itemServiceTable" class="table table-striped table-bordered" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('page.Service Code') }}</th>
                                    <th>{{ __('page.Service Name') }}</th>
                                    <th>{{ __('page.Price') }}</th>
                                    <th>{{ __('page.Currency') }}</th>
                                    <th>{{ __('page.Quantity') }}</th>
                                    <th>{{ __('page.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($itemServices as $service)
                                    <tr data-serviceid="{{ $service->id }}" data-currency-id="{{ $service->currency_id }}">
                                        <td>{{ $service->service_code }}</td>
                                        <td>{{ $service->name }}</td>
                                        <td>
                                            {{ number_format($service->price, 2) }}
                                            {{ $service->currency->symbol ?? $service->currency->currency_abbrv }}
                                        </td>
                                        <td>{{ $service->currency->currency_name }}</td>
                                        <td>
                                            <span class="badge bg-info">1</span>
                                        </td>
                                        <td>
                                            <button data-serviceid="{{ $service->id }}"
                                                class="btn btn-success btn-sm add-service-to-cart text-center">
                                                <i class="fas fa-cart-plus"></i>{{ __('page.Add to cart') }}
                                            </button>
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





    <!-- PAYMENTS PAYMENT MODAL -->
    <div class="modal fade" id="PaymentModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl ">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="exampleModalLabel">{{ __('page.PAYMENT') }}</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="paymentForm" method="POST" action="javascript:void(0);">
                    <input type="hidden" id="payment_method" name="payment_method" value="">

                    {{-- -- --}}
                    <div class="modal-body">
                        <div class="methodNotSelected text-center">
                            <h1 style="font-size: 2rem">{{ __('page.SELECT THE PAYMENT METHOD') }}</h1>
                        </div>
                        {{-- CASH_PAYMENT_SECTION --}}
                        <div class="cashpayment text-center" style="display: none;">
                            <div class="form-group mb-2">
                                <span class="fw-bold fs-2">{{ __('page.Tendered Amount') }}:</span>
                                <div class="d-flex justify-content-center">
                                    {{-- <input
                                        style="width:320px; height:50px; -moz-appearance: textfield; font-size: 1.5rem"
                                        type="text" id="tendered_amount" name="tendered_amount"
                                        class="form-control onscreen-id mb-3 ms-2" step="any" required> --}}
                                    <input style="width:320px; height:50px; ..." type="text" id="tendered_amount"
                                        name="tendered_amount" class="form-control onscreen-id mb-3 ms-2" step="any">

                                </div>
                            </div>

                            <div class="form-group mb-2">
                                <div class="d-flex justify-content-center">
                                    <span class="fw-normal fs-2">{{ __('page.Receipt Total') }}:</span>&nbsp;&nbsp;
                                    <small class="fw-bold fs-2" id="receiptTotal"></small>&nbsp;
                                </div>
                            </div>

                            <div class="form-group mb-2">
                                <div class="d-flex justify-content-center">
                                    <span id="change-label" class="fw-normal fs-2">{{ __('page.Change') }}:</span>
                                    &nbsp;&nbsp;
                                    <small class="fw-bold fs-2 text-danger" id="change">0</small>&nbsp;
                                </div>
                            </div>
                        </div>
                        {{-- CREDIT_PAYMENT_SECTION --}}

                        <div class="creditPayment text-center" style="display: none;">
                            <div style="height: 60vh; overflow-y: auto;" class="card">
                                <div class="card-body">
                                    <div class="display-flex">
                                        <span style="font-size: 1.4rem; font-weight: bold">{{ __('page.Customer') }}
                                            :
                                        </span>
                                        <input type="text" class="from-control customerName"
                                            style="font-size: 1.3rem; border: none" readonly>
                                    </div>
                                    {{-- <div class="card mb-4 mt-4" style="width:100%;">
                                        <div class="card-body text-center">
                                            <input type="hidden" name="customer_id" id="customerId">

                                            <input type="number" id="creditAmount"
                                                class="form-control text-center fw-bold p-5" style="font-size: 4rem;"
                                                readonly>
                                        </div>
                                    </div> --}}
                                    <div class="card mb-4 mt-4" style="width:100%;">
                                        <div class="card-body text-center">
                                            <input type="hidden" name="customer_id" id="customerId">

                                            <!-- Affichage compact sur une ligne -->
                                            <div id="creditCompactDisplay"
                                                class="d-flex justify-content-center align-items-center gap-3 fs-4 fw-bold">
                                                <span id="creditLimitCompact" class="text-info"></span>
                                                <span class="text-muted">-</span>
                                                <span id="saleTotalCompact" class="text-warning"></span>
                                                <span class="text-muted">=</span>
                                                <input type="number" id="creditAmount"
                                                    class="form-control text-center fw-bold border-3"
                                                    style="font-size: 2.5rem; width: 250px;" readonly>
                                                <span id="creditStatusCompact" class="fs-5 ms-2"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <table id="customersTable"
                                        class="table table-striped table-bordered dt-responsive nowrap"
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>{{ __('page.First name') }}</th>
                                                <th>{{ __('page.Last name') }}</th>
                                                <th>{{ __('page.Phone') }}</th>
                                                <th>{{ __('page.Credit amount') }}</th>
                                                <th>{{ __('page.Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($allCustomers as $fetchCustomer)
                                                <tr class="text-center">
                                                    <td>{{ $fetchCustomer->first_name }}</td>
                                                    <td>{{ $fetchCustomer->last_name }}</td>
                                                    <td>{{ $fetchCustomer->phone }}</td>
                                                    <td>{{ $fetchCustomer->limit_sale }}
                                                        {{ $fetchCustomer->currency->currency_abbrv ?? 'HTG' }}</td>
                                                    <td><button data-customer_id="{{ $fetchCustomer->id }}"
                                                            class="btn btn-info customerSelect">{{ __('page.Select') }}</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        {{-- DEBIT_PAYMENT_SECTION --}}

                        <div class="debitPayment text-center" style="display: none;">
                            <h1 style="font-size: 2rem">🚧Under Construction 🚧</h1>
                        </div>
                    </div>
                    {{-- -- --}}

                    <div class="moda-prefooter">
                        <div class="row text-center m-2">
                            <div class="col md-6"><button id="cashBtn" type="button" class="btn btn-success btn-lg"
                                    style="width: 100%; padding: 15px;">{{ __('page.Cash') }}</button>
                            </div>
                            <div class="col md-6"><button id="creditBtn" type="button" class="btn btn-secondary btn-lg"
                                    style="width: 100%; padding: 15px;">{{ __('page.Credit') }}</button>
                            </div>
                            {{-- <div class="col md-3">
                                <button id="debitBtn" type="button" class="btn btn-info btn-lg"
                                    style="width: 100%; padding: 15px;">{{ __('page.Card') }}</button>
                            </div> --}}
                        </div>
                    </div>
                    {{-- -- --}}

                    <div class="modal-footer modalFooterPayment" style="display: none">
                        <button type="button" class="btn btn-danger"
                            data-bs-dismiss="modal">{{ __('page.Cancel') }}</button>
                        <button type="submit" id="submitPaymentBtn" class="btn btn-primary">Submit</button>
                    </div>
                    {{-- -- --}}

                </form>
            </div>
        </div>
    </div>

    <!-- PAUSED TRANSACTION MODAL -->
    <div class="modal fade" id="pausedTrans" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="exampleModalLabel">{{ __('page.Paused Transaction') }}</h1>
                    <div id="searchContainer" class="col-md-6 text-start">
                        <input type="search" class="form-control" id="searchInput">
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div style="height: 80vh; overflow-y: auto;" class="card">
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 50vh; overflow-y: auto; ">
                            <div class="text-center">
                                <h1 class="pausedTitle">{{ __('page.Paused') }}</h1>
                            </div>
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <th>{{ __('page.items Quantity') }}</th>
                                    <th>{{ __('page.paused Time') }}</th>
                                    <th>{{ __('page.Total Price') }}</th>
                                    <th>{{ __('page.Action') }}</th>
                                    <th class="w-1"></th>
                                </thead>
                                <tbody id="pausedBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- RECEIPT MODAL -->
    <div class="modal fade" id="receiptModal" tabindex="-1" role="dialog" aria-labelledby="receiptModalLabel"
        aria-hidden="true" data-bs-keyboard="false">
        <div class="modal-dialog" role="document">
            <div style="height: 90vh; overflow-y: auto;" class="modal-content">
                <div class="modal-header" id="ModalHeaderReceipt">
                    <h5 class="modal-title" id="receiptModalLabel"
                        style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                        <button type="button" class="btn btn-primary btn-lg" id="printReceipt">
                            <i class="fa fa-print"></i> Print
                            <button class="btn btn-warning btn-lg" id="printFacture"
                                style="display: flex; justify-content: space-between; align-items: center"><i
                                    class="fa fa-file-pdf"></i>
                                Pdf</button>
                        </button>
                </div>
                <div class="modal-body d-flex justify-content-center">
                    <div id="receiptContent" class="receipt p-3 bg-white"
                        style="color: #000; background-color: #f0f0f0 ;width: 90%; font-size: 20px; font-weight:bold; font-family: 'Courier New', monospace;">
                        <div class="header text-center mb-2">
                            <div id="receiptLogoContainer" class="mb-2">
                                <img id="receiptLogo" src="" alt="Company Logo" style="max-width: 170px;" />
                            </div>
                            <h5 id="receiptTitle" class="mb-0 fw-bold text-uppercase"></h5>
                            <small id="receiptDesc" class="text-muted d-block"></small>
                        </div>
                        <hr class="my-2" />
                        <div class="content" id="receiptBody">
                        </div>
                        <div style="width: 95%; margin-left: 25px" class="footer text-center mt-3">
                            <p id="receiptSlogan" class=" d-block text-center">THANK YOU FOR CHOOSING Devteam S.A <br>
                                NUMERO TEL: (509) 3319-1859, 2811-7327
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- PROFORMA MODAL -->

    <div class="modal fade" id="proformaReceiptModal" tabindex="-1" role="dialog" aria-labelledby="receiptModalLabel"
        aria-hidden="true" data-bs-keyboard="false">
        <div class="modal-dialog" role="document">
            <div style="height: 90vh; overflow-y: auto;" class="modal-content">
                <div class="modal-header" id="ModalHeaderReceipt">
                    <h5 class="modal-title" id="receiptModalLabel"
                        style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                        <button type="button" class="btn btn-primary btn-lg" id="proformaPrintReceipt">
                            <i class="fa fa-print"></i> Print
                            <button class="btn btn-warning btn-lg" id="printProforma"
                                style="display: flex; justify-content: space-between; align-items: center"><i
                                    class="fa fa-file-pdf"></i>
                                Pdf</button>
                        </button>
                </div>
                <div class="modal-body d-flex justify-content-center">
                    <div id="ProformaReceiptContent" class="receipt p-3 bg-white"
                        style="color: #000; background-color: #f0f0f0 ;width: 90%; font-size: 20px; font-weight:bold; font-family: 'Courier New', monospace;">
                        <div class="header text-center mb-2">
                            <div id="receiptLogoContainer" class="mb-2">
                                <img id="proformaReceiptLogo" src="" alt="Company Logo" style="max-width: 170px;" />
                            </div>
                            <h5 id="proformaReceiptTitle" class="mb-0 fw-bold text-uppercase"></h5>
                            <small id="proformaReceiptDesc" class="text-muted d-block"></small>
                        </div>
                        <hr class="my-2" />
                        <div class="content" id="proformaReceiptBody">
                        </div>
                        <div style="width: 95%; margin-left: 25px" class="footer text-center mt-3">
                            <p id="proformaReceiptSlogan" class=" d-block text-center">THANK YOU FOR CHOOSING Devteam
                                S.A <br>
                                NUMERO TEL: (509) 3319-1859, 2811-7327
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<!-- Modal report -->
<div class="modal fade" id="reportDay" tabindex="-1" aria-labelledby="reportDayLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="reportDayLabel">{{ __('page.Daily Sales Report') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Contenu imprimable -->
            <div class="modal-body" id="reportContent">
                <div class="row mb-3">
                    <div class="col-md-6 user-info">
                        <h5 class="text-primary" id="dateDisplay">{{ __('page.Date') }} : <?php echo date('d/m/Y'); ?></h5>
                        <h5 id="fullname">{{ __('page.User Name') }}: {{ __('page.Chargement...') }}</h5>
                        <p id="userRole" class="mb-0">{{ __('page.Rôle') }}: <span id="roleName">{{ __('page.Chargement...') }}</span></p>
                    </div>
                    <div class="col-md-6 d-flex align-items-center justify-content-end">
                        <button class="btn btn-success me-2" id="printReport">
                            <i class="fas fa-print"></i> {{ __('page.Imprimer') }}
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="salesReportTable">
                        <thead class="table-dark">
                            <tr>
                                <th>{{ __('page.DATE') }}</th>
                                <th>{{ __('page.NO INVOICE') }}</th>
                                <th>{{ __('page.ITEMS') }}</th>
                                <th>{{ __('page.DISCOUNT') }}</th>
                                <th>{{ __('page.TAX') }}</th>
                                <th>{{ __('page.PAYMENT METHOD') }}</th>
                                <th>{{ __('page.TOTAL') }}</th>
                                <th>{{ __('page.CURRENCY') }}</th> <!-- Nouvelle colonne -->
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Les données seront chargées via AJAX -->
                        </tbody>
                        <tfoot>
                            <tr class="table-info">
                                <th colspan="2">{{ __('page.TOTAL') }}</th>
                                <th id="totalQuantity">0</th>
                                <th id="totalDiscount">0.00</th>
                                <th id="totalTax">0.00</th>
                                <th></th> <!-- Colonne méthode de paiement (vide) -->
                                <th id="totalAmount">0.00</th>
                                <th></th> <!-- Colonne devise (vide) -->
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Nouvelle section : Résumé par devise -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>{{ __('page.Summary by Currency') }}</h5>
                        <div id="currencySummary" class="row"></div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">{{ __('page.Close') }}</button>
            </div>
        </div>
    </div>
</div>







   


    <!-- Modal de Documentation -->
    <div class="modal fade" id="help" tabindex="-1" aria-labelledby="helpLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="helpLabel">
                        <i class="bi bi-info-circle-fill me-2"></i>Documentation du Système de Point de Vente
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">

                    <!-- Navigation par onglets -->
                    <div class="border-bottom">
                        <ul class="nav nav-tabs nav-justified mb-0 px-3 pt-2" id="docTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-semibold" id="basics-tab" data-bs-toggle="tab"
                                    data-bs-target="#basics" type="button" role="tab">
                                    <i class="bi bi-house-door me-1"></i>Fonctionnalités de Base
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-semibold" id="process-tab" data-bs-toggle="tab"
                                    data-bs-target="#process" type="button" role="tab">
                                    <i class="bi bi-currency-exchange me-1"></i>Processus de Vente
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-semibold" id="advanced-tab" data-bs-toggle="tab"
                                    data-bs-target="#advanced" type="button" role="tab">
                                    <i class="bi bi-star me-1"></i>Fonctions Avancées
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content p-4" id="docTabsContent">

                        <!-- Onglet 1: Fonctionnalités de Base -->
                        <div class="tab-pane fade show active" id="basics" role="tabpanel" aria-labelledby="basics-tab">

                            <div class="doc-section mb-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="bi bi-search text-primary fs-4"></i>
                                    </div>
                                    <h4 class="mb-0">Recherche de Produits</h4>
                                </div>
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title text-primary">Item Lookup</h6>
                                        <p class="card-text">Utilisez cette fonction pour rechercher des produits dans
                                            votre base de données.</p>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item d-flex align-items-center">
                                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                                Recherche par nom, code produit ou référence
                                            </li>
                                            <li class="list-group-item d-flex align-items-center">
                                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                                Recherche par code-barres en utilisant un scanner
                                            </li>
                                            <li class="list-group-item d-flex align-items-center">
                                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                                Les résultats s'affichent en temps réel
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="doc-section">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="bi bi-cart text-success fs-4"></i>
                                    </div>
                                    <h4 class="mb-0">Gestion du Panier</h4>
                                </div>
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title text-success">Ajout au panier</h6>
                                        <p class="card-text">Après avoir trouvé un produit, ajoutez-le au panier en
                                            spécifiant la quantité.</p>
                                    </div>
                                </div>
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <h6 class="card-title text-danger">Empty Cart</h6>
                                        <p class="card-text">Ce bouton permet de vider complètement le panier et
                                            recommencer une nouvelle vente.</p>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Onglet 2: Processus de Vente -->
                        <div class="tab-pane fade" id="process" role="tabpanel" aria-labelledby="process-tab">

                            <div class="doc-section mb-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="bi bi-receipt text-info fs-4"></i>
                                    </div>
                                    <h4 class="mb-0">Finalisation de la Vente</h4>
                                </div>

                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-primary rounded-pill me-2">1</span>
                                            <h6 class="mb-0 text-primary">Vérification du panier</h6>
                                        </div>
                                        <p class="card-text">Assurez-vous que tous les articles et quantités sont
                                            corrects.</p>
                                    </div>
                                </div>

                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-primary rounded-pill me-2">2</span>
                                            <h6 class="mb-0 text-primary">Sélection du mode de paiement</h6>
                                        </div>
                                        <p class="card-text">Choisissez entre paiement en espèces (Cash) ou par carte
                                            (Credit).</p>
                                    </div>
                                </div>

                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-primary rounded-pill me-2">3</span>
                                            <h6 class="mb-0 text-primary">Saisie du montant</h6>
                                        </div>
                                        <p class="card-text">Entrez le montant donné par le client. Le système
                                            calculera
                                            automatiquement la monnaie à rendre.</p>
                                        <p class="text-muted mb-0">
                                            <i class="bi bi-mouse"></i> Utilisez la souris si vous n'avez pas de
                                            clavier
                                        </p>
                                    </div>
                                </div>

                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-primary rounded-pill me-2">4</span>
                                            <h6 class="mb-0 text-primary">Validation</h6>
                                        </div>
                                        <p class="card-text">Cliquez sur "Valider" pour finaliser la transaction. Un
                                            reçu sera généré automatiquement.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="doc-section">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="bi bi-pause-circle text-warning fs-4"></i>
                                    </div>
                                    <h4 class="mb-0">Fonction Pause</h4>
                                </div>
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <p class="card-text">Le bouton "Pause" permet de mettre en attente une
                                            transaction en cours pour pouvoir servir un autre client, puis reprendre là
                                            où vous vous étiez arrêté.</p>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Onglet 3: Fonctions Avancées -->
                        <div class="tab-pane fade" id="advanced" role="tabpanel" aria-labelledby="advanced-tab">

                            <div class="doc-section mb-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-purple bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="bi bi-file-text text-purple fs-4"></i>
                                    </div>
                                    <h4 class="mb-0">Proformat</h4>
                                </div>
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <p class="card-text">La fonction "Proformat" permet de générer un devis ou une
                                            facture proforma qui peut être envoyé au client pour approbation avant la
                                            finalisation de la vente.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="doc-section mb-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="bi bi-percent text-danger fs-4"></i>
                                    </div>
                                    <h4 class="mb-0">Remises</h4>
                                </div>
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <p class="card-text">Seul le Super Administrateur peut appliquer des remises
                                            spéciales sur les transactions.</p>
                                        <p class="card-text">Pour appliquer une remise :</p>
                                        <ol class="list-steps">
                                            <li>Sélectionnez l'article ou la transaction entière</li>
                                            <li>Cliquez sur l'option "Remise"</li>
                                            <li>Entrez le pourcentage ou le montant de la remise</li>
                                            <li>Validez avec les droits administrateur</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>

                            <div class="doc-section">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="bi bi-journal-text text-info fs-4"></i>
                                    </div>
                                    <h4 class="mb-0">Fichier de Vente</h4>
                                </div>
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <p class="card-text">Après chaque transaction, le système génère un fichier de
                                            vente contenant :</p>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item d-flex align-items-center">
                                                <i class="bi bi-check-lg text-primary me-2"></i>
                                                Date et heure de la transaction
                                            </li>
                                            <li class="list-group-item d-flex align-items-center">
                                                <i class="bi bi-check-lg text-primary me-2"></i>
                                                Liste détaillée des articles vendus
                                            </li>
                                            <li class="list-group-item d-flex align-items-center">
                                                <i class="bi bi-check-lg text-primary me-2"></i>
                                                Montants totaux, taxes et remises appliquées
                                            </li>
                                            <li class="list-group-item d-flex align-items-center">
                                                <i class="bi bi-check-lg text-primary me-2"></i>
                                                Mode de paiement utilisé
                                            </li>
                                            <li class="list-group-item d-flex align-items-center">
                                                <i class="bi bi-check-lg text-primary me-2"></i>
                                                Nom du caissier
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Fermer</button>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Calculatrice -->
    <div id="calculateModalpos" class="modal fade">
        <div class="modal-dialog modal-sm">
            <div class="modal-content calculator-modal">
                <div class="modal-header">
                    <h5 class="modal-title">Calculatrice</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="calculator">
                        <div class="calculator-display">
                            <div id="calculatorExpression" class="calculator-expression"></div>
                            <input type="text" id="calculatorInput" class="form-control" readonly>
                        </div>
                        <div class="calculator-buttons">
                            <div class="calculator-row">
                                <button class="calculator-btn function" data-action="clear">C</button>
                                <button class="calculator-btn function" data-action="backspace">⌫</button>
                                <button class="calculator-btn function" data-action="percent">%</button>
                                <button class="calculator-btn operator" data-operator="÷">÷</button>
                            </div>
                            <div class="calculator-row">
                                <button class="calculator-btn number">7</button>
                                <button class="calculator-btn number">8</button>
                                <button class="calculator-btn number">9</button>
                                <button class="calculator-btn operator" data-operator="×">×</button>
                            </div>
                            <div class="calculator-row">
                                <button class="calculator-btn number">4</button>
                                <button class="calculator-btn number">5</button>
                                <button class="calculator-btn number">6</button>
                                <button class="calculator-btn operator" data-operator="-">-</button>
                            </div>
                            <div class="calculator-row">
                                <button class="calculator-btn number">1</button>
                                <button class="calculator-btn number">2</button>
                                <button class="calculator-btn number">3</button>
                                <button class="calculator-btn operator" data-operator="+">+</button>
                            </div>
                            <div class="calculator-row">
                                <button class="calculator-btn number zero">0</button>
                                <button class="calculator-btn number">.</button>
                                <button class="calculator-btn equals" id="calculateResult">=</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Exhange Currency --}}
    <div id="exchangeCurrencyModal" class="modal fade">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header justify-content-left bg bg-secondary border-0">
                    <h3 class="text-white mt-3"><b>Exchange Currency</b></h3>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.settings.addexchangecurrency') }}" id="ExchCurrAddForm">
                        {{-- --filled input for add --}}
                        <input type="number" step="0.01" id="equivalent_amountId" name="equivalent_amount"
                            required="false" hidden>
                        <input type="number" id="exchangeRateId" name="exchange_rate_id" required="false" hidden>
                        <input type="number" id="exchangeRateValue" name="exchange_value" required="false" hidden>
                        {{-- --filled input for add --}}
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <select name="type_exchange" id="type_exchangeSelect"
                                    class="form-select text-center fw-bold p-3 shadow-sm rounded-3">
                                    <option value="" disabled selected>Select Rate</option>
                                    <option value="1">Rate Buying</option>
                                    <option value="2">Rate Selling</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <select name="currency_id" id="currency_idSelect"
                                    class="form-select text-center fw-bold p-3 shadow-sm rounded-3">
                                    <option value="" disabled selected>Select Currency</option>
                                    @foreach ($allCurrency->slice(1) as $Currency)
                                        <option class="fw-bold p-2" value="{{ $Currency->id }}">
                                            {{ $Currency->currency_name }}
                                            [{{ $Currency->currency_abbrv }}]
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row col-md-12 mt-2">
                            <div class="col-md-6 text-center">
                                <div class="card d-flex flex-column justify-content-start p-3  bg-primary-transparent border-0"
                                    style="height: 200px;">
                                    <h1>Rate</h1>
                                    <h1 class="mt-4" style="color: #5db6ff; font-size: 3.5rem; font-weight: bold;"
                                        id="taux-display"></h1>
                                </div>
                            </div>
                            <div class="col-md-6 text-center">
                                <div class="card d-flex flex-column justify-content-start p-3  bg-warning-transparent border-0"
                                    style="height: 200px;">
                                    <h1>Equivalent</h1>
                                    <h1 class="mt-4" style="color: #97997d; font-size: 3.5rem; font-weight: bold;"
                                        id="equivalent-display"></h1>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-md-12 mt-4">
                            <select name="customer_id" id="customerIdSelect"
                                class="form-select text-center fw-bold p-3 shadow-sm rounded-3 selectizeCustomer">
                                <option value="" disabled selected>Select Customer</option>
                            </select>
                        </div> --}}
                        <div class="col-md-12 mt-4">
                            <input type="text" placeholder="Add Customer's Full Name" name="customer_fullname"
                                class="form-control text-center fw-bold p-3 shadow-sm rounded-3">
                        </div>
                        <div class="col-md-12">
                            <input type="number" step="0.01" name="exchange_amount" id="exchange_amount"
                                placeholder="Add Exchange Amount"
                                class="form-control text-center mt-2 fw-bold p-3 shadow-sm rounded-3">
                        </div>
                        <div class="col-md-12 text-center mt-4">
                            <button class="btn btn-danger btn-lg" data-bs-dismiss="modal"
                                style="font-size: 1rem;">Cancel</button>
                            <button class="btn btn-success btn-lg" style="font-size: 1rem;">Proceed</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ROUTE EXPORT SCRIPT --}}
    <script>
        const customerSearchRoute = "{{ route('customer.search') }}";
        const exchangeCurrencyAddRoute = "{{ route('admin.settings.addexchangecurrency') }}"
        const rateFetchingRoute = "{{ route('admin.exchangeCurrency.ratefetch') }}"
    </script>
    {{-- ROUTE EXPORT SCRIPT --}}


    <!-- Libs JS -->
    <script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/tabler.js') }}" defer></script>
    <script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>

    <script src="{{ asset('assets/js/admin/dataTablesCustom.js') }}"></script>
    <script src="{{ asset('assets/js/admin/pos.js') }}"></script>
    <script src="{{ asset('assets/js/admin/static_date_time.js') }}"></script>
    <!-- qz-tray help to print the receipt without showing the print dialog box, {the sofware must be installed as well} -->
    <script src="{{ asset('assets/js/cdn/qz-tray.min.js') }}"></script>
    <!-- Inclure les fichiers JavaScript de la bibliothèque -->
    <script src="{{ asset('assets/keyboard/jquery.keyboard.js') }}"></script>
    <script src="{{ asset('assets/keyboard/jquery.keyboard.extension-all.min.js') }}"></script>

    <script src="{{ asset('assets/keyboard/jquery.keyboard.min.js') }}"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/virtual-keyboard/1.30.0/js/jquery.keyboard.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/print-js/1.6.0/print.min.js"></script>


    </head>



</body>

</html>

<script>
    let currentUserPos = @json($user);

    // If user has an employee relationship, use that
    let currentEmployee = @json($user->employee);

    console.log("Logged in user:", currentUserPos);
    console.log("Employee record:", currentEmployee);

    // You can directly grab fname + lname if employee exists
    let fullName = currentEmployee ?
        currentEmployee.fname + " " + currentEmployee.lname :
        currentUserPos.name;

    console.log("Full name:", fullName);

    $(document).ready(() => {
        document.getElementById('printReceipt').onclick = function () {
            printReceiptAuto();
        };

        document.getElementById('printExchangeReceipt').onclick = function () {
            exchangeCurrprintReceiptAuto();
        };

        document.getElementById('proformaPrintReceipt').onclick = function () {
            proformaPrintReceiptAuto();
        };


        document.getElementById('printFacture').onclick = function () {
            printFacture();
        };


        document.getElementById('printProforma').onclick = function () {
            printProforma();
        };


        document.getElementById('proforma-btn').onclick = function () {
            genProforma(currentEmployee);
        }

        $('#tax').click(function () {
            admAccountCheck('tax');
        });

        $('#discount').click(function () {
            admAccountCheck('discount');
        });

    });


    document.addEventListener('DOMContentLoaded', function () {
        // Delegate the click event to the table
        document.querySelector('#table tbody').addEventListener('click', function (event) {
            // First button (receiptContentReprint)
            const target = event.target.closest('.reprint');
            if (target) {
                const row = target.closest('tr');
                const saleCode = row.dataset.salecode;
                const clerk = row.dataset.clerk;
                const saleItems = JSON.parse(row.dataset.saleItems);
                const tax = parseFloat(row.dataset.tax);
                const discount = parseFloat(row.dataset.discount);
                const subtotal = parseFloat(row.dataset.subtotal);
                const grandTotal = parseFloat(row.dataset.total);
                const dateInvoice = row.dataset.invoicedate;
                const tenderedAmount = parseFloat(row.dataset.tendered);
                const paymentMethod = row.dataset.payment_method;
                const customerName = row.dataset.customer_name;

                receiptContentReprint(
                    saleCode,
                    clerk,
                    saleItems,
                    tax,
                    discount,
                    subtotal,
                    grandTotal,
                    tenderedAmount,
                    dateInvoice,
                    paymentMethod,
                    customerName
                );
                return; // stop here if this button was clicked
            }

            // Second button (printFactureReprint)
            const target2 = event.target.closest('.reprintFacture');
            if (target2) {
                const row = target2.closest('tr');
                const saleCode = row.dataset.salecode;
                const clerk = row.dataset.clerk;
                const saleItems = JSON.parse(row.dataset.saleItems);
                const tax = parseFloat(row.dataset.tax);
                const discount = parseFloat(row.dataset.discount);
                const subtotal = parseFloat(row.dataset.subtotal);
                const grandTotal = parseFloat(row.dataset.total);
                const dateInvoice = row.dataset.invoicedate;
                const tenderedAmount = parseFloat(row.dataset.tendered);
                const paymentMethod = row.dataset.payment_method;
                const customerName = row.dataset.customer_name;

                printFactureReprint(
                    saleCode,
                    clerk,
                    saleItems,
                    tax,
                    discount,
                    subtotal,
                    grandTotal,
                    tenderedAmount,
                    dateInvoice,
                    paymentMethod,
                    customerName
                );
            } else {
                console.log("an error s occured while searching for the button")
            }
        });


        document.addEventListener('click', function (event) {
            const target = event.target.closest('.exchangeReprint');
            if (!target) return;

            const row = target.closest('tr');
            if (!row) {
                console.error("No table row found for the clicked button.");
                return;
            }

            // Get values from table cells
            const code = row.querySelector('td:nth-child(1) .badge')?.textContent.trim() || '';
            const clerk = row.querySelector('td:nth-child(2)')?.textContent.trim() || '';
            const customer = row.querySelector('td:nth-child(3)')?.textContent.trim() || '';
            const currency = row.querySelector('td:nth-child(4) .fw-semibold')?.textContent.trim() ||
                '';
            const type = row.querySelector('td:nth-child(5) .badge')?.textContent.trim() || '';
            const rate = row.querySelector('td:nth-child(6)')?.textContent.trim() || '';
            const amount = row.querySelector('td:nth-child(7)')?.textContent.trim() || '';
            const equivalent = row.querySelector('td:nth-child(8)')?.textContent.trim() || '';
            const created = row.querySelector('td:nth-child(9) small')?.textContent.trim() || '';

            // You can log it to check
            console.log({
                code,
                clerk,
                customer,
                currency,
                type,
                rate,
                amount,
                equivalent,
                created
            });

            exchangeReceiptReprint(
                code,
                clerk,
                customer,
                currency,
                type,
                rate,
                amount,
                equivalent,
                created
            );

        });



    });

    $(document).ready(function () {
        // Set focus to the barcodeInput field
        $('#barcodeInput').focus();
    });




    // JavaScript pour le rapport journalier des ventes
    $(document).ready(function () {

        // Charger le rapport au moment de l'ouverture du modal
        $('#reportDay').on('shown.bs.modal', function () {
            loadDailyReport();
        });

        // Impression avec printJS
        $('#printReport').click(function () {
            try {
                printJS({
                    printable: 'reportContent',
                    type: 'html',
                    targetStyles: ['*'],
                    style: `
                @media print {
                    @page {
                        size: A4 landscape;
                        margin: 10mm;
                    }
                    body {
                        -webkit-print-color-adjust: exact;
                        font-size: 12px;
                        font-family: 'Arial', sans-serif;
                    }
                    .table-responsive {
                        overflow: visible !important;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-bottom: 20px;
                        font-size: 11px;
                    }
                    table th, table td {
                        border: 1px solid #000;
                        padding: 6px 8px;
                        text-align: center;
                        white-space: nowrap;
                    }
                    table th {
                        background-color: #f2f2f2 !important;
                        font-weight: bold;
                        color: #000 !important;
                    }
                    .table-info {
                        background-color: #e9ecef !important;
                        font-weight: bold;
                    }
                    .table-dark {
                        background-color: #343a40 !important;
                        color: white !important;
                    }
                    h5, p {
                        margin: 0;
                        padding: 2px 0;
                    }
                    .user-info {
                        margin-bottom: 15px;
                        padding: 10px;
                        background-color: #f8f9fa;
                        border-radius: 5px;
                        border: 1px solid #dee2e6;
                    }
                    .modal-header, .modal-footer {
                        display: none;
                    }
                    #reportContent {
                        padding: 20px;
                    }
                    .table-sm {
                        font-size: 11px;
                    }
                    .table-sm th, .table-sm td {
                        padding: 4px 8px;
                    }
                }
                .no-print {
                    display: none !important;
                }
            `,
                    onPrintDialogClose: function () {
                        console.log("Print dialog closed");
                    }
                });
            } catch (e) {
                console.error("Erreur impression:", e);
                // Fallback: ouvrir la boîte de dialogue d'impression standard
                var printContents = document.getElementById('reportContent').innerHTML;
                var originalContents = document.body.innerHTML;
                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                location.reload();
            }
        });

        // Mise à jour du tableau et des résumés
// Mise à jour du tableau et des résumés
function updateReportTable(data, summary, summaryByCurrency) {
    var tbody = $('#salesReportTable tbody');
    tbody.empty();

    // Informations utilisateur
    $('#fullname').text('Nom Utilisateur : ' + summary.full_name);
    $('#roleName').text(summary.role_name);

    // Remplir les lignes du tableau
    if (data.length === 0) {
        tbody.append('<tr><td colspan="8" class="text-center">Aucune vente aujourd\'hui</td></tr>');
    } else {
        data.forEach(function (sale) {
            var date = new Date(sale.created_at);
            var formattedDate = date.toLocaleDateString('fr-FR');
            var discount = sale.discount ? parseFloat(sale.discount).toFixed(2) : '0.00';
            var tax = sale.tax ? parseFloat(sale.tax).toFixed(2) : '0.00';
            var total = parseFloat(sale.total).toFixed(2);

            tbody.append(
                '<tr>' +
                '<td>' + formattedDate + '</td>' +
                '<td>' + sale.sale_code + '</td>' +
                '<td>' + sale.total_items + '</td>' +
                '<td>' + discount + '</td>' +
                '<td>' + tax + '</td>' +
                '<td>' + sale.payment_method + '</td>' +
                '<td>' + total + ' ' + sale.sale_currency + '</td>' +
                '<td>' + sale.sale_currency + '</td>' +
                '</tr>'
            );
        });
    }

    // --- Reconstruction du pied de tableau (tfoot) ---
    var $tfoot = $('#salesReportTable tfoot');
    $tfoot.empty(); // On vide pour recréer dynamiquement

    // Lignes pour chaque devise (sans la ligne globale)
    if (summaryByCurrency) {
        $.each(summaryByCurrency, function(currency, currData) {
            var currencyRow = $('<tr class="table-info"></tr>'); // Classe pour mettre en évidence
            currencyRow.append('<th colspan="2">TOTAL ' + currency + '</th>'); // Première cellule "TOTAL USD" / "TOTAL HTG"
            currencyRow.append('<th>' + currData.total_items + '</th>');
            currencyRow.append('<th>' + currData.total_discount.toFixed(2) + '</th>');
            currencyRow.append('<th>' + currData.total_tax.toFixed(2) + '</th>');
            currencyRow.append('<th></th>'); // Colonne méthode de paiement (vide)
            currencyRow.append('<th>' + currData.total_sales.toFixed(2) + ' ' + currency + '</th>'); // Montant avec devise
            currencyRow.append('<th></th>'); // Colonne devise (vide, car déjà dans la cellule précédente)
            $tfoot.append(currencyRow);
        });
    }

    // --- Résumé par devise (cartes) ---
    var $currencyDiv = $('#currencySummary');
    $currencyDiv.empty();

    if (summaryByCurrency) {
        $.each(summaryByCurrency, function(currency, data) {
            var col = $('<div class="col-md-6 mb-3"></div>');
            var card = 
                '<div class="card">' +
                '<div class="card-header bg-primary text-white">' + currency + '</div>' +
                '<div class="card-body">' +
                '<table class="table table-sm mb-0">' +
                '<tr><th>Transactions :</th><td>' + data.total_transactions + '</td></tr>' +
                '<tr><th>Articles vendus :</th><td>' + data.total_items + '</td></tr>' +
                '<tr><th>Remise totale :</th><td>' + data.total_discount.toFixed(2) + ' ' + currency + '</td></tr>' +
                '<tr><th>Taxe totale :</th><td>' + data.total_tax.toFixed(2) + ' ' + currency + '</td></tr>' +
                '<tr><th>Ventes totales :</th><td>' + data.total_sales.toFixed(2) + ' ' + currency + '</td></tr>' +
                '<tr><th>Moyenne par transaction :</th><td>' + data.average_transaction.toFixed(2) + ' ' + currency + '</td></tr>' +
                '</table>' +
                '</div>' +
                '</div>';
            col.html(card);
            $currencyDiv.append(col);
        });
    }
}

// Appel AJAX modifié pour utiliser les nouvelles données
function loadDailyReport() {
    $.ajax({
        url: '/sale/daily-report',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                updateReportTable(response.data, response.summary, response.summary_by_currency);
            } else {
                alert('Erreur lors du chargement du rapport: ' + response.message);
            }
        },
        error: function (xhr, status, error) {
            console.error('Erreur AJAX:', error);
            alert('Erreur de connexion: ' + error);
        }
    });
}

        
    });



    // JavaScript pour l'horloge en temps réel
    (function () {
        const el = document.getElementById('current-time');

        function capitalizeFirst(s) {
            return s.charAt(0).toUpperCase() + s.slice(1);
        }

        function updateClock() {
            const now = new Date();
            // Utilise la locale FR + fuseau du navigateur
            const datePart = new Intl.DateTimeFormat('fr-FR', {
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            }).format(now);

            const timePart = new Intl.DateTimeFormat('fr-FR', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            }).format(now);

            el.textContent = `${capitalizeFirst(datePart)} • ${timePart}`;
            el.setAttribute('title', now.toString()); // astuce : info complète au survol
        }

        updateClock(); // première mise à jour immédiate
        setInterval(updateClock, 1000); // puis toutes les secondes
    })();



    // JavaScript pour la calculatrice améliorée
    // JavaScript pour la calculatrice améliorée
    document.addEventListener('DOMContentLoaded', function () {
        const calculatorInput = document.getElementById('calculatorInput');
        const calculatorExpression = document.getElementById('calculatorExpression');
        const numberButtons = document.querySelectorAll('.calculator-btn.number');
        const operatorButtons = document.querySelectorAll('.calculator-btn.operator');
        const functionButtons = document.querySelectorAll('.calculator-btn.function');
        const equalsButton = document.getElementById('calculateResult');
        const modal = document.getElementById('calculateModalpos');

        let currentInput = '';
        let previousInput = '';
        let operation = null;
        let shouldResetScreen = false;
        let fullExpression = '';

        // Initialiser l'écran avec 0
        calculatorInput.value = "0";

        // Ajouter des écouteurs d'événements aux boutons numériques
        numberButtons.forEach(button => {
            button.addEventListener('click', () => appendNumber(button.textContent));
        });

        // Ajouter des écouteurs d'événements aux boutons d'opérateurs
        operatorButtons.forEach(button => {
            button.addEventListener('click', () => chooseOperation(button.dataset.operator));
        });

        // Ajouter des écouteurs d'événements aux boutons de fonction
        functionButtons.forEach(button => {
            button.addEventListener('click', () => {
                if (button.dataset.action === 'clear') {
                    clear();
                } else if (button.dataset.action === 'backspace') {
                    backspace();
                } else if (button.dataset.action === 'percent') {
                    percent();
                }
            });
        });

        // Écouteur pour le bouton égal
        equalsButton.addEventListener('click', compute);

        // Fonction pour ajouter un nombre
        function appendNumber(number) {
            if (calculatorInput.value === '0' || shouldResetScreen) {
                resetScreen();
            }

            // Gérer la virgule décimale
            if (number === '.' && currentInput.includes('.')) return;

            currentInput += number;
            updateDisplay();
        }

        // Fonction pour réinitialiser l'affichage courant
        function resetScreen() {
            currentInput = '';
            shouldResetScreen = false;
        }

        // Fonction pour mettre à jour l'affichage
        function updateDisplay() {
            calculatorInput.value = currentInput || "0";

            if (operation && previousInput) {
                calculatorExpression.textContent = `${previousInput} ${operation} ${currentInput}`;
            } else {
                calculatorExpression.textContent = fullExpression;
            }
        }

        // Fonction pour effacer tout
        function clear() {
            currentInput = '';
            previousInput = '';
            operation = null;
            fullExpression = '';
            calculatorExpression.textContent = '';
            calculatorInput.value = "0"; // Toujours revenir à 0
        }

        // Fonction pour effacer le dernier caractère
        function backspace() {
            currentInput = currentInput.toString().slice(0, -1);
            if (currentInput === '' || currentInput === '-') {
                currentInput = '';
            }
            updateDisplay();
        }

        // Fonction pour convertir en pourcentage
        function percent() {
            if (currentInput !== '') {
                currentInput = (parseFloat(currentInput) / 100).toString();
                updateDisplay();
            }
        }

        // Fonction pour choisir une opération
        function chooseOperation(op) {
            if (currentInput === '') return;

            if (previousInput !== '') {
                compute();
            }

            operation = op;
            previousInput = currentInput;
            shouldResetScreen = true;

            calculatorExpression.textContent = `${previousInput} ${operation}`;
        }

        // Fonction pour effectuer le calcul
        function compute() {
            if (operation === null || previousInput === '' || currentInput === '') return;

            let computation;
            const prev = parseFloat(previousInput);
            const current = parseFloat(currentInput);

            if (isNaN(prev) || isNaN(current)) return;

            switch (operation) {
                case '+':
                    computation = prev + current;
                    break;
                case '-':
                    computation = prev - current;
                    break;
                case '×':
                    computation = prev * current;
                    break;
                case '÷':
                    if (current === 0) {
                        alert("Division par zéro impossible");
                        clear();
                        return;
                    }
                    computation = prev / current;
                    break;
                default:
                    return;
            }

            fullExpression = `${previousInput} ${operation} ${currentInput} = ${computation}`;
            calculatorExpression.textContent = fullExpression;

            currentInput = computation.toString();
            operation = null;
            previousInput = '';
            updateDisplay();
        }

        // ✅ Gestion du clavier uniquement quand le modal est ouvert
        function handleKeyboard(event) {
            if (/[0-9]/.test(event.key)) {
                appendNumber(event.key);
            } else if (event.key === '.') {
                appendNumber('.');
            } else if (['+', '-', '*', '/'].includes(event.key)) {
                let op = event.key;
                if (op === '*') op = '×';
                if (op === '/') op = '÷';
                chooseOperation(op);
            } else if (event.key === 'Enter' || event.key === '=') {
                compute();
            } else if (event.key === 'Backspace') {
                backspace();
            } else if (event.key === 'Escape') {
                clear();
            } else if (event.key === '%') {
                percent();
            }
        }

        // ➡️ Activer clavier quand le modal s'ouvre
        modal.addEventListener('shown.bs.modal', function () {
            document.addEventListener('keydown', handleKeyboard);
        });

        // ➡️ Désactiver clavier et vider calculatrice quand le modal se ferme
        modal.addEventListener('hidden.bs.modal', function () {
            document.removeEventListener('keydown', handleKeyboard);
            clear(); // Réinitialiser automatiquement à 0
        });
    });

    $(document).ready(function () {
        // Initialiser DataTables Items lookup avec pagination fixe
        var table = $('#itemLookupTable').DataTable({
            "paging": true,
            "pageLength": 200, // 200 éléments par page
            "lengthChange": false, // Désactiver le changement de longueur
            "responsive": true,
            "autoWidth": false,
            "dom": '<"top"f>rt<"bottom"p><"clear">', // Pagination simplifiée
            "language": {
                "search": "_INPUT_",
                "searchPlaceholder": "Search products...",
                "info": "Showing page _PAGE_ of _PAGES_",
                "infoEmpty": "No records available",
                "paginate": {
                    "first": "First",
                    "last": "Last",
                    "next": "Next",
                    "previous": "Previous"
                }
            }
        });

        // Filtrer les sous-catégories en fonction de la catégorie sélectionnée
        $('#categoryFilter').on('change', function () {
            var categoryId = $(this).val();
            $('#subcategoryFilter').val('');

            if (categoryId) {
                $('#subcategoryFilter option').hide();
                $('#subcategoryFilter option[data-category="' + categoryId + '"]').show();
                $('#subcategoryFilter option[value=""]').show();
            } else {
                $('#subcategoryFilter option').show();
            }

            applyFilters();
        });

        // Filtrer les produits
        $('#subcategoryFilter').on('change', applyFilters);

        // Réinitialiser les filtres
        $('#resetFilters').on('click', function () {
            $('#categoryFilter').val('');
            $('#subcategoryFilter').val('').trigger('change');
            $('#subcategoryFilter option').show();
            table.search('').columns().search('').draw();
        });

        function applyFilters() {
            var categoryText = $('#categoryFilter option:selected').text().trim();
            var subcategoryText = $('#subcategoryFilter option:selected').text().trim();

            // Filtrer par catégorie (colonne 5)
            if (categoryText && categoryText !== "All Categories") {
                table.column(5).search('^' + categoryText + '$', true, false).draw();
            } else {
                table.column(5).search('').draw();
            }

            // Filtrer par sous-catégorie (colonne 6)
            if (subcategoryText && subcategoryText !== "All Subcategories") {
                table.column(6).search('^' + subcategoryText + '$', true, false).draw();
            } else {
                table.column(6).search('').draw();
            }
        }
    });


    // Initialiser DataTables pour les services
    $(document).ready(function () {
        if ($('#itemServiceTable').length) {
            $('#itemServiceTable').DataTable({
                "paging": true,
                "pageLength": 100,
                "lengthChange": false,
                "responsive": true,
                "autoWidth": false,
                "dom": '<"top"f>rt<"bottom"p><"clear">',
                "language": {
                    "search": "_INPUT_",
                    "searchPlaceholder": "Search services...",
                    "info": "Showing page _PAGE_ of _PAGES_",
                    "infoEmpty": "No records available",
                    "paginate": {
                        "first": "First",
                        "last": "Last",
                        "next": "Next",
                        "previous": "Previous"
                    }
                }
            });
        }
    });

    // Gestion améliorée du responsive
    $(document).ready(function () {
        // Détection automatique du device et ajustements
        function handleResponsiveAdjustments() {
            const isMobile = window.innerWidth <= 1024;

            if (isMobile) {
                // Cacher les éléments non essentiels sur mobile
                $('.navbar-nav.sm-icons a span').hide();
                $('.btn span').hide();

                // Ajuster les modals
                $('.modal-dialog').addClass('modal-mobile');

                // Désactiver le clavier virtuel
                $('.ui-keyboard').hide();
                $('#tendered_amount_keyboard').hide();
            } else {
                // Restaurer les éléments sur desktop
                $('.navbar-nav.sm-icons a span').show();
                $('.btn span').show();
                $('.modal-dialog').removeClass('modal-mobile');
            }
        }

        // Exécuter au chargement et au redimensionnement
        handleResponsiveAdjustments();
        $(window).resize(handleResponsiveAdjustments);

        // Optimisation pour les touches tactiles
        $('.btn').on('touchstart', function () {
            $(this).addClass('btn-active');
        }).on('touchend', function () {
            $(this).removeClass('btn-active');
        });
    });

    $(document).ready(function () {
        // Ajustement responsive pour le champ de recherche
        function adjustSearchField() {
            const isMobile = window.innerWidth <= 768;
            const searchBtn = $('.search-btn');
            const searchText = $('.search-text');

            if (isMobile) {
                // Sur mobile : icône seulement, texte caché
                searchText.hide();
                searchBtn.css('min-width', '60px');
            } else {
                // Sur desktop : icône + texte
                searchText.show();
                searchBtn.css('min-width', '120px');
            }
        }

        // Exécuter au chargement et au redimensionnement
        adjustSearchField();
        $(window).resize(adjustSearchField);

        // Focus automatique sur le champ code-barres
        $('#barcodeInput').focus();
    });


    // DataTables pour la table des clients
    $(document).ready(function () {
        // Initialiser DataTables pour la table des clients
        var customersTable = $('#customersTable').DataTable({
            "pageLength": 50, // 50 éléments par page
            "lengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            "language": {
                "search": "{{ __('page.Search') }}:",
                "lengthMenu": "{{ __('page.Show _MENU_ entries') }}",
                "info": "{{ __('page.Showing _START_ to _END_ of _TOTAL_ entries') }}",
                "infoEmpty": "{{ __('page.Showing 0 to 0 of 0 entries') }}",
                "infoFiltered": "({{ __('page.filtered from _MAX_ total entries') }})",
                "zeroRecords": "{{ __('page.No matching records found') }}",
                "paginate": {
                    "first": "{{ __('page.First') }}",
                    "last": "{{ __('page.Last') }}",
                    "next": "{{ __('page.Next') }}",
                    "previous": "{{ __('page.Previous') }}"
                }
            },
            "responsive": true,
            "autoWidth": false,
            "order": [
                [1, 'asc']
            ] // Tri par nom par défaut
        });

        // Recherche en temps réel
        $('#customersTable_filter input').attr('placeholder', '{{ __('page.Search customers...') }}');

        // Gestion de la sélection du client
        // Gestion de la sélection du client avec affichage compact
        $('#customersTable tbody').on('click', '.customerSelect', function () {
            var customerId = $(this).data('customer_id');
            var row = $(this).closest('tr');
            var firstName = row.find('td:eq(0)').text();
            var lastName = row.find('td:eq(1)').text();
            var creditLimit = parseFloat(row.find('td:eq(3)').text().replace(/[^0-9.-]+/g, "")) || 0;


            // Récupérer l'abréviation de la devise depuis la cellule (elle contient maintenant "5000 HTG")
            var cellText = row.find('td:eq(3)').text();
            var match = cellText.match(/[A-Z]{3}$/);
            var currency = match ? match[0] : 'HTG';

            // Récupérer le total de la vente actuelle
            var grandTotal = parseFloat($('#grandTotal').text().replace('$', '').replace(',', '')) || 0;

            // Calculer le montant restant
            var remainingAmount = creditLimit - grandTotal;

            // Mettre à jour les champs
            $('.customerName').val(firstName + ' ' + lastName);
            $('#customerId').val(customerId);
            $('#creditAmount').val(remainingAmount.toFixed(2));

            // Mettre à jour l'affichage compact
            updateCompactCreditDisplay(creditLimit, grandTotal, remainingAmount, currency);


        });

        // Fonction pour mettre à jour l'affichage compact
        function updateCompactCreditDisplay(creditLimit, saleTotal, remainingAmount) {
            // Mettre à jour les valeurs
            $('#creditLimitCompact').text(creditLimit.toFixed(2) + ' HTG');
            $('#saleTotalCompact').text(saleTotal.toFixed(2) + ' HTG');

            // Appliquer le code couleur
            var creditInput = $('#creditAmount');
            var statusElement = $('#creditStatusCompact');

            creditInput.removeClass('credit-compact-safe credit-compact-warning credit-compact-danger');
            statusElement.removeClass('text-success text-warning text-danger');

            if (remainingAmount >= 0) {
                if (remainingAmount >= saleTotal * 2) {
                    // Vert - Bon crédit
                    creditInput.addClass('credit-compact-safe');
                    statusElement.text('✅ Suffisant').addClass('text-success');
                } else {
                    // Orange - Crédit limite
                    creditInput.addClass('credit-compact-warning');
                    statusElement.text('⚠️ Limite').addClass('text-warning');
                }
            } else {
                // Rouge - Crédit insuffisant
                creditInput.addClass('credit-compact-danger');
                var deficit = Math.abs(remainingAmount);
                statusElement.text('❌ Déficit: ' + deficit.toFixed(2) + ' HTG').addClass('text-danger');
            }
        }

        // Mettre à jour l'affichage quand le total change
        function updateCompactCreditOnChange() {
            var customerId = $('#customerId').val();
            if (customerId) {
                var row = $('#customersTable').find(`button[data-customer_id="${customerId}"]`).closest('tr');
                if (row.length) {
                    var creditLimit = parseFloat(row.find('td:eq(3)').text().replace(/[^0-9.-]+/g, "")) || 0;
                    var grandTotal = parseFloat($('#grandTotal').text().replace('$', '').replace(',', '')) || 0;
                    var remainingAmount = creditLimit - grandTotal;

                    $('#creditAmount').val(remainingAmount.toFixed(2));
                    updateCompactCreditDisplay(creditLimit, grandTotal, remainingAmount);
                }
            }
        }

        // Écouter les changements du total
        $('#grandTotal').on('DOMSubtreeModified', updateCompactCreditOnChange);
    });


    $(document).ready(function() {
    var dailySalesTable = null;

    $('#dailySales').on('shown.bs.modal', function() {
        if (!$.fn.DataTable.isDataTable('#dailyTable')) {
            dailySalesTable = $('#dailyTable').DataTable({
                "pageLength": 50,
                "lengthMenu": [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                "language": {
                    "search": "{{ __('page.Search') }}:",
                    "lengthMenu": "{{ __('page.Show _MENU_ entries') }}",
                    "info": "{{ __('page.Showing _START_ to _END_ of _TOTAL_ entries') }}",
                    "infoEmpty": "{{ __('page.Showing 0 to 0 of 0 entries') }}",
                    "infoFiltered": "({{ __('page.filtered from _MAX_ total entries') }})",
                    "zeroRecords": "{{ __('page.No matching records found') }}",
                    "paginate": {
                        "first": "{{ __('page.First') }}",
                        "last": "{{ __('page.Last') }}",
                        "next": "{{ __('page.Next') }}",
                        "previous": "{{ __('page.Previous') }}"
                    }
                },
                "responsive": true,
                "autoWidth": false,
                "order": [[0, 'desc']]
            });
        } else {
            dailySalesTable = $('#dailyTable').DataTable();
        }
        dailySalesTable.columns.adjust().draw();
    });

    $('#dailySales').on('hidden.bs.modal', function() {
        if ($.fn.DataTable.isDataTable('#dailyTable')) {
            $('#dailyTable').DataTable().destroy();
        }
    });
});
</script>