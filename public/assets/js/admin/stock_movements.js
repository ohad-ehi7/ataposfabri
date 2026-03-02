// ------------- STOCK MOVEMENTS JAVASCRIPT FILE -------------

$(document).ready(function () {
    // ------------- AFFICHAGE DES DÉTAILS (double-clic sur une ligne) -------------
    $(document).on('dblclick', '.tb-row', function () {
        const movementId = $(this).data('id');
        const movement = stockMovementsData.find(m => m.id === movementId);

        if (movement) {
            $('#view_reference').text(movement.reference || '-');
            $('#view_type').text(movement.type);
            $('#view_movable').text(movement.movable);
            $('#view_movable_type').text(movement.movable_type === 'product' ? 'Produit' : 'Ingrédient');
            $('#view_quantity').text(movement.quantity);
            $('#view_unit_cost').text(movement.unit_cost);
            $('#view_total_cost').text(movement.total_cost);
            $('#view_currency').text(movement.currency);
            $('#view_notes').text(movement.notes || '-');

            $('#stockMovementView').modal('show');
        }
    });

    // ------------- DATATABLE INITIALISATION -------------
    var table = $('.dataTable').DataTable({
        pageLength: 100,
        pagingType: "full_numbers",
        info: false,
        language: {
            paginate: { previous: "&laquo;", next: "&raquo;" },
            search: "_INPUT_",
            searchPlaceholder: "Rechercher...",
            lengthMenu: "Afficher _MENU_ entrées",
            zeroRecords: "Aucun enregistrement trouvé",
            emptyTable: "Aucune donnée disponible"
        },
        lengthChange: false,
        order: [[7, 'desc']], // Tri par date de création décroissante
        initComplete: function () {
            // Déplace la barre de recherche dans le conteneur personnalisé
            $(this.api().table().container()).find('.dataTables_paginate').addClass('d-flex justify-content-end');
            $('.dataTables_filter').appendTo('#searchContainer');
            $('.dataTables_filter label').contents().filter(function () { return this.nodeType === 3; }).remove();
            $('.dataTables_filter input').addClass('form-control');
        }
    });

    // ------------- SUPPRESSION (clic droit sur une ligne) -------------
    $(".tb-row").on('contextmenu', function (e) {
        e.preventDefault();
        const movementId = $(this).data('id');

        Swal.fire({
            title: 'Confirmation',
            text: 'Voulez-vous vraiment supprimer ce mouvement de stock ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: deleteStockMovementUrl.replace(':id', movementId),
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        // Si le contrôleur renvoie un champ 'success', on affiche un message
                        if (response.success) {
                            toastr.success(response.success);
                        } else {
                            toastr.success('Mouvement supprimé avec succès');
                        }
                        location.reload();
                    },
                    error: function (xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            toastr.error(xhr.responseJSON.error);
                        } else {
                            toastr.error('Erreur lors de la suppression');
                        }
                    }
                });
            }
        });
    });

    // ------------- GESTION DU FORMULAIRE D'AJOUT -------------
    // Charger les produits/ingrédients en fonction du type sélectionné
    $('#movable_type').change(function () {
        var type = $(this).val();
        var movableSelect = $('#movable_id');

        if (type) {
            movableSelect.prop('disabled', true);
            movableSelect.html('<option value="">Chargement...</option>');

            var url = type === 'product' ? productsUrl : ingredientsUrl;

            $.get(url, { search: '' })
                .done(function (data) {
                    movableSelect.prop('disabled', false);
                    movableSelect.html('<option value="">Sélectionner</option>');

                    data.forEach(function (item) {
                        movableSelect.append('<option value="' + item.id + '">' + item.name + '</option>');
                    });
                })
                .fail(function () {
                    movableSelect.html('<option value="">Erreur de chargement</option>');
                });
        } else {
            movableSelect.prop('disabled', true);
            movableSelect.html('<option value="">Sélectionner d\'abord le type</option>');
        }
    });

    // Soumission du formulaire via AJAX
    $('#stockMovementAddForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        // Effacer les anciennes erreurs
        form.find('small[id^="error-"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function (response) {
                toastr.success('Mouvement de stock enregistré avec succès');
                $('#stockMovementAdd').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-${field}`).text(errors[field][0]);
                    }
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    toastr.error(xhr.responseJSON.error);
                } else {
                    toastr.error('Une erreur est survenue');
                }
            }
        });
    });
});