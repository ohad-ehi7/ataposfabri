@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/selectize.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/selectize.css') }}">


<style>
	body {
		font-family: 'Lato', sans-serif;
	}

	/* Style pour Select2 */
	.select2-container--default .select2-selection--single {
		border: none;
		border-bottom: 2px solid #007bff3d;
		border-radius: 0;
		padding: 6px;
		height: auto;
		background: none;
		font-family: 'Barlow Condensed', sans-serif;
		font-weight: bold;
		color: grey;
	}

	.select2-container--default .select2-selection--single .select2-selection__arrow {
		height: 100%;
	}

	.select2-container--default .select2-selection--single .select2-selection__rendered {
		padding-left: 0;
	}
</style>
@endsection

@section('content')
<div class="pagetitle">
	<h1>{{ __("page.Product") }}</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="index.html">{{ __("page.Dashboard") }}</a></li>
			<li class="breadcrumb-item active">{{ __("page.Product") }}</li>
		</ol>
	</nav>
</div>
<!-- End Page Title -->
<section class="section">
	<div class="row mb-3">
		<div class="col-md-12 text-end">
			<a href="{{ route('admin.product.product') }}" class="btn btn-primary"><i class="bi bi-eye"></i>
				<span>{{ __("page.List Of Products") }}</span></a>
		</div>
	</div>
	<div class="row">
		<div class="card">
			<div class="card-body">
				<h5 class="card-title mb-4">{{ __("page.New Product Form") }}</h5>

				<form class="row g-3" action="{{ route('admin.product.add') }}" method="POST">
					@csrf
					<div class="row">
						<!-- - Barcode - -->
						<div class="col-md-6">
							<div style="position: relative; margin: 10px auto; width: 300px;">
								<input
									style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="text" id="barcode" name="barcode" value="{{old('barcode')}}"
									placeholder="Barcode here...">

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="display-name">{{ __("page.Barcode") }}</label>

								<small class="text-danger">@error('barcode') {{ $message }} @enderror </small>
							</div>
						</div>

						<!-- - Product Name - -->
						<div class="col-md-6">
							<div style="position: relative; margin: 10px auto; width: 300px;">
								<input
									style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="text" id="product-name" name="product_name" value="{{old('product_name')}}"
									placeholder="Enter product name">

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="product-name">{{ __("page.Product Name") }}<span
										class="text-danger">*</span></label>

								<small class="text-danger">@error('product_name') {{ $message }} @enderror </small>
							</div>
						</div>

						<!-- - Product SubCategory - -->
						<div class="col-md-6 mt-3">
							<div style="position: relative; margin: 10px auto; width: 300px;">
								<select class="selectize" id="subcategory_id" name="subcategory_id">
									<option value="" disabled selected>Select Category</option>
									@foreach($subcategories as $subcategory)
									<option value="{{$subcategory->id}}" {{old('subcategory_id')==$subcategory->id ?
										'selected' : ''}}>
										{{$subcategory->name}}
									</option>
									@endforeach
								</select>

								<label
									style="position: absolute; top: -25px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; font-family: 'Barlow Condensed', sans-serif;">
									{{ __("page.Subcategory") }}<span class="text-danger">*</span>
								</label>

								<small class="text-danger">@error('subcategory_id') {{ $message }} @enderror </small>
							</div>
						</div>

						<!-- - Number Of Boxes - -->
						<div class="col-md-3 mt-3">
							<div style="position: relative; margin: 10px auto; width: 150px;">
								<input
									style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="number" id="numberOfBoxes" name="nbr_box" value="{{old('nbr_box')}}"
									placeholder="Enter number of boxes">

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="numberOfBoxes">{{ __("page.Number Of Boxes") }}</label>
							</div>
						</div>

						<!-- - Qty Per Box - -->
						<div class="col-md-3 mt-3">
							<div style="position: relative; margin: 10px auto; width: 150px;">
								<input
									style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="number" id="qtyPerBox" name="qty_per_box" value="{{old('qty_per_box')}}"
									placeholder="Enter qty per box">

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="qtyPerBox">{{ __("page.Qty Per Box") }}</label>
							</div>
						</div>

						<!-- - Grand Quantity - -->
						<div class="col-md-6 mt-3">
							<div style="position: relative; margin: 10px auto; width: 300px;">
								<input
									style="width: 100%; padding: 10px; border: none; border-bottom: px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; margin-bottom: 5px ;padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="number" id="quantity" name="quantity" value="{{old('quantity')}}"
									placeholder="Enter quantity">

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="quantity">{{ __("page.Quantity") }}<span class="text-danger">*</span></label>

								<small class="text-danger">@error('quantity') {{ $message }} @enderror </small>
							</div>

							<!-- - Currency - -->
							<div class="mt-4" style="position: relative; margin: 10px auto; width: 300px;">
								<select class="selectize" id="currency_id" name="currency_id">
									<option value="" disabled selected>Select Currency</option>
									@foreach($allCurrency as $getCurrency)
									<option value="{{$getCurrency->id}}" {{old('currency_id')==$getCurrency->id ?
										'selected' : ''}}>
										{{$getCurrency->currency_name}} [{{$getCurrency->currency_abbrv}}]
									</option>
									@endforeach
								</select>

								<label
									style="position: absolute; top: -25px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; font-family: 'Barlow Condensed', sans-serif;">
									{{ __("page.Currency") }}<span class="text-danger">*</span>
								</label>

								<small class="text-danger">@error('currency_id') {{ $message }} @enderror </small>
							</div>
						</div>

						<!-- - Average Cost - -->
						<div class="col-md-3 mt-3">
							<div style="position: relative; margin: 10px auto; width: 150px;">
								<input
									style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="number" id="averageCost" name="avrg_cost" value="{{old('avrg_cost')}}"
									placeholder="Enter average cost" step="any">

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="averageCost">{{ __("page.Average Cost") }} ($)<span
										class="text-danger">*</span></label>

								<small class="text-danger">@error('avrg_cost') {{ $message }} @enderror </small>
							</div>
						</div>

						<!-- - Profit Margin - -->
						<div class="col-md-3 mt-3">
							<div style="position: relative; margin: 10px auto; width: 150px;">
								<input
									style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="number" id="profitMargin" name="profit_margin"
									value="{{old('profit_margin')}}" placeholder="Enter average cost" step="any">

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="profitMargin">{{ __("page.Profit Margin") }} (%)</label>

								<small class="text-danger">@error('profit_margin') {{ $message }} @enderror </small>
							</div>
						</div>

						<!-- - Tax - -->
						<div class="col-md-3 mt-4">
							<div style="position: relative; margin: 10px auto; width: 150px;">
								<input
									style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="number" id="tax" name="tax" value="{{old('tax')}}" placeholder="tax here..." step="any">

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="tax">{{ __("page.Tax") }} (%)</label>

								<small class="text-danger">@error('tax') {{ $message }} @enderror </small>
							</div>
						</div>

						<!-- - Price - -->
						<div class="col-md-3 mt-4">
							<div style="position: relative; margin: 10px auto; width: 150px;">
								<input
									style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="number" id="price" name="price" value="{{old('price')}}"
									placeholder="price here..." step="any">

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="price">{{ __("page.Price") }} ($)<span class="text-danger">*</span></label>

								<small class="text-danger">@error('price') {{ $message }} @enderror </small>
							</div>
						</div>
						<!-- Expiration Date  -->
						<div class="col-md-2 mt-4">
							<div style="position: relative; margin: 10px auto; width: 300px;">
								<input
									style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="date" id="date_expiration" name="date_expiration"
									value="{{old('date_expiration')}}" placeholder="Select expiration date">

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="date_expiration">{{ __("page.Expiration Date") }}</label>

								<small class="text-danger">@error('date_expiration') {{ $message }} @enderror</small>
							</div>
						</div>
						<!-- - Description - -->
						<div class="col-md-4 mt-2">
							<div style="position: relative; margin: 10px auto; width: 300px;">
								<textarea
									style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
									type="text" id="product-description" name="product_description"
									value="{{old('product_description')}}" rows="2"></textarea>

								<label
									style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
									for="product-description">{{ __("page.Description") }} </label>

								<small class="text-danger">@error('product_description') {{ $message }} @enderror
								</small>
							</div>
						</div>
					</div>

					<div class="text-center mt-4 mb-4">
						<button type="reset" class="btn btn-danger">{{ __("page.Cancel") }}</button>
						<button type="submit" class="btn btn-primary">{{ __("page.Save") }} </button>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>
@endsection

@section('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>

<script>
	$(document).ready(function() {
        // Initialiser Selectize pour les select

	$(function () {
		if (typeof $.fn.selectize === 'function') {
			const selectizeOptions = typeof options !== 'undefined' ? options : {};
			$(".selectize").selectize(selectizeOptions);
		} else {
			console.error('Selectize library is not loaded.');
		}
	});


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


        // -------------- CODE FOR CALCULATING THE QUANTITY
        function calculateQuantity() {
            var numberOfBoxes = parseInt(document.getElementById("numberOfBoxes").value) || 0;
            var qtyPerBox = parseInt(document.getElementById("qtyPerBox").value) || 0;
            var quantity = numberOfBoxes * qtyPerBox;

            document.getElementById("quantity").value = quantity;
        }

        document.getElementById("numberOfBoxes").addEventListener("input", function() {
            calculateQuantity();
        });

        document.getElementById("qtyPerBox").addEventListener("input", function() {
            calculateQuantity();
        });

        calculateQuantity();

        // DISPLAY TOASTR MESSAGE
        @if(session('success'))
        toastr.success('{{ session('success') }}');
        @endif

        @if(session('error'))
        toastr.error('{{ session('error') }}');
        @endif


        
    });
</script>
@endsection
