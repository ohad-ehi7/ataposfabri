@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/selectize.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/selectize.css') }}">
    <!-- Multi-Select Tag CSS -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@4.0.1/dist/css/multi-select-tag.min.css">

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
        <h1>{{ __('page.Schedule') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Schedule') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row mb-3">
            <div class="col-md-12 text-end">
                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#setSchedule">
                    <i class="bi bi-plus"></i>
                    <span>{{ __('page.Add Schedule') }}</span>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.List Of Schedules') }} <i style="cursor: pointer; color: orange"
                                class="fas fa-sync" title="{{ __('page.Refresh table') }}" onclick="location.reload()"></i></h5>

                        <div class="row">
                            <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
                                <!-- Le champ de recherche DataTables sera inséré ici par JavaScript -->
                            </div>

                            <div class="col-md-6 mt-4 mb-4 text-end">
                                <button id="exportPdf" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-file-earmark-pdf"></i>PDF
                                </button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-file-earmark-excel"></i>XLSX
                                </button>
                                <button id="print" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-printer"></i> PRINT
                                </button>

                                &nbsp;&nbsp;&nbsp;
                                <!-- - tooltip using as help for deleting & editing schedule(s) -->
                                <span style="background-color: transparent; border: none; margin-bottom: 60px;">
                                    <i style="color: white; background-color: rgb(36, 76, 122); border-radius: 50%; padding: 5px; cursor: pointer;"
                                        data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true"
                                        title="{{ __('page.≻ Click the edit button to EDIT a schedule <br> ≻ Click the delete button to DELETE a schedule') }}">
                                        <span class="fst-italic">{{ __('page.help!') }}</span>
                                    </i>
                                </span>
                            </div>
                        </div>

                        <!-- -set a title to rename the title of exporting form (PDF, )- -->
                        <input type="hidden" id="table-title" value="{{ __('page.List Of Schedules') }}">

                        <div style="overflow-x: auto;">
                            <table id="table"
                                style="border-collapse: collapse; width: 100%; max-width: 100%; margin-bottom: 1rem; background-color: transparent;"
                                class="table-striped table-hover dt-responsive nowrap dataTable">
                                <thead>
                                    <tr class="fs-6">
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.User') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Employee') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Shift Day') }}</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            {{ __('page.Shift') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">{{ __('page.Created Date') }}</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">{{ __('page.Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($allSchedule as $schedule)
                                        <tr>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $schedule->user->role->name ?? __('page.N/A') }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $schedule->employee->fname }} {{ $schedule->employee->lname }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                @if (is_array($schedule->shift_days))
                                                    {{ implode(', ', $schedule->shift_days) }}
                                                @else
                                                    {{ $schedule->shift_days }}
                                                @endif
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
                                                {{ $schedule->shift->shift_name ?? __('page.N/A') }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">
                                                {{ date('d F Y - h:i A', strtotime($schedule->created_at)) }}
                                            </td>
                                            <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"
                                                class="text-center">
                                                <a href="#" class="btn btn-success btn-sm editScheduleButton"
                                                    data-bs-toggle="modal" data-bs-target="#updateSchedule"
                                                    data-scheduleid="{{ $schedule->id }}"
                                                    data-employeeid="{{ $schedule->employee_id }}"
                                                    data-shiftday="{{ is_array($schedule->shift_days) ? implode(',', $schedule->shift_days) : $schedule->shift_days }}"
                                                    data-shiftid="{{ $schedule->shift_id }}" title="{{ __('page.Edit Schedule') }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <a class="btn btn-danger btn-sm del-schedule"
                                                    data-id="{{ $schedule->id }}">
                                                    <i class="bi bi-trash" title="{{ __('page.Delete') }}"></i>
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

    <!-- Add Schedule Modal HTML -->
<div class="modal fade" id="setSchedule" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
        <div class="modal-content"
            style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-bold text-grey" style="margin: 0;">{{ __('page.Set Schedule') }}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.schedule.setSchedule') }}" method="POST" id="addScheduleForm">
                @csrf
                <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">

                <div class="modal-body">
                    <!-- Employee Field -->
                    <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                        <select class="form-control" name="employee_id"
                            style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                            <option value="">{{ __('page.-- Select Employee --') }}</option>
                            @foreach ($allEmployee as $employee)
                                @if ($employee->user->role_id != 4)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->fname }} {{ strtoupper($employee->lname) }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <label
                            style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;">
                            {{ __('page.Employee') }}<span class="text-danger">*</span>
                        </label>
                        <!-- Error message for employee_id -->
                        <small id="error-add-employee_id" class="text-danger d-block"></small>
                    </div>

                    <!-- Days Field -->
                    <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                        <select name="shift_days[]" id="shift_days" multiple style="width: 100%;">
                            <option value="Monday">{{ __('page.Monday') }}</option>
                            <option value="Tuesday">{{ __('page.Tuesday') }}</option>
                            <option value="Wednesday">{{ __('page.Wednesday') }}</option>
                            <option value="Thursday">{{ __('page.Thursday') }}</option>
                            <option value="Friday">{{ __('page.Friday') }}</option>
                            <option value="Saturday">{{ __('page.Saturday') }}</option>
                            <option value="Sunday">{{ __('page.Sunday') }}</option>
                        </select>
                        <label
                            style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;">
                            {{ __('page.Days Of Shift') }}<span class="text-danger">*</span>
                        </label>
                        <!-- Error message for shift_days -->
                        <small id="error-add-shift_days" class="text-danger d-block"></small>
                    </div>

                    <!-- Shift Field -->
                    <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                        <select class="form-control" name="shift_id"
                            style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                            <option value="">{{ __('page.Select Shift') }}</option>
                            @foreach ($allShift as $shift)
                                <option value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                            @endforeach
                        </select>
                        <label
                            style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;">
                            {{ __('page.Shift') }}<span class="text-danger">*</span>
                        </label>
                        <!-- Error message for shift_id -->
                        <small id="error-add-shift_id" class="text-danger d-block"></small>
                    </div>
                    
                    <!-- Global error message (optional, keep if you want) -->
                    <small id="errorCheckoutAdd" class="form-text text-danger d-none"></small>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                        style="border-radius: 5px;">{{ __('page.Cancel') }}</button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 5px;">{{ __('page.Save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Schedule Modal HTML -->
<div class="modal fade" id="updateSchedule" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
        <div class="modal-content"
            style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-bold text-grey" style="margin: 0;">{{ __('page.Edit Schedule') }}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editScheduleForm" method="POST" action="{{ route('admin.schedule.updateSchedule') }}">
                @csrf
                <input type="hidden" name="id" id="edit_schedule_id">
                <input type="hidden" class="form-control" id="edit_user_id" name="user_id"
                    value="{{ Auth::user()->id }}">

                <div class="modal-body">
                    <!-- Employee Field -->
                    <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                        <select class="form-control" id="edit_employee_id" name="employee_id"
                            style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                            <option value="">{{ __('page.-- Select Employee --') }}</option>
                            @foreach ($allEmployee as $employee)
                                @if ($employee->user->role_id != 4)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->fname }} {{ strtoupper($employee->lname) }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <label
                            style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;">
                            {{ __('page.Employee') }}<span class="text-danger">*</span>
                        </label>
                        <!-- Error message for employee_id -->
                        <small id="error-update-employee_id" class="text-danger d-block"></small>
                    </div>

                    <!-- Days Field -->
                    <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                        <select name="shift_days[]" id="edit_shift_days" multiple style="width: 100%;">
                            <option value="Monday">{{ __('page.Monday') }}</option>
                            <option value="Tuesday">{{ __('page.Tuesday') }}</option>
                            <option value="Wednesday">{{ __('page.Wednesday') }}</option>
                            <option value="Thursday">{{ __('page.Thursday') }}</option>
                            <option value="Friday">{{ __('page.Friday') }}</option>
                            <option value="Saturday">{{ __('page.Saturday') }}</option>
                            <option value="Sunday">{{ __('page.Sunday') }}</option>
                        </select>
                        <label
                            style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;">
                            {{ __('page.Days Of Shift') }}<span class="text-danger">*</span>
                        </label>
                        <!-- Error message for shift_days -->
                        <small id="error-update-shift_days" class="text-danger d-block"></small>
                    </div>

                    <!-- Shift Field -->
                    <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                        <select class="form-control" id="edit_shift_id" name="shift_id"
                            style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;">
                            <option value="">{{ __('page.Select Shift') }}</option>
                            @foreach ($allShift as $shift)
                                <option value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                            @endforeach
                        </select>
                        <label
                            style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;">
                            {{ __('page.Shift') }}<span class="text-danger">*</span>
                        </label>
                        <!-- Error message for shift_id -->
                        <small id="error-update-shift_id" class="text-danger d-block"></small>
                    </div>
                    
                    <!-- Global error message (optional, keep if you want) -->
                    <div id="errorCheckoutEdit" class="alert alert-danger d-none"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                        style="border-radius: 5px;">{{ __('page.Cancel') }}</button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 5px;">{{ __('page.Update') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <!-- JQuery  -->
    <script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>

    <!-- -both downside cdns 'jspdf & html2canvas' are used to print the table as a screenshot in PDF format- -->
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <!-- - the below cdn is for generating the xlsx file -->
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
    <!-- Multi-Select Tag JS -->
    <script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@4.0.1/dist/js/multi-select-tag.min.js"></script>
    <!-- - file containing the scripts to handle the schedule (add, edit, delete) - -->
    <script src="{{ asset('assets/js/admin/schedule.js') }}"></script>

    <script>
        // ------------- DISPLAY TOASTR MESSAGE -------------
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        let deleteScheduleUrl = "{{ route('admin.schedule.delSchedule') }}";


        // ==================== DATATABLE INITIALIZATION ====================
        $(document).ready(function() {
            var table = $('.dataTable').DataTable({
                pageLength: 100,
                pagingType: "full_numbers",
                info: false,
                language: {
                    paginate: {
                        previous: "&laquo;",
                        next: "&raquo;"
                    },
                    search: "_INPUT_",
                    searchPlaceholder: "{{ __('page.Search...') }}",
                    lengthMenu: "{{ __('page.Show _MENU_ entries') }}",
                    zeroRecords: "{{ __('page.No matching records found') }}",
                    emptyTable: "{{ __('page.No data available in table') }}"
                },
                lengthChange: false,
                order: [
                    [3, 'desc']
                ], // Tri par défaut sur la 4ème colonne (index 3) en ordre décroissant
                columnDefs: [{
                    targets: 3, // Cible la colonne des dates (index 3)
                    type: 'date-eu', // Utilise le type de date européen comme base
                    render: function(data, type, row) {
                        // Pour l'affichage, on garde le format original
                        if (type === 'display' || type === 'filter') {
                            return data;
                        }

                        // Pour le tri, on convertit en format ISO
                        // Conversion du format "d F Y - h:i A" en format ISO
                        const months = {
                            'January': '01',
                            'February': '02',
                            'March': '03',
                            'April': '04',
                            'May': '05',
                            'June': '06',
                            'July': '07',
                            'August': '08',
                            'September': '09',
                            'October': '10',
                            'November': '11',
                            'December': '12',
                            'janvier': '01',
                            'février': '02',
                            'mars': '03',
                            'avril': '04',
                            'mai': '05',
                            'juin': '06',
                            'juillet': '07',
                            'août': '08',
                            'septembre': '09',
                            'octobre': '10',
                            'novembre': '11',
                            'décembre': '12'
                        };

                        try {
                            const parts = data.split(' - ');
                            const datePart = parts[0].split(' ');
                            const timePart = parts[1].split(' ');

                            const day = datePart[0].padStart(2, '0');
                            const month = months[datePart[1]];
                            const year = datePart[2];

                            const timeComponents = timePart[0].split(':');
                            let hours = parseInt(timeComponents[0]);
                            const minutes = timeComponents[1];

                            if (timePart[1] === 'PM' && hours < 12) hours += 12;
                            if (timePart[1] === 'AM' && hours === 12) hours = 0;

                            return `${year}-${month}-${day}T${hours.toString().padStart(2, '0')}:${minutes}:00`;
                        } catch (e) {
                            return data; // En cas d'erreur, retourne la valeur originale
                        }
                    }
                }],
                initComplete: function() {
                    // Aligne la pagination à droite
                    $(this.api().table().container())
                        .find('.dataTables_paginate')
                        .addClass('d-flex justify-content-end');

                    // Déplace le champ de recherche dans notre conteneur personnalisé
                    $('.dataTables_filter').appendTo('#searchContainer');

                    // Cache le label "Search:"
                    $('.dataTables_filter label').contents().filter(function() {
                        return this.nodeType === 3; // Text nodes
                    }).remove();

                    // Ajoute une classe pour le style
                    $('.dataTables_filter input').addClass('form-control');

                    // Réinitialise le padding du champ de recherche
                    $('.dataTables_filter input').css('padding-left', '');
                }
            });

            // ==================== EXPORT FUNCTIONS ====================

            // Export PDF
            $('#exportPdf').on('click', function() {
                exportToPDF();
            });

            // Export Excel
            $('#exportExcel').on('click', function() {
                exportToExcel();
            });

            // Print
            $('#print').on('click', function() {
                printTable();
            });

            // ==================== TOOLTIP INITIALIZATION ====================
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // ----------- EXPORT AS PDF FUNCTION -----------
        function exportToPDF() {
            const {
                jsPDF
            } = window.jspdf;

            // Récupérer le tableau
            const table = document.getElementById('table');
            if (!table) {
                console.warn("Le tableau spécifié est introuvable !");
                return;
            }

            // Récupérer le titre
            const titleElement = document.getElementById('table-title');
            const title = titleElement ? (titleElement.value || "{{ __('page.Untitled') }}") : "{{ __('page.List Of Schedules') }}";

            // Nom du fichier
            const fileName = generateFileName(title);

            // Marges
            const marginTop = 30;
            const marginLeft = 20;
            const marginRight = 20;

            // Création du PDF
            const pdf = new jsPDF('p', 'pt', 'a4');
            pdf.setFontSize(30);
            pdf.text(title, marginLeft, marginTop);

            // Convertir le tableau en image
            html2canvas(table, {
                scale: 2,
                useCORS: true,
                allowTaint: true
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const pageWidth = pdf.internal.pageSize.getWidth();
                const imgWidth = pageWidth - marginLeft - marginRight;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                const contentY = marginTop + 30;

                pdf.addImage(imgData, 'PNG', marginLeft, contentY, imgWidth, imgHeight);
                pdf.save(fileName + '.pdf');
            }).catch(err => {
                console.error("{{ __('page.Error generating PDF:') }}", err);
            });
        }

        // ----------- GENERATE FILE NAME -----------
        function generateFileName(title) {
            const date = new Date().toISOString().split("T")[0];
            return title.replace(/\s+/g, "_") + "_" + date;
        }

        // ----------- EXPORT AS EXCEL FUNCTION -----------
        function exportToExcel() {
            const table = $('#table').DataTable();
            const title = document.getElementById('table-title') ? document.getElementById('table-title').value :
                '{{ __('page.List Of Schedules') }}';

            // Get data from DataTable
            const data = table.rows().data().toArray();

            // Prepare data for Excel
            const wsData = [];

            // Add headers (excluding Actions column)
            const headers = [];
            table.columns().header().each(function(th) {
                if ($(th).text() !== '{{ __('page.Action') }}') {
                    headers.push($(th).text());
                }
            });
            wsData.push(headers);

            // Add rows (excluding Actions column)
            data.forEach(function(row) {
                const rowData = [];
                for (let i = 0; i < row.length - 1; i++) { // Exclude last column (Actions)
                    rowData.push(row[i]);
                }
                wsData.push(rowData);
            });

            // Créer un classeur Excel
            const ws = XLSX.utils.aoa_to_sheet(wsData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, '{{ __('page.Schedules') }}');

            // Exporter le fichier
            XLSX.writeFile(wb, title + '.xlsx');
        }

        // ----------- PRINT FUNCTION -----------
        function printTable() {
            const table = $('#table').DataTable();
            const title = document.getElementById('table-title') ? document.getElementById('table-title').value :
                '{{ __('page.List Of Schedules') }}';

            // Clone the table
            const clonedTable = table.table().node().cloneNode(true);

            // Remove Actions column from clone
            $(clonedTable).find('th:last-child, td:last-child').remove();

            // Create a new window for printing
            const printWindow = window.open('', '_blank');

            printWindow.document.write(`
        <html>
            <head>
                <title>${title}</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        margin: 20px;
                    }
                    h2 { 
                        color: #333; 
                        margin-bottom: 10px;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin-top: 20px;
                    }
                    th { 
                        background-color: #f2f2f2; 
                        border: 1px solid #ddd; 
                        padding: 12px; 
                        text-align: left;
                        font-weight: bold;
                    }
                    td { 
                        border: 1px solid #ddd; 
                        padding: 10px; 
                        text-align: left;
                    }
                    tr:nth-child(even) {
                        background-color: #f9f9f9;
                    }
                    .print-header {
                        margin-bottom: 20px;
                        padding-bottom: 10px;
                        border-bottom: 2px solid #333;
                    }
                    @media print {
                        body { margin: 0; }
                        .no-print { display: none; }
                    }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <h2>${title}</h2>
                    <p>{{ __('page.Printed on:') }} ${new Date().toLocaleDateString()} {{ __('page.at') }} ${new Date().toLocaleTimeString()}</p>
                    <p>{{ __('page.Total Records:') }} ${table.rows().count()}</p>
                </div>
                ${clonedTable.outerHTML}
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() {
                            window.close();
                        }, 500);
                    }
                <\/script>
            </body>
        </html>
    `);

            printWindow.document.close();
        }
    </script>
@endsection