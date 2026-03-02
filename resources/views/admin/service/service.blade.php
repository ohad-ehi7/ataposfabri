@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link src="{{ asset('assets/css/font-awesome.all.min.css') }}">
    </link>
    <link src="{{ asset('assets/css/toastr.min.css') }}">
    </link>
    <link src="{{ asset('assets/css/datatables.css') }}">
    </link>
    <link src="{{ asset('assets/css/robotoFont.css') }}">
    </link>

    <style>
        body {
            font-family: 'Lato', sans-serif;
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
        <h1>{{ __('page.Service') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Service') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row mb-3">
            <div class="col-md-12 text-end">
                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#serviceAdd">
                    <i class="bi bi-plus"></i> <span>{{ __('page.Add Service') }}</span>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.List Of Services') }} <i style="cursor: pointer; color: orange"
                                class="fas fa-sync" title="Refresh table" onclick="location.reload()"></i></h5>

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
                        <input type="hidden" id="table-title" value="List Of Services">

                        <div style="overflow-x: auto;">
                            <table id="table"
                                style="border-collapse: collapse; width: 100%; max-width: 100%; margin-bottom: 1rem; background-color: transparent;"
                                class="table-striped table-hover dt-responsive nowrap table dataTable" style="width:100%">
                                <thead>
                                    <tr class="fs-6">
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Service Code') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Service Name') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">
                                            {{ __('page.Cost Price') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Price') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Profit Margin') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Currency') }}</th>
                                        <!-- Retirer la colonne Quantity du tableau si elle n'est plus nécessaire -->
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">
                                            {{ __('page.Created Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($services as $service)
                                        <tr style="cursor: pointer;" class="fs-6 tb-row" data-id="{{ $service->id }}"
                                            data-name="{{ $service->name }}" data-price="{{ $service->price }}"
                                            data-currency_id="{{ $service->currency_id }}"
                                            data-cost_price="{{ $service->cost_price }}"
                                            data-profit_margin="{{ $service->profit_margin }}">
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $service->service_code }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $service->name }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ number_format($service->cost_price, 2) }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ number_format($service->price, 2) }}{{ $service->currency->currency_abbrv }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ number_format($service->profit_margin, 0) }} %
                                            </td>

                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $service->currency->currency_abbrv ?? 'N/A' }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">
                                                {{ date('d F Y - h:i A', strtotime($service->created_at)) }}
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

    <!-- Add Service Modal -->
    <div class="modal fade" id="serviceAdd" tabindex="-1" aria-labelledby="serviceAddLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="serviceAddLabel">{{ __('page.Add Service') }}</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="serviceAddForm" action="{{ route('admin.service.add') }}" method="post">
                    @csrf
                    <!-- Champ caché pour quantity avec valeur 1 -->
                    <input type="hidden" name="quantity" value="1">

                    <div class="modal-body">
                        <!-- Name -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="text" id="name" name="name"
                                placeholder="{{ __('page.Enter service name') }}"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
                            color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
                            margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                            <label for="name"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
                            font-size: 16px; font-weight: bold;">
                                {{ __('page.Name') }}<span class="text-danger">*</span>
                            </label>
                            <small id="error-name" class="text-danger d-block"></small>
                        </div>

                        <!-- Currency -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <select id="currency_id" name="currency_id"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
                            color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
                            margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                                <option value="">{{ __('page.Select currency') }}</option>
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->currency_name }} -
                                        {{ $currency->currency_abbrv }}</option>
                                @endforeach
                            </select>
                            <label for="currency_id"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
                            font-size: 16px; font-weight: bold;">
                                {{ __('page.Currency') }}<span class="text-danger">*</span>
                            </label>
                            <small id="error-currency_id" class="text-danger d-block"></small>
                        </div>

                        <!-- Cost Price -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="number" step="0.01" id="price_cost" name="cost_price"
                                placeholder="{{ __('page.Enter cost price') }}"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
                            color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
                            margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                oninput="calculatePrice()">
                            <label for="price_cost"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
                            font-size: 16px; font-weight: bold;">
                                {{ __('page.Enter cost price') }}
                            </label>
                            <small id="error-cost_price" class="text-danger d-block"></small>
                        </div>

                        <!-- Profit Margin -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="number" step="0.01" id="profitMargin" name="profit_margin"
                                placeholder="{{ __('page.Enter profit margin') }}"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
                            color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
                            margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                oninput="calculatePrice()">
                            <label for="profitMargin"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
                            font-size: 16px; font-weight: bold;">
                                {{ __('page.Profit Margin') }} (%)
                            </label>
                            <small id="error-profit_margin" class="text-danger d-block"></small>
                        </div>

                        <!-- Price (Selling Price) -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="number" step="0.01" id="price" name="price"
                                placeholder="{{ __('page.Selling price will be calculated') }}"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
                            color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
                            margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                readonly>
                            <label for="price"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
                            font-size: 16px; font-weight: bold;">
                                {{ __('page.Selling Price') }}<span class="text-danger">*</span>
                            </label>
                            <small id="error-price" class="text-danger d-block"></small>
                            <small
                                class="text-muted d-block mt-1">{{ __('page.Calculated automatically from cost and margin') }}</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger"
                            data-bs-dismiss="modal">{{ __('page.Cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('page.Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Service Modal -->
    <div class="modal fade" id="serviceEdit" tabindex="-1" aria-labelledby="serviceEditLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="serviceEditLabel">{{ __('page.Update Service') }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="serviceEditForm" action="{{ route('admin.service.edit') }}" method="POST">
                    @csrf
                    <!-- Champ caché pour quantity avec valeur 1 -->
                    <input type="hidden" name="quantity" value="1">

                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">

                        <!-- Name -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="text" id="edit_name" name="name"
                                placeholder="{{ __('page.Enter service name') }}"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
                            color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
                            margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                            <label for="edit_name"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
                            font-size: 16px; font-weight: bold;">
                                {{ __('page.Name') }}<span class="text-danger">*</span>
                            </label>
                            <small id="error-update-name" class="text-danger d-block"></small>
                        </div>

                        <!-- Currency -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <select id="edit_currency_id" name="currency_id"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
                            color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
                            margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                                <option value="">{{ __('page.Select currency') }}</option>
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->currency_name }} -
                                        {{ $currency->currency_abbrv }}</option>
                                @endforeach
                            </select>
                            <label for="edit_currency_id"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
                            font-size: 16px; font-weight: bold;">
                                {{ __('page.Currency') }}<span class="text-danger">*</span>
                            </label>
                            <small id="error-update-currency_id" class="text-danger d-block"></small>
                        </div>

                        <!-- Cost Price -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="number" step="0.01" id="edit_price_cost" name="cost_price"
                                placeholder="{{ __('page.Enter cost price') }}"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
                            color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
                            margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                oninput="calculateEditPrice()">
                            <label for="edit_price_cost"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
                            font-size: 16px; font-weight: bold;">
                                {{ __('page.Cost Price') }}
                            </label>
                            <small id="error-update-cost_price" class="text-danger d-block"></small>
                        </div>

                        <!-- Profit Margin -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="number" step="0.01" id="edit_profitMargin" name="profit_margin"
                                placeholder="{{ __('page.Enter profit margin') }}"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
                            color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
                            margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                oninput="calculateEditPrice()">
                            <label for="edit_profitMargin"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
                            font-size: 16px; font-weight: bold;">
                                {{ __('page.Profit Margin') }} (%)
                            </label>
                            <small id="error-update-profit_margin" class="text-danger d-block"></small>
                        </div>

                        <!-- Price (Selling Price) -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="number" step="0.01" id="edit_price" name="price"
                                placeholder="{{ __('page.Selling price will be calculated') }}"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
                            color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
                            margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                readonly>
                            <label for="edit_price"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
                            font-size: 16px; font-weight: bold;">
                                {{ __('page.Selling Price') }}<span class="text-danger">*</span>
                            </label>
                            <small id="error-update-price" class="text-danger d-block"></small>
                            <small
                                class="text-muted d-block mt-1">{{ __('page.Calculated automatically from cost and margin') }}</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger"
                            data-bs-dismiss="modal">{{ __('page.Cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('page.Update') }}</button>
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

    <!-- -both downside cdns 'jspdf & html2canvas' are used to print the table as a screenshot in PDF format- -->
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <!-- - the below cdn is for generating the xlsx file -->
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
    <!-- - file containing the scripts to export (PDF & XLSX) & printing - -->
    <script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>
    <script src="{{ asset('assets/js/admin/service.js') }}"></script>

    <script>
        // ------------- DISPLAY TOASTR MESSAGE -------------
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        // ------------- FUNCTION TO DELETE `Service` ON 'table row right click' (Including confirm dialog) -------------
        let deleteServiceUrl = "{{ route('admin.service.delete', ['service' => ':id']) }}";
    </script>
@endsection
