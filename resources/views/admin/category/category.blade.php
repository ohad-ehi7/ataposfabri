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
        <h1>{{ __('page.Category') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Category') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row mb-3">

            <div class="col-md-12 text-end">
                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryAdd">
                    <i class="bi bi-plus"></i> <span>{{ __('page.Add Category') }}</span>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.List Of Category') }} <i style="cursor: pointer; color: orange"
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
                        <input type="hidden" id="table-title" value="List Of Categories">

                        <div style="overflow-x: auto;">
                            <table id="table"
                                style="border-collapse: collapse; width: 100%; max-width: 100%; margin-bottom: 1rem; background-color: transparent;"
                                class="table-striped table-hover dt-responsive nowrap table dataTable" style="width:100%">
                                <thead>
                                    <tr class="fs-6">
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Category Code') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Category Name') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Description') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">
                                            {{ __('page.Created Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $category)
                                        <tr style="cursor: pointer;" class="fs-6 tb-row" data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}"
                                            data-description="{{ $category->description }}">
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $category->category_code }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $category->name }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $category->description }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">
                                                {{ date('d F Y - h:i A', strtotime($category->created_at)) }}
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

    <!-- Add Category Modal HTML -->
    <div class="modal fade" id="categoryAdd" tabindex="-1" aria-labelledby="categoryAddLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">

        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="categoryAddLabel">Add Category</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="categoryAddForm" action="{{ route('admin.category.add') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <!-- Name -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="text" id="name" name="name" placeholder="Enter category name"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
							color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
							margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                            <label for="name"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
							font-size: 16px; font-weight: bold;">Category
                                Name<span class="text-danger">*</span></label>
                            <small id="error-name" class="text-danger d-block"></small>
                        </div>

                        <!-- Description -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <textarea id="description" name="description" rows="3"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
							color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
							margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"></textarea>
                            <label for="description"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
							font-size: 16px; font-weight: bold;">Description</label>
                            <small id="error-description" class="text-danger d-block"></small>
                        </div>
                    </div>
                    <div class="modal-footer">
						<button type="button" class="btn btn-danger" data-bs-dismiss="modal"
							style="border-radius: 5px;">{{ __('page.Cancel') }}</button>
						<button type="submit" class="btn btn-primary" style="border-radius: 5px;">{{ __('page.Save')
							}}</button>
					</div>
                </form>
            </div>
        </div>
    </div>


    <!-- Edit Category Modal HTML -->
    <div class="modal fade" id="categoryEdit" tabindex="-1" aria-labelledby="categoryEditLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="categoryEditLabel">Edit Category</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="categoryEditForm" action="{{ route('admin.category.edit') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">

                        <!-- Name -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="text" id="edit_name" name="name" placeholder="Enter category name"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
							color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
							margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                            <label for="edit_name"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
							font-size: 16px; font-weight: bold;">Category
                                Name<span class="text-danger">*</span></label>
                            <small id="error-update-name" class="text-danger d-block"></small>
                        </div>

                        <!-- Description -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <textarea id="edit_description" name="description" rows="3"
                                style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px;
							color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;
							margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"></textarea>
                            <label for="edit_description"
                                style="position: absolute; top: -15px; left: 0; color: #000000;
							font-size: 16px; font-weight: bold;">Description</label>
                            <small id="error-update-description" class="text-danger d-block"></small>
                        </div>
                    </div>
                   <div class="modal-footer">
						<button type="button" class="btn btn-danger" data-bs-dismiss="modal"
							style="border-radius: 5px;">{{ __('page.Cancel') }}</button>
						<button type="submit" class="btn btn-primary" style="border-radius: 5px;">{{ __('page.Update')
							}}</button>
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
    <script src="{{ asset('assets/js/admin/category.js') }}"></script>

    <script>
        // ------------- DISPLAY TOASTR MESSAGE -------------
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif


        // ------------- FUNCTION TO DELETE `Category` ON 'table row right click' (Including confirm dialog) -------------

        let deleteCategoryUrl = "{{ route('admin.category.delete', ['category' => ':id']) }}";
    </script>
@endsection
