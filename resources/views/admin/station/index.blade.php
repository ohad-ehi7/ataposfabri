@extends('admin.layouts.app')

@section('style')
<!-- Inclure Font Awesome via CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>
	body {
		font-family: 'Lato', sans-serif;
	}
</style>
@endsection

@section('content')
<div class="pagetitle">
	<h1>Station</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
			<li class="breadcrumb-item active">Station</li>
		</ol>
	</nav>
</div>
<!-- End Page Title -->

<section class="section">
	<div class="row mb-3">
		<div class="col-md-6"></div>
		<div class="col-md-6 text-end d-flex justify-content-end align-items-center gap-2">

			@if (Auth::User()->role_id == 4)
			<select id="stationSelect" class="form-select form-select-sm w-auto" style="min-width: 100px;">
				<option value="">Station Amount</option>
				@for ($i = 5; $i <= 50; $i +=5) <option value="{{ $i }}" {{ $i==$station_number ? 'selected' : '' }}>{{
					$i }}</option>
					@endfor
			</select>
			@endif

			<a href="" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#stationAdd">
				<i class="bi bi-plus"></i> <span>Add Station</span>
			</a>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title mb-4">List OF Stations</h5>

					<div class="row mb-4"></div>

					<div class="row mt-4">
						@forelse($allStations as $station)
						<div class="col-md-4 col-lg-3 mb-4">
							<div class="card shadow-sm border-0 h-100 position-relative">
								<!-- X button in top right -->
								<button data-stationid="{{$station->id}}" data-ipnumber="{{$station->ip_address}}"
									data-stationnumber="{{$station->station_number}}" type="button"
									class="btn btn-sm btn-light editStationBtn position-absolute top-0 end-0 m-2 p-1"
									title="Edit Station" style="z-index:2; border-radius:30%;">
									<i class="bi bi-pencil-square text-primary" style="font-size:1.2rem;"
										aria-hidden="true"></i>
								</button>

								<div
									class="card-body d-flex flex-column align-items-center justify-content-center py-4">
									<div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mb-3"
										style="width: 70px; height: 70px; font-size: 2.2rem; font-weight: 700;">
										{{ str_pad($station->station_number, 2, '0', STR_PAD_LEFT) }}
									</div>
									<div class="mb-2 text-muted small">
										<i class="bi bi-hdd-network"></i> {{ $station->ip_address }}
									</div>
									<div class="mb-2">
										@if($station->is_online)
										<span class="badge bg-success"><i class="bi bi-circle-fill"></i> Online</span>
										@else
										<span class="badge bg-danger"><i class="bi bi-circle-fill"></i> Offline</span>
										@endif
									</div>
									<div class="mb-2">
										<span class="fw-semibold">User: </span>
										{{ $station->fname ?? '—' }} {{ $station->lname ?? '' }}
									</div>
									<div class="text-muted small">
										<span class="fw-semibold">Last Seen: </span>
										{{ $station->last_seen_at ?
										\Carbon\Carbon::parse($station->last_seen_at)->diffForHumans() : 'Never' }}
									</div>
								</div>
							</div>
						</div>
						@empty
						<div class="col-12">
							<div class="alert alert-info text-center">No stations found.</div>
						</div>
						@endforelse
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
</section>

<!-- Add Station Modal HTML -->
<div class="modal fade" id="stationAdd" tabindex="-1" aria-labelledby="stationAddLabel" aria-hidden="true"
	data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
		<div class="modal-content"
			style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
			<div class="modal-header">
				<h1 class="modal-title fs-5 fw-bold text-grey" id="stationAddLabel" style="margin: 0;">Add A New Station
				</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="{{ route('admin.station.add') }}" method="POST" @submit.prevent="handleSubmit">
				@csrf
				<div class="modal-body">
					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="number" name="station_number" placeholder="Enter station number, ex: 01, 02, ...">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">Station
							Number<span class="text-danger">*</span></label>
					</div>

					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: no
							ne; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="text" name="ip_address" placeholder="Enter ip address">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">IP
							Address<span class="text-danger">*</span></label>
					</div>

					<!-- display all request error messages -->
					<small id="errorCheckoutAdd" class="form-text text-danger"></small>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-bs-dismiss="modal"
						style="border-radius: 5px;">Cancel</button>
					<button type="submit" class="btn btn-primary" style="border-radius: 5px;">Save</button>
				</div>
			</form>
		</div>
	</div>
</div>


{{-- Edit Station Modal HTML --}}
<div class="modal fade" id="editStationModal" tabindex="-1" aria-labelledby="stationAddLabel" aria-hidden="true"
	data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
		<div class="modal-content"
			style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
			<div class="modal-header">
				<h1 class="modal-title fs-5 fw-bold text-grey" id="stationEditLabel" style="margin: 0;">Edit A Station
				</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="stationEditForm" action="{{ route('admin.station.edit') }}" method="POST"
				@submit.prevent="handleSubmit">
				@csrf
				<input type="number" name="id" id="stationId" hidden>
				<div class="modal-body">
					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="number" name="station_number" id="editStationNumber"
							placeholder="Enter station number, ex: 01, 02, ...">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">Station
							Number<span class="text-danger">*</span></label>
					</div>

					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="text" name="ip_address" id="editIp" placeholder="Enter ip address">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">IP
							Address<span class="text-danger">*</span></label>
					</div>

					<!-- display all request error messages -->
					<small id="errorCheckoutEdit" class="form-text text-danger"></small>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-bs-dismiss="modal"
						style="border-radius: 5px;">Cancel</button>
					<button type="submit" class="btn btn-primary" style="border-radius: 5px;">Save</button>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection

@section('scripts')
<!-- Inclure les bibliothèques JavaScript -->
<script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>

<script>
	// ------------- DISPLAY TOASTR MESSAGE -------------
		@if (session('success'))
			toastr.success('{{ session('success') }}');
		@endif

		@if (session('error'))
			toastr.error('{{ session('error') }}');
		@endif


		// ------------- PREVENT THE MODAL TO DISMISS ONCE IT FOUND ERROR IN THE REQUEST (when adding a new depatrtment)
		$(document).ready(function () {
			$('#stationAdd').on('submit', 'form', function (e) {
				e.preventDefault(); // Prevent default form submission
				const formData = $(this).serialize(); // Get form data

				$.ajax({
					url: $(this).attr('action'), // Form action URL
					method: 'POST',
					data: formData,
					success: function (response) {
						if(response.status == 'success')
					{
						toastr.success(response.message);
						$('#stationAdd').modal('hide');
						location.reload();
					}
					else { toastr.error(response.message); }
					},
					error: function (error) {
						// Handle errors (e.g., display error messages within the modal)
						const errors = error.responseJSON.errors || error.responseJSON.error; // Assuming Laravel returns JSON errors
						// Loop through errors and display them in the modal
						let errorMessage = '';
						if (typeof errors === 'object') {
							for (const field in errors) {
								errorMessage += `<h6>${errors[field][0]}</h6>`;
							}
						} else {
							errorMessage = `<h6>${errors}</h6>`;
						}
						$('#errorCheckoutAdd').html(errorMessage);
					}
				});
			});

				$('#stationEditForm').on('submit', function (e) {
				e.preventDefault(); // Prevent default form submission
				const formData = $(this).serialize(); // Get form data

				$.ajax({
					url: $(this).attr('action'), // Form action URL
					method: 'POST',
					data: formData,
					success: function (response) {
						if(response.status == 'success')
					{
						toastr.success(response.message);
						$('#editStationModal').modal('hide');
						location.reload();
					}
					else { toastr.error(response.message); }
					},
					error: function (error) {
						// Handle errors (e.g., display error messages within the modal)
						const errors = error.responseJSON.errors || error.responseJSON.error; // Assuming Laravel returns JSON errors
						// Loop through errors and display them in the modal
						let errorMessage = '';
						if (typeof errors === 'object') {
							for (const field in errors) {
								errorMessage += `<h6>${errors[field][0]}</h6>`;
							}
						} else {
							errorMessage = `<h6>${errors}</h6>`;
						}
						$('#errorCheckoutEdit').html(errorMessage);
					}
				});
			});


// --UPDATE FUNCTION

    $(document).on('click', '.editStationBtn', function () {
        // Récupération des données depuis les attributs data
        const id  = $(this).data('stationid');
        const ipNumber = $(this).data('ipnumber');
        const stationNumber = $(this).data('stationnumber');


        // Injection des valeurs dans le formulaire d'édition
        $('#stationId').val(id);
        $('#editStationNumber').val(stationNumber);
        $('#editIp').val(ipNumber);

        // Affichage du modal d'édition
        $('#editStationModal ').modal('show');
    });



			$(document).on('change', '#stationSelect', function () {
    const selectedValue = $(this).val();
    $.ajax({
        url: '/station/station_number',
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            station: selectedValue
        },
        success: function (response) {
            	if(response.status == 'success')
															{
																toastr.success(response.message);
																location.reload();
															}else{
																toastr.error(response.message)
															}
        },
        error: function (err) {
            console.error(err);
        }
    });
});


		});



</script>
@endsection