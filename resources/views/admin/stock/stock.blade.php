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
        <h1>{{ __('page.Stock') }} </h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Stock') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ __('page.Stock List') }}
                            &nbsp;&nbsp;
                            <i style="cursor: pointer; color: orange" class="fas fa-sync" title="Refresh table"
                                onclick="location.reload()"></i>
                        </h5>

                        {{-- Filtres + Boutons dans la même ligne --}}
                        <div class="row align-items-end mb-4">
                            {{-- Filtre catégorie --}}
                            <div class="col-md-3">
                                <label for="categoryFilter" class="form-label filter-label">
                                    <i class="fas fa-filter me-1 text-primary"></i> {{ __('page.Subcategory') }}
                                </label>
                                <select id="categoryFilter" class="selectize">
                                    <option value="" selected>{{ __('page.All Subcategories') }}</option>
                                    @foreach ($allProducts->pluck('subcategory')->unique() as $subcategory)
                                        @if ($subcategory)
                                            <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filtre produit --}}
                            <div class="col-md-3">
                                <label for="productFilter" class="form-label filter-label">
                                    <i class="fas fa-filter me-1 text-success"></i> {{ __('page.Product') }}
                                </label>
                                <select id="productFilter" class="selectize">
                                    <option value="" selected>{{ __('page.All Products') }}</option>
                                    @foreach ($allProducts as $product)
                                        <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 ">
                                <button id="resetFilters" class="btn btn-sm btn-outline-danger mt-4">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> {{ __('page.Reset Filters') }}
                                </button>
                            </div>

                            {{-- Boutons export --}}
                            <div class="col-md-4 text-end export-buttons">
                                <button id="eportPdf" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                </button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-file-earmark-excel me-1"></i> XLSX
                                </button>
                                <button id="print" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-printer me-1"></i> Print
                                </button>
                            </div>
                        </div>

                        <hr>

                        {{-- Titre caché pour export --}}
                        <input type="hidden" id="table-title" value="List Of Stocks">

                        {{-- Tableau dans une autre ligne --}}
                        <div class="row">
                            <div class="col-12">
                                <table id="stockTable"
                                    style="border-collapse: collapse; width: 100%; max-width: 100%; margin-bottom: 1rem; background-color: transparent;"
                                    class="table-striped table-hover dt-responsive nowrap table dataTable"
                                    style="width:100%">
                                    <thead>
                                        <tr>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6;
                       border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Subcategory') }}
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6;
                       border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Product') }}
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6;
                       border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Cost Price') }}
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6;
                       border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Price') }}
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6;
                       border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Quantity') }}
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6;
                       border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Alert Threshold') }}
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6;
                       border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Status') }}
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6;
                       border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Created') }}
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6;
                       border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Updated') }}
                                            </th>
                                            <th style="padding: 0.75rem; border-top: 1px solid #dee2e6;
                       border-bottom: 2px solid #3b3c3d74;"
                                                class="text-center">
                                                {{ __('page.Action') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($allProducts as $product)
                                            <tr>
                                                <form action="{{ route('admin.stock.update', [$product->id]) }}"
                                                    method="POST" class="update-form">
                                                    @csrf
                                                    <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                        class="text-center  fst-italic fw-bold">
                                                        {{ $product->subcategory->name }}
                                                    </td>
                                                    <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                        class="text-center  fst-italic fw-bold">
                                                        {{ $product->product_name }}
                                                    </td>
                                                    <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                        class="text-center text-danger fst-italic fw-bold">
                                                        {{ number_format($product->avrg_cost, 2) }}
                                                        {{ $product->currency->currency_abbrv }}
                                                    </td>
                                                    <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                        class="text-center text-success fst-italic fw-bold">
                                                        {{ number_format($product->price, 2) }}
                                                        {{ $product->currency->currency_abbrv }}
                                                    </td>
                                                    <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                        class="text-center text-primary fst-italic fw-bold">
                                                        <input type="text" name="quantity" class="form-control"
                                                            value="{{ $product->quantity }}" disabled
                                                            data-original-value="{{ $product->quantity }}">
                                                    </td>
                                                    <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                        class="text-center text-primary fst-italic fw-bold">
                                                        <input type="text" name="alert_threshold" class="form-control"
                                                            value="{{ $product->alert_threshold }}" disabled
                                                            data-original-value="{{ $product->alert_threshold }}">
                                                    </td>
                                                    <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                        class="text-center text-primary fst-italic fw-bold">
                                                        <span
                                                            class="{{ $product->colorClass }}">{{ $product->status }}</span>
                                                    </td>
                                                    <td class="text-center  fst-italic fw-bold">
                                                        {{ date('d-m-y', strtotime($product->created_at)) }}
                                                    </td>
                                                    <td class="text-center  fst-italic fw-bold">
                                                        {{ date('d-m-y', strtotime($product->updated_at)) }}
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button"
                                                            class="btn btn-primary edit-btn bi bi-pencil-square"
                                                            title="Edit"></button>
                                                        <button type="submit" class="btn btn-success save-btn bi bi-save"
                                                            style="display: none;" title="Update"></button>
                                                        <button type="button"
                                                            class="btn btn-danger cancel-btn bi bi-x-square"
                                                            style="display: none;" title="Cancel"></button>
                                                    </td>
                                                </form>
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
    <!-- Inclure les bibliothèques JavaScript -->
    <script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin/stock.js') }}"></script>
    
   <script>
    

        // Afficher le message Toastr
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif
    
</script>
@endsection