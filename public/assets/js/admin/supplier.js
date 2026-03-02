
// ------------- SHOW MODAL TO EDIT SUPPLIER -------------
$(document).on('click', '.btn-edit', function () {
    let id = $(this).data('id');
    let fullname = $(this).data('fullname');
    let phone = $(this).data('phone');
    let email = $(this).data('email');
    let address = $(this).data('address');
    let about = $(this).data('about');

    // Remplir le formulaire
    $('#supplierId').val(id);
    $('#fullname').val(fullname);
    $('#phone').val(phone);
    $('#email').val(email);
    $('#address').val(address);
    $('#about').val(about);

    console.log("✅ ID fournisseur chargé:", id);
});


// ---------- EDIT SUPPLIER ----------
$(document).ready(function () {
    $('#supplierEdit form').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();

        // Reset previous errors
        $(this).find('small.text-danger').html('');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            success: function (response) {
                toastr.success('Supplier updated successfully');
                $('#supplierEdit').modal('hide');

                // Recharger la page après un délai
                setTimeout(function () {
                    location.reload();
                }, 1000);
            },
            error: function (error) {
                if (error.status === 422) {
                    const errors = error.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-update-${field}`).html(errors[field][0]);
                    }
                } else {
                    toastr.error('Error while updating supplier');
                }
            }
        });
    });

    // Reset form when modal is closed
    $('#supplierEdit').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
        $(this).find('small.text-danger').html('');
    });
});



// ------------- PREVENT THE MODAL TO DISMISS ONCE IT FOUND ERROR IN THE REQUEST WHEN ADDING A NEW SUPPLIER
$(document).ready(function () {
    // ---------- ADD SUPPLIER ----------
    $('#supplierAdd').on('submit', 'form', function (e) {
        e.preventDefault(); // Prevent default form submission
        const formData = $(this).serialize();

        // Reset previous errors
        $(this).find('small.text-danger').html('');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            success: function (response) {
                toastr.success('Supplier added successfully');
                location.reload();
                $('#supplierAdd').modal('hide');
            },
            error: function (error) {
                const errors = error.responseJSON.errors;

                // Loop through errors and display them under each input
                for (const field in errors) {
                    $(`#error-${field}`).html(errors[field][0]);
                }
            }
        });
    });


});



$(document).ready(function () {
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
        order: [[5, 'desc']], // Tri par défaut sur la 4ème colonne (index 5) en ordre décroissant
        columnDefs: [
            {
                targets: 5, // Cible la colonne des dates (index 5)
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