@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">

    <style>
        body {
            font-family: 'Lato', sans-serif;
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
        <h1>{{ __('page.Supplier') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Supplier') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row mb-3">

            <div class="col-md-12 text-end">
                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#supplierAdd"><i
                        class="bi bi-plus"></i> <span>{{ __('page.Add Supplier') }}</span></a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.List Of Suppliers') }}
                            <i style="cursor: pointer; color: orange" class="fas fa-sync" title="Refresh table"
                                onclick="location.reload()"></i>
                        </h5>
                        {{-- section button print, excel... --}}
                        <div class="row">
                            <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
                                <!-- Le champ de recherche DataTables sera inséré ici par JavaScript -->
                            </div>

                            <div class="col-md-6 mt-4 mb-4 text-end">
                                <button id="eportPdf" class="btn btn-sm btn-outline-danger"><i
                                        class="bi bi-file-earmark-pdf"></i> PDF</button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success"><i
                                        class="bi bi-file-earmark-excel"></i> XLSX</button>
                                <button id="print" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i>
                                    PRINT</button>

                            </div>
                        </div>

                        <!-- -set a title to rename the title of exporting form (PDF, )- -->
                        <input type="hidden" id="table-title" value="List Of Suppliers">
                        {{-- end section button print, excel... --}}

                        <div style="overflow-x: auto;">
                            <table
                                style="border-collapse: collapse;	width: 100%; max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
                                class=" dataTable table-striped dt-responsive nowrap" style="width:100%">
                                <thead>
                                    <tr class="fs-6">
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Fullname') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">
                                            {{ __('page.Phone') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Email') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Address') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">{{ __('page.Date Added') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">{{ __('page.Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($allSupplier as $supplier)
                                        <tr class="fs-6">
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $supplier->fullname }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">{{ $supplier->phone }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $supplier->email ?? '-----------------------' }}
                                            </td>

                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $supplier->address }}</td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">
                                                {{ date('d F Y - h:i	A', strtotime($supplier->created_at)) }}
                                            </td>

                                            <!-- action buttons -->
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">

                                                <a style="display: inline-block; font-weight: bold; color: #007f5c; cursor: pointer; user-select: none; border: 0; padding: 0; background: none; font-size: 1.2rem; line-height: 1.5; transition: color 0.15s ease-in-out;"
                                                    class="btn-edit" data-bs-toggle="modal" data-bs-target="#supplierEdit"
                                                    data-id="{{ $supplier->id }}"
                                                    data-fullname="{{ $supplier->fullname }}"
                                                    data-phone="{{ $supplier->phone }}"
                                                    data-email="{{ $supplier->email }}"
                                                    data-address="{{ $supplier->address }}"
                                                    data-about="{{ $supplier->about }}">
                                                    <i class="bi bi-pencil-square" title="Edit"></i>
                                                </a>
                                                <a style="display: inline-block; font-weight: bold; color: #c90016; cursor: pointer;user-select: none; border: 0; padding: 0;background: none; font-size: 1.2rem; line-height: 1.5; transition: color 0.15s ease-in-out;"
                                                    class="delete-supplier" data-id="{{ $supplier->id }}">
                                                    <i class="bi bi-trash" title="Delete"></i>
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
        </div>
    </section>

    <!-- Add Supplier Modal HTML -->
    <div class="modal fade" id="supplierAdd" tabindex="-1" aria-labelledby="supplierAddLabel" aria-hidden="true">
        <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0,0,0,0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="supplierAddLabel">Add Supplier</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.supplier.add') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <!-- Fullname -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="text" name="fullname" placeholder="Enter fullname"
                                style="width:100%; padding:10px; border:none; border-bottom:1px solid #007bff; font-weight:bold; outline:none; -webkit-box-shadow:0 0 0 1000px white inset;">
                            <label style="position:absolute; top:-15px; left:0; font-weight:bold;">Fullname <span
                                    class="text-danger">*</span></label>
                            <small id="error-fullname" class="text-danger d-block"></small>
                        </div>

                        <!-- Phone -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="number" name="phone" placeholder="Enter phone number"
                                style="width:100%; padding:10px; border:none; border-bottom:1px solid #007bff; font-weight:bold; outline:none; -webkit-box-shadow:0 0 0 1000px white inset;">
                            <label style="position:absolute; top:-15px; left:0; font-weight:bold;">Phone <span
                                    class="text-danger">*</span></label>
                            <small id="error-phone" class="text-danger d-block"></small>
                        </div>

                        <!-- Email -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="email" name="email" placeholder="Enter email"
                                style="width:100%; padding:10px; border:none; border-bottom:1px solid #007bff; font-weight:bold; outline:none; -webkit-box-shadow:0 0 0 1000px white inset;">
                            <label style="position:absolute; top:-15px; left:0; font-weight:bold;">Email </label>
                            <small id="error-email" class="text-danger d-block"></small>
                        </div>

                        <!-- Address -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                            <input type="text" name="address" placeholder="Enter address"
                                style="width:100%; padding:10px; border:none; border-bottom:1px solid #007bff; font-weight:bold; outline:none; -webkit-box-shadow:0 0 0 1000px white inset;">
                            <label style="position:absolute; top:-15px; left:0; font-weight:bold;">Address <span
                                    class="text-danger">*</span></label>
                            <small id="error-address" class="text-danger d-block"></small>
                        </div>

                        <!-- About -->
                        <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-2 mt-4">
                            <textarea name="about" rows="3"
                                style="width:100%; padding:10px; border:none; border-bottom:1px solid #007bff; font-weight:bold; outline:none; -webkit-box-shadow:0 0 0 1000px white inset;"></textarea>
                            <label style="position:absolute; top:-15px; left:0; font-weight:bold;">About Supplier</label>
                            <small id="error-about" class="text-danger d-block"></small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                            style="border-radius:5px;">Cancel</button>
                        <button type="submit" class="btn btn-primary" style="border-radius:5px;">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Edit Supplier Modal HTML -->
    <div class="modal fade" id="supplierEdit" tabindex="-1" aria-labelledby="supplierEditLabel" aria-hidden="true">
        <div class="modal-dialog" style="border-radius:5px; border:1px solid rgba(0,0,0,0.247);">
            <div class="modal-content"
                style="background-color:white; border-radius:5px; box-shadow:2px 2px 1px 1px rgba(0,0,0,0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="supplierEditLabel">Edit Supplier</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.supplier.edit') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="supplierId" id="supplierId">

                        <!-- Fullname -->
                        <div style="position: relative; margin:10px auto; width:300px;" class="mb-4">
                            <input type="text" id="fullname" name="fullname" placeholder="Enter fullname"
                                style="width:100%; padding:10px; border:none; border-bottom:1px solid #007bff; font-weight:bold; outline:none; -webkit-box-shadow:0 0 0 1000px white inset;">
                            <label style="position:absolute; top:-15px; left:0; font-weight:bold;">Fullname <span
                                    class="text-danger">*</span></label>
                            <small id="error-update-fullname" class="text-danger d-block"></small>
                        </div>

                        <!-- Phone -->
                        <div style="position: relative; margin:10px auto; width:300px;" class="mb-4">
                            <input type="number" id="phone" name="phone" placeholder="Enter phone number"
                                style="width:100%; padding:10px; border:none; border-bottom:1px solid #007bff; font-weight:bold; outline:none; -webkit-box-shadow:0 0 0 1000px white inset;">
                            <label style="position:absolute; top:-15px; left:0; font-weight:bold;">Phone <span
                                    class="text-danger">*</span></label>
                            <small id="error-update-phone" class="text-danger d-block"></small>
                        </div>

                        <!-- Email -->
                        <div style="position: relative; margin:10px auto; width:300px;" class="mb-4">
                            <input type="email" id="email" name="email" placeholder="Enter email"
                                style="width:100%; padding:10px; border:none; border-bottom:1px solid #007bff; font-weight:bold; outline:none; -webkit-box-shadow:0 0 0 1000px white inset;">
                            <label style="position:absolute; top:-15px; left:0; font-weight:bold;">Email</label>
                            <small id="error-update-email" class="text-danger d-block"></small>
                        </div>

                        <!-- Address -->
                        <div style="position: relative; margin:10px auto; width:300px;" class="mb-4">
                            <input type="text" id="address" name="address" placeholder="Enter address"
                                style="width:100%; padding:10px; border:none; border-bottom:1px solid #007bff; font-weight:bold; outline:none; -webkit-box-shadow:0 0 0 1000px white inset;">
                            <label style="position:absolute; top:-15px; left:0; font-weight:bold;">Address <span
                                    class="text-danger">*</span></label>
                            <small id="error-update-address" class="text-danger d-block"></small>
                        </div>

                        <!-- About -->
                        <div style="position: relative; margin:10px auto; width:300px;" class="mb-2 mt-4">
                            <textarea id="about" name="about" rows="3" placeholder="Enter supplier description"
                                style="width:100%; padding:10px; border:none; border-bottom:1px solid #007bff; font-weight:bold; outline:none; -webkit-box-shadow:0 0 0 1000px white inset;"></textarea>
                            <label style="position:absolute; top:-15px; left:0; font-weight:bold;">About Supplier</label>
                            <small id="error-update-about" class="text-danger d-block"></small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection()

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
    <script src="{{ asset('assets/js/admin/supplier.js') }}"></script>

    <script>
        // ------------- DISPLAY TOASTR MESSAGE -------------
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif



        // ------------- FUNCTION TO DELETE SUPPLIER (Including  a confirm Dialog) -----------
        $(document).ready(() => {
            $(".delete-supplier").on('click', function() {
                let supplierId = $(this).data('id');

                // Show a SweetAlert confirmation dialog
                Swal.fire({
                    title: 'Confirmation',
                    text: 'Do you really want to delete this supplier ?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No'
                }).then((result) => {
                    // If the user confirms the action
                    if (result.isConfirmed) {
                        console.log(supplierId);
                        window.location.href = '{{ route('admin.supplier.delete') }}?supplierId=' +
                            supplierId;
                    }
                });
            });
        });
    </script>
@endsection
