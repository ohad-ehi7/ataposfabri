<!DOCTYPE html>
<html lang="en">

<head>
	
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta charset="utf-8">
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<title>{{ !empty($header_title) ? $header_title : '' }} ATAPOS</title>
	<meta content="" name="description">
	<meta content="" name="keywords">

	<link rel="icon" type="image/png" href="{{ asset('assets/icons/favicon-96x96.png') }}" sizes="96x96" />
	<link rel="icon" type="image/svg+xml" href="{{ asset('assets/icons/favicon.svg') }}" />
	<link rel="shortcut icon" href="{{ asset('assets/icons/favicon.ico') }}" />
	<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/icons/apple-touch-icon.png') }}" />
	<meta name="apple-mobile-web-app-title" content="MyWebSite" />
	<link rel="manifest" href="{{ asset('assets/icons/.webmanifest') }}" />

	<!-- Favicons -->
	<link href="{{ asset('assets/img/companyFavIcon.png') }}" rel="icon">
	<link href="{{ asset('assets/img/companyFavIcon.png') }}" rel="apple-touch-icon">


	<!-- Google Fonts -->
	<link href="https://fonts.gstatic.com" rel="preconnect">
	<link
		href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
		rel="stylesheet">

	<!-- Vendor CSS Files -->
	<link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
	<!-- Bootstrap Selectpicker CSS -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/css/bootstrap-select.min.css"
		rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
	<link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

	<!-- Template Main CSS File -->
	<link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/css/calculator.css') }}" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

	 @yield('style')

</head>

<body>
	<!-- ======= Header ======= -->
	@include('admin.layouts.header')
	<!-- End Header -->

	<!-- ======= Sidebar ======= -->
	@include('admin.layouts.sidebar')
	<!-- End Sidebar-->

	<main id="main" class="main">
		@yield('content')
	</main>
	<!-- End #main -->

	<!-- ======= Footer ======= -->
	@include('admin.layouts.footer')
	<!-- End Footer -->


	@yield('scripts')
	<!-- Vendor JS Files -->
	<script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
	<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/js/bootstrap-select.min.js">
	</script>
	<script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
	<script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
	<script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
	<script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
	<script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
	<script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>

	<!-- Template Main JS File -->
	<script src="{{ asset('assets/js/main.js') }}"></script>
	<script src="{{ asset('assets/js/admin/current_date_time.js') }}"></script>
	<script src="{{ asset('assets/js/calculator.js') }}"></script>
</body>

<script>



</script>

</html>