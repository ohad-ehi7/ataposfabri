$(document).ready(function () {
    // ---------- DATATABLES CONFIGURATION ----------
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
        order: [[6, 'desc']],
        columnDefs: [
            {
                targets: 6,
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
            },
            {
                targets: 3,
                render: function (data, type, row) {
                    if (type === 'display') {
                        return parseFloat(data).toFixed(2);
                    }
                    return data;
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
        }
    });

    // ---------- GESTION DE LA CONVERSION EN TEMPS RÉEL ----------
    function setupCurrencyConversion(prefix) {
        const currencySel = `#${prefix}currency_id`;
        const amountInput = `#${prefix}amount`;
        const rateInput = `#${prefix}exchange_rate`;
        const previewSpan = `#${prefix}conversion_preview`;

        function updatePreview() {
            const currency = $(currencySel).find('option:selected').text();
            const amount = parseFloat($(amountInput).val()) || 0;
            const rate = parseFloat($(rateInput).val()) || 0;

            let converted = '';
            if (currency.includes('USD') && rate > 0) {
                // USD -> HTG
                converted = (amount * rate).toFixed(2) + ' HTG';
            } else if (currency.includes('HTG') && rate > 0) {
                // HTG -> USD
                converted = (amount / rate).toFixed(2) + ' USD';
            } else {
                converted = '—';
            }
            $(previewSpan).text(converted);
        }

        function setRequiredAndPreview() {
            const currency = $(currencySel).find('option:selected').text();
            const isUSD = currency.includes('USD');

            // Le taux est requis seulement pour USD
            $(rateInput).prop('required', isUSD);

            updatePreview();
        }

        // Initialisation
        setRequiredAndPreview();

        // Événements
        $(currencySel).on('change', setRequiredAndPreview);
        $(amountInput).on('input', updatePreview);
        $(rateInput).on('input', updatePreview);
    }

    // Initialiser la conversion pour les deux modales
    setupCurrencyConversion('');        // pour l'ajout (IDs sans préfixe)
    setupCurrencyConversion('edit_');   // pour l'édition (IDs préfixés par "edit_")

    // ---------- AJOUTER UNE DÉPENSE ----------
    $('#expenseAddForm').on('submit', function (e) {
        e.preventDefault();
        var form = $(this);
        form.find('small[id^="error-"]').text('');

        // Vérification supplémentaire pour USD
        if ($('#currency_id').find('option:selected').text().includes('USD')) {
            if (!$('#exchange_rate').val()) {
                $('#error-exchange_rate').text('Le taux de change est obligatoire pour les dépenses en USD.');
                return;
            }
        }

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function (response) {
                toastr.success(response.message);
                $('#expenseAdd').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        for (var field in errors) {
                            $('#error-' + field).text(errors[field][0]);
                        }
                    } else if (xhr.responseJSON.message) {
                        toastr.error(xhr.responseJSON.message);
                    }
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    toastr.error(xhr.responseJSON.message);
                } else {
                    toastr.error('Une erreur est survenue lors de l\'ajout.');
                }
            }
        });
    });

    // ---------- MODIFIER UNE DÉPENSE (double-clic) ----------
    $(document).on('dblclick', '.tb-row', function () {
        var row = $(this);
        $('#edit_id').val(row.data('id'));
        $('#edit_name').val(row.data('name'));
        $('#edit_description').val(row.data('description'));
        $('#edit_amount').val(row.data('amount'));
        $('#edit_currency_id').val(row.data('currency-id'));

        var exchangeRate = row.data('exchange-rate');
        $('#edit_exchange_rate').val(exchangeRate || '');

        // Mettre à jour l'affichage du champ taux et l'aperçu
        $('#edit_currency_id').trigger('change');

        $('#expenseEdit').modal('show');
    });

    // ---------- SOUMISSION DU FORMULAIRE D'ÉDITION ----------
    $('#expenseEditForm').on('submit', function (e) {
        e.preventDefault();
        var form = $(this);
        form.find('small[id^="error-update-"]').text('');

        if ($('#edit_currency_id').find('option:selected').text().includes('USD')) {
            if (!$('#edit_exchange_rate').val()) {
                $('#error-update-exchange_rate').text('Le taux de change est obligatoire pour les dépenses en USD.');
                return;
            }
        }

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function (response) {
                toastr.success(response.message);
                $('#expenseEdit').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        for (var field in errors) {
                            $('#error-update-' + field).text(errors[field][0]);
                        }
                    } else if (xhr.responseJSON.message) {
                        toastr.error(xhr.responseJSON.message);
                    }
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    toastr.error(xhr.responseJSON.message);
                } else {
                    toastr.error('Une erreur est survenue lors de la mise à jour.');
                }
            }
        });
    });

    // ---------- SUPPRIMER UNE DÉPENSE (clic droit) ----------
    $(document).on('contextmenu', '.tb-row', function (e) {
        e.preventDefault();
        var expenseId = $(this).data('id');
        var deleteUrl = window.deleteExpenseUrl
            ? window.deleteExpenseUrl.replace(':id', expenseId)
            : '/expense/delete/' + expenseId;

        Swal.fire({
            title: 'Confirmation',
            text: 'Voulez-vous vraiment supprimer cette dépense ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: deleteUrl,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            location.reload();
                        } else {
                            toastr.error(response.message || 'Erreur lors de la suppression');
                        }
                    },
                    error: function (xhr) {
                        var msg = xhr.responseJSON && xhr.responseJSON.message
                                ? xhr.responseJSON.message
                                : 'Erreur lors de la suppression';
                        toastr.error(msg);
                    }
                });
            }
        });
    });

    // ---------- FERMETURE DES MODALS : RÉINITIALISATION ----------
    $('#expenseAdd, #expenseEdit').on('hidden.bs.modal', function () {
        var form = $(this).find('form');
        form[0].reset();
        form.find('small[id^="error-"]').text('');

        // Réinitialiser l'aperçu
        if ($(this).attr('id') === 'expenseAdd') {
            $('#conversion_preview').text('—');
            $('#currency_id').val($('#currency_id option:first').val()).trigger('change');
        } else {
            $('#edit_conversion_preview').text('—');
            $('#edit_currency_id').val($('#edit_currency_id option:first').val()).trigger('change');
        }
    });
});