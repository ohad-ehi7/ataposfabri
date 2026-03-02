$(document).ready(function () {

	// Lorsque le purchase_id change, mettre à jour les autres champs
	$('#purchase_id').on('change', function () {
		const purchaseId = $(this).val();
		if (purchaseId) {
			$.ajax({
				url: `/purchase/get-purchase-details/${purchaseId}`,
				method: 'GET',
				success: function (response) {
					if (response.success) {
						console.log(response); // Pour déboguer

						// Mettre à jour les champs
						$('#supplier_id').val(response.supplier_id);
						$('#supplier_name').val(response.supplier_name); // Cette ligne était manquante
						$('#product_id').val(response.product_id);
						$('#product_name').val(response.product_name);
						$('#unit_cost').val(response.unit_cost);

						// Mettre à jour l'indication de quantité maximale
						$('#maxQuantityHelp').text(`Quantité maximale: ${response.max_quantity}`);

						// Définir la date de retour par défaut à aujourd'hui
						const today = new Date().toISOString().split('T')[0];
						$('#return_date').val(today);
					} else {
						toastr.error(response.message);
					}
				},
				error: function (xhr) {
					toastr.error('Erreur lors de la récupération des détails de l\'achat');
					console.error(xhr.responseText);
				}
			});
		}
	});

	// Calcul automatique du total cost quand quantity ou unit_cost change
	$('#quantity, #unit_cost').on('input', function () {
		const quantity = parseFloat($('#quantity').val()) || 0;
		const unitCost = parseFloat($('#unit_cost').val()) || 0;
		$('#total_cost').val((quantity * unitCost).toFixed(2));
	});

	// Soumission du formulaire d'ajout
	$('#addPurchaseReturnForm').on('submit', function (e) {
		e.preventDefault();
		const formData = $(this).serialize();

		$.ajax({
			url: $(this).attr('action'),
			method: 'POST',
			data: formData,
			success: function (response) {
				toastr.success(response.success);
				location.reload();
				$('#purchaseReturnAdd').modal('hide');
			},
			error: function (error) {
				const errorMsg = error.responseJSON.error;
				errorMsg ? toastr.error(errorMsg) : toastr.error('Erreur inconnue');
				console.error(error);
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
        order: [[11, 'desc']], // Tri par défaut sur la 4ème colonne (index 11) en ordre décroissant
        columnDefs: [
            {
                targets: 11, // Cible la colonne des dates (index 11)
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

	$(function () {
		if (typeof $.fn.selectize === 'function') {
			const selectizeOptions = typeof options !== 'undefined' ? options : {};
			$(".selectize").selectize(selectizeOptions);
		} else {
			console.error('Selectize library is not loaded.');
		}
	});



});

// --------------------- GESTION DE L'ÉDITION DE RETOUR D'ACHAT --------------------------
// Initialisation du modal d'édition au double-clic
$(document).on('dblclick', '.tb-row', function () {
	const returnData = $(this).data();
	const rowData = $(this).closest('tr');

	// Peuplement des champs du formulaire
	$('#edit_id').val(returnData.id);
	$('#edit_purchase_info').val(`#${rowData.find('td:eq(3)').text().trim().split(' ')[0]}`);
	$('#edit_supplier_name').val(rowData.find('td:eq(1)').text().trim());
	$('#edit_product_name').val(rowData.find('td:eq(2)').text().trim());
	$('#edit_quantity').val(returnData.quantity);
	$('#edit_unit_cost').val(returnData.unitCost); // Assurez-vous que data-unitCost est défini dans votre HTML
	$('#edit_total_cost').val(returnData.totalCost); // Assurez-vous que data-totalCost est défini
	$('#edit_return_date').val(returnData.returnDate); // Format YYYY-MM-DD
	$('#edit_reason').val(returnData.reason);
	$('#edit_status').val(returnData.status).trigger('change');
	$('#edit_payment_method').val(returnData.paymentMethod).trigger('change');

	// Calcul du total cost
	calculateEditTotalCost();

	// Affichage du modal
	$('#purchaseReturnEdit').modal('show');
});

// Calcul automatique du total cost lors de la modification de la quantité
$('#edit_quantity').on('input', calculateEditTotalCost);

function calculateEditTotalCost() {
	const quantity = parseFloat($('#edit_quantity').val()) || 0;
	const unitCost = parseFloat($('#edit_unit_cost').val()) || 0;
	$('#edit_total_cost').val((quantity * unitCost).toFixed(2));
}

// Soumission du formulaire d'édition
$('#editPurchaseReturnForm').on('submit', function (e) {
	e.preventDefault();

	$.ajax({
		url: $(this).attr('action'),
		method: 'POST',
		data: $(this).serialize(),
		success: function (response) {
			toastr.success(response.success);
			$('#purchaseReturnEdit').modal('hide');
			setTimeout(() => location.reload(), 1000); // Rechargement différé
		},
		error: function (error) {
			// Gestion des erreurs de validation
			if (error.status === 422) {
				const errors = error.responseJSON.errors;
				for (const field in errors) {
					toastr.error(errors[field][0]);
				}
			} else {
				toastr.error(error.responseJSON.error || 'Erreur serveur');
			}
		}
	});
});

// --------------------- GESTION DE L'ÉDITION DE RETOUR D'ACHAT --------------------------
// Initialisation du modal d'édition au double-clic
$(document).on('dblclick', '.tb-row', function () {
	const returnData = $(this).data();
	const row = $(this);

	// Récupérer l'ID de l'achat depuis la colonne Purchase
	const purchaseId = row.find('td:eq(3)').text().match(/#(\d+)/)[1];

	// Peuplement des champs du formulaire
	$('#edit_id').val(returnData.id);
	$('#edit_purchase_info').val(row.find('td:eq(0)').text().trim());
	$('#edit_supplier_name').val(row.find('td:eq(1)').text().trim());
	$('#edit_product_name').val(row.find('td:eq(2)').text().trim());

	// Remplir les champs cachés
	$('#edit_supplier_id').val(returnData.supplierId || returnData.supplier_id);
	$('#edit_product_id').val(returnData.productId || returnData.product_id);
	$('#edit_purchase_id').val(purchaseId);
	$('#edit_unit_cost_hidden').val(returnData.unitCost || returnData.unit_cost);

	// Remplir les champs visibles
	$('#edit_quantity').val(returnData.quantity);
	$('#edit_unit_cost').val(returnData.unitCost || returnData.unit_cost);
	$('#edit_total_cost').val(returnData.totalCost || returnData.total_cost);
	$('#edit_return_date').val(returnData.returnDate || returnData.return_date);
	$('#edit_reason').val(returnData.reason);
	$('#edit_status').val(returnData.status).trigger('change');
	$('#edit_payment_method').val(returnData.paymentMethod || returnData.payment_method).trigger('change');

	calculateEditTotalCost();
	$('#purchaseReturnEdit').modal('show');
});

// Calcul automatique du total cost
function calculateEditTotalCost() {
	const quantity = parseFloat($('#edit_quantity').val()) || 0;
	const unitCost = parseFloat($('#edit_unit_cost').val()) || 0;
	$('#edit_total_cost').val((quantity * unitCost).toFixed(2));
}

// Écouteur pour le calcul automatique
$('#edit_quantity').on('input', calculateEditTotalCost);

// Soumission du formulaire d'édition
$('#editPurchaseReturnForm').on('submit', function (e) {
	e.preventDefault();

	$.ajax({
		url: $(this).attr('action'),
		method: 'POST',
		data: $(this).serialize(),
		success: function (response) {
			toastr.success(response.success);
			$('#purchaseReturnEdit').modal('hide');
			setTimeout(() => location.reload(), 1000);
		},
		error: function (error) {
			if (error.status === 422) {
				const errors = error.responseJSON.errors;
				for (const field in errors) {
					toastr.error(errors[field][0]);
				}
			} else {
				toastr.error(error.responseJSON.error || 'Erreur serveur');
			}
		}
	});
});




// --------------------- GESTION DE LA SUPPRESSION PAR CLIC DROIT --------------
// --------------------- GESTION DE LA SUPPRESSION PAR CLIC DROIT --------------
$(".tb-row").on('contextmenu', function (e) {
	e.preventDefault(); // Désactive le menu contextuel par défaut
	const purchaseReturnId = $(this).data('id');

	// Confirmation avant suppression
	Swal.fire({
		title: 'Confirmation',
		text: 'Êtes-vous sûr de vouloir supprimer ce retour d\'achat ?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Oui, supprimer',
		cancelButtonText: 'Annuler'
	}).then((result) => {
		if (result.isConfirmed) {
			// Requête AJAX de suppression
			$.ajax({
				url: deletePurchaseReturnUrl.replace(':id', purchaseReturnId),
				method: 'DELETE',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function () {
					toastr.success('Retour d\'achat supprimé avec succès');
					location.reload();
				},
				error: function () {
					toastr.error('Erreur lors de la suppression');
				}
			});
		}
	});
});
