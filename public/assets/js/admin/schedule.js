$(document).ready(function () {
    // ==================== CONFIGURATION AJAX POUR CSRF TOKEN ====================
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // ==================== VARIABLES GLOBALES ====================
    window.addMultiSelect = null;
    window.editMultiSelect = null;

    // ==================== INITIALISATION DES MULTI-SELECTS ====================
    function initAddMultiSelect() {
        const selectElement = document.getElementById('shift_days');
        if (selectElement && !window.addMultiSelect) {
            window.addMultiSelect = new MultiSelectTag('shift_days', {
                placeholder: 'Select days...',
                search: true,
                tagColor: '#007bff'
            });
        }
    }

    function initEditMultiSelect() {
        const selectElement = document.getElementById('edit_shift_days');
        if (selectElement && !window.editMultiSelect) {
            window.editMultiSelect = new MultiSelectTag('edit_shift_days', {
                placeholder: 'Select days...',
                search: true,
                tagColor: '#007bff'
            });
        }
    }

    initAddMultiSelect();

    // ==================== GESTION DU FORMULAIRE D'AJOUT ====================
    $('#addScheduleForm').on('submit', function (e) {
        e.preventDefault();

        const form = $(this);
        const formData = form.serialize();
        const url = form.attr('action');
        const submitBtn = form.find('button[type="submit"]');

        // Effacer les erreurs précédentes
        form.find('small[id^="error-add"]').text('');

        // Vérification côté client
        const employeeId = $('select[name="employee_id"]').val();
        const shiftDays = $('select[name="shift_days[]"]').val();
        const shiftId = $('select[name="shift_id"]').val();

        if (!employeeId || !shiftDays || !shiftId) {
            toastr.error('Please fill all required fields');
            return;
        }

        // Afficher le loader
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        submitBtn.prop('disabled', true);

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    toastr.success('Schedule added successfully');
                    
                    // Fermer le modal
                    $('#setSchedule').modal('hide');
                    
                    // Réinitialiser le formulaire
                    form[0].reset();
                    
                    // Recharger la page
                    setTimeout(() => {
                        location.reload();
                    }, 800);
                } else {
                    // Afficher les erreurs spécifiques si elles existent
                    if (response.errors) {
                        for (const field in response.errors) {
                            $(`#error-add-${field}`).text(response.errors[field][0]);
                        }
                    } else {
                        toastr.error(response.message || 'Failed to add schedule');
                    }
                    
                    // Réactiver le bouton
                    submitBtn.html('Save');
                    submitBtn.prop('disabled', false);
                }
            },
            error: function (xhr, status, error) {
                // Réactiver le bouton
                submitBtn.html('Save');
                submitBtn.prop('disabled', false);

                // Afficher les erreurs de validation
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        // Map field names to match HTML IDs if needed
                        const fieldName = field.replace('shift_days.', 'shift_days'); // Si Laravel retourne shift_days.0, shift_days.1 etc.
                        $(`#error-add-${fieldName}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('Server error. Please try again later.');
                }

                // Faire défiler vers le haut du modal pour voir les erreurs
                $('.modal-body').scrollTop(0);
            }
        });
    });

    // ==================== GESTION DU MODAL D'ÉDITION ====================
    $(document).on('click', '.editScheduleButton', function () {
        const scheduleId = $(this).data('scheduleid');
        const employeeId = $(this).data('employeeid');
        const shiftDays = $(this).data('shiftday');
        const shiftId = $(this).data('shiftid');

        // Remplir les champs
        $('#edit_schedule_id').val(scheduleId);
        $('#edit_employee_id').val(employeeId);
        $('#edit_shift_id').val(shiftId);

        // Effacer les erreurs précédentes
        $('#editScheduleForm').find('small[id^="error-update"]').text('');

        // Convertir la chaîne de jours en tableau
        let daysArray = [];
        if (shiftDays && shiftDays.trim() !== '' && shiftDays !== 'N/A') {
            daysArray = shiftDays.split(',').map(day => day.trim());
        }

        // Gérer le multi-select pour les jours
        const selectElement = document.getElementById('edit_shift_days');
        
        // Détruire l'instance existante du multi-select
        if (window.editMultiSelect) {
            window.editMultiSelect.destroy();
            window.editMultiSelect = null;
        }

        // Désélectionner toutes les options d'abord
        if (selectElement) {
            Array.from(selectElement.options).forEach(option => {
                option.selected = false;
            });

            // Sélectionner les options correspondantes
            daysArray.forEach(day => {
                const option = Array.from(selectElement.options).find(opt => opt.value.trim() === day.trim());
                if (option) {
                    option.selected = true;
                }
            });

            // Recréer le multi-select avec les nouvelles valeurs
            window.editMultiSelect = new MultiSelectTag('edit_shift_days', {
                placeholder: 'Select days...',
                search: true,
                tagColor: '#007bff'
            });
        }
    });

    // ==================== GESTION DU FORMULAIRE D'ÉDITION ====================
    $('#editScheduleForm').on('submit', function (e) {
        e.preventDefault();

        const form = $(this);
        const formData = form.serialize();
        const url = form.attr('action');
        const submitBtn = form.find('button[type="submit"]');

        // Effacer les erreurs précédentes
        form.find('small[id^="error-update"]').text('');

        // Vérification côté client
        const employeeId = $('#edit_employee_id').val();
        const shiftDays = $('#edit_shift_days').val();
        const shiftId = $('#edit_shift_id').val();

        if (!employeeId || !shiftDays || !shiftId) {
            toastr.error('Please fill all required fields');
            return;
        }

        // Afficher le loader
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Updating...');
        submitBtn.prop('disabled', true);

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    toastr.success('Schedule updated successfully');

                    // Fermer le modal
                    $('#updateSchedule').modal('hide');

                    // Recharger la page
                    setTimeout(() => {
                        location.reload();
                    }, 800);
                } else {
                    // Afficher les erreurs
                    if (response.errors) {
                        for (const field in response.errors) {
                            $(`#error-update-${field}`).text(response.errors[field][0]);
                        }
                    } else {
                        toastr.error(response.message || 'Failed to update schedule');
                    }
                    
                    // Réactiver le bouton
                    submitBtn.html('Update');
                    submitBtn.prop('disabled', false);
                }
            },
            error: function (xhr) {
                // Réactiver le bouton
                submitBtn.html('Update');
                submitBtn.prop('disabled', false);

                // Afficher les erreurs
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        // Map field names to match HTML IDs if needed
                        const fieldName = field.replace('shift_days.', 'shift_days');
                        $(`#error-update-${fieldName}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('An unexpected error occurred.');
                }

                // Faire défiler vers le haut du modal pour voir les erreurs
                $('.modal-body').scrollTop(0);
            }
        });
    });

    // ==================== GESTION DE LA SUPPRESSION ====================

    $(document).on('click', '.del-schedule', function () {
        let scheduleId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This schedule will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {
                // Afficher un loader pendant la suppression
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Utiliser DELETE avec l'ID dans le body de la requête
                $.ajax({
                    url: deleteScheduleUrl,
                    type: "DELETE",
                    data: {
                        schedule_id: scheduleId
                    },
                    success: function (response) {
                        Swal.close();
                        if (response.success) {
                            toastr.success(response.message);
                            // Rafraîchir la page après 1 seconde
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        } else {
                            toastr.error(response.message || 'Failed to delete schedule');
                        }
                    },
                    error: function (xhr) {
                        Swal.close();
                        if (xhr.status === 404) {
                            toastr.error('Schedule not found');
                        } else if (xhr.status === 500) {
                            toastr.error('Server error. Please try again later.');
                        } else if (xhr.status === 419) {
                            toastr.error('Your session has expired. Please refresh the page.');
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            toastr.error('Failed to delete schedule');
                        }
                    }
                });
            }
        });
    });

    // ==================== RÉINITIALISATION DES MODALS ====================
    $('#setSchedule').on('hidden.bs.modal', function () {
        // Réinitialiser le formulaire
        $('#addScheduleForm')[0].reset();
        
        // Effacer les erreurs
        $('#addScheduleForm').find('small[id^="error-add"]').text('');
        
        // Réinitialiser le multi-select
        if (window.addMultiSelect) {
            window.addMultiSelect.destroy();
            window.addMultiSelect = null;
            initAddMultiSelect();
        }

        // Réactiver le bouton
        $('#addScheduleForm').find('button[type="submit"]').html('Save');
        $('#addScheduleForm').find('button[type="submit"]').prop('disabled', false);
    });

    $('#setSchedule').on('shown.bs.modal', function () {
        initAddMultiSelect();
    });

    $('#updateSchedule').on('hidden.bs.modal', function () {
        // Détruire l'instance du multi-select
        if (window.editMultiSelect) {
            window.editMultiSelect.destroy();
            window.editMultiSelect = null;
        }

        // Effacer les erreurs
        $('#editScheduleForm').find('small[id^="error-update"]').text('');
        
        // Réactiver le bouton
        $('#editScheduleForm').find('button[type="submit"]').html('Update');
        $('#editScheduleForm').find('button[type="submit"]').prop('disabled', false);
    });

    $('#updateSchedule').on('shown.bs.modal', function () {
        initEditMultiSelect();
    });

    // ==================== AJOUTER UN META TAG CSRF ====================
    if (!$('meta[name="csrf-token"]').length) {
        $('head').append('<meta name="csrf-token" content="{{ csrf_token() }}">');
    }
});