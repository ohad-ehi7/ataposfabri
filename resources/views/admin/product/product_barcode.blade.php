@extends('admin.layouts.app')

@section('style')
    <!-- Include Font Awesome via CDN -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <style>
        .card-filter {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .product-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background: #fff;
            transition: all 0.3s ease;
        }
        
        .product-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        
        .product-checkbox {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        
        .barcode-preview {
            max-height: 80px;
            width: auto;
            margin: 0 auto;
            display: block;
        }
        
        .btn-print-selected {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: white;
            font-weight: bold;
        }
        
        .btn-print-selected:hover {
            background: linear-gradient(45deg, #218838, #1aa179);
        }
        
        .selected-count {
            background-color: #007bff;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            margin-left: 8px;
        }
        
        /* Print styles */
        @media print {
            .no-print {
                display: none !important;
            }
            
            .ticket-page {
                width: 72mm;
                padding: 5mm;
                text-align: center;
                page-break-after: always;
                font-family: Arial, sans-serif;
                font-size: 12px;
            }
            
            .ticket-page:last-child {
                page-break-after: avoid;
            }
        }
    </style>
@endsection

@section('content')
    <div class="pagetitle">
        <h1>{{ __('page.Barcode Generation') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.product.product') }}">{{ __('page.Products') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Barcodes') }}</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card card-filter">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.Search Filters') }}</h5>
                        
                        <form action="{{ route('admin.product.product_barcode') }}" method="GET" id="filterForm">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="mb-3">
                                        <label for="subcategory_id" class="form-label">{{ __('page.Subcategory') }}</label>
                                        <select class="form-control" id="subcategory_id" name="subcategory_id">
                                            <option value="">{{ __('page.All Subcategories') }}</option>
                                            @foreach($allSubCategories as $subcategory)
                                                <option value="{{ $subcategory->id }}" 
                                                    {{ $selectedSubcategory == $subcategory->id ? 'selected' : '' }}>
                                                    {{ $subcategory->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-5">
                                    <div class="mb-3">
                                        <label for="product_id" class="form-label">{{ __('page.Product') }}</label>
                                        <select class="form-control" id="product_id" name="product_id">
                                            <option value="">{{ __('page.All Products') }}</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" 
                                                    {{ $selectedProduct == $product->id ? 'selected' : '' }}
                                                    data-subcategory="{{ $product->subcategory_id }}">
                                                    {{ $product->product_name }} ({{ $product->barcode }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="mb-3 d-flex align-items-end" style="height: 100%;">
                                        <button type="submit" class="btn btn-primary me-2">
                                            <i class="bi bi-search"></i> {{ __('page.Apply') }}
                                        </button>
                                        <a href="{{ route('admin.product.product_barcode') }}" class="btn btn-secondary">
                                            <i class="bi bi-arrow-clockwise"></i> {{ __('page.Reset') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row no-print">
            <div class="col-md-12 mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5>{{ __('page.Products Found') }}: <span class="badge bg-info">{{ $filteredProducts->count() }}</span></h5>
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-secondary me-2" id="selectAll">
                            <i class="bi bi-check-square"></i> {{ __('page.Select All') }}
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary me-2" id="deselectAll">
                            <i class="bi bi-square"></i> {{ __('page.Deselect All') }}
                        </button>
                        <button type="button" class="btn btn-print-selected" id="printSelected">
                            <i class="bi bi-printer"></i> {{ __('page.Print Selected') }}
                            <span class="selected-count" id="selectedCount">0</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @if($filteredProducts->count() > 0)
            <div class="row">
                @foreach($filteredProducts as $product)
                    <div class="col-md-3 col-sm-6 col-xs-12 mb-4">
                        <div class="product-card position-relative">
                            <div class="form-check product-checkbox">
                                <input class="form-check-input product-check" 
                                       type="checkbox" 
                                       value="{{ $product->id }}" 
                                       id="product_{{ $product->id }}"
                                       data-name="{{ $product->product_name }}"
                                       data-price="{{ number_format($product->price, 2) }} {{ $product->currency->currency_abbrv }}"
                                       data-barcode="{{ $product->barcode }}"
                                       data-barcode-png="{{ $product->barcodePNG }}">
                            </div>
                            
                            <div class="text-center mb-3">
                                <h6 class="mb-2">{{ $product->product_name }}</h6>
                                <div class="text-success fw-bold mb-2">
                                    {{ number_format($product->price, 2) }} {{ $product->currency->currency_abbrv }}
                                </div>
                                
                                <div class="mb-3">
                                    <img src="data:image/png;base64,{{ $product->barcodePNG }}" 
                                         alt="Barcode" 
                                         class="barcode-preview">
                                </div>
                                
                                <div class="text-muted small">
                                    <div><strong>{{ __('page.Code') }}:</strong> {{ $product->barcode }}</div>
                                    <div><strong>{{ __('page.Category') }}:</strong> {{ $product->subcategory->name }}</div>
                                    <div><strong>{{ __('page.Stock') }}:</strong> {{ number_format($product->quantity) }}</div>
                                </div>
                                
                                <div class="mt-3">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-info btn-print-single"
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->product_name }}"
                                            data-product-price="{{ number_format($product->price, 2) }} {{ $product->currency->currency_abbrv }}"
                                            data-product-barcode="{{ $product->barcode }}"
                                            data-product-barcode-png="{{ $product->barcodePNG }}">
                                        <i class="bi bi-printer"></i> {{ __('page.Print') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-warning text-center">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ __('page.No products found with the selected search criteria.') }}
                    </div>
                </div>
            </div>
        @endif
    </section>

    <!-- Modal for multiple printing -->
    <div class="modal fade" id="printModal" tabindex="-1" aria-labelledby="printModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="printModalLabel">{{ __('page.Print Settings') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="copiesPerProduct" class="form-label">{{ __('page.Copies per Product') }}</label>
                        <input type="number" 
                               class="form-control" 
                               id="copiesPerProduct" 
                               min="1" 
                               value="1"
                               max="100">
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        {{ __('page.You will print') }} <span id="totalCopies" class="fw-bold">0</span> {{ __('page.barcodes') }} 
                        {{ __('page.for') }} <span id="totalProducts" class="fw-bold">0</span> {{ __('page.selected product(s)') }}.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('page.Cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="confirmPrint">
                        <i class="bi bi-printer"></i> {{ __('page.Start Printing') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden print area -->
    <div id="printZone" style="display: none;"></div>
@endsection

@section('scripts')
<!-- Libraries -->
<script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>

<script>
$(document).ready(function () {

    /* ===============================
       FILTER PRODUCTS BY SUBCATEGORY
    =============================== */
    $('#subcategory_id').on('change', function () {
        const subcategoryId = $(this).val();
        const $productSelect = $('#product_id');

        if (subcategoryId) {
            $productSelect.find('option').each(function () {
                const optionSubcategory = $(this).data('subcategory');
                $(this).toggle(optionSubcategory == subcategoryId || $(this).val() === '');
            });
            $productSelect.val('');
        } else {
            $productSelect.find('option').show();
        }
    });

    /* ===============================
       SELECTION MANAGEMENT
    =============================== */
    let selectedProducts = [];

    function updateSelectedCount() {
        selectedProducts = [];
        $('.product-check:checked').each(function () {
            selectedProducts.push({
                id: $(this).val(),
                name: $(this).data('name'),
                price: $(this).data('price'),
                barcode: $(this).data('barcode'),
                barcodePNG: $(this).data('barcode-png')
            });
        });
        $('#selectedCount').text(selectedProducts.length);
    }

    $('#selectAll').on('click', function () {
        $('.product-check').prop('checked', true);
        updateSelectedCount();
        toastr.success("{{ __('page.All products selected') }}");
    });

    $('#deselectAll').on('click', function () {
        $('.product-check').prop('checked', false);
        updateSelectedCount();
        toastr.info("{{ __('page.All products deselected') }}");
    });

    $(document).on('change', '.product-check', updateSelectedCount);

    /* ===============================
       PRINT SINGLE PRODUCT
    =============================== */
    $(document).on('click', '.btn-print-single', function () {

        const product = {
            name: $(this).data('product-name'),
            price: $(this).data('product-price'),
            barcode: $(this).data('product-barcode'),
            barcodePNG: $(this).data('product-barcode-png')
        };

        Swal.fire({
            title: "{{ __('page.Print this product?') }}",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: "{{ __('page.Print') }}",
            cancelButtonText: "{{ __('page.Cancel') }}",
            input: 'number',
            inputLabel: "{{ __('page.Number of copies') }}",
            inputValue: 1,
            inputAttributes: { min: 1, max: 100 },
            preConfirm: copies => copies < 1 && Swal.showValidationMessage('Minimum 1')
        }).then(result => {
            if (result.isConfirmed) {
                printBarcodes([product], result.value);
            }
        });
    });

    /* ===============================
       PRINT SELECTED PRODUCTS
    =============================== */
    $('#printSelected').on('click', function () {
        if (!selectedProducts.length) {
            toastr.warning("{{ __('page.Please select at least one product') }}");
            return;
        }

        $('#totalProducts').text(selectedProducts.length);
        $('#totalCopies').text(selectedProducts.length);
        $('#printModal').modal('show');
    });

    $('#copiesPerProduct').on('input', function () {
        $('#totalCopies').text(selectedProducts.length * ($(this).val() || 1));
    });

    $('#confirmPrint').on('click', function () {
        const copies = $('#copiesPerProduct').val() || 1;
        $('#printModal').modal('hide');
        setTimeout(() => printBarcodes(selectedProducts, copies), 300);
    });

    /* ===============================
       CORE PRINT FUNCTION
    =============================== */
    function printBarcodes(products, copiesPerProduct) {

        let printContent = '';
        let totalCopies = 0;

        products.forEach(product => {
            for (let i = 0; i < copiesPerProduct; i++) {
                totalCopies++;
                printContent += `
                <div class="ticket-page">
                    <div style="font-size:16px;font-weight:bold;">${product.name}</div>
                    <div style="margin:8px 0;"><strong>{{ __('page.Price') }}:</strong> ${product.price}</div>
                    <img src="data:image/png;base64,${product.barcodePNG}" style="height:60px;">
                    <div style="font-family:monospace;margin-top:5px;">${product.barcode}</div>
                    
            }
        });

        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Barcode Printing</title>
            <style>
                @page { size: 72mm 100mm; margin: 0; }
                body { margin:0; font-family:Arial; }
                .ticket-page {
                    width:72mm;
                    height:100mm;
                    padding:5mm;
                    text-align:center;
                    box-sizing:border-box;
                    page-break-after: always;
                }
                .ticket-page:last-child { page-break-after: auto; }
            </style>
        </head>
        <body>
            ${printContent}
            <script>
                window.onload = function () {
                    window.focus();
                    window.print();
                };
            <\/script>
        </body>
        </html>`);

        printWindow.document.close();
        toastr.success(`{{ __('page.Printing started for') }} ${totalCopies} {{ __('page.barcode(s)') }}`);
    }
});
</script>
@endsection
