@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

    <style>
        body {
            font-family: 'Lato', sans-serif;
        }
    </style>
@endsection

@section('content')
    <div class="pagetitle">
        <h1>User</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">Dashboard</a></li>
                <li class="breadcrumb-item active">Clerks</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row mb-3">
            <div class="col-md-12 text-end">

                <a href="{{ route('admin.user.admins') }}" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i>
                    <span>Admin List</span></a>
                <!-- Ajoutez une colonne pour aligner le bouton à droite -->
                <a href="{{ route('admin.user.addView') }}" class="btn btn-success btn-sm"><i class="bi bi-plus"></i>
                    <span>Add New User</span></a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">List Of Actived Clerks <i style="cursor: pointer; color: orange"
                                class="fas fa-sync" title="Refresh table" onclick="location.reload()"></i></h5>

                        {{-- section button print, excel... --}}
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

                                &nbsp;&nbsp;&nbsp;

                            </div>
                        </div>

                        <!-- -set a title to rename the title of exporting form (PDF, )- -->
                        <input type="hidden" id="table-title" value="List Of Purchases">
                        {{-- end section button print, excel... --}}

                        <div style="overflow-x: auto;">
                            <table
                                style="border-collapse: collapse;	width: 100%;	max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
                                id="table" class="table-striped dt-responsive nowrap" style="width:100%">
                                <thead>
                                    <tr class="fs-6">
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Firstname &nbsp;</th>
                                        <th
                                            style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
                                            Lastname &nbsp;</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">Department &nbsp;</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">Phone &nbsp;</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">Status &nbsp;</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">Date Added</th>
                                        <th style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;"
                                            class="text-center">Action &nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($allClerks as $clerk)
                                        <tr class="fs-6">
                                            <td style="padding: 0.10rem; border-top: 1px solid #dee2e6;">
                                                {{ $clerk->employee ? $clerk->employee->fname : 'No data found' }}
                                            </td>
                                            <td style="padding: 0.10rem; border-top: 1px solid #dee2e6;"
                                                class="text-uppercase">
                                                {{ $clerk->employee ? $clerk->employee->lname : 'No data found' }}
                                            </td>
                                            <td class="text-center"
                                                style="padding: 0.10rem; border-top: 1px solid #dee2e6;">
                                                {{ $clerk->employee && $clerk->employee->department ? $clerk->employee->department->name : 'No data found' }}
                                            </td>


                                            <td style="padding: 0.10rem; border-top: 1px solid #dee2e6;"
                                                class="text-center">
                                                {{ $clerk->employee ? $clerk->employee->phone : 'No data found' }}</td>
                                            <td style="padding: 0.10rem; border-top: 1px solid #dee2e6;"
                                                class="text-center">
                                                {!! $clerk->status == 1
                                                    ? '<a class="btn toggle-status" data-id="' .
                                                        $clerk->id .
                                                        '">
                                                                                                                                                                                                                                                														<img src="' .
                                                        asset('assets/icons/unlock.png') .
                                                        '" class="class="inactive"" title="User Actived">
                                                                                                                                                                                                                                                													</a>'
                                                    : '<a style="border:none;" class="btn toggle-status" data-id="' .
                                                        $clerk->id .
                                                        '">
                                                                                                                                                                                                                                                														<img src="' .
                                                        asset('assets/icons/lock.png') .
                                                        '" class="active" title="User Inactived">
                                                                                                                                                                                                                                                													</a>' !!}
                                            </td>
                                            <td style="padding: 0.10rem; border-top: 1px solid #dee2e6;"
                                                class="text-center">
                                                {{ date('d F Y - h:i A', strtotime($clerk->created_at)) }}</td>
                                            <td style="padding: 0.10rem; border-top: 1px solid #dee2e6;"
                                                class="text-center">

                                                <a class="btn btn-info btn-view" data-bs-toggle="modal"
                                                    data-bs-target="#clerkDetails"
                                                    data-fname="{{ $clerk->employee->fname ?? 'N/A' }}"
                                                    data-lname="{{ $clerk->employee->lname ?? 'N/A' }}"
                                                    data-birthday="{{ $clerk->employee->birthday ?? 'N/A' }}"
                                                    data-ssn="{{ $clerk->employee->ssn_id ?? 'N/A' }}"
                                                    data-phone="{{ $clerk->employee->phone ?? 'N/A' }}"
                                                    data-address="{{ $clerk->employee->address ?? 'N/A' }}"
                                                    data-city="{{ $clerk->employee->city ?? 'N/A' }}"
                                                    data-state="{{ $clerk->employee->state ?? 'N/A' }}"
                                                    data-zip="{{ $clerk->employee->zip_code ?? 'N/A' }}"
                                                    data-role="{{ $clerk->role->name ?? 'N/A' }}"
                                                    data-email="{{ $clerk->employee->user->email ?? 'N/A' }}"
                                                    data-status="{{ $clerk->employee->user->status ?? false ? 'Active' : 'Inactive' }}">
                                                    <i class="bi bi-eye" title="View"></i>
                                                </a>
                                                <!-- Dans votre liste d'utilisateurs -->
                                                <button href="#" class="btn btn-primary edit-btn bi bi-pencil-square"
                                                    data-bs-toggle="modal" data-bs-target="#editUserModal"
                                                    data-id="{{ $clerk->id }}"
                                                    data-department_id="{{ $clerk->employee->department_id ?? '' }}"
                                                    data-role_id="{{ $clerk->role_id }}"
                                                    data-email="{{ $clerk->email }}"
                                                    data-fname="{{ $clerk->employee->fname ?? '' }}"
                                                    data-lname="{{ $clerk->employee->lname ?? '' }}"
                                                    data-birthday="{{ $clerk->employee->birthday ?? '' }}"
                                                    data-ssn_id="{{ $clerk->employee->ssn_id ?? '' }}"
                                                    data-phone="{{ $clerk->employee->phone ?? '' }}"
                                                    data-address="{{ $clerk->employee->address ?? '' }}"
                                                    data-city="{{ $clerk->employee->city ?? '' }}"
                                                    data-state="{{ $clerk->employee->state ?? '' }}"
                                                    data-zip_code="{{ $clerk->employee->zip_code ?? '' }}">

                                                </button>
                                                <a class="delete-user" data-id="{{ $clerk->id }}">
                                                    <i class="btn btn-danger  bi bi-trash" title="Delete"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{ $allClerks->links() }}
                    </div>
                    {{-- end section button print, excel... --}}
                </div>
            </div>
        </div>
        <!-- </div> -->
    </section>
    <!-- Modal update employee-->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" style="max-width: 1000px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editUserForm" action="{{ route('admin.user.updateuser') }}" method="POST"
                    @submit.prevent="handleSubmit">
                    @csrf

                    <input type="hidden" name="id" id="edit_user_id">

                    <div class="modal-body">
                        <!-- Tab Navigation -->
                        <ul class="nav nav-tabs" id="userTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="basic-tab" data-bs-toggle="tab"
                                    data-bs-target="#basic-info" type="button" role="tab">Basic Info</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="personal-tab" data-bs-toggle="tab"
                                    data-bs-target="#personal-info" type="button" role="tab">Personal Info</button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content mt-3">
                            <!-- Basic Info Tab -->
                            <div class="tab-pane fade show active" id="basic-info" role="tabpanel">
                                <div class="row justify-content-center">
                                    <!-- Department -->
                                    <div class="col-md-6">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <select
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; appearance: none; -webkit-appearance: none; color: grey; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                                id="department_id" name="department_id">
                                                <option value="" disabled selected>Select Department</option>
                                                @foreach ($allDepartements as $dept)
                                                    <option value="{{ $dept->id }}"
                                                        {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                                        {{ $dept->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div
                                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                                &#9662;</div>
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="department_id">Department<span class="text-danger">*</span></label>
                                            <small class="text-danger error-department_id"></small>
                                        </div>
                                    </div>

                                    <!-- Role -->
                                    <div class="col-md-6">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <select
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; appearance: none; -webkit-appearance: none; color: grey; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                                id="role_id" name="role_id">
                                                <option value="" disabled selected>Select Role</option>
                                                @if (Auth::user()->role_id == 1)
                                                    <option value="1" {{ old('role_id') == 1 ? 'selected' : '' }}>
                                                        Super
                                                        Admin
                                                    </option>
                                                @endif
                                                <option value="2" {{ old('role_id') == 2 ? 'selected' : '' }}>Admin
                                                </option>
                                                <option value="3" {{ old('role_id') == 3 ? 'selected' : '' }}>Cashier
                                                </option>
                                            </select>
                                            <div
                                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                                &#9662;</div>
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="role_id">Role<span class="text-danger">*</span></label>
                                            <small class="text-danger error-role_id"></small>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6 mt-4">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <input
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                type="email" id="email" name="email" placeholder="Enter email">
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="email">Email<span class="text-danger">*</span></label>
                                            <small class="text-danger error-email"></small>
                                        </div>
                                    </div>

                                    <!-- Spacer -->
                                    <div class="col-md-6 mt-4"></div>
                                </div>
                            </div>

                            <!-- Personal Info Tab -->
                            <div class="tab-pane fade" id="personal-info" role="tabpanel">
                                <div class="row justify-content-center">
                                    <!-- First Name -->
                                    <div class="col-md-6">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <input
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                type="text" id="fname" name="fname"
                                                placeholder="Enter firstname">
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="fname">Firstname<span class="text-danger">*</span></label>
                                            <small class="text-danger error-fname"></small>
                                        </div>
                                    </div>

                                    <!-- Last Name -->
                                    <div class="col-md-6 mt-4">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <input
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                type="text" id="lname" name="lname"
                                                placeholder="Enter lastname">
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="lname">Lastname<span class="text-danger">*</span></label>
                                            <small class="text-danger error-lname"></small>
                                        </div>
                                    </div>

                                    <!-- Birthday -->
                                    <div class="col-md-6 mt-4">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <input
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                type="date" id="birthday" name="birthday">
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="birthday">Birthday<span class="text-danger">*</span></label>
                                            <small class="text-danger error-birthday"></small>
                                        </div>
                                    </div>

                                    <!-- SSN/ID -->
                                    <div class="col-md-6 mt-4">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <input
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                type="text" id="ssn-id" name="ssn_id"
                                                placeholder="Enter SSN / ID">
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="ssn-id">SSN / ID<span class="text-danger">*</span></label>
                                            <small class="text-danger error-ssn_id"></small>
                                        </div>
                                    </div>

                                    <!-- Phone -->
                                    <div class="col-md-6 mt-4">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <input
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                type="number" id="phone" name="phone"
                                                placeholder="Enter phone number">
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="phone">Phone<span class="text-danger">*</span></label>
                                            <small class="text-danger error-phone"></small>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="col-md-6 mt-4">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <input
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                type="text" id="address" name="address"
                                                placeholder="Ex: 20, Martin L. K. street, Apartment 4">
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="address">Address<span class="text-danger">*</span></label>
                                            <small class="text-danger error-address"></small>
                                        </div>
                                    </div>
                                    <!-- State/Department Field -->
                                    <div class="col-md-6 mt-4">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <select
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; appearance: none; -webkit-appearance: none; color: grey; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                                id="edit_state" name="state">
                                                <option value="" selected>Select Department (Optional)</option>
                                                @foreach (config('haiti_locations.departments') as $department => $cities)
                                                    <option value="{{ $department }}">
                                                        {{ $department }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div
                                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                                &#9662;</div>
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="edit_state">State</label>
                                            <small class="text-danger error-state"></small>
                                        </div>
                                    </div>

                                    <!-- City Field -->
                                    <div class="col-md-6 mt-4">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <select
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; appearance: none; -webkit-appearance: none; color: grey; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                                id="edit_city" name="city">
                                                <option value="" selected>Select City (Optional)</option>
                                                <!-- Les villes seront chargées dynamiquement -->
                                            </select>
                                            <div
                                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                                &#9662;</div>
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="edit_city">City</label>
                                            <small class="text-danger error-city"></small>
                                        </div>
                                    </div>

                                    <!-- Zip Code Field -->
                                    <div class="col-md-6 mt-4">
                                        <div style="position: relative; margin: 10px auto; width: 300px;">
                                            <input
                                                style="width: 100%; padding: 10px; border: none; border-bottom: 2px solid #007bff3d; font-size: 14px; color: grey; background: none; box-sizing: border-box; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                                type="text" id="edit_zip-code" name="zip_code" readonly>
                                            <label
                                                style="position: absolute; top: -15px; left: 0; color: #000000d0; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                                for="edit_zip-code">Zip Code</label>
                                            <small class="text-danger error-zip_code"></small>
                                        </div>
                                    </div>
                                    <!-- Spacer -->
                                    <div class="col-md-6 mt-4"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- CLERK More Details MODAL  -->

    <div class="modal fade employee-modal" id="clerkDetails" tabindex="-1" aria-labelledby="clerkModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" style="max-width: 1000px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-badge me-2"></i>Détails Complets de l'Employé</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="employee-card">
                        <div class="info-section">
                            <h6 class="section-title"><i class="bi bi-person-lines-fill"></i> Informations Personnelles
                            </h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="info-label">Prénom</div>
                                    <div class="info-value" id="modal-fname">Philogene</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="info-label">Nom</div>
                                    <div class="info-value" id="modal-lname">Ohad</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="info-label">Date de naissance</div>
                                    <div class="info-value" id="modal-birthday">31 décembre 2000</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="info-label">SSN / ID</div>
                                    <div class="info-value" id="modal-ssn">324-324</div>
                                </div>
                            </div>
                        </div>

                        <div class="info-section">
                            <h6 class="section-title"><i class="bi bi-geo-alt-fill"></i> Coordonnées</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="info-label">Téléphone</div>
                                    <div class="info-value" id="modal-phone">(509) 46-414-896</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="info-label">Email</div>
                                    <div class="info-value" id="modal-email">philogeneohad6@gmail.com</div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <div class="info-label">Adresse</div>
                                    <div class="info-value" id="modal-address">Delmas 75</div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="info-label">Ville</div>
                                    <div class="info-value" id="modal-city">Port-au-Prince</div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="info-label">État</div>
                                    <div class="info-value" id="modal-state">Ouest</div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="info-label">Code Postal</div>
                                    <div class="info-value" id="modal-zip">HT6110</div>
                                </div>
                            </div>
                        </div>

                        <div class="info-section">
                            <h6 class="section-title"><i class="bi bi-lock-fill"></i> Informations du Compte</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="info-label">Rôle</div>
                                    <div class="info-value" id="modal-role-detail">Cashier</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="info-label">Statut du compte</div>
                                    <div class="info-value">
                                        <span id="modal-status-badge" class="status-badge status-active">Active</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/dataTablesCustom.js') }}"></script>
    <script src="{{ asset('assets/js/tableFiltre.js') }}"></script>

    <script>
        // -----------  DISPLAY TOASTR MESSAGE -----------
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif
        // ----------- GET THE DATA FROM THE BUTTON -----------
        document.querySelectorAll('.btn-view').forEach(button => {
            button.addEventListener('click', function() {
                let fname = this.dataset.fname;
                let lname = this.dataset.lname;
                let birthday = this.dataset.birthday;
                let ssn = this.dataset.ssn;
                let phone = this.dataset.phone;
                let email = this.dataset.email;
                let address = this.dataset.address;
                let city = this.dataset.city;
                let state = this.dataset.state;
                let zip = this.dataset.zip;
                let role = this.dataset.role;
                let status = this.dataset.status;

                // Remplir les champs
                document.getElementById('modal-fname').innerText = fname;
                document.getElementById('modal-lname').innerText = lname;
                document.getElementById('modal-birthday').innerText = birthday;
                document.getElementById('modal-ssn').innerText = ssn;
                document.getElementById('modal-phone').innerText = phone;
                document.getElementById('modal-email').innerText = email;
                document.getElementById('modal-address').innerText = address;
                document.getElementById('modal-city').innerText = city;
                document.getElementById('modal-state').innerText = state;
                document.getElementById('modal-zip').innerText = zip;
                document.getElementById('modal-role-detail').innerText = role;

                // Modifier le statut et sa couleur
                const statusBadge = document.getElementById('modal-status-badge');
                statusBadge.innerText = status;

                // Supprimer toutes les classes de statut avant de les ajouter
                statusBadge.classList.remove('status-active', 'status-inactive');

                if (status.toLowerCase() === 'active') {
                    statusBadge.classList.add('text-success');
                } else {
                    statusBadge.classList.add('text-danger');
                }
            });
        });

        // ----------- FUNCTION TO UPDATE USER STATUS (Including  a confirm Dialog) -----------
        document.addEventListener('DOMContentLoaded', function() {
            const toggleButtons = document.querySelectorAll('.toggle-status');

            // Iterate over each toggle button
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const userId = this.getAttribute('data-id');

                    const currentStatus = this.querySelector('img').classList.contains('active') ?
                        1 : 0;

                    // Prepare the confirmation message based on the current status
                    const confirmationMessage = currentStatus ?
                        'Do you really want to activate this clerk?' :
                        'Do you really want to deactivate this clerk?';

                    // Show a SweetAlert confirmation dialog
                    Swal.fire({
                        title: 'Confirmation',
                        text: confirmationMessage,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes',
                        cancelButtonText: 'No'
                    }).then((result) => {
                        // If the user confirms the action
                        if (result.isConfirmed) {
                            window.location.href =
                                '{{ route('admin.user.updateStatus') }}?user_id=' +
                                userId + '&status=' + currentStatus;
                        }
                    });
                });
            });
        });

        // ----------- FUNCTION TO DELETE USER STATUS (Including  a confirm Dialog) -----------
        $(document).ready(() => {
            $(".delete-user").on('click', function() {
                let userId = $(this).data('id');

                // Show a SweetAlert confirmation dialog
                Swal.fire({
                    title: 'Confirmation',
                    text: 'Do you really want to delete this user ?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to the 'updateStatus' route with clerk ID and status as query parameters
                        window.location.href = '{{ route('admin.user.deleteUser') }}?user_id=' +
                            userId;
                    }
                });
            });
        });

        // ----------- DYNAMIC CITY AND ZIP CODE BASED ON STATE SELECTION -----------
        document.addEventListener('DOMContentLoaded', function() {
            const stateSelect = document.getElementById('edit_state');
            const citySelect = document.getElementById('edit_city');
            const zipCodeInput = document.getElementById('edit_zip-code');

            // Fonction pour charger les villes
            function loadCities(selectedState, selectedCity = null) {
                citySelect.innerHTML = '<option value="" disabled selected>Select City</option>';
                zipCodeInput.value = '';

                if (selectedState) {
                    const cities = @json(config('haiti_locations.departments'));
                    if (cities[selectedState]) {
                        Object.entries(cities[selectedState]).forEach(([city, zip]) => {
                            const option = document.createElement('option');
                            option.value = city;
                            option.textContent = city;
                            option.selected = (city === selectedCity);
                            citySelect.appendChild(option);
                        });

                        // Mettre à jour le zip code si une ville est sélectionnée
                        if (selectedCity && cities[selectedState][selectedCity]) {
                            zipCodeInput.value = cities[selectedState][selectedCity];
                        }
                    }
                }
            }

            // Événement pour le changement de département
            stateSelect.addEventListener('change', function() {
                loadCities(this.value);
            });

            // Événement pour le changement de ville
            citySelect.addEventListener('change', function() {
                const selectedState = stateSelect.value;
                const selectedCity = this.value;

                if (selectedState && selectedCity) {
                    const zipCode = @json(config('haiti_locations.departments'))[selectedState][selectedCity];
                    zipCodeInput.value = zipCode || '';
                }
            });

            // Initialiser lors de l'ouverture du modal
            document.querySelectorAll('.edit-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const state = this.dataset.state;
                    const city = this.dataset.city;

                    // Définir la valeur du département
                    stateSelect.value = state;

                    // Charger les villes correspondantes
                    loadCities(state, city);
                });
            });
        });

        // ----------- GET THE DATA FROM THE BUTTON AND FILL THE MODAL -----------
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Récupération des valeurs
                let userId = this.dataset.id;
                let departmentId = this.dataset.department_id;
                let roleId = this.dataset.role_id;
                let email = this.dataset.email;
                let fname = this.dataset.fname;
                let lname = this.dataset.lname;
                let birthday = this.dataset.birthday;
                let ssn = this.dataset.ssn_id;
                let phone = this.dataset.phone;
                let address = this.dataset.address;
                let city = this.dataset.city;
                let state = this.dataset.state;
                let zip = this.dataset.zip_code;

                // Remplir les champs dans le modal
                document.getElementById('edit_user_id').value = userId;
                document.getElementById('department_id').value = departmentId;
                document.getElementById('role_id').value = roleId;
                document.getElementById('email').value = email;
                document.getElementById('fname').value = fname;
                document.getElementById('lname').value = lname;
                document.getElementById('birthday').value = birthday;
                document.getElementById('ssn-id').value = ssn;
                document.getElementById('phone').value = phone;
                document.getElementById('address').value = address;
                document.getElementById('city').value = city;
                document.getElementById('state').value = state;
                document.getElementById('zip-code').value = zip;
            });
        });

        $(document).ready(function() {
            $('#editUserForm').on('submit', function(e) {
                e.preventDefault(); // Prevent default form submission

                let formData = new FormData(this); // Use FormData to handle file upload

                $.ajax({
                    url: $(this).attr('action'), // Form action URL
                    method: 'POST',
                    data: formData,
                    processData: false, // Important to prevent jQuery from processing the data
                    contentType: false, // Important to prevent jQuery from setting content type
                    success: function(response) {
                        toastr.success('Employee updated successfully');
                        location.reload();
                        $('#editCoinage').modal('hide');
                    },
                    error: function(error) {
                        // Handle errors (e.g., display error messages within the modal)
                        const errors = error.responseJSON
                            .errors; // Assuming Laravel returns JSON errors

                        // Loop through errors and display them in the corresponding elements
                        for (const field in errors) {
                            const errorMessage = errors[field][
                                0
                            ]; // Get the first error message
                            $(`#${field}-errorupd`).text(
                                errorMessage); // Set the error message in the specific element
                        }
                    }
                });
            });
        });
    </script>
@endsection
