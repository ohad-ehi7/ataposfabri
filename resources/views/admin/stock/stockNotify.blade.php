@extends('admin.layouts.app')

@section('style')
<!-- Inclure Font Awesome via CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
	integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
	crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
@endsection

@section('content')
<div class="pagetitle">
	<h1>Stock</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="">Dashboard</a></li>
			<li class="breadcrumb-item active">Stock</li>
		</ol>
	</nav>
</div><!-- End Page Title -->

<section class="section">

	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-body">

					<h5 class="card-title">
						Stock List &nbsp;&nbsp; <i style="cursor: pointer; color: orange" class="fas fa-sync"
							title="Refresh table" onclick="location.reload()"></i>
					</h5>
					{{-- section filtre --}}
					<div class="row">
						<div class="col-2">
							<div class="mb-4">
								<label for="categoryFilter" class="form-label"><i class="fas fa-filter"></i>
									Category</label>
								<div id="categoryFilterContainer">
									<select id="categoryFilter" class="form-select">
										<option value="" selected disabled hidden>Choose categories to filter
										</option>
									</select>
								</div>
							</div>
						</div>
						<div class="col-2">
							<div class="mb-4">
								<label for="productFilter" class="form-label"><i class="fas fa-filter"></i>
									Product</label>
								<div id="productFilterContainer">
									<select id="productFilter" class="form-select">
										<option value="" selected disabled hidden>Choose products to filter
										</option>
									</select>
								</div>
							</div>
						</div>
					</div>
					{{-- end section filtre --}}

					{{-- section button print, excel... --}}
					<div class="mb-2 d-flex justify-content-between align-items-start">
						<div class="col-md-4" id="buttonsContainer"></div>
						<div class="col-md-5" id="searchContainer"></div>
					</div>
					{{-- ens section button print, excel... --}}
					<table id="table" class="table table-striped table-bordered dt-responsive nowrap"
						style="width:100%">
						<thead>
							<tr>
								<th>Category</th>
								<th>Product</th>
								<th>Price</th>
								<th>Quantity</th>
								<th>Alert Threshold</th>
								<th>Status</th>
								<th>Created</th>
								<th>Updated</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($paginatedProducts as $product)
							<tr>
								<form action="{{ route('admin.stock.update', [$product->id]) }}" method="POST"
									class="update-form">
									@csrf
									<td>{{ $product->subcategory->name }}</td>
									<td>{{ $product->product_name }}</td>
									<td>{{ $product->price }}</td>
									<td><input type="text" name="quantity" class="form-control"
											value="{{ $product->quantity }}" disabled
											data-original-value="{{ $product->quantity }}"></td>
									<td><input type="text" name="alert_threshold" class="form-control"
											value="{{ $product->alert_threshold }}" disabled
											data-original-value="{{ $product->alert_threshold }}"></td>
									<td><span class="{{ $product->colorClass }}">{{ $product->status }}</span>
									</td>
									<td>{{ date('d-m-y', strtotime($product->created_at)) }}</td>
									<td>{{ date('d-m-y', strtotime($product->updated_at)) }}</td>
									<td>
										<button type="button" class="btn btn-primary edit-btn bi bi-pencil-square"
											title="Edit"></button>
										<button type="submit" class="btn btn-success save-btn bi bi-save"
											style="display: none;" title="update"></button>
										<button type="button" class="btn btn-danger cancel-btn bi bi-x-square"
											style="display: none;" title=""></button>
									</td>
								</form>
							</tr>
							@endforeach
						</tbody>
					</table>

					{{ $paginatedProducts->links() }}

				</div>
			</div>
		</div>
	</div>

</section>
@endsection

@section('scripts')
<!-- Inclure les bibliothèques JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="{{ asset('assets/js/dataTablesCustom.js') }}"></script>
<script src="{{ asset('assets/js/tableFiltre.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"
	integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
	crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
	// Afficher le message Toastr
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        $(document).ready(function() {
            $('tbody').on('click', '.edit-btn', function() {
                var row = $(this).closest('tr');
                // Activer les champs input
                row.find('input').prop('disabled', false);
                // Masquer le bouton Edit et afficher les boutons Save et Cancel
                row.find('.edit-btn').hide();
                row.find('.save-btn, .cancel-btn').show();
            });

            $('tbody').on('click', '.cancel-btn', function() {
                var row = $(this).closest('tr');
                // Restaurer les valeurs originales des champs input
                row.find('input[name="quantity"]').val(row.find('input[name="quantity"]').data(
                    'original-value'));
                row.find('input[name="alert_threshold"]').val(row.find('input[name="alert_threshold"]')
                    .data('original-value'));
                // Désactiver à nouveau les champs input
                row.find('input').prop('disabled', true);
                // Masquer les boutons Save et Cancel et afficher le bouton Edit
                row.find('.save-btn, .cancel-btn').hide();
                row.find('.edit-btn').show();
            });

        });
</script>
@endsection