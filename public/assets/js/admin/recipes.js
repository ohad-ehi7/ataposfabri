// ------------- RECIPES JAVASCRIPT FILE -------------

// ------------- SHOW MODAL TO EDIT `Recipe` (on double clicked on the html row) -
$(document).ready(() => {
    $(document).on('dblclick', '.tb-row', function () {
        const recipeId = $(this).data('id');
        const productId = $(this).data('product_id');
        const ingredientId = $(this).data('ingredient_id');
        const quantity = $(this).data('quantity');

        $('#edit_id').val(recipeId);
        $('#edit_product_id').val(productId);
        $('#edit_ingredient_id').val(ingredientId);
        $('#edit_quantity').val(quantity);

        $('#recipeEdit').modal('show');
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
        order: [[4, 'desc']],
        initComplete: function () {
            $(this.api().table().container()).find('.dataTables_paginate').addClass('d-flex justify-content-end');
            $('.dataTables_filter').appendTo('#searchContainer');
            $('.dataTables_filter label').contents().filter(function () { return this.nodeType === 3; }).remove();
            $('.dataTables_filter input').addClass('form-control');
        }
    });
});

// ------------- DELETE RECIPE ON RIGHT CLICK -
$(".tb-row").on('contextmenu', function (e) {
    e.preventDefault();
    const recipeId = $(this).data('id');

    Swal.fire({
        title: 'Confirmation',
        text: 'Voulez-vous vraiment supprimer cette recette ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: deleteRecipeUrl.replace(':id', recipeId),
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

// ------------- ADD RECIPE FORM -
$(document).ready(function () {
    $('#recipeAddForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        form.find('small[id^="error-"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function () {
                toastr.success('Recette ajoutée avec succès');
                $('#recipeAdd').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-${field}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('Une erreur est survenue');
                }
            }
        });
    });

    // ------------- EDIT RECIPE FORM -
    $('#recipeEditForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        form.find('small[id^="error-update-"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function () {
                toastr.success('Recette mise à jour avec succès');
                $('#recipeEdit').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-update-${field}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('Une erreur est survenue');
                }
            }
        });
    });
});
