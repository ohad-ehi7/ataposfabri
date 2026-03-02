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
        <h1>{{ __('page.Productions') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Productions') }}</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row mb-3">
            <div class="col-md-12 text-end">
                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productionAdd">
                    <i class="bi bi-plus"></i> <span>{{ __('page.Add Production') }}</span>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.List Of Productions') }} <i style="cursor: pointer; color: orange" class="fas fa-sync" title="Refresh table" onclick="location.reload()"></i></h5>

                        <div class="row">
                            <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start"></div>
                            <div class="col-md-6 mt-4 mb-4 text-end">
                                <button id="exportPdf" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel"></i> XLSX</button>
                                <button id="print" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i> PRINT</button>
                                &nbsp;&nbsp;&nbsp;
                                <span style="background-color: transparent; border: none; margin-bottom: 60px;">
                                    <i style="color: white; background-color: rgb(36, 76, 122); border-radius: 50%; padding: 5px; cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true" title="≻ Double click on a row to VIEW details <br> ≻ Right click on a row to DELETE it">
                                        <span class="fst-italic">{{ __('page.help!') }}</span>
                                    </i>
                                </span>
                            </div>
                        </div>

                        <input type="hidden" id="table-title" value="List Of Productions">

                        <div style="overflow-x: auto;">
                            <table id="table" class="table-striped table-hover dt-responsive nowrap table dataTable" style="width:100%">
                                <thead>
                                    <tr class="fs-6">
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.ID') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Product') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">Recipe Name</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Quantity Produced') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Total Cost') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Date') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;" class="text-center">{{ __('page.Created Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($productions as $production)
                                        <tr style="cursor: pointer;" class="fs-6 tb-row" data-id="{{ $production->id }}">
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $production->id }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $production->product ? $production->product->product_name : '-' }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $production->recipe_name ?? '-' }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ number_format($production->quantity_produced, 4) }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ number_format($production->total_cost, 2) }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $production->production_date ? date('d F Y', strtotime($production->production_date)) : '-' }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;" class="text-center">{{ date('d F Y - h:i A', strtotime($production->created_at)) }}</td>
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

    <!-- Add Production Modal -->
    <div class="modal fade" id="productionAdd" tabindex="-1" aria-labelledby="productionAddLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-Xl" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content" style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="productionAddLabel">Add Production</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="productionAddForm" action="{{ route('admin.fabrication.productions.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="product_id" class="form-label">Product (Manufactured) <span class="text-danger">*</span></label>
                                <select class="form-select" id="product_id" name="product_id" required>
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                    @endforeach
                                </select>
                                <small id="error-product_id" class="text-danger"></small>
                            </div>
                            <div class="col-md-6">
                                <label for="recipe_name" class="form-label">Recipe <span class="text-danger">*</span></label>
                                <select class="form-select" id="recipe_name" name="recipe_name" required disabled>
                                    <option value="">Select Recipe</option>
                                </select>
                                <small id="error-recipe_name" class="text-danger"></small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="quantity_produced" class="form-label">Quantité à Produire <span class="text-danger">*</span></label>
                                <input type="number" step="0.0001" class="form-control" id="quantity_produced" name="quantity_produced" value="1" required>
                                <small id="error-quantity_produced" class="text-danger"></small>
                            </div>
                        </div>

                        <!-- Récapitulatif des ingrédients nécessaires -->
                        <div id="recipe-details" class="mb-3" style="display: none;">
                            <h6>Récapitulatif des ingrédients nécessaires:</h6>
                            <div id="ingredients-list"></div>
                            <div class="mt-3">
                                <strong>Coût Total Estimation: <span id="estimated-cost">0.00</span></strong>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input type="hidden" name="update_finished_stock" value="0">
                                    <input class="form-check-input" type="checkbox" id="update_finished_stock" name="update_finished_stock" value="1" checked>
                                    <label class="form-check-label" for="update_finished_stock">
                                        Incrémenter le stock du produit fini
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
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

    <!-- View Production Modal -->
    <div class="modal fade" id="productionView" tabindex="-1" aria-labelledby="productionViewLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content" style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="productionViewLabel">Production Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Produit:</strong> <span id="view_product"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Quantité Produite:</strong> <span id="view_quantity"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Coût Total:</strong> <span id="view_total_cost"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Date de Production:</strong> <span id="view_date"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <strong>Notes:</strong> <span id="view_notes"></span>
                        </div>
                    </div>
                    <h6>Ingrédients Utilisés:</h6>
                    <div id="view_ingredients"></div>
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
    <script src="{{ asset('assets/js/admin/productions.js') }}"></script>

    @php
        $productionsData = $productions->map(function($p) {
            return [
                'id' => $p->id,
                'product' => $p->product ? $p->product->product_name : '-',
                'quantity_produced' => $p->quantity_produced,
                'total_cost' => $p->total_cost,
                'production_date' => $p->production_date,
                'notes' => $p->notes,
                'created_at' => $p->created_at
            ];
        })->values()->toArray();
        
        // Prepare recipes grouped by product
        $recipesByProduct = [];
        foreach($products as $product) {
            $productRecipes = \App\Models\Recipe::where('product_id', $product->id)
                ->select('name')
                ->distinct()
                ->pluck('name');
            if($productRecipes->isNotEmpty()) {
                $recipesByProduct[$product->id] = $productRecipes;
            }
        }
    @endphp

    <script>
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        let deleteProductionUrl = "{{ route('admin.fabrication.productions.delete', ['production' => ':id']) }}";
        
        // Recipes grouped by product ID
        const recipesByProduct = @json($recipesByProduct);
        
        // When product changes, load available recipes
        $('#product_id').on('change', function() {
            const productId = $(this).val();
            const recipeSelect = $('#recipe_name');
            
            recipeSelect.empty().append('<option value="">Select Recipe</option>');
            
            if (productId && recipesByProduct[productId]) {
                recipeSelect.prop('disabled', false);
                recipesByProduct[productId].forEach(function(recipeName) {
                    recipeSelect.append('<option value="' + recipeName + '">' + recipeName + '</option>');
                });
            } else {
                recipeSelect.prop('disabled', true);
            }
            
            $('#recipe-details').hide();
        });
        
        // When recipe changes, load ingredients
        $('#recipe_name').on('change', function() {
            const productId = $('#product_id').val();
            const recipeName = $(this).val();
            const quantity = $('#quantity_produced').val();
            
            if (productId && recipeName) {
                loadRecipeDetails(productId, recipeName, quantity);
            } else {
                $('#recipe-details').hide();
            }
        });
        
        // When quantity changes, reload details
        $('#quantity_produced').on('input', function() {
            const productId = $('#product_id').val();
            const recipeName = $('#recipe_name').val();
            const quantity = $(this).val();
            
            if (productId && recipeName && quantity > 0) {
                loadRecipeDetails(productId, recipeName, quantity);
            }
        });
        
        function loadRecipeDetails(productId, recipeName, quantity) {
            $.ajax({
                url: "{{ route('admin.fabrication.recipes.by-name') }}",
                type: 'GET',
                data: {
                    product_id: productId,
                    recipe_name: recipeName
                },
                success: function(response) {
                    if (response.recipes) {
                        let ingredientsHtml = '<table class="table table-sm table-bordered"><thead><tr><th>Ingrédient</th><th>Requis</th><th>Disponible</th><th>Coût Unit.</th><th>Coût Total</th></tr></thead><tbody>';
                        let totalCost = 0;
                        let canProduce = true;
                        
                        response.recipes.forEach(function(recipe) {
                            const quantityNeeded = recipe.quantity * quantity;
                            const ingredient = recipe.ingredient;
                            const cost = quantityNeeded * ingredient.cost_per_unit;
                            totalCost += cost;
                            
                            const available = ingredient.stock_quantity || 0;
                            const isAvailable = available >= quantityNeeded;
                            if (!isAvailable) canProduce = false;
                            
                            const statusClass = isAvailable ? 'text-success' : 'text-danger';
                            
                            ingredientsHtml += '<tr>';
                            ingredientsHtml += '<td>' + ingredient.name + '</td>';
                            ingredientsHtml += '<td>' + quantityNeeded.toFixed(4) + ' ' + (ingredient.unit ? ingredient.unit.abbreviation : '') + '</td>';
                            ingredientsHtml += '<td class="' + statusClass + '">' + available.toFixed(4) + ' ' + (ingredient.unit ? ingredient.unit.abbreviation : '') + '</td>';
                            ingredientsHtml += '<td>' + ingredient.cost_per_unit + '</td>';
                            ingredientsHtml += '<td>' + cost.toFixed(2) + '</td>';
                            ingredientsHtml += '</tr>';
                        });
                        
                        ingredientsHtml += '</tbody></table>';
                        
                        $('#ingredients-list').html(ingredientsHtml);
                        $('#estimated-cost').text(totalCost.toFixed(2));
                        $('#recipe-details').show();
                    }
                },
                error: function(xhr) {
                    console.error('Error loading recipe details:', xhr);
                }
            });
        }
        
        var productionsData = @json($productionsData);
    </script>
@endsection
