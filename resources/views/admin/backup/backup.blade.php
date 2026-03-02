@extends('admin.layouts.app')


@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

    <style>
        .progress {
            background-color: #f0f0f0;
            border-radius: 4px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .progress-bar {
            background-color: #007bff;
            color: white;
            text-align: center;
            line-height: 20px;
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .progress-bar-striped {
            background-image: linear-gradient(45deg,
                    rgba(255, 255, 255, 0.15) 25%,
                    transparent 25%,
                    transparent 50%,
                    rgba(255, 255, 255, 0.15) 50%,
                    rgba(255, 255, 255, 0.15) 75%,
                    transparent 75%,
                    transparent);
            background-size: 1rem 1rem;
        }

        .progress-bar-animated {
            animation: progress-bar-stripes 1s linear infinite;
        }

        @keyframes progress-bar-stripes {
            from {
                background-position: 1rem 0;
            }

            to {
                background-position: 0 0;
            }
        }

        .download-backup-btn {
            transition: all 0.3s ease;
        }

        .download-backup-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .download-backup-btn i {
            margin-right: 5px;
        }

        /* Style pour mobile */
        @media (max-width: 768px) {
            .download-backup-btn span {
                display: none;
            }

            .download-backup-btn i {
                margin-right: 0;
                font-size: 1.2rem;
            }
        }
    </style>
@endsection


@section('content')
    <div class="pagetitle">
        <h1>{{ __('page.Backup') }} </h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">{{ __('page.Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('page.Backup') }}</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->

    <section class="section">
        <div class="row mb-3">
            <div class="col-md-6"></div>
            <div class="col-md-6 text-end">
                <form action="{{ route('admin.backup.create') }}" method="get" style="display: inline;">
                    <button id="backupButton" class="btn btn-primary">
                        {{ __('page.Backup') }} <i class="bi bi-cloud-upload"></i>
                    </button>
                </form>
                <button class="btn btn-success" data-bs-toggle="modal"
                    data-bs-target="#restoreBackup">{{ __('page.Restore') }} <i class="bi bi-cloud-download"></i></button>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('page.Last Backups') }}</h5>
                        {{-- section button print, excel... --}}
                        <div class="mb-2 d-flex justify-content-between align-items-start">
                            <div class="col-md-4" id="buttonsContainer"></div>
                            <div class="col-md-5" id="searchContainer"></div>
                        </div>
                        {{-- end section button print, excel... --}}
                        <table id="table" class="table table-striped table-bordered dt-responsive nowrap"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th>{{ __('page.Backup Name') }}</th>
                                    <th>{{ __('page.Created Date') }}</th>
                                    <th>{{ __('page.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($allBackup as $backup)
                                    <tr class="backup-row" data-id="{{ $backup->id }}"
                                        data-name="{{ $backup->backup_name }}" style="cursor: context-menu;">
                                        <td>{{ $backup->backup_name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($backup->created_at)->format('d M Y h:i:s A') }}</td>
                                        <td>
                                            <button class="btn btn-primary edit-btn bi bi-download download-backup-btn"
                                                data-id="{{ $backup->id }}" data-name="{{ $backup->backup_name }}"
                                                title="Download backup">
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </section>

    
       <!-- Restore Database Modal HTML -->
<div class="modal fade" id="restoreBackup" tabindex="-1" aria-labelledby="restoreBackupLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">

    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            
            <!-- Modal Header avec design moderne -->
            <div class="modal-header border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px 25px;">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-white p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-database" style="color: #667eea; font-size: 18px;"></i>
                    </div>
                    <div>
                        <h1 class="modal-title fs-5 fw-bold text-white" id="restoreBackupLabel">Restaurer la Base de Données</h1>
                        <p class="text-white-50 small mb-0">Sélectionnez un fichier de sauvegarde</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('admin.backup.restore') }}" method="post" enctype="multipart/form-data"
                @submit.prevent="handleSubmit">
                @csrf
                
                <div class="modal-body" style="padding: 25px;">
                    <!-- Zone de dépôt de fichier moderne -->
                    <div class="mb-4">
                        <label for="restoreFile" class="form-label fw-semibold text-secondary mb-2">
                            <i class="fas fa-file-archive me-2"></i>Fichier de sauvegarde <span class="text-danger">*</span>
                        </label>
                        
                        <!-- Design moderne pour l'upload -->
                        <div class="file-upload-area" style="border: 2px dashed #cbd5e0; border-radius: 12px; padding: 30px 20px; 
                            text-align: center; background: #f8fafc; transition: all 0.3s ease; cursor: pointer;"
                            onmouseover="this.style.borderColor='#667eea'; this.style.background='#f0f4ff'"
                            onmouseout="this.style.borderColor='#cbd5e0'; this.style.background='#f8fafc'"
                            onclick="document.getElementById('restoreFile').click()">
                            
                            <div class="upload-icon mb-3">
                                <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #667eea;"></i>
                            </div>
                            
                            <h6 class="fw-semibold mb-2">Cliquez ou glissez-déposez votre fichier</h6>
                            <p class="text-muted small mb-0">Formats supportés: .sql</p>
                            
                            <input type="file" id="restoreFile" name="restoreFile" class="d-none" 
                                accept=".sql," required
                                onchange="updateFileName(this)">
                        </div>
                        
                        <!-- Affichage du nom du fichier sélectionné -->
                        <div id="selectedFileName" class="mt-2 small text-success d-none">
                            <i class="fas fa-check-circle me-1"></i>
                            <span></span>
                        </div>
                        
                        <!-- Message d'erreur -->
                        <small id="restoreFileCheckout" class="text-danger d-block mt-2"></small>
                        
                        
                    </div>

                    <!-- Alertes d'avertissement -->
                    <div class="alert alert-warning d-flex align-items-center" role="alert" 
                        style="background-color: #fff3cd; border: none; border-radius: 10px; padding: 15px;">
                        <i class="fas fa-exclamation-triangle fa-2x me-3" style="color: #856404;"></i>
                        <div>
                            <strong class="d-block mb-1">Attention !</strong>
                            <p class="mb-0 small">La restauration effacera toutes les données existantes. 
                            Assurez-vous d'avoir une sauvegarde avant de continuer.</p>
                        </div>
                    </div>

                    <!-- Conseils de sécurité -->
                    <div class="mt-3 p-3 bg-light rounded-3" style="background: #f8f9fa; border-radius: 10px;">
                        <h6 class="fw-semibold mb-2"><i class="fas fa-shield-alt me-2 text-primary"></i>Recommandations :</h6>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Vérifiez que le fichier de sauvegarde n'est pas corrompu</li>
                            <li>Assurez-vous que personne n'utilise la base de données</li>
                            <li>La restauration peut prendre quelques minutes</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Modal Footer avec actions -->
                <div class="modal-footer border-0" style="background: #f8fafc; padding: 20px 25px;">
                    <button type="button" class="btn btn-light px-4 py-2" data-bs-dismiss="modal"
                        style="border-radius: 10px; font-weight: 500; border: 1px solid #dee2e6;">
                        <i class="fas fa-times me-2"></i>Annuler
                    </button>
                    <button type="submit" class="btn px-4 py-2" 
                        style="border-radius: 10px; font-weight: 500; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                        border: none; color: white; transition: transform 0.2s;"
                        onmouseover="this.style.transform='scale(1.02)'"
                        onmouseout="this.style.transform='scale(1)'">
                        <i class="fas fa-sync-alt me-2"></i>Restaurer la base
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
    @endsection

    @section('scripts')
        <!-- JavaScript Libraries -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script src="{{ asset('assets/js/dataTablesCustom.js') }}"></script>
        <script src="{{ asset('assets/js/tableSort.js') }}"></script>
        <script>
            // Show the toastr
            @if (session('success'))
                toastr.success('{{ session('success') }}');
            @endif

            @if (session('error'))
                toastr.error('{{ session('error') }}');
            @endif



            //prevent the modal to dismiss once it found error in the request
            $(document).ready(function() {
                $('#restoreBackup').on('submit', 'form', function(e) {
                    e.preventDefault(); // Prevent default form submission

                    const formData = new FormData(this); // Get form data including files

                    $.ajax({
                        url: "{{ route('admin.backup.restore') }}", // Form action URL
                        method: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            toastr.success('Backup restored successfully');
                            location.reload();
                            // Handle successful form submission (e.g., close modal, display success message)
                            $('#restoreBackup').modal('hide');
                        },
                        error: function(xhr, status, error) {
                            let errorMessage = "An error occurred.";
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                const errors = xhr.responseJSON.errors;
                                errorMessage = '';
                                for (const field in errors) {
                                    errorMessage += `<h6>${errors[field][0]}</h6>`;
                                }
                            } else {
                                // If the error response doesn't contain a specific JSON structure, just display the error message
                                errorMessage = xhr.responseText;
                            }
                            console.log(errorMessage);

                            $('#restoreFileCheckout').html(errorMessage);
                        }
                    });
                });
            });

            $(document).ready(function() {
                $('#backupButton').click(function(e) {
                    e.preventDefault();

                    let progress = 0;
                    let interval;

                    // Afficher une alerte avec barre de progression personnalisée
                    Swal.fire({
                        title: 'Création du backup en cours...',
                        html: `
                <div style="margin-top: 20px;">
                    <div class="progress" style="height: 20px;">
                        <div id="backup-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" 
                             role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                            0%
                        </div>
                    </div>
                    <div id="backup-status" style="margin-top: 10px;">
                        Initialisation...
                    </div>
                </div>
            `,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            // Simuler la progression
                            interval = setInterval(() => {
                                if (progress < 90) {
                                    progress += Math.random() * 10;
                                    if (progress > 90) progress = 90;

                                    $('#backup-progress-bar').css('width', progress + '%');
                                    $('#backup-progress-bar').text(Math.round(progress) +
                                        '%');

                                    if (progress < 30) {
                                        $('#backup-status').text(
                                            'Récupération des tables...');
                                    } else if (progress < 60) {
                                        $('#backup-status').text(
                                            'Exportation des structures...');
                                    } else {
                                        $('#backup-status').text(
                                            'Exportation des données...');
                                    }
                                }
                            }, 500);
                        }
                    });

                    // Requête AJAX
                    $.ajax({
                        url: "{{ route('admin.backup.create') }}",
                        method: 'GET',
                        xhrFields: {
                            responseType: 'blob'
                        },
                        success: function(response, status, xhr) {
                            clearInterval(interval);

                            // Mettre à 100%
                            $('#backup-progress-bar').css('width', '100%');
                            $('#backup-progress-bar').text('100%');
                            $('#backup-status').text('Finalisation...');

                            setTimeout(() => {
                                Swal.close();

                                // Télécharger le fichier
                                var filename = "backup_" + new Date().getTime() + ".sql";
                                var disposition = xhr.getResponseHeader(
                                    'Content-Disposition');
                                if (disposition && disposition.indexOf('attachment') !== -
                                    1) {
                                    var matches = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/
                                        .exec(disposition);
                                    if (matches != null && matches[1]) {
                                        filename = matches[1].replace(/['"]/g, '');
                                    }
                                }

                                var blob = new Blob([response], {
                                    type: 'application/sql'
                                });
                                var link = document.createElement('a');
                                link.href = window.URL.createObjectURL(blob);
                                link.download = filename;
                                link.click();

                                // Message de succès
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Succès!',
                                    text: 'Backup créé avec succès!',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.reload();
                                });

                            }, 500);
                        },
                        error: function(xhr, status, error) {
                            clearInterval(interval);
                            Swal.close();

                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur!',
                                text: 'Échec de la création du backup'
                            });
                        }
                    });
                });
            });


            // DELETE BACKUP - Context menu (right click)
            $(document).ready(function() {
                $('.backup-row').on('contextmenu', function(e) {
                    e.preventDefault();
                    const backupId = $(this).data('id');
                    const backupName = $(this).data('name');

                    Swal.fire({
                        title: 'Delete Confirmation',
                        html: `
                <div style="text-align: left;">
                    <p>Are you sure you want to delete this backup?</p>
                    <p><strong>File:</strong> ${backupName}</p>
                    <p style="color: #dc3545; margin-top: 10px;">
                        <i class="fas fa-exclamation-triangle"></i> 
                        This action cannot be undone!
                    </p>
                </div>
            `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete',
                        cancelButtonText: 'Cancel',
                        reverseButtons: false // 'false' met le bouton "Yes, delete" à gauche
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show progress notification
                            toastr.info('Deleting backup...');

                            $.ajax({
                                url: '{{ route('admin.backup.delete', ':id') }}'.replace(':id',
                                    backupId),
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    if (response.success) {
                                        toastr.success(response.success);

                                        // Animation to remove the row
                                        $(`tr[data-id="${backupId}"]`).fadeOut(500,
                                            function() {
                                                $(this).remove();

                                                // Reload page after 1 second to update the table
                                                setTimeout(function() {
                                                    location.reload();
                                                }, 1000);
                                            });
                                    }
                                },
                                error: function(xhr) {
                                    if (xhr.responseJSON && xhr.responseJSON.error) {
                                        toastr.error(xhr.responseJSON.error);
                                    } else {
                                        toastr.error('Error deleting backup');
                                    }
                                }
                            });
                        }
                    });
                });

                // Optional: Add visual effect to indicate right-click is available
                $('.backup-row').hover(
                    function() {
                        $(this).css('background-color', '#f8f9fa');
                    },
                    function() {
                        $(this).css('background-color', '');
                    }
                );
            });


            // DOWNLOAD BACKUP - Download button
            $(document).ready(function() {
                $('.download-backup-btn').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation(); // Empêcher le déclenchement du clic droit
                    const backupId = $(this).data('id');
                    const backupName = $(this).data('name');

                    // Afficher une notification de progression
                    toastr.info('Préparation du téléchargement: ' + backupName);

                    // Afficher une alerte de progression avec SweetAlert
                    Swal.fire({
                        title: 'Downloading backup...',
                        html: `
                <div style="margin-top: 20px;">
                    <p><strong>File:</strong> ${backupName}</p>
                    <div class="progress" style="height: 20px;">
                        <div id="download-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" 
                             role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                            0%
                        </div>
                    </div>
                    <div id="download-status" style="margin-top: 10px;">
                        Initializing download...
                    </div>
                </div>
            `,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            // Simuler la progression
                            let progress = 0;
                            const interval = setInterval(() => {
                                if (progress < 90) {
                                    progress += Math.random() * 15;
                                    if (progress > 90) progress = 90;

                                    $('#download-progress-bar').css('width', progress +
                                    '%');
                                    $('#download-progress-bar').text(Math.round(progress) +
                                        '%');

                                    if (progress < 30) {
                                        $('#download-status').text('Preparing file...');
                                    } else if (progress < 60) {
                                        $('#download-status').text(
                                        'Reading backup data...');
                                    } else {
                                        $('#download-status').text(
                                        'Finalizing download...');
                                    }
                                }
                            }, 300);

                            // Effectuer la requête AJAX pour télécharger le fichier
                            $.ajax({
                                url: '{{ route('admin.backup.download', ':id') }}'.replace(
                                    ':id', backupId),
                                method: 'GET',
                                xhrFields: {
                                    responseType: 'blob'
                                },
                                success: function(response, status, xhr) {
                                    clearInterval(interval);

                                    // Mettre à 100%
                                    $('#download-progress-bar').css('width', '100%');
                                    $('#download-progress-bar').text('100%');
                                    $('#download-status').text('Download complete!');

                                    setTimeout(() => {
                                        Swal.close();

                                        // Télécharger le fichier
                                        var filename = backupName;
                                        var disposition = xhr.getResponseHeader(
                                            'Content-Disposition');
                                        if (disposition && disposition.indexOf(
                                                'attachment') !== -1) {
                                            var matches =
                                                /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/
                                                .exec(disposition);
                                            if (matches != null && matches[1]) {
                                                filename = matches[1].replace(
                                                    /['"]/g, '');
                                            }
                                        }

                                        var blob = new Blob([response], {
                                            type: 'application/sql'
                                        });
                                        var link = document.createElement('a');
                                        link.href = window.URL.createObjectURL(
                                            blob);
                                        link.download = filename;
                                        link.click();

                                        // Message de succès
                                        toastr.success(
                                            'Backup downloaded successfully: ' +
                                            filename);

                                    }, 500);
                                },
                                error: function(xhr, status, error) {
                                    clearInterval(interval);
                                    Swal.close();

                                    let errorMsg = 'Error downloading backup';
                                    if (xhr.responseJSON && xhr.responseJSON.error) {
                                        errorMsg = xhr.responseJSON.error;
                                    }

                                    toastr.error(errorMsg);

                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Download Failed',
                                        text: errorMsg
                                    });
                                }
                            });
                        }
                    });
                });
            });
        </script>
    @endsection
