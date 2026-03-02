@extends('admin.layouts.app')

@section('style')
<!-- Inclure Font Awesome via CDN -->
<link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
<style>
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
	<h1>{{ __('page.Exchange Currency') }}</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="">{{ __('page.Dashboard') }}</a></li>
			<li class="breadcrumb-item active">{{ __('page.Exchange Currency') }}</li>
		</ol>
	</nav>
</div>
<!-- End Page Title -->

<section class="section">
	<div class="row mb-3">
		{{-- <div class="col-md-12 text-end">
			<a data-bs-toggle="modal" data-bs-target="#exchangeAdd" class="btn btn-success"><i class="bi bi-plus"></i>
				<span>{{ __('page.Add Exchange Currency') }}</span></a>
		</div> --}}
	</div>
	<div class="row justify-content-center">
    <div class="col-xxl-8 col-lg-10 col-md-12">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-gradient-primary bg-opacity-10 border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-primary">
                        <i class="fas fa-chart-pie me-2"></i>Exchange Summary
                    </h4>
                    <span class="badge bg-primary bg-opacity-25 text-primary fs-6 px-3 py-2">
                        <i class="fas fa-coins me-1"></i> 
                        {{ Carbon\Carbon::now()->toDateString() }}
                    </span>
                </div>
            </div>
            
            <div class="card-body p-0">
                @if($summary->isEmpty())
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-chart-bar fa-3x text-muted"></i>
                    </div>
                    <h5 class="text-muted mb-2">No Exchange Data Found</h5>
                    <p class="text-muted mb-0">
                        No exchange transactions were recorded for today.
                    </p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3">
                                    <span class="text-uppercase text-muted small fw-semibold">Type</span>
                                </th>
                                <th class="py-3">
                                    <span class="text-uppercase text-muted small fw-semibold">Currency</span>
                                </th>
                                <th class="py-3 text-end">
                                    <span class="text-uppercase text-muted small fw-semibold">Quantity</span>
                                </th>
                                <th class="pe-4 py-3 text-end">
                                    <span class="text-uppercase text-muted small fw-semibold">Amount</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($summary as $fetchSummary)
                            <tr class="border-bottom border-light">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <span class="badge rounded-pill {{ $fetchSummary->type_exchange == 1 ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning' }} p-2">
                                                <i class="fas {{ $fetchSummary->type_exchange == 1 ? 'fa-arrow-down' : 'fa-arrow-up' }} me-1"></i>
                                                {{ $fetchSummary->type_exchange == 1 ? 'Buying' : 'Selling' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="bg-light rounded-circle p-2 me-3">
                                                <i class="fas fa-money-bill-wave text-muted"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0">{{ $fetchSummary->currency->currency_name ?? 'Unknown' }}</h6>
                                            <small class="text-muted">{{ $fetchSummary->currency->currency_abbrv ?? '' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 text-end">
                                    <h5 class="mb-0">{{ $fetchSummary->total_exchanges ?? 0 }}</h5>
                                    <small class="text-muted">transactions</small>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <h5 class="mb-0 text-primary">{{ number_format($fetchSummary->total_amount ?? 0, 2) }}</h5>
                                    <small class="text-muted">{{ $fetchSummary->type_exchange == 1 ? $fetchSummary->currency->currency_abbrv ?? '' : 'HTG' }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light bg-gradient">
                            <tr>
                                <td colspan="2" class="ps-4 py-3">
                                    <h5 class="mb-0 text-dark">
                                        <i class="fas fa-calculator me-2"></i>Grand Total
                                    </h5>
                                </td>
                                <td class="py-3 text-end">
                                    <h4 class="mb-0 text-dark">{{ $totalExchange ?? 0 }}</h4>
                                    <small class="text-muted">Total Exchanges</small>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <h4 class="mb-0 text-success">{{ number_format($totalAmount ?? 0, 2) }}</h4>
                                    <small class="text-muted">Total Amount</small>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @endif
            </div>
            
            <div class="card-footer bg-transparent border-0 py-3">
                <div class="row">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center text-muted">
                            <i class="fas fa-info-circle me-2"></i>
                            <small>Last updated: {{ now()->format('d M Y, H:i') }}</small>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="d-flex justify-content-end align-items-center">
                            <span class="badge bg-success bg-opacity-10 text-success me-2">
                                <i class="fas fa-arrow-down me-1"></i> 
                                Buying ({{ $summary->where('type_exchange', 1)->count() }})
                            </span>
                            <span class="badge bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-arrow-up me-1"></i> 
                                Selling ({{ $summary->where('type_exchange', 2)->count() }})
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">{{ __('page.List OF Exchange Currency') }} <i
							style="cursor: pointer; color: orange" class="fas fa-sync" title="Refresh table"
							onclick="location.reload()"></i> </h5>
					<div class="row">
						<div id="searchContainer" class="col-md-6 text-start">
							<!-- Le champ de recherche DataTables sera inséré ici par JavaScript -->
						</div>
						<div class="col-md-6 mb-4 text-end">
							<button id="exportPdf" class="btn btn-sm btn-outline-danger"><i
									class="bi bi-file-earmark-pdf"></i> PDF</button>
							<button id="exportExcel" class="btn btn-sm btn-outline-success"><i
									class="bi bi-file-earmark-excel"></i> XLSX</button>
							<button id="print" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i>
								PRINT</button>
							</span>
						</div>
					</div>

					<!-- -set a title to rename the title of exporting form (PDF, XLSX)- -->
					<input type="hidden" id="table-title" value="List Of Exchange Currency">

					<div style="overflow-x: auto;">
						<table
							style="border-collapse: collapse;	width: 100%; max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
							class="dataTable table-striped table-hover dt-responsive nowrap" style="width:100%">
							<thead>
								<tr class="fs-6">
									<th
										style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
										{{ __('page.Code') }}
									</th>
									<th
										style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
										{{ __('page.Clerk') }}
									</th>
									<th
										style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
										{{ __('page.Customer') }}
									</th>
									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center">{{ __('page.Currency') }}</th>
									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center">{{ __('page.Type') }}</th>
									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center">{{ __('page.Rate') }}</th>

									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center">{{ __('page.Amount') }}</th>
									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center">{{ __('page.Equivalent') }}</th>
									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center">{{ __('page.Created_Date') }}</th>
									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center">{{ __('page.Action') }}</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($exchangeData as $fetchSingleExchange)
								<tr class="align-middle">
									<td><span class="badge bg-secondary px-3 py-2 text-white">{{
											$fetchSingleExchange['code'] }}</span>
									</td>
									<td>{{ $fetchSingleExchange['user_name'] }}</td>
									<td>{{ $fetchSingleExchange['customer_fullname'] }}</td>
									<td>
										<span class="fw-semibold">{{ $fetchSingleExchange['currency_name'] }}</span>
										{{-- <small class="text-muted">[{{ $fetchSingleExchange['currency_code']
											}}]</small> --}}
									</td>
									<td>
										<span
											class="badge {{ $fetchSingleExchange['type_exchange'] == 1 ? 'bg-success' : 'bg-warning text-dark' }}">
											{{ $fetchSingleExchange['type_exchange'] == 1
											? 'Rate Buying'
											: 'Rate
											Selling' }}
										</span>
									</td>
									<td class="text-primary fw-semibold">
										{{ $fetchSingleExchange['exchange_rate_value'] }}
										<small class="text-muted">{{ $fetchSingleExchange['rate_currency_abbrv']
											}}</small>
									</td>
									<td class="text-success fw-semibold">
										{{ $fetchSingleExchange['exchange_amount'] }}
										<small class="text-muted">{{ $fetchSingleExchange['amount_currency_abbrv']
											}}</small>
									</td>
									<td class="text-info fw-semibold">
										{{ $fetchSingleExchange['equivalent_amount'] }}
										<small class="text-muted">{{ $fetchSingleExchange['equivalent_currency_abbrv']
											}}</small>
									</td>
									<td><small class="text-muted">{{
											\Carbon\Carbon::parse($fetchSingleExchange['created_at'])->format('d M Y,
											h:i A') }}</small>
									</td>
									<td class="text-center">
										<div class="d-flex justify-content-center gap-2">
											{{-- <button type="button"
												class="btn btn-sm btn-outline-primary btn-edit" " title=" Edit">
												<i class="bi bi-pencil"></i> Edit
											</button> --}}
											{{--
											<a target="_blank" class="btn btn-sm btn-outline-info btn-receipt"
												title="Receipt">
												<i class="bi bi-receipt"></i> Receipt
											</a> --}}

											<button type="button" data-id="{{$fetchSingleExchange['id']}}"
												class="btn btn-sm btn-outline-danger btn-delete exchangeCurrencyDel"
												title="Delete">
												<i class="bi bi-trash"></i> Delete
											</button>
										</div>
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




{{-- Add exchangeCurrency modal --}}
<div class="modal fade" id="customerAdd" tabindex="-1" aria-labelledby="customerAddLabel" aria-hidden="true"
	data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
		<div class="modal-content"
			style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
			<div class="modal-header">
				<h1 class="modal-title fs-5 fw-bold text-grey" id="customerAddLabel" style="margin: 0;">
					Add Customer
				</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="{{ route('admin.customer.add') }}" id="customerAddForm" method="post">
				@csrf
				<input type="number" value="{{ Auth()->user()->id }}" name="user_id" hidden>
				<div class="modal-body">

					<div style="display: flex; gap: 20px; justify-content: center; align-items: center;">
						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<input type="text" name="first_name" placeholder="Enter First Name"
								style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
							<label
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
								First Name<span class="text-danger">*</span>
							</label>
							<small class="text-danger d-block" id="error-first_name"></small>
						</div>

						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<input type="text" name="last_name" placeholder="Enter Last Name"
								style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
							<label
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
								Last Name<span class="text-danger">*</span>
							</label>
							<small class="text-danger d-block" id="error-last_name"></small>
						</div>
					</div>

					<div style="display: flex; justify-content: center; align-content: center; gap: 20px">
						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<input type="number" name="nif_cin" placeholder="Enter Nif or Cin"
								style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
							<label
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
								Cin or Nif<span class="text-danger">*</span>
							</label>
							<small class="text-danger d-block" id="error-nif_cin"></small>
						</div>

						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<input type="number" name="phone" placeholder="Enter phone number"
								style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
							<label
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
								Phone Number<span class="text-danger">*</span>
							</label>
							<small class="text-danger d-block" id="error-phone"></small>
						</div>
					</div>

					<div style="display: flex; justify-content: center; align-content: center; gap: 20px">
						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<input type="text" name="address" placeholder="Enter address"
								style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
							<label
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
								Address<span class="text-danger">*</span>
							</label>
							<small class="text-danger d-block" id="error-address"></small>
						</div>

						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<select name="is_active"
								style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold;">
								<option value="0">Inactive</option>
								<option value="1" selected>Active</option>
							</select>
							<label
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">
								Status<span class="text-danger">*</span>
							</label>
							<small class="text-danger d-block" id="error-is_active"></small>
						</div>

					</div>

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





{{-- Edit exchangeCurrency modal --}}
<div class="modal fade" id="customerUpd" tabindex="-1" aria-labelledby="customerUpdLabel" aria-hidden="true"
	data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
		<div class="modal-content"
			style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
			<div class="modal-header">
				<h1 class="modal-title fs-5 fw-bold text-grey" id="customerUpdLabel" style="margin: 0;">Edit Customer
				</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="{{ route('admin.customer.edit') }}" id="customerUpdForm" method="post">
				@csrf
				<input type="number" value="{{ Auth()->user()->id }}" name="user_id" hidden>
				<input type="number" id="CustomerId" name="id" hidden>
				<div class="modal-body">

					<div style="display: flex; gap: 20px; justify-content: center; align-items: center;">
						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<input type="text" id="first-name" name="first_name" placeholder="Enter First Name"
								style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
							<label for="first-name"
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">First
								Name<span class="text-danger">*</span></label>
							<small class="text-danger d-block" id="error-update-first_name"></small>
						</div>

						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<input type="text" id="last-name" name="last_name" placeholder="Enter Last Name"
								style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
							<label for="last-name"
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Last
								Name<span class="text-danger">*</span></label>
							<small class="text-danger d-block" id="error-update-last_name"></small>
						</div>
					</div>

					<div style="display: flex; justify-content: center; align-content: center; gap: 20px">
						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<input type="number" id="nif_cin" name="nif_cin" placeholder="Enter Nif or Cin"
								style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
							<label for="cin_nif"
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Cin
								or Nif<span class="text-danger">*</span></label>
							<small class="text-danger d-block" id="error-update-nif_cin"></small>
						</div>

						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<input type="number" id="phone" name="phone" placeholder="Enter phone number"
								style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
							<label for="phone"
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Phone
								Number<span class="text-danger">*</span></label>
							<small class="text-danger d-block" id="error-update-phone"></small>
						</div>
					</div>

					<div style="display: flex; justify-content: center; align-content: center; gap: 20px">
						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<input type="text" id="address" name="address" placeholder="Enter address"
								style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
							<label for="address"
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Address<span
									class="text-danger">*</span></label>
							<small class="text-danger d-block" id="error-update-address"></small>
						</div>

						<div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
							<select name="is_active" id="status"
								style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; outline: none; font-weight: bold;">
								<option value="0">Inactive</option>
								<option value="1">Active</option>
							</select>
							<label for="status"
								style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold;">Status<span
									class="text-danger">*</span></label>
							<small class="text-danger d-block" id="error-update-is_active"></small>
						</div>
					</div>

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
<script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/js/admin/exchangecurrency.js') }}"></script>


<script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
<script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>

<script>
	// ------------- DISPLAY TOASTR MESSAGE
            @if (session('success'))
                toastr.success('{{ session('success') }}');
            @endif

            @if (session('error'))
                toastr.error('{{ session('error') }}');
            @endif


            let delExchangeUrl = "{{ route('admin.exchange.delexchangecurrency') }}";

</script>
@endsection