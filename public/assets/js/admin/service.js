// ------------- CODE FOR CALCULATING THE PRICE IN ADD MODAL -
function calculatePrice() {
    var price_cost = parseFloat(document.getElementById("price_cost").value) || 0;
    var profitMargin = parseFloat(document.getElementById("profitMargin").value) || 0;
    
    // Calculer le prix
    var price = price_cost + (price_cost * profitMargin / 100);
    
    // Mettre à jour le champ prix
    document.getElementById("price").value = price.toFixed(2);
    
    // Si l'utilisateur a saisi un coût mais pas de marge, suggérer une marge par défaut
    if (price_cost > 0 && profitMargin === 0) {
        document.getElementById("profitMargin").placeholder = "Suggested: 30%";
    }
}

// ------------- CODE FOR CALCULATING THE PRICE IN EDIT MODAL -
function calculateEditPrice() {
    var price_cost = parseFloat(document.getElementById("edit_price_cost").value) || 0;
    var profitMargin = parseFloat(document.getElementById("edit_profitMargin").value) || 0;
    
    // Calculer le prix
    var price = price_cost + (price_cost * profitMargin / 100);
    
    // Mettre à jour le champ prix
    document.getElementById("edit_price").value = price.toFixed(2);
    
    // Si l'utilisateur a saisi un coût mais pas de marge, suggérer une marge par défaut
    if (price_cost > 0 && profitMargin === 0) {
        document.getElementById("edit_profitMargin").placeholder = "Suggested: 30%";
    }
}

// ------------- SHOW MODAL TO EDIT `Service` (on double clicked on the html row) -
$(document).ready(() => {
    $(document).on('dblclick', '.tb-row', function () {
        // Récupération des données depuis les attributs data
        const serviceId = $(this).data('id');
        const serviceName = $(this).data('name');
        const price = $(this).data('price');
        const currencyId = $(this).data('currency_id');
        const costPrice = $(this).data('cost_price');
        const profitMargin = $(this).data('profit_margin');
        
        // Injection des valeurs dans le formulaire d'édition
        $('#edit_id').val(serviceId);
        $('#edit_name').val(serviceName);
        $('#edit_price').val(price);
        $('#edit_currency_id').val(currencyId);
        
        // Injecter les nouveaux champs
        if (costPrice) {
            $('#edit_price_cost').val(costPrice);
        } else {
            $('#edit_price_cost').val('');
        }
        
        if (profitMargin) {
            $('#edit_profitMargin').val(profitMargin);
        } else {
            $('#edit_profitMargin').val('');
        }
        
        // Réinitialiser le placeholder
        $('#edit_profitMargin').attr('placeholder', "Enter profit margin");
        
        // Affichage du modal d'édition
        const editModal = new bootstrap.Modal(document.getElementById('serviceEdit'));
        editModal.show();
    });

    // Configuration DataTable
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
            searchPlaceholder: "Search...",
            lengthMenu: "Show _MENU_ entries",
            zeroRecords: "No matching records found",
            emptyTable: "No data available in table"
        },
        lengthChange: false,
        order: [[4, 'desc']],
        columnDefs: [
            {
                targets: 4,
                type: 'date-eu',
                render: function (data, type, row) {
                    if (type === 'display' || type === 'filter') {
                        return data;
                    }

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
                        return data;
                    }
                }
            }
        ],
        initComplete: function () {
            $(this.api().table().container())
                .find('.dataTables_paginate')
                .addClass('d-flex justify-content-end');

            $('.dataTables_filter').appendTo('#searchContainer');

            $('.dataTables_filter label').contents().filter(function () {
                return this.nodeType === 3;
            }).remove();

            $('.dataTables_filter input').addClass('form-control');
            $('.dataTables_filter input').css('padding-left', '');
        }
    });

    // Ajouter le placeholder pour la suggestion de marge
    $('#price_cost, #edit_price_cost').on('input', function() {
        if ($(this).val() > 0) {
            if ($(this).attr('id') === 'price_cost') {
                $('#profitMargin').attr('placeholder', "Suggested: 30%");
            } else {
                $('#edit_profitMargin').attr('placeholder', "Suggested: 30%");
            }
        }
    });

    // Réinitialiser les champs coût et marge lors de l'ouverture du modal d'ajout
    $('#serviceAdd').on('show.bs.modal', function() {
        $('#price_cost').val('');
        $('#profitMargin').val('');
        $('#price').val('');
        $('#profitMargin').attr('placeholder', "Enter profit margin");
    });
    
    // Réinitialiser les erreurs lors de la fermeture des modals
    $('#serviceAdd, #serviceEdit').on('hidden.bs.modal', function() {
        $(this).find('small.text-danger').text('');
    });
});

// ------------- FUNCTION TO DELETE `Service` ON 'table row right click' (Including confirm dialog) -
$(".tb-row").on('contextmenu', function (e) {
    e.preventDefault();
    const serviceId = $(this).data('id');

    Swal.fire({
        title: 'Confirmation',
        text: 'Are you sure you want to delete this service?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: deleteServiceUrl.replace(':id', serviceId),
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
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
                        toastr.error('Error during deletion');
                    }
                }
            });
        }
    });
});

// ------------- PREVENT MODAL CLOSE WHEN FORM ERRORS OCCUR (Add Service) -
$(document).ready(function () {
    // ---------- ADD SERVICE ----------
    $('#serviceAddForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);

        // Reset erreurs avant envoi
        form.find('small[id^="error-"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function () {
                toastr.success('Service added successfully');
                const addModal = bootstrap.Modal.getInstance(document.getElementById('serviceAdd'));
                addModal.hide();
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-${field}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('An error occurred, please try again');
                }
            }
        });
    });

    // ---------- EDIT SERVICE ----------
    $('#serviceEditForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);

        // Reset erreurs avant envoi
        form.find('small[id^="error-update-"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function () {
                toastr.success('Service updated successfully');
                const editModal = bootstrap.Modal.getInstance(document.getElementById('serviceEdit'));
                editModal.hide();
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-update-${field}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('An error occurred, please try again');
                }
            }
        });
    });
});

// Fonctions d'export
function exportToPDF() {
    toastr.info('PDF export feature will be implemented soon');
}

function exportToExcel() {
    toastr.info('Excel export feature will be implemented soon');
}

function printTable() {
    toastr.info('Print feature will be implemented soon');
}