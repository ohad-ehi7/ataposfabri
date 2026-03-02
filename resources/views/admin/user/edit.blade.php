@extends('admin.layouts.app')
@section('style')
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

 
@endsection

@section('content')
 <div class="pagetitle">
  <h1>User</h1>
  <nav>
   <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
    <li class="breadcrumb-item active">User</li>
   </ol>
  </nav>
 </div>
 <!-- End Page Title -->

 <section class="section">
  <div class="row">
   <div class="col-lg-12 mt-3">
    <div class="card">
     <div class="card-body">
      <h5 class="card-title mb-4">Edit User Form</h5>

      {{-- Tab Panel Header --}}
      <div style="margin-bottom: 70px;">
       <ul class="nav nav-tabs">
        <li class="nav-item">
         <a style="color: turquoise;" class="nav-link active fw-bold custom-active" aria-current="page"
          data-bs-toggle="tab" href="#basic-info">Basic Info</a>
        </li>
        <li class="nav-item">
         <a style="color: cadetblue;" class="nav-link custom-inactive" data-bs-toggle="tab"
          href="#personal-info">Personal Info</a>
        </li>
       </ul>
      </div>
      {{-- END Tab Panel Header --}}

      <!-- Vertical Form -->
      <form class="row g-3" action="{{ route('admin.user.editUser', $user->id) }}" method="POST">
       @csrf
       @method('PUT')

       {{-- Tab Pane Body --}}
       <div class="tab-content mt-3">
        <!-- Basic TAb Body-->
        <div class="tab-pane fade show active" id="basic-info">
         <div class="row justify-content-center">
          <!-- ------- department - -->
          <div class="col-md-6">
           <div style="position: relative;	margin: 10px auto;		width: 300px;">
            <select
             style="width: 100%;	padding: 10px;
												border: none;	border-bottom: 2px solid #007bff3d;	font-size: 14px; 	appearance: none;		-webkit-appearance: none; color: grey;	-moz-appearance: none;	background-color: transparent;	cursor: pointer;	outline: none;	font-family: 'Barlow Condensed', sans-serif;	font-weight: bold;	font-style: normal;	margin: 2px;	padding: 6px;"
             id="dept-from" name="dept_from">
             <option value="" disabled selected>Select Department</option>
             @foreach (['Dept 1', 'Dept 2', 'Dept 3', 'Dept 4'] as $depts)
              {{-- in the line below we called the `null coalescing operator (??)` that checking the left option, if 'null' it'll the next option --}}
              <option value="{{ $depts }}"
               {{ (old('dept_from') ?? ($user->employee->dept_from ?? '')) == $depts ? 'selected' : '' }}>
               {{ $depts }}</option>
             @endforeach
            </select>
            <div style="position: absolute;	top: 50%;	right: 10px;	transform: translateY(-50%);	pointer-events: none;">
             &#9662;</div>

            <label
             style="position: absolute;	top: -15px; left: 0; color: #000000d0;	font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
             for="dept-from">Department<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('dept_from')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          <!-- ------- role_id - -->
          <div class="col-md-6">
           <div style="position: relative;	margin: 10px auto;		width: 300px;">
            <select
             style="width: 100%;	padding: 10px;	border: none;	border-bottom: 2px solid #007bff3d;	font-size: 14px; 	appearance: none;		-webkit-appearance: none; color: grey;	-moz-appearance: none;	background-color: transparent;	cursor: pointer;	outline: none;	font-family: 'Barlow Condensed', sans-serif;	font-weight: bold;	font-style: normal;	margin: 2px;	padding: 6px;"
             id="role_id" name="role_id">
             <option value="" disabled selected>Select role_id</option>
             <option value="1" {{ (old('role_id') ?? $user->role_id) == 1 ? 'selected' : '' }}>Super Admin</option>
             <option value="2" {{ (old('role_id') ?? $user->role_id) == 2 ? 'selected' : '' }}>Admin</option>
             <option value="3" {{ (old('role_id') ?? $user->role_id) == 3 ? 'selected' : '' }}>Cashier</option>
            </select>
            <div
             style="position: absolute;	top: 50%;
												right: 10px;	transform: translateY(-50%);
												pointer-events: none;">
             &#9662;</div>

            <label
             style="position: absolute;	top: -15px; left: 0; color: #000000d0;	font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
             for="role_id">role_id<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('role_id')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          {{-- <!-- ------- display name - -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="text" id="name" name="name" value="{{ old('name') ?? $user->name }}"
             placeholder="Enter name to display">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="name">Display Name<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('name')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div> --}}

          <!-- ------- email - -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="email" id="email" name="email" value="{{ old('email') ?? $user->email }}"
             placeholder="Enter email">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="email">Email<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('email')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          {{-- <!-- ------- hourly wage - -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="number" id="hourly-wage" name="hourly_wage"
             value="{{ old('hourly_wage') ?? ($user->employee->hourly_wage ?? '') }}" placeholder="Enter hourly wage"
             step="any">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="hourly-wage">Hourly Wage ($)<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('hourly_wage')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div> --}}

          <!-- ------- Div to keep the form design - -->
          <div class="col-md-6 mt-4"></div>
         </div>
        </div>

        <!-- Personal Tab Body -->
        <div class="tab-pane fade" id="personal-info">
         <div class="row justify-content-center">
          <!-- ------- firstname ------- -->
          <div class="col-md-6">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="text" id="fname" name="fname"
             value="{{ old('fname') ?? ($user->employee->fname ?? '') }}" placeholder="Enter firstname">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="fname">Firstname<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('fname')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          {{-- <!-- ------- middle name ------- -->
          <div class="col-md-6">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="text" id="mname" name="mname"
             value="{{ old('mname') ?? ($user->employee->mname ?? '') }}" placeholder="Enter middle name">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="mname">Middle Name (Optional)</label>
            <small class="text-danger">
             @error('mname')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div> --}}

          <!-- ------- lastname ------- -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="text" id="lname" name="lname"
             value="{{ old('lname') ?? ($user->employee->lname ?? '') }}" placeholder="Enter lastname">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="lname">Lastname<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('lname')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          <!-- ------- birthday ------- -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="date" id="birthday" name="birthday"
             value="{{ old('birthday') ?? ($user->employee->birthday ?? '') }}">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="birthday">Birthday<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('birthday')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          <!-- ------- SSN / ID ------- -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="text" id="ssn-id" name="ssn_id"
             value="{{ old('ssn_id') ?? ($user->employee->ssn_id ?? '') }}" placeholder="Enter SSN / ID">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="ssn-id">SSN / ID<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('ssn_id')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          <!-- ------- phone ------- -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="number" id="phone" name="phone"
             value="{{ old('phone') ?? ($user->employee->phone ?? '') }}" placeholder="Enter phone number">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="phone">Phone<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('phone')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          <!-- ------- address ------- -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="text" id="address" name="address"
             value="{{ old('address') ?? ($user->employee->address ?? '') }}"
             placeholder="Ex: 20, Martin L. K.  street, Apartment 4">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="address">Address<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('address')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          <!-- ------- city ------- -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="text" id="city" name="city" value="{{ old('city') ?? ($user->employee->city ?? '') }}"
             placeholder="Ex: Port-Au-Prince">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="city">City<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('city')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          <!-- ------- state ------- -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="text" id="state" name="state"
             value="{{ old('state') ?? ($user->employee->state ?? '') }}" placeholder="Ex: Ouest">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="state">State<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('state')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          <!-- ------- zipcode ------- -->
          <div class="col-md-6 mt-4">
           <div style="position: relative;	margin: 10px auto;	width: 300px;">
            <input
             style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
             type="text" id="zip-code" name="zip_code"
             value="{{ old('zip_code') ?? ($user->employee->zip_code ?? '') }}" placeholder="Ex: HT6110">

            <label
             style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
             for="zip-code">Zip Code<span class="text-danger">*</span></label>
            <small class="text-danger">
             @error('zip_code')
              {{ $message }}
             @enderror
            </small>
           </div>
          </div>

          <!-- ------- div to keep the form's shape ------- -->
          <div class="col-md-6 mt-4">
          </div>

          <!-- ------- save button ------- -->
          <div class="col-md-6 mt-4 mt-3">
           <div class="text-md-end" style="margin: 10px auto; width: 300px;">
            <button type="submit" class="btn btn-primary">Update</button>
           </div>
          </div>
         </div>
        </div>
       </div>
       {{-- END Tab Pane Body --}}
      </form>
     </div>
    </div>
   </div>
  </div>
 </section>
@endsection

@section('scripts')
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
 <!-- Toastr JS -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

 <script>
  // --------------  DISPLAY TOASTR MESSAGE -
  @if (session('success'))
   toastr.success('{{ session('success') }}');
  @endif

  @if (session('error'))
   toastr.error('{{ session('error') }}');
  @endif

  // -------------- TOGGLE CLASSES BETWEEN `tab-pane` -
  document.addEventListener('DOMContentLoaded', function() {
   // Select all tab links
   const tabs = document.querySelectorAll('.nav-link');

   // Iterate over each tab link
   tabs.forEach(tab => {
    // Add event listener for when a tab is shown
    tab.addEventListener('shown.bs.tab', function() {
     // Remove 'custom-active' and 'fw-bold' classes from all tabs
     tabs.forEach(t => {
      t.classList.remove('custom-active', 'fw-bold');

      // Add 'custom-inactive' class to tabs that are not active
      if (!t.classList.contains('custom-active')) {
       t.classList.add('custom-inactive');
      }
     });

     // Add 'custom-active' and 'fw-bold' classes to the current tab
     this.classList.add('custom-active', 'fw-bold');

     // Remove 'custom-inactive' class from the current tab
     this.classList.remove('custom-inactive');
    });
   });
  });
 </script>
@endsection
