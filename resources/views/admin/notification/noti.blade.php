@extends('admin.layouts.app')

@section('style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>

@endsection


@section('content')

<div class="pagetitle">
	<h1>Notifications</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
			<li class="breadcrumb-item active">Notifications</li>
		</ol>
	</nav>
</div>
<!-- End Page Title --> 

<section class="section">
	{{-- <div class="row mb-3">
		<div class="col-md-6"></div>
		<div class="col-md-6 text-end">
			<a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#departmentAdd"><i
					class="bi bi-plus"></i> <span>Add Department</span></a>
		</div>
	</div> --}}

	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">List OF Notifications</h5>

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
							<button id="clearAllButton" data-url="{{ route('notifications.readall') }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-ban"></i>
								Clear All</button>
							&nbsp;&nbsp;&nbsp;
						</div>
					</div>

					<!-- -set a title to rename the title of exporting form (PDF, )- -->
					<input type="hidden" id="table-title" value="List Of Notifications">

					<div style="overflow-x: auto;">
						<table
							style="border-collapse: collapse;	width: 100%; max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
							id="table" class="table-striped table-hover dt-responsive nowrap table" style="width:100%">
							<thead>
								<tr class="fs-6">
									<th
										style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
										Subject</th>
									<th
										style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
										Message</th>
									<th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
										class="text-center">Notified_Date</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($GlobalNotifications as $fetchNotifications)
								<tr style="cursor: pointer;" class="fs-6 tb-row"
									data-id="{{ $fetchNotifications->id }}">
									<td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">
										{{ class_basename($fetchNotifications->notifiable_type) }}</td>
									<td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;">{{
										$fetchNotifications->message }}</td>
									<td style="padding: 0.10rem; border-bottom: 1px solid #dee2e6;" class="text-center">
										{{ date('d F Y - h:i A', strtotime($fetchNotifications->created_at)) }}
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
					</div>
					{{ $GlobalNotifications->links() }}
				</div>
			</div>
		</div>
	</div>
	</div>
</section>

@endsection



@section('scripts')
<script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>


<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/admin/notification.js') }}"></script>


<script>

@if (session('success'))
toastr.success('{{ session('success') }}');
@endif

@if (session('error'))
toastr.error('{{ session('error') }}');
@endif




</script>

@endsection