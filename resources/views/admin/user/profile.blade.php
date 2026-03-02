@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Lato', sans-serif;
        }

        /* Style pour les icônes de visibilité du mot de passe */
        .toggle-password {
            cursor: pointer;
            background-color: #fff;
            border-left: 0;
        }

        .toggle-password:hover {
            background-color: #f8f9fa;
        }

        /* Style pour l'icône quand le mot de passe est visible */
        .password-visible .bi-eye-slash::before {
            content: "\f33e";
            /* Code de l'icône "œil" */
        }
    </style>
@endsection

@section('content')
    <div class="pagetitle">
        <h1>Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->
    <!-- resources/views/admin/user/profile.blade.php -->

    <section class="section profile">
        <div class="row">
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                        <img src="{{ asset('assets/img/male.png') }}" alt="Profile" class="rounded-circle">
                        <h2>{{ $user->employee->fname }} {{ $user->employee->lname }}</h2>
                        <h3>
                            @if ($user->role_id == 1)
                                Super Admin
                            @elseif($user->role_id == 2)
                                Admin
                            @else
                                Cashier
                            @endif
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body pt-3">
                        <!-- Bordered Tabs -->
                        <ul class="nav nav-tabs nav-tabs-bordered">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab"
                                    data-bs-target="#profile-overview">Details</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit
                                    Profile</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab"
                                    data-bs-target="#profile-change-password">Change Password</button>
                            </li>
                        </ul>

                        <div class="tab-content pt-2">
                            <!-- Overview Tab -->
                            <div class="tab-pane fade show active profile-overview" id="profile-overview">
                                <h5 class="card-title">Profile Details</h5>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Full Name</div>
                                    <div class="col-lg-9 col-md-8">{{ $user->employee->fname }} {{ $user->employee->mname }}
                                        {{ $user->employee->lname }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Username</div>
                                    <div class="col-lg-9 col-md-8">{{ $user->role->name }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Email</div>
                                    <div class="col-lg-9 col-md-8">{{ $user->email }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Phone</div>
                                    <div class="col-lg-9 col-md-8">{{ $user->employee->phone }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Address</div>
                                    <div class="col-lg-9 col-md-8">{{ $user->employee->address }},
                                        {{ $user->employee->city }}, {{ $user->employee->state }}
                                        {{ $user->employee->zip_code }}</div>
                                </div>
                            </div>

                            <!-- Edit Profile Tab -->
                            <div class="tab-pane fade profile-edit pt-3" id="profile-edit">
                                <form id="profileForm">
                                    @csrf
                                    <div class="row mb-3">
                                        <label for="name" class="col-md-4 col-lg-3 col-form-label">Username</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="name" type="text" class="form-control" id="name"
                                                value="{{ $user->role->name }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="email" type="email" class="form-control" id="email"
                                                value="{{ $user->email }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fname" class="col-md-4 col-lg-3 col-form-label">First Name</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="fname" type="text" class="form-control" id="fname"
                                                value="{{ $user->employee->fname }}">
                                        </div>
                                    </div>

                                    

                                    <div class="row mb-3">
                                        <label for="lname" class="col-md-4 col-lg-3 col-form-label">Last Name</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="lname" type="text" class="form-control" id="lname"
                                                value="{{ $user->employee->lname }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="phone" class="col-md-4 col-lg-3 col-form-label">Phone</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="phone" type="text" class="form-control" id="phone"
                                                value="{{ $user->employee->phone }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="address" class="col-md-4 col-lg-3 col-form-label">Address</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="address" type="text" class="form-control" id="address"
                                                value="{{ $user->employee->address }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="city" class="col-md-4 col-lg-3 col-form-label">City</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="city" type="text" class="form-control" id="city"
                                                value="{{ $user->employee->city }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="state" class="col-md-4 col-lg-3 col-form-label">State</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="state" type="text" class="form-control" id="state"
                                                value="{{ $user->employee->state }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="zip_code" class="col-md-4 col-lg-3 col-form-label">Zip Code</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="zip_code" type="text" class="form-control" id="zip_code"
                                                value="{{ $user->employee->zip_code }}">
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Change Password Tab -->
                            <div class="tab-pane fade pt-3" id="profile-change-password">
                                <form id="passwordForm">
                                    @csrf
                                    <div class="row mb-3">
                                        <label for="current_password" class="col-md-4 col-lg-3 col-form-label">Current
                                            Password</label>
                                        <div class="col-md-8 col-lg-9 input-group">
                                            <input name="current_password" type="password" class="form-control"
                                                id="current_password">
                                            <span class="input-group-text toggle-password"
                                                data-target="#current_password">
                                                <i class="bi bi-eye-slash"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="new_password" class="col-md-4 col-lg-3 col-form-label">New
                                            Password</label>
                                        <div class="col-md-8 col-lg-9 input-group">
                                            <input name="new_password" type="password" class="form-control"
                                                id="new_password">
                                            <span class="input-group-text toggle-password" data-target="#new_password">
                                                <i class="bi bi-eye-slash"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="new_password_confirmation"
                                            class="col-md-4 col-lg-3 col-form-label">Confirm New Password</label>
                                        <div class="col-md-8 col-lg-9 input-group">
                                            <input name="new_password_confirmation" type="password" class="form-control"
                                                id="new_password_confirmation">
                                            <span class="input-group-text toggle-password"
                                                data-target="#new_password_confirmation">
                                                <i class="bi bi-eye-slash"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Change Password</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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

        $(document).ready(function() {
            // Gérer la soumission du formulaire de profil
            $('#profileForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: "{{ route('admin.user.updateProfile') }}",
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            // Recharger la page pour voir les modifications
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        }
                    },
                    error: function(xhr) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            toastr.error(value);
                        });
                    }
                });
            });

            // Gérer la soumission du formulaire de changement de mot de passe
            $('#passwordForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: "{{ route('admin.user.updatePassword') }}",
                    method: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json', // S'assurer que la réponse est traitée comme JSON
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#passwordForm')[0].reset();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            // Gestion des erreurs de validation
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                toastr.error(value[0]);
                            });
                        } else {
                            // Erreur serveur générale
                            toastr.error(
                                'Une erreur est survenue lors de la mise à jour du mot de passe.'
                                );
                        }
                    }
                });
            });
        });

        $(document).ready(function() {
            // Gérer le basculement de visibilité des mots de passe
            $('.toggle-password').on('click', function() {
                const target = $(this).data('target');
                const input = $(target);
                const icon = $(this).find('i');

                // Basculer le type de l'input
                const type = input.attr('type') === 'password' ? 'text' : 'password';
                input.attr('type', type);

                // Basculer l'icône
                icon.toggleClass('bi-eye-slash bi-eye');

                // Optionnel: ajouter/supprimer une classe au parent pour le style
                $(this).toggleClass('password-visible');
            });

            // Le reste de votre code AJAX...
        });
    </script>
@endsection
