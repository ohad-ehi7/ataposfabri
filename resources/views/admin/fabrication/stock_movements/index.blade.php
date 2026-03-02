@extends('admin.layouts.app')

@section('style')
    <link src="{{ asset('assets/css/font-awesome.all.min.css') }}">
    </link>
    <link src="{{ asset('assets/css/toastr.min.css') }}">
    </link>
    <link src="{{ asset('assets/css/datatables.css') }}">
    </link>
    <link src="{{ asset('assets/css/robotoFont.css') }}">
    </link>

    <style>
        body { font-family: 'Lato', sans-serif; }
        #searchContainer { width: 70% !important; max-width: 70% !important; flex: 0 0 70% !important; padding: 0 15px !important; margin-left: 0 !important; }
        #searchContainer .dataTables_filter { width: 100% !important; }
        #searchContainer .dataTables_filter input { width: 100% !important; padding: 10px 20px !important; font-size: 16px !important; border: 2px solid #3b7ddd !important; border-radius: 8px !important; box-shadow: 0 2px 5px rgba(59, 125, 221, 0.2) !important; height: 42px; }
        .col-md-6:nth-child(2) { width: 30% !important; max-width: 30% !important; flex: 0 0 30% !important; }
    </style>
@endsection

@section('content')
    <div class="pagename">
        <h1>{{ __('page.Stock Movements') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Stock Movements') }}</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row mb-3">
            <div class="col-md-12 text-end">
                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#stockMovementAdd">
                    <i class="bi bi-plus"></i> <span>{{ __('page.Add Stock Movement') }}</span>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.List Of Stock Movements') }} <i style="cursor: pointer; color: orange" class="fas fa-sync" title="Refresh table" onclick="location.reload()"></i></h5>

                        <div class="row">
                            <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start"></div>
                            <div class="col-md-6 mt-4 mb-4 text-end">
                                <button id="exportPdf" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel"></i> XLSX</button>
                                <button id="print" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i> PRINT</button>
                                &nbsp;&nbsp;&nbsp;
                                <span style="background-color: transparent; border: none; margin-bottom: 60px;">
                                    <i style="color: white; background-color: rgb(36, 76, 122); border-radius: 50%; padding: 5px; cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true" title="≻ Double click to VIEW details <br> ≻ Right click to DELETE it">
                                        <span class="fst-italic">{{ __('page.help!') }}</span>
                                    </i>
                                </span>
                            </div>
                        </div>

                        <input type="hidden" id="table-title" value="List Of Stock Movements">

                        <div style="overflow-x: auto;">
                            <table id="table" class="table-striped table-hover dt-responsive nowrap table dataTable" style="width:100%">
                                <thead>
                                    <tr class="fs-6">
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.ID') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Item') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Type') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Quantity') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Unit Cost') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Currency') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Description') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;" class="text-center">{{ __('page.Created Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($stockMovements as $movement)
                                        <tr style="cursor: pointer;" class="fs-6 tb-row" data-id="{{ $movement->id }}">
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $movement->id }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                @if($movement->movable)
                                                    @if($movement->movable instanceof \App\Models\Ingredient)
                                                        {{ $movement->movable->name }}
                                                    @elseif($movement->movable instanceof \App\Models\Product)
                                                        {{ $movement->movable->product_name }}
                                                    @else
                                                        -
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                <span class="badge bg-{{ $movement->type === 'purchase' ? 'success' : ($movement->type === 'sale' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($movement->type) }}
                                                </span>
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ number_format($movement->quantity, 4) }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ number_format($movement->unit_cost, 4) }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $movement->currency ? $movement->currency->currency_abbrv : '-' }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $movement->notes ?? '-' }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;" class="text-center">{{ date('d F Y - h:i A', strtotime($movement->created_at)) }}</td>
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

    <!-- Add Stock Movement Modal -->
    <div class="modal fade" id="stockMovementAdd" tabindex="-1" aria-labelledby="stockMovementAddLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content" style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="stockMovementAddLabel">Add Stock Movement</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="stockMovementAddForm" action="{{ route('admin.fabrication.stock_movements.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="movable_type" class="form-label">Type d'Objet <span class="text-danger">*</span></label>
                                <select class="form-select" id="movable_type" name="movable_type" required>
                                    <option value="">Sélectionner</option>
                                    <option value="product">Produit</option>
                                    <option value="ingredient">Ingrédient</option>
                                </select>
                                <small id="error-movable_type" class="text-danger"></small>
                            </div>
                            <div class="col-md-6">
                                <label for="movable_id" class="form-label">Objet <span class="text-danger">*</span></label>
                                <select class="form-select" id="movable_id" name="movable_id" required disabled>
                                    <option value="">Sélectionner d'abord le type</option>
                                </select>
                                <small id="error-movable_id" class="text-danger"></small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="type" class="form-label">Type de Mouvement <span class="text-danger">*</span></label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="">Sélectionner</option>
                                    <option value="purchase">Achat (Entrée)</option>
                                    <option value="sale">Vente (Sortie)</option>
                                    <option value="adjustment">Ajustement</option>
                                    <option value="production">Production</option>
                                    <option value="return">Retour</option>
                                    <option value="loss">Perte</option>
                                </select>
                                <small id="error-type" class="text-danger"></small>
                            </div>
                            <div class="col-md-6">
                                <label for="quantity" class="form-label">Quantité <span class="text-danger">*</span></label>
                                <input type="number" step="0.0001" class="form-control" id="quantity" name="quantity" required>
                                <small id="error-quantity" class="text-danger"></small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="unit_cost" class="form-label">Coût Unitaire</label>
                                <input type="number" step="0.01" class="form-control" id="unit_cost" name="unit_cost">
                                <small class="text-muted">Requis pour les achats</small>
                            </div>
                            <div class="col-md-6">
                                <label for="currency_id" class="form-label">Devise <span class="text-danger">*</span></label>
                                <select class="form-select" id="currency_id" name="currency_id" required>
                                    <option value="">Sélectionner</option>
                                    @foreach($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->currency_name }}</option>
                                    @endforeach
                                </select>
                                <small id="error-currency_id" class="text-danger"></small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="exchange_rate" class="form-label">Taux de Change</label>
                                <input type="number" step="0.000001" class="form-control" id="exchange_rate" name="exchange_rate" value="1">
                            </div>
                            <div class="col-md-6">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal" style="border-radius: 5px;">{{ __('page.Cancel') }}</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 5px;">{{ __('page.Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Stock Movement Modal -->
    <div class="modal fade" id="stockMovementView" tabindex="-1" aria-labelledby="stockMovementViewLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content" style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="stockMovementViewLabel">Stock Movement Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Référence:</strong> <span id="view_reference"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Type:</strong> <span id="view_type"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Objet:</strong> <span id="view_movable"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Type d'Objet:</strong> <span id="view_movable_type"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Quantité:</strong> <span id="view_quantity"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Coût Unitaire:</strong> <span id="view_unit_cost"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Coût Total:</strong> <span id="view_total_cost"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Devise:</strong> <span id="view_currency"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <strong>Notes:</strong> <span id="view_notes"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 5px;">Fermer</button>
                </div>
            </div>
        </div>
    </div>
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
    <script src="{{ asset('assets/js/admin/stock_movements.js') }}"></script>

    @php
        $stockMovementsData = $stockMovements->map(function($movement) {
            $movableName = '-';
            if ($movement->movable) {
                if ($movement->movable instanceof \App\Models\Ingredient) {
                    $movableName = $movement->movable->name;
                } elseif ($movement->movable instanceof \App\Models\Product) {
                    $movableName = $movement->movable->product_name;
                }
            }
            return [
                'id'            => $movement->id,
                'reference'     => $movement->reference,
                'type'          => $movement->type,
                'movable_type'  => $movement->movable_type,
                'movable'       => $movableName,
                'quantity'      => $movement->quantity,
                'unit_cost'     => $movement->unit_cost,
                'total_cost'    => $movement->total_cost,
                'currency'      => $movement->currency ? $movement->currency->currency_name : '-',
                'notes'         => $movement->notes,
                'created_at'    => $movement->created_at
            ];
        })->values()->toArray();
    @endphp

    <script>
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        let deleteStockMovementUrl = "{{ route('admin.fabrication.stock_movements.delete', ['stockMovement' => ':id']) }}";
        let productsUrl = "{{ route('admin.fabrication.stock_movements.products') }}";
        let ingredientsUrl = "{{ route('admin.fabrication.stock_movements.ingredients') }}";
        
        var stockMovementsData = @json($stockMovementsData);
    </script>
@endsection