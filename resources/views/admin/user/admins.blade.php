@extends('admin.layouts.app')

@section('style')
<!-- Inclure Font Awesome via CDN -->
<link rel="stylesheet" href="{{ asset('assets/css/font-awesome.all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/boostrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/selectize.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/selectize.css') }}">



<style>
	.btn-restore {
		background-color: #28a745;
		color: white;
	}

	.btn-restore:hover {
		background-color: #218838;
		color: white;
	}

	.modal-xl {
		max-width: 90%;
	}

	#deletedUsersTable_wrapper {
		padding: 10px;
	}
</style>
@endsection

@section('content')
<div class="pagetitle">
	<h1>User</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="">Dashboard</a></li>
			<li class="breadcrumb-item active">Admins</li>
		</ol>
	</nav>
</div>
<!-- End Page Title -->

<section class="section">
	<div class="row mb-3">
		<div class="col-md-12 text-end">

			<a href="" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#showDeletedUser">
				<i class="bi bi-trash"></i> <span>Deleted users</span></a>

			<a href="{{ route('admin.user.employee') }}" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i>
				<span>Simple Emp. List</span></a>
			<!-- Ajoutez une colonne pour aligner le bouton à droite -->
			<a href="{{ route('admin.user.addView') }}" class="btn btn-success btn-sm"><i class="bi bi-plus"></i>
				<span>Add New User</span></a>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title">List Of Actived Admins <i style="cursor: pointer; color: orange"
							class="fas fa-sync" title="Refresh table" onclick="location.reload()"></i></h5>

					{{-- section button print, excel... --}}
					<div class="mb-2 d-flex justify-content-between align-items-start">
						<div class="col-md-4" id="buttonsContainer"></div>
						<div class="col-md-5" id="searchContainer"></div>
					</div>
					{{-- end section button print, excel... --}}

					<div style="overflow-x: auto;">
						<table
							style="border-collapse: collapse;	width: 100%;	max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
							class=" dataTable table-striped dt-responsive nowrap" style="width:100%">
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
								@foreach ($allAdmins as $admin)
								<tr class="fs-6">
									<td style="padding: 0.10rem; border-top: 1px solid #dee2e6;">
										{{ $admin->employee ? $admin->employee->fname : 'No data found' }}
									</td>
									<td style="padding: 0.10rem; border-top: 1px solid #dee2e6;" class="text-uppercase">
										{{ $admin->employee ? $admin->employee->lname : 'No data found' }}
									</td>
									<td class="text-center" style="padding: 0.10rem; border-top: 1px solid #dee2e6;">
										{{ $admin->employee && $admin->employee->department ?
										$admin->employee->department->name : 'No data found' }}
									</td>

									<td style="padding: 0.10rem; border-top: 1px solid #dee2e6;" class="text-center">
										{{ $admin->employee ? $admin->employee->phone : 'No data found' }}</td>
									<td style="padding: 0.10rem; border-top: 1px solid #dee2e6;" class="text-center">
										{!! $admin->status == 1
										? '<a class="btn toggle-status" data-id="' .
                                                        $admin->id .
                                                        '">
											<img src="' .
                                                        asset('assets/icons/unlock.png') .
                                                        '" class="class=" inactive"" title="User Actived">
										</a>'
										: '<a style="border:none;" class="btn toggle-status" data-id="' .
                                                        $admin->id .
                                                        '">
											<img src="' .
                                                        asset('assets/icons/lock.png') .
                                                        '" class="active" title="User Inactived">
										</a>' !!}
									</td>
									<td style="padding: 0.10rem; border-top: 1px solid #dee2e6;" class="text-center">
										{{ date('d F Y - h:i A', strtotime($admin->created_at)) }}</td>
									<td style="padding: 0.10rem; border-top: 1px solid #dee2e6;" class="text-center">
										<a class="btn btn-info btn-view-admin" data-bs-toggle="modal"
											data-bs-target="#adminDetails"
											data-fname="{{ $admin->employee->fname ?? 'N/A' }}"
											data-lname="{{ $admin->employee->lname ?? 'N/A' }}"
											data-birthday="{{ $admin->employee->birthday ?? 'N/A' }}"
											data-ssn="{{ $admin->employee->ssn_id ?? 'N/A' }}"
											data-phone="{{ $admin->employee->phone ?? 'N/A' }}"
											data-address="{{ $admin->employee->address ?? 'N/A' }}"
											data-city="{{ $admin->employee->city ?? 'N/A' }}"
											data-state="{{ $admin->employee->state ?? 'N/A' }}"
											data-zip="{{ $admin->employee->zip_code ?? 'N/A' }}"
											data-role="{{ $admin->role->name ?? 'N/A' }}"
											data-email="{{ $admin->email ?? 'N/A' }}"
											data-status="{{ $admin->status == 1 ? 'Active' : 'Inactive' }}">
											<i class="bi bi-eye"></i>
										</a>



										<!-- Dans votre liste d'utilisateurs -->
										<button href="#" class="btn btn-primary edit-btn bi bi-pencil-square"
											data-bs-toggle="modal" data-bs-target="#editUserModal"
											data-id="{{ $admin->id }}"
											data-department_id="{{ $admin->employee->department_id ?? '' }}"
											data-role_id="{{ $admin->role_id }}" data-email="{{ $admin->email }}"
											data-fname="{{ $admin->employee->fname ?? '' }}"
											data-lname="{{ $admin->employee->lname ?? '' }}"
											data-birthday="{{ $admin->employee->birthday ?? '' }}"
											data-ssn_id="{{ $admin->employee->ssn_id ?? '' }}"
											data-phone="{{ $admin->employee->phone ?? '' }}"
											data-address="{{ $admin->employee->address ?? '' }}"
											data-city="{{ $admin->employee->city ?? '' }}"
											data-state="{{ $admin->employee->state ?? '' }}"
											data-zip_code="{{ $admin->employee->zip_code ?? '' }}">

										</button>
										<a class="delete-user" data-id="{{ $admin->id }}">
											<i class="btn btn-danger  bi bi-trash" title="Delete"></i>
										</a>
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
					</div>
					{{ $allAdmins->links() }}
				</div>
				{{-- end section button print, excel... --}}
			</div>
		</div>
	</div>
	<!-- </div> -->
</section>


<!-- Edit User Modal -->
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
										<select id="department_id" name="department_id" class="selectize">
											<option value="" disabled selected>Select Department</option>
											@foreach ($allDepartements as $dept)
											<option value="{{ $dept->id }}" {{ old('department_id')==$dept->id ?
												'selected' : '' }}>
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
											<option value="1" {{ old('role_id')==1 ? 'selected' : '' }}>
												Super
												Admin
											</option>
											@endif
											<option value="2" {{ old('role_id')==2 ? 'selected' : '' }}>Admin
											</option>
											<option value="3" {{ old('role_id')==3 ? 'selected' : '' }}>Cashier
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
											type="text" id="fname" name="fname" placeholder="Enter firstname">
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
											type="text" id="lname" name="lname" placeholder="Enter lastname">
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
											type="text" id="ssn-id" name="ssn_id" placeholder="Enter SSN / ID">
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
											type="number" id="phone" name="phone" placeholder="Enter phone number">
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
<!-- ADMIN More Details MODAL  -->
<div class="modal fade" id="adminDetails" tabindex="-1" aria-labelledby="adminModalLabel" aria-hidden="true"
	data-bs-backdrop="static" data-bs-keyboard="false">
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
								<div class="info-value" id="modal-fname-admin">-</div>
							</div>
							<div class="col-md-6 mb-3">
								<div class="info-label">Nom</div>
								<div class="info-value" id="modal-lname-admin">-</div>
							</div>
							<div class="col-md-6 mb-3">
								<div class="info-label">Date de naissance</div>
								<div class="info-value" id="modal-birthday-admin">-</div>
							</div>
							<div class="col-md-6 mb-3">
								<div class="info-label">SSN / ID</div>
								<div class="info-value" id="modal-ssn-admin">-</div>
							</div>
						</div>
					</div>

					<div class="info-section">
						<h6 class="section-title"><i class="bi bi-geo-alt-fill"></i> Coordonnées</h6>
						<div class="row">
							<div class="col-md-6 mb-3">
								<div class="info-label">Téléphone</div>
								<div class="info-value" id="modal-phone-admin">-</div>
							</div>
							<div class="col-md-6 mb-3">
								<div class="info-label">Email</div>
								<div class="info-value" id="modal-email-admin">-</div>
							</div>
							<div class="col-md-12 mb-3">
								<div class="info-label">Adresse</div>
								<div class="info-value" id="modal-address-admin">-</div>
							</div>
							<div class="col-md-4 mb-3">
								<div class="info-label">Ville</div>
								<div class="info-value" id="modal-city-admin">-</div>
							</div>
							<div class="col-md-4 mb-3">
								<div class="info-label">État</div>
								<div class="info-value" id="modal-state-admin">-</div>
							</div>
							<div class="col-md-4 mb-3">
								<div class="info-label">Code Postal</div>
								<div class="info-value" id="modal-zip-admin">-</div>
							</div>
						</div>
					</div>

					<div class="info-section">
						<h6 class="section-title"><i class="bi bi-lock-fill"></i> Informations du Compte</h6>
						<div class="row">
							<div class="col-md-6 mb-3">
								<div class="info-label">Rôle</div>
								<div class="info-value" id="modal-role-detail-admin">-</div>
							</div>
							<div class="col-md-6 mb-3">
								<div class="info-label">Statut du compte</div>
								<div class="info-value">
									<span id="modal-status-badge-admin" class="status-badge">-</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
			</div>
		</div>
	</div>
</div>



<!-- Deleted Users Modal -->
<div class="modal fade" id="showDeletedUser" tabindex="-1" aria-labelledby="showDeletedUserLabel" aria-hidden="true">
	<div class="modal-dialog" style="max-width: 1100px;">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="showDeletedUserLabel">Deleted Users</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<table id="deletedUsersTable" class=" dataTable table table-striped table-bordered dt-responsive nowrap"
					style="width:100%">
					<thead>
						<tr>
							<th
								style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
								Name</th>
							<th
								style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
								First name</th>
							<th
								style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
								Email</th>
							<th
								style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
								Department</th>
							<th
								style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
								Phone</th>
							<th
								style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
								Role</th>
							<th
								style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
								Deletion date</th>
							<th
								style="padding: 0.75rem; border-top: 1px solid #dee2e6; border-bottom: 2px solid #3b3c3d74;">
								Actions</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($deletedUsers as $user)
						<tr>
							<td>{{ $user->employee->lname ?? 'N/A' }}</td>
							<td>{{ $user->employee->fname ?? 'N/A' }}</td>
							<td>{{ $user->email }}</td>
							<td>{{ $user->employee->department->name ?? 'N/A' }}</td>
							<td>{{ $user->employee->phone ?? 'N/A' }}</td>
							<td>{{ $user->role->name }}</td>
							<td>{{ $user->updated_at->format('d/m/Y H:i') }}</td>
							<td>
								<button class="btn btn-restore btn-sm" data-id="{{ $user->id }}">
									<i class="fas fa-undo"></i> Restore
								</button>
							</td>
						</tr>
						@endforeach
					</tbody>
				</table>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
</div>
@endsection

@section('scripts')
<!-- JavaScript Libraries -->
<script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/js/tableFiltre.js') }}"></script>


<!-- DataTables -->
<script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
<script src="{{ asset('assets/js/cdn/selectize.min.js') }}"></script>




<script>
	// -----------  DISPLAY TOASTR MESSAGE -----------
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        // ----------- GET THE DATA FROM THE BUTTON -----------

        document.querySelectorAll('.btn-view-admin').forEach(button => {
            button.addEventListener('click', function() {
                // Récupérer les valeurs depuis les attributs data-*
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

                // Injecter les données dans le modal
                document.getElementById('modal-fname-admin').innerText = fname;
                document.getElementById('modal-lname-admin').innerText = lname;
                document.getElementById('modal-birthday-admin').innerText = birthday;
                document.getElementById('modal-ssn-admin').innerText = ssn;
                document.getElementById('modal-phone-admin').innerText = phone;
                document.getElementById('modal-email-admin').innerText = email;
                document.getElementById('modal-address-admin').innerText = address;
                document.getElementById('modal-city-admin').innerText = city;
                document.getElementById('modal-state-admin').innerText = state;
                document.getElementById('modal-zip-admin').innerText = zip;
                document.getElementById('modal-role-detail-admin').innerText = role;

                // Badge de statut
                const statusBadge = document.getElementById('modal-status-badge-admin');
                statusBadge.innerText = status;
                statusBadge.classList.remove('text-success', 'text-danger');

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
                        'Do you really want to activate this admin?' :
                        'Do you really want to deactivate this admin?';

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

												$(function () {
										if (typeof $.fn.selectize === 'function') {
											const selectizeOptions = typeof options !== 'undefined' ? options : {};
											$(".selectize").selectize(selectizeOptions);
										} else {
											console.error('Selectize library is not loaded.');
										}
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
                        // Redirect to the 'updateStatus' route with admin ID and status as query parameters
                        window.location.href = '{{ route('admin.user.deleteUser') }}?user_id=' +
                            userId;
                    }
                });
            });
        });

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


        // ----------- DELETED USERS TABLE WITH AJAX AND SWEETALERT RESTORE FUNCTIONALITY -----------
        $(document).ready(function() {
            var table;

            // Charger les utilisateurs supprimés via AJAX
            function loadDeletedUsers() {
                $.ajax({
                    url: '{{ route('admin.user.deleted.ajax') }}',
                    type: 'GET',
                    success: function(response) {
                        initDataTable(response);
                    },
                    error: function() {
                        console.error('Erreur lors du chargement des utilisateurs supprimés');
                    }
                });
            }

            function initDataTable(users) {
                // Détruire le DataTable s'il existe déjà
                if ($.fn.DataTable.isDataTable('#deletedUsersTable')) {
                    $('#deletedUsersTable').DataTable().destroy();
                    $('#deletedUsersTable tbody').empty();
                }

                // Remplir le tableau avec les données
                var tbody = $('#deletedUsersTable tbody');
                tbody.empty();

                users.forEach(function(user) {
                    var row = '<tr>' +
                        '<td>' + (user.employee && user.employee.lname ? user.employee.lname : 'N/A') +
                        '</td>' +
                        '<td>' + (user.employee && user.employee.fname ? user.employee.fname : 'N/A') +
                        '</td>' +
                        '<td>' + user.email + '</td>' +
                        '<td>' + (user.employee && user.employee.department ? user.employee.department
                            .name : 'N/A') + '</td>' +
                        '<td>' + (user.employee && user.employee.phone ? user.employee.phone : 'N/A') +
                        '</td>' +
                        '<td>' + (user.role ? user.role.name : 'N/A') + '</td>' +
                        '<td>' + new Date(user.updated_at).toLocaleString('fr-FR') + '</td>' +
                        '<td><button class="btn btn-restore btn-sm" data-id="' + user.id +
                        '"><i class="fas fa-undo"></i> Restaurer</button></td>' +
                        '</tr>';
                    tbody.append(row);
                });

                // Initialiser DataTable
                table = $('#deletedUsersTable').DataTable({
                    responsive: true,
                    dom: 'Bfrtip',
                    buttons: [{
                            extend: 'print',
                            text: '<i class="fas fa-print"></i> Imprimer',
                            className: 'btn btn-secondary'
                        },
                        {
                            extend: 'excelHtml5',
                            text: '<i class="fas fa-file-excel"></i> Excel',
                            className: 'btn btn-success'
                        },
                        {
                            extend: 'pdfHtml5',
                            text: '<i class="fas fa-file-pdf"></i> PDF',
                            className: 'btn btn-danger'
                        }
                    ],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json'
                    },
                    pageLength: 10,
                    lengthMenu: [
                        [5, 10, 25, 50, -1],
                        [5, 10, 25, 50, "Tous"]
                    ]
                });
            }

            // Charger les données lorsque la modal s'ouvre
            $('#showDeletedUser').on('shown.bs.modal', function() {
                loadDeletedUsers();
            });

            // Restaurer un utilisateur avec SweetAlert
            $(document).on('click', '.btn-restore', function() {
                var userId = $(this).data('id');
                var button = $(this);

                Swal.fire({
                    title: 'Confirmation',
                    text: 'Are you sure you want to restore this user? ?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, restore it!',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                           url: '{{ route('admin.user.restoreuser', '') }}/' + userId,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Succès!', response.message, 'success');
                                    // Recharger les données
                                    loadDeletedUsers();
                                } else {
                                    Swal.fire('Erreur!', response.message, 'error');
                                }
                            },
                            error: function() {
                                Swal.fire('Erreur!',
                                    'An error occurred during the restoration.',
                                    'error');
                            }
                        });
                    }
                });
            });

												var table = $('.dataTable').DataTable({
		pagingType: "full_numbers",
		info: false,
		language: {
			paginate: {
				previous: "&laquo;",
				next: "&raquo;"
			}
		},
		lengthChange: false, // Removes "Show 10 entries"
		searching: false,    // Removes the default search bar
		initComplete: function () {
			// Align pagination to the rightemote
			$(this.api().table().container())
				.find('.dataTables_paginate')
				.addClass('d-flex justify-content-end');
		}
	});
        });
</script>
@endsection