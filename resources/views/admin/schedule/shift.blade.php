@extends('admin.layouts.app')
@section('style')
	<!-- Inclure Font Awesome via CDN -->
<link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/selectize.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/selectize.css') }}">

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
		<h1>{{ __('page.Shift') }}</h1>
		<nav>
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
				<li class="breadcrumb-item active">{{ __('page.Shift') }}</li>
			</ol>
		</nav>
	</div>
	<!-- End Page Title -->

	<section class="section">
		<div class="row mb-3">
			
			<div class="col-md-12 text-end">
				<a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#shiftAdd"><i class="bi bi-plus"></i>
					<span>{{ __('page.Add Shift') }}</span></a>
			</div>
		</div>
		

		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
						<h5 class="card-title">
							{{ __('page.List Of Shifts') }}
							<i style="cursor: pointer; color: orange" class="fa fa-refresh" title="{{ __('page.Refresh table') }}" onclick="location.reload()"></i>
						</h5>
						
					 <div class="row">
							<div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
                                <!-- Le champ de recherche DataTables sera inséré ici par JavaScript -->
                            </div>

							<div class="col-md-6 mt-4 mb-4 text-end">
								<button id="exportPdf" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i>PDF</button>
								<button id="exportExcel" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel"></i>XLSX</button>
								<button id="print" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i> PRINT</button>

								&nbsp;&nbsp;&nbsp;
								<!-- - tooltip using as help for deleting & editing shift(s) -->
								<span style="background-color: transparent; border: none; margin-bottom: 60px;">
									<i style="color: white; background-color: rgb(36, 76, 122); border-radius: 50%; padding: 5px; cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true" title="{{ __('page.≻ Double click on a row to EDIT it <br> ≻ Right click on a row to DELETE it') }}"><span class="fst-italic">{{ __('page.help!') }}</span></i>
								</span>
							</div>
						</div>

						<!-- -set a title to rename the title of exporting form (PDF, )- -->
						<input type="hidden" id="table-title" value="{{ __('page.List Of Shifts') }}">

						<div style="overflow-x: auto;">
    <table id="table" class="table-striped table-hover dt-responsive nowrap dataTable" style="width:100%">
        <thead>
            <tr class="fs-6">
                <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                    {{ __('page.Shift Name') }}</th>
                <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;" class="text-center">
                    {{ __('page.Start At') }}</th>
                <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;" class="text-center">
                    {{ __('page.End At') }}</th>
                <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;" class="text-center">{{ __('page.Created Date') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($allShift as $shift)
            <tr style="cursor: pointer;" class="fs-6 tb-row" data-id="{{ $shift->id }}" data-name="{{ $shift->shift_name }}" data-startat="{{ $shift->start_at }}" data-endat="{{ $shift->end_at }}">
                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{ $shift->shift_name }}</td>
                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;" class="text-center">{{ date('h:i A', strtotime($shift->start_at)) }}</td>
                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;" class="text-center">{{ date('h:i A', strtotime($shift->end_at)) }}</td>
                <td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;" class="text-center">
                    {{ date('d F Y - h:i A', strtotime($shift->created_at)) }}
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
		
	<!-- Add Shift Modal HTML -->
	<div class="modal fade" id="shiftAdd" tabindex="-1" aria-labelledby="shiftAddLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
		<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
			<div class="modal-content" style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
				<div class="modal-header">
					<h1 class="modal-title fs-5 fw-bold text-grey" id="shiftAddLabel" style="margin: 0;">{{ __('page.Add Shift') }}</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form action="{{ route('admin.schedule.addShift') }}" method="POST" @submit.prevent="handleSubmit">
					@csrf
					<div class="modal-body">
						<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
							<input style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;" type="text" name="shift_name" placeholder="{{ __('page.Ex: Morning / Evening Shift') }}">
						
							<label style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">{{ __('page.Shift Name') }}<span class="text-danger">*</span></label>
						</div>
	
						<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
							<input style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;" type="time" name="start_at">
						
							<label style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">{{ __('page.Start At') }}<span class="text-danger">*</span></label>
						</div>
						
						<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
							<input style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;" type="time" name="end_at">
						
							<label style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">{{ __('page.End At') }}<span class="text-danger">*</span></label>
						</div>
	
						<!-- display all request error messages -->
						<small id="shiftCheckoutAdd" class="form-text text-danger"></small>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" data-bs-dismiss="modal" style="border-radius: 5px;">{{ __('page.Cancel') }}</button>
						<button type="submit" class="btn btn-primary" style="border-radius: 5px;">{{ __('page.Save') }}</button>
					</div>
				</form>
			</div>
		</div>
	</div>
		
	<!-- Edit Shift Modal HTML -->
	<div class="modal fade" id="shiftEdit" tabindex="-1" aria-labelledby="shiftEditLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
		<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
			<div class="modal-content" style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
				<div class="modal-header">
					<h1 class="modal-title fs-5 fw-bold text-grey" id="shiftEditLabel" style="margin: 0;">{{ __('page.Edit Shift') }}</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form action="{{ route('admin.schedule.editShift') }}" method="POST" @submit.prevent="handleSubmit">
					@csrf
					<div class="modal-body">
						<!-- hidden ID -->
						<input style="display: none" type="text" name="id" id="id" class="form-control">
	
						<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
							<input style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;" type="text" id="shift_name"name="shift_name" placeholder="{{ __('page.Ex: Morning / Evening Shift') }}">
						
							<label style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">{{ __('page.Shift Name') }}<span class="text-danger">*</span></label>
						</div>
	
						<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
							<input style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;" type="time" id="start_at" name="start_at">
						
							<label style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">{{ __('page.Start At') }}<span class="text-danger">*</span></label>
						</div>
						
						<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
							<input style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;" type="time" id="end_at" name="end_at">
						
							<label style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">{{ __('page.End At') }}<span class="text-danger">*</span></label>
						</div>
	
						<!-- display all request error messages -->
						<small id="shiftCheckoutEdit" class="form-text text-danger"></small>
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
	<!-- Inclure les bibliothèques JavaScript -->
<script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>

<script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>


<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>

<!-- -both downside cdns 'jspdf & html2canvas' are used to print the table as a screenshot in PDF format- -->
<script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
<!-- - the below cdn is for generating the xlsx file -->
<script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
<!-- - file containing the scripts to export (PDF & XLSX) & printing - -->
<script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>

	<!-- - link to the JS file containing scripts about shift - -->
	<script src="{{ asset('assets/js/admin/shift.js') }}"></script>
	<!-- - link to the JS file containing (PDF, XLSX, PRINT) buttons - -->
	<script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>
	
	<script>
		// ------------- DISPLAY TOASTR MESSAGE -------------
		@if (session('success'))
		 toastr.success('{{ session('success') }}');
		@endif
		
		@if (session('error'))
	 	toastr.error('{{ session('error') }}');
		@endif

		// --------------- setting up the url in a variable, cuz it wont work directly in the shift.js
		let deleteShiftUrl = "{{ route('admin.schedule.deleteShift') }}";

		$(document).ready(function() {
			// Vérifiez d'abord si DataTables est déjà initialisé sur cette table
			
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
            searchPlaceholder: "Rechercher...",
            lengthMenu: "Afficher _MENU_ entrées",
            zeroRecords: "Aucun enregistrement correspondant trouvé",
            emptyTable: "Aucune donnée disponible dans le tableau"
        },
					lengthChange: false,
					order: [[3, 'desc']],
					columnDefs: [
						{
							targets: 3,
							type: 'date-eu',
							render: function (data, type, row) {
								if (type === 'display' || type === 'filter') {
									return data;
								}

								const months = {
									'January': '01', 'February': '02', 'March': '03', 'April': '04',
									'May': '05', 'June': '06', 'July': '07', 'August': '08',
									'September': '09', 'October': '10', 'November': '11', 'December': '12',
									'janvier': '01', 'février': '02', 'mars': '03', 'avril': '04',
									'mai': '05', 'juin': '06', 'juillet': '07', 'août': '08',
									'septembre': '09', 'octobre': '10', 'novembre': '11', 'décembre': '12'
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
									return data;
								}
							}
						}
					],
					initComplete: function () {
						// Aligne la pagination à droite
						$(this.api().table().container())
							.find('.dataTables_paginate')
							.addClass('d-flex justify-content-end');

						// Déplace le champ de recherche dans notre conteneur personnalisé
						$('.dataTables_filter').appendTo('#searchContainer');

						// Cache le label "Search:"
						$('.dataTables_filter label').contents().filter(function () {
							return this.nodeType === 3;
						}).remove();

						// Ajoute une classe pour le style
						$('.dataTables_filter input').addClass('form-control');

						// Réinitialise le padding du champ de recherche
						$('.dataTables_filter input').css('padding-left', '');
					}
				});
			
			
			// Initialize tooltips
			var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
			var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
				return new bootstrap.Tooltip(tooltipTriggerEl);
			});
		});
	</script>
@endsection