// ------------- INGREDIENTS JAVASCRIPT FILE -------------

// ------------- SHOW MODAL TO EDIT `Ingredient` (on double clicked on the html row) -
$(document).ready(() => {
    $(document).on('dblclick', '.tb-row', function () {
        const ingredientId = $(this).data('id');
        const name = $(this).data('name');
        const currencyId = $(this).data('currency_id');
        const unitId = $(this).data('unit_id');
        const stockQuantity = $(this).data('stock_quantity');
        const costPerUnit = $(this).data('cost_per_unit');
        const alertThreshold = $(this).data('alert_threshold');

        $('#edit_id').val(ingredientId);
        $('#edit_name').val(name);
        $('#edit_currency_id').val(currencyId);
        $('#edit_unit_id').val(unitId);
        $('#edit_stock_quantity').val(stockQuantity);
        $('#edit_cost_per_unit').val(costPerUnit);
        $('#edit_alert_threshold').val(alertThreshold);

        $('#ingredientEdit').modal('show');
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
        order: [[7, 'desc']],
        initComplete: function () {
            $(this.api().table().container()).find('.dataTables_paginate').addClass('d-flex justify-content-end');
            $('.dataTables_filter').appendTo('#searchContainer');
            $('.dataTables_filter label').contents().filter(function () { return this.nodeType === 3; }).remove();
            $('.dataTables_filter input').addClass('form-control');
        }
    });
});

// ------------- DELETE INGREDIENT ON RIGHT CLICK -
$(".tb-row").on('contextmenu', function (e) {
    e.preventDefault();
    const ingredientId = $(this).data('id');

    Swal.fire({
        title: 'Confirmation',
        text: 'Voulez-vous vraiment supprimer cet ingrédient ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: deleteIngredientUrl.replace(':id', ingredientId),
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

// ------------- ADD INGREDIENT FORM -
$(document).ready(function () {
    $('#ingredientAddForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        form.find('small[id^="error-"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function () {
                toastr.success('Ingrédient ajouté avec succès');
                $('#ingredientAdd').modal('hide');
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

    // ------------- EDIT INGREDIENT FORM -
    $('#ingredientEditForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        form.find('small[id^="error-update-"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function () {
                toastr.success('Ingrédient mis à jour avec succès');
                $('#ingredientEdit').modal('hide');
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
