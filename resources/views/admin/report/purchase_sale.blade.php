@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/daterangepicker.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">

<style>
	:root {
		--primary-color: #4361ee;
		--secondary-color: #3f37c9;
		--success-color: #4cc9f0;
		--warning-color: #f72585;
		--light-bg: #f8f9fa;
		--dark-bg: #212529;
		--card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
	}

	body {
		background-color: #f5f7fb;
		font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
	}

	.main-container {
		max-width: 1400px;
		margin: 0 auto;
		padding: 20px;
	}

	.page-header {
		background: linear-gradient(120deg, var(--primary-color), var(--secondary-color));
		color: white;
		padding: 25px 30px;
		border-radius: 12px;
		margin-bottom: 30px;
		box-shadow: var(--card-shadow);
	}

	.breadcrumb {
		background-color: rgba(255, 255, 255, 0.2);
		padding: 8px 15px;
		border-radius: 50px;
	}

	.card {
		border-radius: 12px;
		border: none;
		box-shadow: var(--card-shadow);
		margin-bottom: 25px;
		transition: transform 0.3s ease;
	}

	.card:hover {
		transform: translateY(-5px);
	}

	.card-header {
		background-color: white;
		border-bottom: 1px solid rgba(0, 0, 0, 0.05);
		padding: 20px 25px;
		border-radius: 12px 12px 0 0 !important;
		font-weight: 600;
		font-size: 1.1rem;
	}

	.filter-section {
		background-color: white;
		padding: 25px;
		border-radius: 12px;
		box-shadow: var(--card-shadow);
		margin-bottom: 30px;
	}

	.stat-card {
		text-align: center;
		padding: 25px 15px;
		border-radius: 12px;
		color: white;
		margin-bottom: 20px;
	}

	.stat-card.purchase {
		background: linear-gradient(120deg, #4361ee, #4cc9f0);
	}

	.stat-card.sale {
		background: linear-gradient(120deg, #7209b7, #f72585);
	}

	.stat-card .value {
		font-size: 2.2rem;
		font-weight: 700;
		margin: 10px 0;
	}

	.stat-card .label {
		font-size: 1rem;
		opacity: 0.9;
	}

	.nav-tabs .nav-link {
		padding: 15px 25px;
		font-weight: 500;
		border: none;
		color: #6c757d;
		border-radius: 8px 8px 0 0;
	}

	.nav-tabs .nav-link.active {
		background-color: white;
		color: var(--primary-color);
		border-bottom: 3px solid var(--primary-color);
	}

	.tab-content {
		background-color: white;
		border-radius: 0 0 12px 12px;
		padding: 25px;
	}

	.table-container {
		overflow-x: auto;
	}

	.table {
		border-collapse: separate;
		border-spacing: 0;
		width: 100%;
	}

	.table thead th {
		background-color: #f8f9fa;
		color: #495057;
		font-weight: 600;
		padding: 15px 20px;
		border-top: 1px solid #dee2e6;
	}

	.table tbody td {
		padding: 15px 20px;
		border-top: 1px solid #f0f0f0;
	}

	.table tbody tr:hover {
		background-color: rgba(67, 97, 238, 0.03);
	}

	.table-striped tbody tr:nth-of-type(odd) {
		background-color: rgba(0, 0, 0, 0.02);
	}

	.badge-purchase {
		background-color: rgba(67, 97, 238, 0.1);
		color: #4361ee;
		padding: 6px 12px;
		border-radius: 50px;
		font-weight: 500;
	}

	.badge-sale {
		background-color: rgba(247, 37, 133, 0.1);
		color: #f72585;
		padding: 6px 12px;
		border-radius: 50px;
		font-weight: 500;
	}

	.date-filter-btn {
		background: white;
		border: 1px solid #dee2e6;
		padding: 10px 20px;
		border-radius: 8px;
		font-weight: 500;
		color: #495057;
		transition: all 0.3s;
	}

	.date-filter-btn:hover {
		background-color: #f8f9fa;
		border-color: #ced4da;
	}

	.filter-btn {
		background-color: #e9ecef;
		border: none;
		padding: 10px 15px;
		border-radius: 8px;
		margin: 0 5px;
		font-weight: 500;
		transition: all 0.3s;
	}

	.filter-btn:hover,
	.filter-btn.active {
		background-color: var(--primary-color);
		color: white;
	}

	.summary-card {
		border-radius: 12px;
		padding: 25px;
		margin-top: 25px;
		background-color: white;
		box-shadow: var(--card-shadow);
	}

	.summary-title {
		font-size: 1.1rem;
		font-weight: 600;
		margin-bottom: 20px;
		color: #495057;
		display: flex;
		align-items: center;
	}

	.summary-title i {
		margin-right: 10px;
		font-size: 1.3rem;
	}

	.summary-value {
		font-size: 1.8rem;
		font-weight: 700;
		margin: 10px 0;
	}

	.comparison-chart {
		height: 300px;
		background-color: white;
		border-radius: 12px;
		padding: 20px;
		margin-top: 25px;
		box-shadow: var(--card-shadow);
	}

	.chart-placeholder {
		display: flex;
		align-items: center;
		justify-content: center;
		height: 100%;
		flex-direction: column;
		color: #6c757d;
	}

	.chart-placeholder i {
		font-size: 4rem;
		margin-bottom: 20px;
		opacity: 0.3;
	}

	@media (max-width: 768px) {
		.filter-buttons {
			overflow-x: auto;
			padding-bottom: 15px;
			flex-wrap: nowrap;
		}

		.filter-btn {
			margin: 0 3px;
			padding: 8px 12px;
			font-size: 0.9rem;
		}

		.table-container {
			font-size: 0.9rem;
		}
	}
</style>
@endsection

@section('content')
<div class="pagetitle">
	<h1>Purchases & Sales Report</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
			<li class="breadcrumb-item active">Purchases & Sales</li>
		</ol>
	</nav>
</div>

<section class="section">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">Transaction Comparison</h5>

					<!-- Filtre par date -->
					<div class="row mb-3">
						<div class="col-md-12 text-end">
							<form id="filterForm" method="GET" action="{{ route('admin.report.purchase_sale') }}">
								<div class="input-group justify-content-end">
									<input type="hidden" name="start_date" id="startDate"
										value="{{ $startDate ?? '' }}">
									<input type="hidden" name="end_date" id="endDate" value="{{ $endDate ?? '' }}">

									<button type="button" class="btn btn-outline-warning me-2" id="resetFilter">
										<i class="fa fa-refresh"></i> Reset
									</button>



									<button type="button" class="btn btn-primary" id="dashboard_date_filter">
										<span>
											<i class="fa fa-calendar"></i>
											@if($startDate && $endDate)
											{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{
											\Carbon\Carbon::parse($endDate)->format('d M Y') }}
											@else
											Filter by date
											@endif
										</span>
										<i class="fa fa-caret-down"></i>
									</button>
								</div>
							</form>
						</div>
					</div>

					<ul class="nav nav-tabs" id="myTab" role="tablist">
						<li class="nav-item" role="presentation">
							<button class="nav-link active" id="purchases-tab" data-bs-toggle="tab"
								data-bs-target="#purchases" type="button" role="tab">
								Purchases
							</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="sales-tab" data-bs-toggle="tab" data-bs-target="#sales"
								type="button" role="tab">
								Sales
							</button>
						</li>
					</ul>

					<div class="tab-content pt-2" id="myTabContent">
						<!-- Purchases Tab -->
						<div class="tab-pane fade show active" id="purchases" role="tabpanel">
							<table class="dataTable table table-striped">
								<thead>
									<tr>
										<th>Date</th>
										<th>Product</th>
										<th>Qty</th>
										<th>Unit Cost</th>
										<th>Total</th>
									</tr>
								</thead>
								<tbody>
									@foreach($purchases as $purchase)
									<tr>
										<td>{{ \Carbon\Carbon::parse($purchase->created_at)->format('d M Y') }}</td>
										<td>{{ $purchase->product_name }}</td>
										<td>{{ $purchase->quantity }}</td>
										<td>{{ number_format($purchase->unit_cost, 2) }}</td>
										<td>{{ number_format($purchase->total_cost, 2) }}</td>
									</tr>
									@endforeach
								</tbody>
							</table>
						</div>

						<!-- Sales Tab -->
						<div class="tab-pane fade" id="sales" role="tabpanel">
							<table class="dataTable table table-striped">
								<thead>
									<tr>
										<th>Invoice No</th>
										<th>Date</th>
										<th>Payment Method</th>
										<th>Total Items</th>
										<th>Subtotal</th>
										<th>Tax</th>
										<th>Discount</th>
										<th>Total</th>
									</tr>
								</thead>
								<tbody>
									@foreach($sales as $sale)
									<tr>
										<td>{{ $sale->invoice_no }}</td>
										<td>{{ \Carbon\Carbon::parse($sale->created_at)->format('d M Y') }}</td>
										<td>{{ ucfirst($sale->payment_method) }}</td>
										<td>{{ $sale->total_items }}</td>
										<td>{{ number_format($sale->subtotal, 2) }}</td>
										<td>{{ number_format($sale->tax, 2) }}</td>
										<td>{{ number_format($sale->discount, 2) }}</td>
										<td>{{ number_format($sale->total, 2) }}</td>
									</tr>
									@endforeach
								</tbody>
							</table>
						</div>
					</div>

					<div class="row mt-4">
						<div class="col-md-6">
							<div class="card border-primary">
								<div class="card-header bg-primary text-white">
									Purchases Summary
								</div>
								<div class="card-body">
									<strong>Total Purchases:</strong>
									{{ number_format($purchases->sum('total_cost'), 2) }}
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="card border-success">
								<div class="card-header bg-success text-white">
									Sales Summary
								</div>
								<div class="card-body">
									<strong>Total Sales:</strong>
									{{ number_format($sales->sum('total'), 2) }}
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/daterangepicker.js') }}"></script>
<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>

<script>
	@if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        $(document).ready(function() {
            // Gestion des nouveaux filtres
            $('.filter-btn').on('click', function() {
                // Supprimer les dates existantes
                $('#startDate').val('');
                $('#endDate').val('');

                // Ajouter le paramètre filter
                $('#filterForm').append('<input type="hidden" name="filter" value="' + $(this).data('filter') + '">');
                $('#filterForm').submit();
            });

            // Reset amélioré
            $('#resetFilter').on('click', function() {
                $('#startDate').val('');
                $('#endDate').val('');
                $('input[name="filter"]').remove();
                $('#filterForm').submit();
            });

            // Datepicker
            $('#dashboard_date_filter').daterangepicker({
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                },
                alwaysShowCalendars: true,
                opens: 'left',
                locale: {
                    applyLabel: 'Apply',
                    cancelLabel: 'Cancel',
                    fromLabel: 'From',
                    toLabel: 'To',
                    customRangeLabel: 'Custom'
                }
            }, function(start, end, label) {
                // Supprimer les filtres prédéfinis
                $('input[name="filter"]').remove();
                $('#startDate').val(start.format('YYYY-MM-DD'));
                $('#endDate').val(end.format('YYYY-MM-DD'));
                $('#filterForm').submit();
            });

																								var table = $('.dataTable').DataTable({
		pagingType: "full_numbers",
		info: false,
		language: {
			paginate: {
				previous: "&laquo;",
				next: "&raquo;"
			}
		},
		lengthChange: false, // Removes "Show 10 entries"
		searching: false,    // Removes the default search bar
		initComplete: function () {
			// Align pagination to the rightemote
			$(this.api().table().container())
				.find('.dataTables_paginate')
				.addClass('d-flex justify-content-end');
		}
	});
        });
</script>
@endsection