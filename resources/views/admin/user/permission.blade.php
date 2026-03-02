@extends('admin.layouts.app')

@section('style')
	<!-- Inclure Font Awesome via CDN -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

	<style>
		body{
			font-family: 'Lato', sans-serif;
		}
	</style>
@endsection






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
	<script src="{{ asset('assets/js/admin/category.js') }}"></script>

 <script>
	 // -----------------------  DISPLAY TOASTR MESSAGE 
	 @if (session('success'))
   toastr.success('{{ session('success') }}');
		@endif

  @if (session('error'))
   toastr.error('{{ session('error') }}');
  @endif

		
 </script>
@endsection