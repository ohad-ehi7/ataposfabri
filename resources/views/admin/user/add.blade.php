@extends('admin.layouts.app')
@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/selectize.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/selectize.css') }}">
@endsection

@section('content')
    <div class="pagetitle">
        <h1>{{ __('page.User') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.User') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-md-12 text-end">
                <a href="{{ route('admin.user.admins') }}" class="btn btn-warning">
                    <i class="bi bi-eye"></i>
                    <span>Admin list</span>
                </a>
                <a href="{{ route('admin.user.employee') }}" class="btn btn-primary">
                    <i class="bi bi-eye"></i>
                    <span>Employee list</span>
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 mt-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">{{ __('page.New User Form') }}</h5>

                        {{-- Tab Panel Header --}}
                        <div style="margin-bottom: 70px;">
                            <ul class="nav nav-tabs">
                                <li class="nav-item">
                                    <a style="color: turquoise;" class="nav-link active fw-bold custom-active"
                                        aria-current="page" data-bs-toggle="tab"
                                        href="#basic-info">{{ __('page.Basic Info') }}</a>
                                </li>
                                <li class="nav-item">
                                    <a style="color: cadetblue;" class="nav-link custom-inactive" data-bs-toggle="tab"
                                        href="#personal-info">{{ __('page.Personal Info') }}</a>
                                </li>
                            </ul>
                        </div>
                        {{-- END Tab Panel Header --}}

                        <!-- Vertical Form -->
                        <form class="row g-3" action="{{ route('admin.user.addUser') }}" method="POST">
                            @csrf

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
                                                    id="department_id" class="selectize" name="department_id">
                                                    <option value="" disabled selected>Select Department</option>
                                                    @foreach ($allDepartements as $dept)
                                                        <option value="{{ $dept->id }}"
                                                            {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                                            {{ $dept->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div
                                                    style="position: absolute;	top: 50%;
												right: 10px;	transform: translateY(-50%);
												pointer-events: none;">
                                                    &#9662;</div>

                                                <label
                                                    style="position: absolute;	top: -15px; left: 0; color: #000000d0;	font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                    for="department_id">{{ __('page.Departement') }}<span
                                                        class="text-danger">*</span></label>
                                                <small class="text-danger">
                                                    @error('dept_from')
                                                        {{ $message }}
                                                    @enderror
                                                </small>
                                            </div>
                                        </div>

                                        <!-- ------- role_id - -->
                                        <div class="col-md-6">
                                            <div style="position: relative; margin: 10px auto; width: 300px;">
                                                <select
                                                    style="width: 100%; padding: 10px;
            border: none; border-bottom: 2px solid #007bff3d; font-size: 14px;
            appearance: none; -webkit-appearance: none; color: grey;
            -moz-appearance: none; background-color: transparent; cursor: pointer;
            outline: none; font-family: 'Barlow Condensed', sans-serif;
            font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                                    id="role_id" name="role_id">

                                                    <option value="" disabled selected>Select</option>

                                                    {{-- Si l’utilisateur connecté est superadmin, on affiche l’option Super
												Admin --}}
                                                    @if (Auth::user()->role_id == 1)
                                                        <option value="1" {{ old('role_id') == 1 ? 'selected' : '' }}>
                                                            Super Admin</option>
                                                    @endif

                                                    {{-- Admin toujours affiché --}}
                                                    <option value="2" {{ old('role_id') == 2 ? 'selected' : '' }}>
                                                        Admin</option>

                                                    {{-- Cashier toujours affiché --}}
                                                    <option value="3" {{ old('role_id') == 3 ? 'selected' : '' }}>
                                                        Cashier</option>

                                                </select>

                                                <div
                                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                                    &#9662;
                                                </div>

                                                <label
                                                    style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px;
            font-weight: bold; pointer-events: none; transition: 0.2s ease all;
            transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                    for="role_id">
                                                    {{ __('page.role') }}<span class="text-danger">*</span>
                                                </label>

                                                <small class="text-danger">
                                                    @error('role_id')
                                                        {{ $message }}
                                                    @enderror
                                                </small>
                                            </div>
                                        </div>




                                        <!-- ------- default password - -->
                                        <div class="col-md-6 mt-4">
                                            <div style="position: relative;	margin: 10px auto;	width: 300px;">
                                                <input
                                                    style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                    type="password" id="password" name="password"
                                                    value="{{ old('password') }}" placeholder="enter default password">

                                                <label
                                                    style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
                                                    for="display-name">{{ __('page.Default Password') }}<span
                                                        class="text-danger">*</span></label>
                                                <small class="text-danger">
                                                    @error('password')
                                                        {{ $message }}
                                                    @enderror
                                                </small>
                                            </div>
                                        </div>

                                        <!-- ------- email - -->
                                        <div class="col-md-6 mt-4">
                                            <div style="position: relative;	margin: 10px auto;	width: 300px;">
                                                <input
                                                    style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                    type="email" id="email" name="email"
                                                    value="{{ old('email') }}" placeholder="Enter email">

                                                <label
                                                    style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
                                                    for="email">{{ __('page.Email') }}<span
                                                        class="text-danger">*</span></label>
                                                <small class="text-danger">
                                                    @error('email')
                                                        {{ $message }}
                                                    @enderror
                                                </small>
                                            </div>
                                        </div>



                                        <!-- ------- empty div to keep the shape - -->
                                        <div class="col-md-6 mt-4">
                                            <div class="form-group">
                                                {{-- those div have been left to keep the form --}}
                                            </div>
                                        </div>

                                        <!-- ------- enable user - -->
                                        <div class="col-md-6 mt-4">
                                            <div style="position: relative;	margin: 10px auto;		width: 300px;"
                                                class="form-check">
                                                <input style="border: 2px solid #007bff3d;" id="isActive"
                                                    class="form-check-input" type="checkbox" name="status"
                                                    {{ old('status') ? 'checked' : '' }}>
                                                <label style="color: #000000d0; font-size: 13px;	font-weight: bold;"
                                                    class="form-check-label"
                                                    for="status">{{ __('page.Enable this user') }}</label><br>
                                                <small class="text-danger">
                                                    @error('status')
                                                        {{ $message }}
                                                    @enderror
                                                </small>
                                            </div>
                                        </div>

                                        <!-- ------- empty div to keep the shape - -->
                                        <div class="col-md-6 mt-4">
                                            <div class="form-check">
                                                <input id="clockIn" class="form-check-input" type="hidden">
                                                {{-- <label class="form-check-label" for="clockIn">Require clock-in before
												login</label> --}}
                                            </div>
                                        </div>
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
                                                    value="{{ old('fname') }}" placeholder="Enter firstname">

                                                <label
                                                    style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
                                                    for="fname">{{ __('page.First_Name') }}<span
                                                        class="text-danger">*</span></label>
                                                <small class="text-danger">
                                                    @error('fname')
                                                        {{ $message }}
                                                    @enderror
                                                </small>
                                            </div>
                                        </div>



                                        <!-- ------- lastname ------- -->
                                        <div class="col-md-6 mt-4">
                                            <div style="position: relative;	margin: 10px auto;	width: 300px;">
                                                <input
                                                    style="width: 100%;	padding: 10px; border: none;	border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey;	background: none; box-sizing: border-box;	outline: none;	font-family: 'Barlow Condensed', sans-serif; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                    type="text" id="lname" name="lname"
                                                    value="{{ old('lname') }}" placeholder="Enter lastname">

                                                <label
                                                    style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
                                                    for="lname">{{ __('page.Last_Name') }}<span
                                                        class="text-danger">*</span></label>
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
                                                    value="{{ old('birthday') }}">

                                                <label
                                                    style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
                                                    for="birthday">{{ __('page.Birthday') }}<span
                                                        class="text-danger">*</span></label>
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
                                                    value="{{ old('ssn_id') }}" placeholder="Enter SSN / ID">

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
                                                    value="{{ old('phone') }}" placeholder="Enter phone number">

                                                <label
                                                    style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
                                                    for="phone">{{ __('page.Phone') }}<span
                                                        class="text-danger">*</span></label>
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
                                                    value="{{ old('address') }}"
                                                    placeholder="Ex: 20, Martin L. K.  street, Apartment 4">

                                                <label
                                                    style="position: absolute;	top: -15px; left: 0;	color: #000000d0; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	font-family: 'Barlow Condensed', sans-serif;	opacity: 1;"
                                                    for="address">{{ __('page.Address') }}<span
                                                        class="text-danger">*</span></label>
                                                <small class="text-danger">
                                                    @error('address')
                                                        {{ $message }}
                                                    @enderror
                                                </small>
                                            </div>
                                        </div>

                                        <!-- State/Department Field -->
                                        <div class="col-md-6 mt-4">
                                            <div style="position: relative; margin: 10px auto; width: 300px;">
                                                <select
                                                    style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; appearance: none; -webkit-appearance: none; color: grey; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                                    id="state" class="selectize" name="state">
                                                    <option value="" disabled selected>Select Department</option>
                                                    @foreach (config('haiti_locations.departments') as $department => $cities)
                                                        <option value="{{ $department }}"
                                                            {{ old('state') == $department ? 'selected' : '' }}>
                                                            {{ $department }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div
                                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                                    &#9662;</div>
                                                <label
                                                    style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                    for="state">{{ __('page.State') }}</label>
                                                <!-- Retirer l'astérisque -->
                                                <small class="text-danger">
                                                    @error('state')
                                                        {{ $message }}
                                                    @enderror
                                                </small>
                                            </div>
                                        </div>

                                        <!-- City Field -->
                                        <div class="col-md-6 mt-4">
                                            <div style="position: relative; margin: 10px auto; width: 300px;">
                                                <select
                                                    style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; appearance: none; -webkit-appearance: none; color: grey; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                                    id="city" class="selectize" name="city">
                                                    <option value="" disabled selected>Select City</option>
                                                    @if (old('state'))
                                                        @foreach (config('haiti_locations.departments')[old('state')] as $city => $zip)
                                                            <option value="{{ $city }}"
                                                                {{ old('city') == $city ? 'selected' : '' }}>
                                                                {{ $city }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <div
                                                    style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                                    &#9662;</div>
                                                <label
                                                    style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                    for="city">{{ __('page.City') }}</label>
                                                <!-- Retirer l'astérisque -->
                                                <small class="text-danger">
                                                    @error('city')
                                                        {{ $message }}
                                                    @enderror
                                                </small>
                                            </div>
                                        </div>

                                        <!-- Zip Code Field -->
                                        <div class="col-md-6 mt-4">
                                            <div style="position: relative; margin: 10px auto; width: 300px;">
                                                <input
                                                    style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                    type="text" id="zip-code" name="zip_code"
                                                    value="{{ old('zip_code') }}">
                                                <label
                                                    style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                    for="zip-code">{{ __('page.Zip Code') }}</label>
                                                <!-- Retirer l'astérisque -->
                                                <small class="text-danger">
                                                    @error('zip_code')
                                                        {{ $message }}
                                                    @enderror
                                                </small>
                                            </div>
                                        </div>
                                        <!-- ------- div to keep the form's shape ------- -->
                                        <div class="col-md-6 mt-4">
                                            {{-- <div class="form-check">
											<input id="clockIn" class="form-check-input" type="hidden">
										</div> --}}
                                        </div>

                                        <!-- ------- save button ------- -->
                                        <div class="col-md-6 mt-4 mt-3">
                                            <div class="text-md-end" style="margin: 10px auto; width: 300px;">
                                                <button type="submit"
                                                    class="btn btn-primary">{{ __('page.Save') }}</button>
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
    <script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>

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


        document.addEventListener('DOMContentLoaded', function() {
            const stateSelect = document.getElementById('state');
            const citySelect = document.getElementById('city');
            const zipCodeInput = document.getElementById('zip-code');

            // Initialiser Selectize sur les selects
            const stateSelectize = $('#state').selectize()[0].selectize;
            let citySelectize = $('#city').selectize()[0].selectize;

            // Fonction pour mettre à jour les villes
            function updateCities(selectedState) {
                // Clear current cities
                citySelectize.clear();
                citySelectize.clearOptions();
                zipCodeInput.value = '';

                if (selectedState) {
                    // Fetch cities for selected state
                    const cities = @json(config('haiti_locations.departments'));

                    if (cities[selectedState]) {
                        // Ajouter les nouvelles options
                        Object.entries(cities[selectedState]).forEach(([city, zip]) => {
                            citySelectize.addOption({
                                value: city,
                                text: city
                            });
                        });

                        // Rafraîchir le selectize
                        citySelectize.refreshOptions(false);
                    }
                }
            }

            // Écouter les changements sur le state (avec gestion Selectize)
            stateSelectize.on('change', function() {
                const selectedState = this.getValue();
                updateCities(selectedState);
            });

            // Écouter les changements sur la ville
            citySelectize.on('change', function() {
                const selectedState = stateSelectize.getValue();
                const selectedCity = this.getValue();

                if (selectedState && selectedCity) {
                    const cities = @json(config('haiti_locations.departments'));
                    if (cities[selectedState] && cities[selectedState][selectedCity]) {
                        const zipCode = cities[selectedState][selectedCity];
                        zipCodeInput.value = zipCode || '';
                    } else {
                        zipCodeInput.value = '';
                    }
                } else {
                    zipCodeInput.value = '';
                }
            });

            // Initialiser avec les anciennes valeurs si elles existent
            @if (old('state'))
                stateSelectize.setValue('{{ old('state') }}');
                updateCities('{{ old('state') }}');

                @if (old('city'))
                    // Attendre que les options soient chargées
                    setTimeout(() => {
                        citySelectize.setValue('{{ old('city') }}');
                    }, 300);
                @endif
            @endif
        });
    </script>
@endsection
