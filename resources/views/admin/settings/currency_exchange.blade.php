@extends('admin.layouts.app')

@section('style')
<!-- Inclure Font Awesome via CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>
	body {
		font-family: 'Lato', sans-serif;
	}
</style>
@endsection

@section('content')
<div class="pagetitle">
	<h1>{{ __("page.Currency & Exchange Rate") }}</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __("page.Dashboard") }}</a></li>
			<li class="breadcrumb-item active">{{ __("page.Currency & Exchange Rate") }}</li>
		</ol>
	</nav>
</div>
<!-- End Page Title -->

<section class="section">
	<div class="row mb-3">
		<div class="col-md-6"></div>
		<div class="col-md-6 text-end">
			<a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#currencyAdd"><i
					class="bi bi-plus"></i> <span>{{ __("page.Add Currency") }}</span></a>
			<a href="" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exchangeRateAdd"><i
					class="bi bi-plus"></i> <span>{{ __("page.Add Exchange Rates") }}</span></a>
		</div>
	</div>

	<div class="row">
		<div class="col-md-6">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">{{ __("page.List OF Currencies") }}</h5>

					<div class="row">
						<div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
							<input type="search" class="form-control" id="searchInput" placeholder="Search...">
						</div>

						<div class="col-md-6 mt-4 mb-4 text-end">
							<button id="eportPdf" class="btn btn-sm btn-outline-danger"><i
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
									title="≻ Double click on a row to EDIT it <br> ≻ Right click on a row to DELETE it"><span
										class="fst-italic">{{ __("page.help!") }}</span></i>
							</span>
						</div>
					</div>

					<!-- -set a title to rename the title of exporting form (PDF, )- -->
					<input type="hidden" id="table-title" value="List Of Departments">

					<div style="overflow-x: auto;">
						<table
							style="border-collapse: collapse;	width: 100%; max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
							class="table-striped table-hover dt-responsive nowrap table" style="width:100%">
							<thead>
								<tr class="fs-6">
									<th
										style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
										{{ __("page.Currency Name") }}</th>
									<th
										style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
										{{ __("page.Currency Abbrv") }}</th>
									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center"> {{ __("page.Created Date") }}</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($allCurrencies as $singleCurrency)
								<tr class="currencyRow" style="cursor: pointer;" class="fs-6 tb-row"
									data-id="{{ $singleCurrency->id }}"
									data-currency_name="{{ $singleCurrency->currency_name }}"
									data-currency_abbvr="{{ $singleCurrency->currency_abbrv }}"
									data-user_id="{{ $singleCurrency->user_id }}">
									<td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
										{{$singleCurrency->currency_name}}</td>
									<td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
										{{$singleCurrency->currency_abbrv}}</td>
									<td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"> {{ date('d F Y -
										h:i A', strtotime($singleCurrency->created_at)) }}</td>
								</tr>
								@endforeach

							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-6">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">{{ __("page.List OF Exchange Rates") }}</h5>

					<div class="row">
						<div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
							<input type="search" class="form-control" id="searchInput" placeholder="Search...">
						</div>

						<div class="col-md-6 mt-4 mb-4 text-end">
							<button id="eportPdf" class="btn btn-sm btn-outline-danger"><i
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
									title="≻ Double click on a row to EDIT it <br> ≻ Right click on a row to DELETE it"><span
										class="fst-italic">{{ __("page.help!") }}</span></i>
							</span>
						</div>
					</div>

					<!-- -set a title to rename the title of exporting form (PDF, )- -->
					<input type="hidden" id="table-title" value="List Of Departments">

					<div style="overflow-x: auto;">
						<table
							style="border-collapse: collapse;	width: 100%; max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
							class="table-striped table-hover dt-responsive nowrap table" style="width:100%">
							<thead>
								<tr class="fs-6">
									<th
										style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
										{{ __("page.Currency Name") }}</th>
									<th
										style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
										{{ __("page.Rate Buying") }}</th>
									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center"> {{ __("page.Rate Sales") }}</th>
									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center"> {{ __("page.Created Date") }}</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($allExcangeRate as $singleExchange)
								<tr class="exchangeCurrencyRow" style="cursor: pointer;" class="fs-6 tb-row"
									data-id="{{ $singleExchange->id }}"
									data-currency_id="{{ $singleExchange->currency_id }}"
									data-rate_buying="{{ $singleExchange->rate_buying }}"
									data-rate_sales="{{ $singleExchange->rate_sale }}"
									data-user_id="{{ $singleExchange->user_id }}">
									<td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
										{{$singleExchange->currency->currency_name}}</td>
									<td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
										{{$singleExchange->rate_buying}}</td>
									<td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
										{{$singleExchange->rate_sale}}</td>
									<td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;"> {{ date('d F Y -
										h:i A', strtotime($singleExchange->created_at)) }}</td>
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

<!-- Add Currency Modal HTML -->
<div class="modal fade" id="currencyAdd" tabindex="-1" aria-labelledby="currencyAddLabel" aria-hidden="true"
	data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
		<div class="modal-content"
			style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
			<div class="modal-header">
				<h1 class="modal-title fs-5 fw-bold text-grey" id="departmentAddLabel" style="margin: 0;">Add Currency
				</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="addCurrencyForm" action="{{ route('admin.currency.add') }}" method="post"
				@submit.prevent="handleSubmit">
				@csrf
				<div class="modal-body">
					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input type="hidden" name="user_id" value="{{Auth()->user()->id}}">
						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="text" id="currency-id" name="currency_name" placeholder="Enter Currency name">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;"
							for="dept-name">Currency Name<span class="text-danger">*</span></label>
					</div>

					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-2 mt-4">
						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="text" id="currency-abbvr" name="currency_abbrv" placeholder="Enter currency abbrv">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;"
							for="dept-desc">Currency Abbvr</label>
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

<!-- Add Exchange Rate Modal HTML -->
<div class="modal fade" id="exchangeRateAdd" tabindex="-1" aria-labelledby="exchangeRateAddLabel" aria-hidden="true"
	data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
		<div class="modal-content"
			style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
			<div class="modal-header">
				<h1 class="modal-title fs-5 fw-bold text-grey" id="departmentAddLabel" style="margin: 0;">Add Exchange
					Rate</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="addExchangeRateForm" action="{{ route('admin.exchange.add') }}" method="post"
				@submit.prevent="handleSubmit">
				@csrf
				<input type="hidden" name="user_id" value="{{auth()->user()->id}}">
				<div class="modal-body">

					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<select
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							id="dept-id" name="currency_id">
							<option selected disabled>Select Currency</option>
							@foreach ($allCurrencies->slice(1) as $singleCurrency)
							<option value="{{$singleCurrency->id}}">
								{{$singleCurrency->currency_name}},[{{$singleCurrency->currency_abbrv}}]</option>
							@endforeach
						</select>

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;"
							for="dept-name">Currency<span class="text-danger">*</span></label>
					</div>
					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="text" id="rate-buying" name="rate_buying" placeholder="Enter Exchange Rate buying">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;"
							for="dept-name">Rate Buying<span class="text-danger">*</span></label>
					</div>
					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="text" id="rate-sale" name="rate_sale" placeholder="Enter Exchange Rate sales">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;"
							for="dept-name">Rate Sales<span class="text-danger">*</span></label>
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

<!-- Edit Currency Modal HTML -->
<div class="modal fade" id="currencyEdit" tabindex="-1" aria-labelledby="currencyEditLabel" aria-hidden="true"
	data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
		<div class="modal-content"
			style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
			<div class="modal-header">
				<h1 class="modal-title fs-5 fw-bold text-grey" id="currencyEditLabel" style="margin: 0;">Edit
					Currency</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="updCurrencyForm" action="{{ route('admin.currency.upd') }}" method="POST"
				@submit.prevent="handleSubmit">
				@csrf
				<div class="modal-body">
					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<!-- hidden input -->
						<input type="hidden" name="currencyId" id="currencyId">
						<input type="hidden" name="user_id" value="{{Auth::user()->id}}">

						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="text" id="currency-name" name="currency_name" placeholder="Enter currency name">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;"
							for="curr-name">Currence Name<span class="text-danger">*</span></label>
					</div>
					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<!-- hidden input -->

						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="text" id="currencyAbbrv" name="currency_abbrv" placeholder="Enter currency abbvr">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;"
							for="curr-name">Currence Abbvr<span class="text-danger">*</span></label>
					</div>
					<small id="errorCheckoutEdit" class="form-text text-danger"></small>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-bs-dismiss="modal"
					style="border-radius: 5px;">Cancel</button>
					<button type="submit" class="btn btn-primary" style="border-radius: 5px;">Update</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Edit ExchangeRate Modal HTML -->
<div class="modal fade" id="exchangeRateUpd" tabindex="-1" aria-labelledby="exchangeRateUpdLabel" aria-hidden="true"
	data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
		<div class="modal-content"
			style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
			<div class="modal-header">
				<h1 class="modal-title fs-5 fw-bold text-grey" id="ExchangeRateUpdLabel" style="margin: 0;">Update
					Exchange
					Rate</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="updExchangeRateForm" action="{{route('admin.currency.upd')}}" method="post" @submit.prevent="handleSubmit">
				@csrf
				<input type="hidden" name="user_id" value="{{auth()->user()->id}}">
				<input type="hidden" name="exchangeCurrId" id="exchangeID">
				<div class="modal-body">

					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<select
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							id="updCurrencyID" name="currency_id">
							<option selected disabled>Select</option>
							@foreach ($allCurrencies as $singleCurrency)
							<option value="{{$singleCurrency->id}}">
								{{$singleCurrency->currency_name}},[{{$singleCurrency->currency_abbrv}}]</option>
							@endforeach
						</select>

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;"
							for="dept-name">Currency<span class="text-danger">*</span></label>
					</div>
					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="text" id="updRateBuying" name="rate_buying" placeholder="Enter Exchange Rate buying">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;"
							for="dept-name">Rate Buying<span class="text-danger">*</span></label>
					</div>
					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input
							style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
							type="text" id="updRateSale" name="rate_sale" placeholder="Enter Exchange Rate sales">

						<label
							style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;"
							for="dept-name">Rate Sales<span class="text-danger">*</span></label>
					</div>



					<!-- display all request error messages -->
					<small id="errorCheckoutAdd" class="form-text text-danger"></small>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-bs-dismiss="modal"
					style="border-radius: 5px;">Cancel</button>
					<button type="submit" class="btn btn-primary" style="border-radius: 5px;">Update</button>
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
<script src="{{ asset('assets/js/admin/dataTablesCustom.js') }}"></script>
<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>

<!-- -both downside cdns 'jspdf & html2canvas' are used to print the table as a screenshot in PDF format- -->
<script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
<!-- - the below cdn is for generating the xlsx file -->
<script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
<!-- - file containing the scripts to export (PDF & XLSX) & printing - -->
<script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>
<script src="{{ asset('assets/js/admin/currency.js') }}"></script>
<script src="{{ asset('assets/js/admin/exchangerate.js') }}"></script>


<script>
	// ------------- DISPLAY TOASTR MESSAGE -------------
		@if (session('success'))
		 toastr.success('{{ session('success') }}');
		@endif

		@if (session('error'))
		 toastr.error('{{ session('error') }}');
		@endif


		let deleteCurrencyUrl = "{{ route('admin.currency.del') }}";
		let deleteExchangeUrl = "{{ route('admin.exchange.del') }}";




</script>
@endsection
