@extends('admin.layouts.app')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/selectize.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/selectize.css') }}">

@endsection

@section('content')
<div class="pagetitle">
	<h1>Product</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
			<li class="breadcrumb-item active">Product</li>
		</ol>
	</nav>
</div>
<!-- End Page Title -->

<section class="section">
	<div class="row">
		<div class="col-md-12 text-end">
			<!-- Ajoutez une colonne pour aligner le bouton à droite -->
			<a href="{{ route('admin.product.product') }}" class="btn btn-success"><i class="bi bi-list"></i> <span>List
					OF Products</span></a>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-12 mt-3">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title mb-4">Edit Product</h5>

					<form class="row g-3" action="{{ route('admin.product.update', $product->id) }}" method="POST">
						@csrf
						@method('PUT')
						<div class="row">
							<!-- - Barcode - -->
							<div class="col-md-6">
								<div style="position: relative;	margin: 10px auto;	width: 300px;">
									<input
										style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
										type="number" id="barcode" name="barcode" value="{{ $product->barcode }}"
										placeholder="Barcode here...">

									<label
										style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold; pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
										for="display-name">Barcode<span class="text-danger">*</span></label>

									<!-- display error if found from request  -->
									<small class="text-danger">
										@error('barcode')
										{{ $message }}
										@enderror
									</small>
								</div>
							</div>

							<!-- - Product Name - -->
							<div class="col-md-6">
								<div style="position: relative;	margin: 10px auto;	width: 300px;">
									<input
										style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
										type="text" id="product-name" name="product_name"
										value="{{ $product->product_name }}" placeholder="Enter product name">

									<label
										style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold; pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
										for="product-name">Product Name<span class="text-danger">*</span></label>

									<small class="text-danger">
										@error('product_name')
										{{ $message }}
										@enderror
									</small>
								</div>
							</div>

							<!-- - Product Category and currency - -->
							<div class="col-md-6 mt-3">
								<div style="position: relative;	margin: 10px auto;		width: 300px;">
									<select
										style="width: 100%;	padding: 10px;	border: none;	border-bottom: 2px solid #007bff3d;	font-size: 14px; 	appearance: none;		-webkit-appearance: none; color: grey;	-moz-appearance: none;	background-color: transparent;	cursor: pointer;	outline: none;	font-family: 'Barlow Condensed', sans-serif;	font-weight: bold;	font-style: normal;	margin: 2px;	padding: 6px;"
										id="subcategory_id" name="subcategory_id" class="selectize">
										<option value="" disabled selected>Select SubCategory</option>
										@foreach ($allSubcategories as $subcategory)
										<option value="{{ $subcategory->id }}" {{ $product->subcategory_id ==
											$subcategory->id ? 'selected' : '' }}>
											{{ $subcategory->name }}</option>
										@endforeach
									</select>
									<div
										style="position: absolute;	top: 50%;	right: 10px;	transform: translateY(-50%); pointer-events: none;">
										&#9662;</div>

									<label
										style="position: absolute;	top: -15px; left: 0; color: #000000d0;	font-size: 16px; font-weight: bold;	pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0;font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
										for="subcategory_id">Subcategory<span class="text-danger">*</span></label>

									<small class="text-danger">
										@error('subcategory_id')
										{{ $message }}
										@enderror
									</small>
								</div>

								<div class="mt-5" style="position: relative;	margin: 10px auto;		width: 300px;">
									<select
										style="width: 100%;	padding: 10px;	border: none;	border-bottom: 2px solid #007bff3d;	font-size: 14px; 	appearance: none;		-webkit-appearance: none; color: grey;	-moz-appearance: none;	background-color: transparent;	cursor: pointer;	outline: none;	font-family: 'Barlow Condensed', sans-serif;	font-weight: bold;	font-style: normal;	margin: 2px;	padding: 6px;"
										id="currency_id" name="currency_id" class="selectize">
										<option value="" disabled selected>Select Currency</option>
										@foreach ($allCurrency as $getCurrency)
										<option value="{{ $getCurrency->id }}" {{ $product->currency_id ===
											$getCurrency->id ? 'selected' : '' }}>
											{{ $getCurrency->currency_name }}, [{{ $getCurrency->currency_abbrv }}]
										</option>
										@endforeach
									</select>
									<div
										style="position: absolute;	top: 50%;	right: 10px;	transform: translateY(-50%); pointer-events: none;">
										&#9662;</div>

									<label
										style="position: absolute;	top: -15px; left: 0; color: #000000d0;	font-size: 16px; font-weight: bold;	pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0;font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
										for="category_id">{{ __('page.Currency') }}<span
											class="text-danger">*</span></label>

									<small class="text-danger">
										@error('category_id')
										{{ $message }}
										@enderror
									</small>
								</div>

							</div>

							<!-- - Grand Quantity - -->
							<div class="col-md-6 mt-3">
								<div style="position: relative;	margin: 10px auto;	width: 300px;">
									<input
										style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
										type="number" id="quantity" name="quantity" value="{{ $product->quantity }}"
										placeholder="Enter quantity">

									<label
										style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold; pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
										for="quantity">Quantity<span class="text-danger">*</span></label>

									<!-- display error if found from request  -->
									<small class="text-danger">
										@error('quantity')
										{{ $message }}
										@enderror
									</small>
								</div>
							</div>

							<!-- - Average Cost - -->
							<div class="col-md-3 mt-3">
								<div style="position: relative;	margin: 10px auto;	width: 150px;">
									<input
										style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
										type="number" id="averageCost" name="avrg_cost"
										value="{{ $product->avrg_cost }}" placeholder="Enter average cost" step="any">

									<label
										style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold; pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
										for="averageCost">Average Cost ($)<span class="text-danger">*</span></label>

									<small class="text-danger">
										@error('avrg_cost')
										{{ $message }}
										@enderror
									</small>
								</div>
							</div>

							<!-- - Profit Margin - -->
							<div class="col-md-3 mt-3">
								<div style="position: relative;	margin: 10px auto;	width: 150px;">
									<input
										style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
										type="number" id="profitMargin" name="profit_margin"
										value="{{ $product->profit_margin }}" placeholder="Enter average cost"
										step="any">

									<label
										style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold; pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
										for="profitMargin">Profit Margin (%)</label>

									<small class="text-danger">
										@error('profit_margin')
										{{ $message }}
										@enderror
									</small>
								</div>
							</div>

							<!-- - Tax - -->
							<div class="col-md-3 mt-4">
								<div style="position: relative;	margin: 10px auto;	width: 150px;">
									<input
										style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
										type="number" id="tax" name="tax" value="{{ $product->tax }}"
										placeholder="tax here..." step="any">

									<label
										style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold; pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
										for="tax">Tax (%)</label>

									<small class="text-danger">
										@error('tax')
										{{ $message }}
										@enderror
									</small>
								</div>
							</div>

							<!-- - Price - -->
							<div class="col-md-3 mt-4">
								<div style="position: relative;	margin: 10px auto;	width: 150px;">
									<input
										style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
										type="number" id="price" name="price" value="{{ $product->price }}"
										placeholder="price here..." step="any">

									<label
										style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold; pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
										for="price">Price ($)<span class="text-danger">*</span></label>

									<small class="text-danger">
										@error('price')
										{{ $message }}
										@enderror
									</small>
								</div>
							</div>

							<!-- Expiration Date - Utilisez $product->date_expiration au lieu de old() -->
							<div class="col-md-6 mt-4">
								<div style="position: relative; margin: 10px auto; width: 300px;">
									<input
										style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
										type="date" id="date_expiration" name="date_expiration"
										value="{{ $product->date_expiration ?? old('date_expiration') }}"
										placeholder="Select expiration date">

									<label
										style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
										for="date_expiration">Expiration Date</label>

									<small class="text-danger">
										@error('date_expiration')
										{{ $message }}
										@enderror
									</small>
								</div>
							</div>

							<!-- - Description - -->
							<div class="col-md-6 mt-2">
								<div style="position: relative;	margin: 10px auto;	width: 300px;">
									<textarea
										style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
										type="text" id="product-description" name="product_description"
										rows="2">{{ $product->product_description }}</textarea>

									<label
										style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold; pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
										for="product-description">Description</label>

									<small class="text-danger">
										@error('product_description')
										{{ $message }}
										@enderror
									</small>
								</div>
							</div>
						</div>
						{{--
				</div> --}}
				{{--
			</div> --}}

			<div class="text-left mt-4 mb-4">
				<a href="{{ route('admin.product.product') }}" type="reset" class="btn btn-danger">Cancel</a>
				<button type="submit" class="btn btn-primary">Update</button>
			</div>
			</form>
		</div>
	</div>
	</div>
	</div>
</section>
@endsection

@section('scripts')
<!-- dd -->
<script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>


<!-- Toastr JS -->
<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>


<script>
	// -------------- DISPLAY TOASTR MESSAGE
  @if (session('success'))
   toastr.success('{{ session('success') }}');
  @endif

  @if (session('error'))
   toastr.error('{{ session('error') }}');
  @endif

$(document).ready(() => {

	$(function () {
		if (typeof $.fn.selectize === 'function') {
			const selectizeOptions = typeof options !== 'undefined' ? options : {};
			$(".selectize").selectize(selectizeOptions);
		} else {
			console.error('Selectize library is not loaded.');
		}
	});
})

  // -------------- CODE FOR CALCULATING THE PRICE -
  function calculatePrice() {
   var averageCost = parseFloat(document.getElementById("averageCost").value) || 0;
   var profitMargin = parseFloat(document.getElementById("profitMargin").value) || 0;
   var taxInput = document.getElementById("tax").value.trim() || 0;

   var price = averageCost + (averageCost * profitMargin / 100);

   if (!isNaN(taxInput)) {
    var taxAmount = price * (taxInput / 100);
    price += taxAmount;
   }

   document.getElementById("price").value = price.toFixed(2);
  }

  // set events on buttons associate to the price operations
  document.getElementById("averageCost").addEventListener("input", calculatePrice);
  document.getElementById("profitMargin").addEventListener("input", calculatePrice);
  document.getElementById("tax").addEventListener("input", calculatePrice);
</script>
@endsection