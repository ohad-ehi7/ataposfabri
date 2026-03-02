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
        <h1>{{ __('page.Recipes') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>

                <li class="breadcrumb-item active">{{ __('page.Recipes') }}</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row mb-3">
            <div class="col-md-12 text-end">
                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#recipeAdd">
                    <i class="bi bi-plus"></i> <span>{{ __('page.Add Recipe') }}</span>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.List Of Recipes') }} <i style="cursor: pointer; color: orange" class="fas fa-sync" title="Refresh table" onclick="location.reload()"></i></h5>

                        <div class="row">
                            <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start"></div>
                            <div class="col-md-6 mt-4 mb-4 text-end">
                                <button id="exportPdf" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel"></i> XLSX</button>
                                <button id="print" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i> PRINT</button>
                                &nbsp;&nbsp;&nbsp;
                                <span style="background-color: transparent; border: none; margin-bottom: 60px;">
                                    <i style="color: white; background-color: rgb(36, 76, 122); border-radius: 50%; padding: 5px; cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true" title="≻ Double click on a row to EDIT it <br> ≻ Right click on a row to DELETE it">
                                        <span class="fst-italic">{{ __('page.help!') }}</span>
                                    </i>
                                </span>
                            </div>
                        </div>

                        <input type="hidden" id="table-title" value="List Of Recipes">

                        <div style="overflow-x: auto;">
                            <table id="table" class="table-striped table-hover dt-responsive nowrap table dataTable" style="width:100%">
                                <thead>
                                    <tr class="fs-6">
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.ID') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Product') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Ingredient') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;">{{ __('page.Quantity Required') }}</th>
                                        <th style="padding: 0.75rem; border-bottom: 2px solid #3b3c3d74;" class="text-center">{{ __('page.Created Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recipes as $recipe)
                                        <tr style="cursor: pointer;" class="fs-6 tb-row" data-id="{{ $recipe->id }}"
                                            data-product_id="{{ $recipe->product_id }}"
                                            data-ingredient_id="{{ $recipe->ingredient_id }}"
                                            data-quantity="{{ $recipe->quantity }}">

                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $recipe->id }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $recipe->product ? $recipe->product->product_name : '-' }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $recipe->ingredient ? $recipe->ingredient->name : '-' }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ number_format($recipe->quantity, 4) }}</td>

                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;" class="text-center">{{ date('d F Y - h:i A', strtotime($recipe->created_at)) }}</td>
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

    <!-- Add Recipe Modal -->
    <div class="modal fade" id="recipeAdd" tabindex="-1" aria-labelledby="recipeAddLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content" style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="recipeAddLabel">Add Recipe</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="recipeAddForm" action="{{ route('admin.fabrication.recipes.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <select id="product_id" name="product_id" style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; margin: 2px; padding: 6px;">
                                <option value="">Select Product (Manufactured)</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                @endforeach
                            </select>
                            <label for="product_id" style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Product<span class="text-danger">*</span></label>
                            <small id="error-product_id" class="text-danger d-block"></small>
                        </div>

                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <select id="ingredient_id" name="ingredient_id" style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; margin: 2px; padding: 6px;">
                                <option value="">Select Ingredient</option>
                                @foreach($ingredients as $ingredient)
                                    <option value="{{ $ingredient->id }}">{{ $ingredient->name }}</option>
                                @endforeach
                            </select>
                            <label for="ingredient_id" style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Ingredient<span class="text-danger">*</span></label>
                            <small id="error-ingredient_id" class="text-danger d-block"></small>
                        </div>

                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2">
                            <input type="number" step="0.001" id="quantity" name="quantity" placeholder="Enter quantity required"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                            <label for="quantity" style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Quantity Required<span class="text-danger">*</span></label>
                            <small id="error-quantity" class="text-danger d-block"></small>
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

    <!-- Edit Recipe Modal -->
    <div class="modal fade" id="recipeEdit" tabindex="-1" aria-labelledby="recipeEditLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content" style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="recipeEditLabel">Edit Recipe</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="recipeEditForm" action="{{ route('admin.fabrication.recipes.edit') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">

                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <select id="edit_product_id" name="product_id" style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; margin: 2px; padding: 6px;">
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                @endforeach
                            </select>
                            <label for="edit_product_id" style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Product<span class="text-danger">*</span></label>
                            <small id="error-update-product_id" class="text-danger d-block"></small>
                        </div>

                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <select id="edit_ingredient_id" name="ingredient_id" style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; margin: 2px; padding: 6px;">
                                @foreach($ingredients as $ingredient)
                                    <option value="{{ $ingredient->id }}">{{ $ingredient->name }}</option>
                                @endforeach
                            </select>
                            <label for="edit_ingredient_id" style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Ingredient<span class="text-danger">*</span></label>
                            <small id="error-update-ingredient_id" class="text-danger d-block"></small>
                        </div>

                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2">
                            <input type="number" step="0.001" id="edit_quantity" name="quantity" placeholder="Enter quantity required"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                            <label for="edit_quantity" style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Quantity Required<span class="text-danger">*</span></label>
                            <small id="error-update-quantity" class="text-danger d-block"></small>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal" style="border-radius: 5px;">{{ __('page.Cancel') }}</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 5px;">{{ __('page.Update') }}</button>
                    </div>
                </form>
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
    <script src="{{ asset('assets/js/admin/recipes.js') }}"></script>

    <script>
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        let deleteRecipeUrl = "{{ route('admin.fabrication.recipes.delete', ['recipe' => ':id']) }}";
    </script>
@endsection
