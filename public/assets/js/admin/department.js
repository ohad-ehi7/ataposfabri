// ------------- SHOW MODAL TO EDIT `Department` (on double clicked on the html row) -
$(document).ready(() => {
    $(document).on('dblclick', '.tb-row', function () {
        // Récupération des données du département
        const deptId = $(this).data('id');
        const deptName = $(this).data('name');
        const description = $(this).data('description');

        // Injection dans le formulaire d'édition
        $('#edit_id').val(deptId);
        $('#edit_name').val(deptName);
        $('#edit_description').val(description);

        // Affichage du modal
        $('#departmentEdit').modal('show');
    });

    // ------------- FUNCTION TO DELETE DEPARTMENT ON RIGHT CLICK -
    $(".tb-row").on('contextmenu', function (e) {
        e.preventDefault();
        const deptId = $(this).data('id');

        Swal.fire({
            title: 'Confirmation',
            text: 'Voulez-vous vraiment supprimer ce département ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: deleteDeptUrl.replace(':id', deptId),
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function () {
                        toastr.success('Département supprimé avec succès');
                        location.reload();
                    },
                    error: function () {
                        toastr.error('Erreur lors de la suppression');
                    }
                });
            }
        });
    });

    var table = $('.dataTable').DataTable({
        pageLength: 100,
        pagingType: "full_numbers",
        info: false,
        language: {
            paginate: {
                previous: "&laquo;",
                next: "&raquo;"
            },
            search: "_INPUT_",
            searchPlaceholder: "Rechercher...",
            lengthMenu: "Afficher _MENU_ entrées",
            zeroRecords: "Aucun enregistrement correspondant trouvé",
            emptyTable: "Aucune donnée disponible dans le tableau"
        },
        lengthChange: false,
        order: [[3, 'desc']], // Tri par défaut sur la 4ème colonne (index 3) en ordre décroissant
        columnDefs: [
            {
                targets: 3, // Cible la colonne des dates (index 3)
                type: 'date-eu', // Utilise le type de date européen comme base
                render: function (data, type, row) {
                    // Pour l'affichage, on garde le format original
                    if (type === 'display' || type === 'filter') {
                        return data;
                    }

                    // Pour le tri, on convertit en format ISO
                    // Conversion du format "d F Y - h:i A" en format ISO
                    const months = {
                        'January': '01', 'February': '02', 'March': '03', 'April': '04',
                        'May': '05', 'June': '06', 'July': '07', 'August': '08',
                        'September': '09', 'October': '10', 'November': '11', 'December': '12',
                        'janvier': '01', 'février': '02', 'mars': '03', 'avril': '04',
                        'mai': '05', 'juin': '06', 'juillet': '07', 'août': '08',
                        'septembre': '09', 'octobre': '10', 'novembre': '11', 'décembre': '12'
                    };

                    try {
                        const parts = data.split(' - ');
                        const datePart = parts[0].split(' ');
                        const timePart = parts[1].split(' ');

                        const day = datePart[0].padStart(2, '0');
                        const month = months[datePart[1]];
                        const year = datePart[2];

                        const timeComponents = timePart[0].split(':');
                        let hours = parseInt(timeComponents[0]);
                        const minutes = timeComponents[1];

                        if (timePart[1] === 'PM' && hours < 12) hours += 12;
                        if (timePart[1] === 'AM' && hours === 12) hours = 0;

                        return `${year}-${month}-${day}T${hours.toString().padStart(2, '0')}:${minutes}:00`;
                    } catch (e) {
                        return data; // En cas d'erreur, retourne la valeur originale
                    }
                }
            }
        ],
        initComplete: function () {
            // Aligne la pagination à droite
            $(this.api().table().container())
                .find('.dataTables_paginate')
                .addClass('d-flex justify-content-end');

            // Déplace le champ de recherche dans notre conteneur personnalisé
            $('.dataTables_filter').appendTo('#searchContainer');

            // Cache le label "Search:"
            $('.dataTables_filter label').contents().filter(function () {
                return this.nodeType === 3; // Text nodes
            }).remove();

            // Ajoute une classe pour le style
            $('.dataTables_filter input').addClass('form-control');

            // Réinitialise le padding du champ de recherche
            $('.dataTables_filter input').css('padding-left', '');
        }
    });

});

// ------------- PREVENT MODAL CLOSE WHEN FORM ERRORS OCCUR (Add Department) -
$(document).ready(function () {
    $('#departmentAddForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        const formData = form.serialize();

        // Nettoyer les anciennes erreurs
        form.find('small.text-danger').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            success: function (response) {
                toastr.success('Département ajouté avec succès');
                $('#departmentAdd').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-${field}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('Une erreur est survenue, réessayez.');
                }
            }
        });
    });


    // ------------- PREVENT MODAL CLOSE WHEN FORM ERRORS OCCUR (Edit Department) -

    $('#departmentEditForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        const formData = form.serialize();

        // Effacer uniquement les erreurs de l'edit form
        form.find('small[id^="error-update"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            success: function (response) {
                toastr.success('Département modifié avec succès');
                $('#departmentEdit').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-update-${field}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('Une erreur est survenue, réessayez.');
                }
            }
        });
    });
});


