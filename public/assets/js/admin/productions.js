// ------------- PRODUCTIONS JAVASCRIPT FILE -------------

// ------------- SHOW MODAL TO VIEW `Production` (on double clicked on the html row) -
$(document).ready(() => {
    $(document).on('dblclick', '.tb-row', function () {
        const productionId = $(this).data('id');
        const production = productionsData.find(p => p.id === productionId);
        
        if (production) {
            $('#view_product').text(production.product);
            $('#view_quantity').text(production.quantity_produced);
            $('#view_total_cost').text(production.total_cost);
            $('#view_date').text(production.production_date || '-');
            $('#view_notes').text(production.notes || '-');
            $('#view_ingredients').html('<p>Voir les détails de la production</p>');
            
            $('#productionView').modal('show');
        }
    });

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
        order: [[5, 'desc']],
        initComplete: function () {
            $(this.api().table().container()).find('.dataTables_paginate').addClass('d-flex justify-content-end');
            $('.dataTables_filter').appendTo('#searchContainer');
            $('.dataTables_filter label').contents().filter(function () { return this.nodeType === 3; }).remove();
            $('.dataTables_filter input').addClass('form-control');
        }
    });
});

// ------------- DELETE PRODUCTION ON RIGHT CLICK -
$(".tb-row").on('contextmenu', function (e) {
    e.preventDefault();
    const productionId = $(this).data('id');

    Swal.fire({
        title: 'Confirmation',
        text: 'Voulez-vous vraiment supprimer cette production ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: deleteProductionUrl.replace(':id', productionId),
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (response) {
                    if (response.success) {
                        toastr.success(response.success);
                        location.reload();
                    }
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

// ------------- ADD PRODUCTION FORM -
$(document).ready(function () {
    // Charger les détails de la recette quand un produit est sélectionné
    $('#product_id').change(function() {
        const productId = $(this).val();
        const quantity = $('#quantity_produced').val();
        
        if (productId) {
            $.get(recipeDetailsUrl, { product_id: productId, quantity: quantity })
                .done(function(data) {
                    if (data.success) {
                        $('#recipe-details').show();
                        $('#ingredients-list').html(data.ingredients_html);
                        $('#estimated-cost').text(data.total_cost);
                    }
                });
        } else {
            $('#recipe-details').hide();
        }
    });
    
    // Mettre à jour les ingrédients quand la quantité change
    $('#quantity_produced').change(function() {
        $('#product_id').trigger('change');
    });

    $('#productionAddForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        form.find('small[id^="error-"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function (response) {
                toastr.success('Production enregistrée avec succès');
                $('#productionAdd').modal('hide');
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
