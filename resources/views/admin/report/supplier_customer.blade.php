@extends('admin.layouts.app')
@section('style')
<!-- Styles -->
<link rel="stylesheet" href="{{ asset('assets/css/daterangepicker.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
<style>
	.card-header {
		font-weight: 600;
	}

	.progress {
		height: 20px;
	}

	.badge-cash {
		background-color: #28a745;
	}

	.badge-credit {
		background-color: #ffc107;
		color: #212529;
	}

	.cursor-pointer {
		cursor: pointer;
	}

	.stat-card {
		transition: all 0.3s ease;
	}

	.stat-card:hover {
		transform: translateY(-5px);
		box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
	}

	.modal-xl {
		max-width: 90%;
	}

	.supplier-chart-container,
	.customer-chart-container {
		height: 250px;
		position: relative;
	}

	.section-title {
		border-left: 4px solid #0d6efd;
		padding-left: 12px;
		margin-bottom: 20px;
	}

	.breadcrumb {
		background-color: transparent;
		padding: 0;
	}

	.pagetitle {
		padding: 20px 0;
	}
</style>
@endsection

@section('content')
<div class="pagetitle">
	<h1>Partners Report</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
			<li class="breadcrumb-item active">Suppliers & Customers</li>
		</ol>
	</nav>
</div>

<section class="section">

	<!-- Top Stats -->
	<div class="row mb-4">
		<div class="col-md-6">
			<div class="card stat-card border-info">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<h5 class="card-title text-info"><i class="fas fa-truck me-2"></i>Top Supplier</h5>
							<p class="card-text h4 mb-1">{{ $topSupplier->fullname ?? 'N/A' }}</p>
							<div class="d-flex align-items-center">
								<span class="badge bg-info me-2">Purchases: {{ $topSupplier->total_purchases ?? 0
									}}</span>
								<span class="badge bg-success">Value: {{ number_format($topSupplier->total_value ?? 0,
									2) }} €</span>
							</div>
						</div>
						<div class="display-4 text-info">
							<i class="fas fa-trophy"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-6">
			<div class="card stat-card border-success">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<h5 class="card-title text-success"><i class="fas fa-users me-2"></i>Top Customer</h5>
							<p class="card-text h4 mb-1">{{ $topCustomer->name ?? 'N/A' }}</p>
							<div class="d-flex align-items-center">
								<span class="badge bg-success me-2">Spent: {{ number_format($topCustomer->total_spent ??
									0, 2) }} €</span>
								<span class="badge bg-info">Purchases: {{ $topCustomer->total_purchases ?? 0 }}</span>
							</div>
						</div>
						<div class="display-4 text-success">
							<i class="fas fa-crown"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">Business Partners Overview</h5>



					<div class="row">
						<!-- Suppliers Section -->
						<div class="col-md-6">
							<div class="card mb-4">
								<div
									class="card-header bg-info text-white d-flex justify-content-between align-items-center">
									<h5 class="mb-0"><i class="fas fa-truck me-2"></i>Suppliers</h5>

								</div>

								<div class="row">
									<div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
										<input type="search" class="form-control" id="searchInput"
											placeholder="Search...">
									</div>

									<div class="col-md-6 mt-4 mb-4 text-end">
										<button id="eportPdf" class="btn btn-sm btn-outline-danger"><i
												class="bi bi-file-earmark-pdf"></i> PDF</button>
										<button id="exportExcel" class="btn btn-sm btn-outline-success"><i
												class="bi bi-file-earmark-excel"></i> XLSX</button>
										<button id="print" class="btn btn-sm btn-outline-primary"><i
												class="bi bi-printer"></i>
											PRINT</button>

										&nbsp;&nbsp;&nbsp;

									</div>
								</div>

								<!-- -set a title to rename the title of exporting form (PDF, )- -->
								<input type="hidden" id="table-title" value="List Of Suppliers">
								<div class="card-body">

									<div class="table-responsive">
										<table class="dataTable table table-hover" id="supplierTable">
											<thead class="table-light">
												<tr>
													<th>Name</th>
													<th>Purchases</th>
													<th>Total Value</th>
													<th>Type</th>
												</tr>
											</thead>
											<tbody>
												@foreach($suppliers as $supplier)
												<tr class="cursor-pointer" data-bs-toggle="modal"
													data-bs-target="#supplierDetailModal" data-id="{{ $supplier->id }}">
													<td>{{ $supplier->fullname }}</td>
													<td>{{ $supplier->total_purchases }}</td>
													<td>{{ number_format($supplier->total_value, 2) }} €</td>
													<td>
														<span class="badge badge-cash">Cash: {{ $supplier->cash_quantity
															}}</span>
														<span class="badge badge-credit">Credit: {{
															$supplier->credit_quantity }}</span>
													</td>
												</tr>
												@endforeach
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>

						<!-- Customers Section -->
						<div class="col-md-6">
							<div class="card mb-4">
								<div
									class="card-header bg-success text-white d-flex justify-content-between align-items-center">
									<h5 class="mb-0"><i class="fas fa-users me-2"></i>Customers</h5>

								</div>

								<div class="row">
									<div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
										<input type="search" class="form-control" id="searchInput"
											placeholder="Search...">
									</div>

									<div class="col-md-6 mt-4 mb-4 text-end">
										<button id="eportPdf" class="btn btn-sm btn-outline-danger"><i
												class="bi bi-file-earmark-pdf"></i> PDF</button>
										<button id="exportExcel" class="btn btn-sm btn-outline-success"><i
												class="bi bi-file-earmark-excel"></i> XLSX</button>
										<button id="print" class="btn btn-sm btn-outline-primary"><i
												class="bi bi-printer"></i>
											PRINT</button>

										&nbsp;&nbsp;&nbsp;

									</div>
								</div>

								<!-- -set a title to rename the title of exporting form (PDF, )- -->
								<input type="hidden" id="table-title" value="List Of Customers">
								<div class="card-body">


									<div class="table-responsive">
										<table class="dataTable table table-hover" id="customerTable">
											<thead class="table-light">
												<tr>
													<th>Name</th>
													<th>Purchases</th>
													<th>Total Spent</th>
													<th>Limit/Balance</th>
												</tr>
											</thead>
											<tbody>
												@foreach($customers as $customer)
												<tr class="cursor-pointer" data-bs-toggle="modal"
													data-bs-target="#customerDetailModal" data-id="{{ $customer->id }}">
													<td>{{ $customer->name }}</td>
													<td>{{ $customer->total_purchases }}</td>
													<td>{{ number_format($customer->total_spent, 2) }} €</td>
													<td>
														<div>Limit: {{ number_format($customer->limit_sale, 2) }} €
														</div>
														<div>Balance: {{ number_format($customer->balance, 2) }} €</div>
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
			</div>
		</div>
	</div>
</section>

<!-- Supplier Detail Modal -->
<div class="modal fade" id="supplierDetailModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-info text-white">
				<h5 class="modal-title"><i class="fas fa-truck me-2"></i>Supplier Details</h5>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
					aria-label="Close"></button>
			</div>
			<div class="modal-body" id="supplierDetailContent">
				<!-- Content loaded by AJAX -->
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<!-- Customer Detail Modal -->
<div class="modal fade" id="customerDetailModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-success text-white">
				<h5 class="modal-title"><i class="fas fa-user me-2"></i>Customer Details</h5>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
					aria-label="Close"></button>
			</div>
			<div class="modal-body" id="customerDetailContent">
				<!-- Content loaded by AJAX -->
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				<button type="button" class="btn btn-success">Edit Limit</button>
			</div>
		</div>
	</div>
</div>
@endsection

@section('scripts')
<!-- JavaScript Libraries -->
<script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/chart.js') }}"></script>
<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
<script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>

<script>
	$(document).ready(function() {
            // Initialize DataTables
            $('#supplierTable, #customerTable').DataTable({
                dom: 'rtp',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                pageLength: 5,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]]
            });

            // Search functionality
            $('#supplierSearch').on('keyup', function() {
                $('#supplierTable').DataTable().search($(this).val()).draw();
            });

            $('#customerSearch').on('keyup', function() {
                $('#customerTable').DataTable().search($(this).val()).draw();
            });

            // Supplier detail modal
            $('#supplierDetailModal').on('show.bs.modal', function(e) {
                const supplierId = $(e.relatedTarget).data('id');
                $.ajax({
                    url: '/admin/report/supplier-detail/' + supplierId,
                    type: 'GET',
                    success: function(data) {
                        $('#supplierDetailContent').html(data);
                    }
                });
            });

            // Customer detail modal
            $('#customerDetailModal').on('show.bs.modal', function(e) {
                const customerId = $(e.relatedTarget).data('id');
                $.ajax({
                    url: '/admin/report/customer-detail/' + customerId,
                    type: 'GET',
                    success: function(data) {
                        $('#customerDetailContent').html(data);
                    }
                });
            });

            // Export buttons
            $('#exportSupplierPdf').click(() => exportTable('supplierTable', 'Suppliers Report'));
            $('#exportCustomerPdf').click(() => exportTable('customerTable', 'Customers Report'));
            $('#exportSupplierExcel').click(() => exportToExcel('supplierTable', 'Suppliers Report'));
            $('#exportCustomerExcel').click(() => exportToExcel('customerTable', 'Customers Report'));
            $('#printSupplier').click(() => printTable('supplierTable'));
            $('#printCustomer').click(() => printTable('customerTable'));

            // Toastr messages
            @if (session('success'))
                toastr.success('{{ session('success') }}');
            @endif

            @if (session('error'))
                toastr.error('{{ session('error') }}');
            @endif


	// 																											var table = $('.dataTable').DataTable({
	// 	pagingType: "full_numbers",
	// 	info: false,
	// 	language: {
	// 		paginate: {
	// 			previous: "&laquo;",
	// 			next: "&raquo;"
	// 		}
	// 	},
	// 	lengthChange: false, // Removes "Show 10 entries"
	// 	searching: false,    // Removes the default search bar
	// 	initComplete: function () {
	// 		// Align pagination to the rightemote
	// 		$(this.api().table().container())
	// 			.find('.dataTables_paginate')
	// 			.addClass('d-flex justify-content-end');
	// 	}
	// });
        });

        function exportTable(tableId, title) {
            const table = document.getElementById(tableId);
            const doc = new jspdf.jsPDF();
            doc.text(title, 15, 10);
            doc.autoTable({ html: '#' + tableId });
            doc.save(title.toLowerCase().replace(/ /g, '_') + '.pdf');
        }

        function exportToExcel(tableId, title) {
            const table = document.getElementById(tableId);
            const wb = XLSX.utils.table_to_book(table, {sheet: title});
            XLSX.writeFile(wb, title + '.xlsx');
        }

        function printTable(tableId) {
            const table = document.getElementById(tableId);
            const win = window.open('', '', 'height=700,width=700');
            win.document.write('<html><head><title>Print</title>');
            win.document.write('</head><body>');
            win.document.write(table.outerHTML);
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }
</script>
@endsection