// -------------------------- GESTION DES ACHATS ------------------------------
// Ce script gère l'ensemble des fonctionnalités CRUD pour les achats :
// - Ajout avec pré-remplissage des infos produit
// - Édition avec gestion dynamique des dates
// - Suppression par clic droit
// - Validation en temps réel
// -----------------------------------------------------------------------------

// --------------- PRÉVENTION DE LA FERMETURE DU MODAL EN CAS D'ERREUR ---------
$(document).ready(function () {
	// Écouteur sur le changement de produit
	$('#product_id').on('change', function () {
		const productId = $(this).val();
		const helpElement = $('#maxQuantityHelp');

		if (productId) {
			// Reset du message d'aide
			helpElement.text('').removeClass('text-danger');

			// Récupération des infos du produit
			$.ajax({
				url: `/products/${productId}`,
				method: 'GET',
				success: function (data) {
					// Pré-remplissage du coût unitaire
					$('#unit-cost').val(data.avg_cost);

					// Affichage du stock actuel
					helpElement.text('Current stock: ' + parseFloat(data.quantity).toFixed(2));
				},
				error: function () {
					helpElement.text('Error loading product data').addClass('text-danger');
				}
			});
		} else {
			helpElement.text('');
		}
	});

	// Soumission du formulaire d'ajout
	$('#purchaseAdd').on('submit', 'form', function (e) {
		e.preventDefault();
		const formData = $(this).serialize();

		// Envoi AJAX pour création d'achat
		$.ajax({
			url: $(this).attr('action'),
			method: 'POST',
			data: formData,
			success: function (response) {
				// Feedback utilisateur et rechargement
				toastr.success(response.success);
				location.reload(); // Rechargement complet de la page
				$('#purchaseAdd').modal('hide');
			},
			error: function (error) {
				// Gestion des erreurs serveur
				const errorMsg = error.responseJSON.error;
				errorMsg ? toastr.error(errorMsg) : toastr.error('Erreur inconnue');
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
    order: [[9, 'desc']], // Tri par défaut sur la colonne "Date Added" (index 9) en ordre décroissant
    columnDefs: [
        {
            targets: 9, // Cible la colonne "Date Added" (index 9)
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


// --------------- GESTION DYNAMIQUE DU CHAMP DATE D'ÉCHÉANCE -----------------
function updateDueDateField() {
	const paymentType = $('#payment-type').val();
	const dueDateInput = $('#due-date');

	// Activation/désactivation selon type de paiement
	if (paymentType === '2') { // Crédit
		dueDateInput.prop({ 'disabled': false, 'required': true });
	} else { // Cash
		dueDateInput.prop({ 'disabled': true, 'required': false }).val('');
	}
}

// Écouteurs d'événements
$('#payment-type').on('change', updateDueDateField); // Sur changement manuel
updateDueDateField(); // Au chargement initial

// --------------------- GESTION DE LA SUPPRESSION PAR CLIC DROIT --------------
$(".tb-row").on('contextmenu', function (e) {
	e.preventDefault(); // Désactive le menu contextuel par défaut
	const purchaseId = $(this).data('id');

	// Confirmation avant suppression
	Swal.fire({
		title: 'Confirmation',
		text: 'Voulez-vous vraiment supprimer C\'achat ?',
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
				url: deletepurchaseUrl.replace(':id', purchaseId),
				method: 'DELETE',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function () {
					toastr.success('Achat supprimé avec succès');
					location.reload();
				},
				error: function () {
					toastr.error('Erreur lors de la suppression');
				}
			});
		}
	});
});

// --------------------- GESTION DE L'ÉDITION D'ACHAT --------------------------
// Dans la fonction de double-clic pour l'édition
$(document).on('dblclick', '.tb-row', function () {
    const purchaseData = $(this).data();

    // Peuplement des champs du formulaire
    $('#edit_purchase_id').val(purchaseData.id);
    
    // Set supplier selectize value
    const supplierSelectize = $('#edit_supplier-id')[0].selectize;
    if (supplierSelectize) {
        supplierSelectize.setValue(purchaseData.supplier);
    } else {
        $('#edit_supplier-id').val(purchaseData.supplier).trigger('change');
    }

    // Set product selectize value
    const productSelectize = $('#edit_product_id')[0].selectize;
    if (productSelectize) {
        productSelectize.setValue(purchaseData.product);
    } else {
        $('#edit_product_id').val(purchaseData.product).trigger('change');
    }
    
    // Set currency selectize value
    const currencySelectize = $('#edit_currency_id')[0].selectize;
    if (currencySelectize) {
        currencySelectize.setValue(purchaseData.currency);
    } else {
        $('#edit_currency_id').val(purchaseData.currency).trigger('change');
    }
    
    $('#edit_quantity').val(purchaseData.quantity);
    $('#edit_unit-cost').val(purchaseData.unit_cost);
    $('#edit_payment-type').val(purchaseData.type_purchase.toString()).trigger('change');
    $('#edit_due-date').val(purchaseData.due_date);

    updateEditDueDateField();
    $('#purchaseEdit').modal('show');
});

// Gestion dynamique de la date d'échéance (version édition)
function updateEditDueDateField() {
	const paymentType = $('#edit_payment-type').val();
	const dueDateInput = $('#edit_due-date');

	paymentType === '2' ?
		dueDateInput.prop({ 'disabled': false, 'required': true }) :
		dueDateInput.prop({ 'disabled': true, 'required': false }).val('');
}

// Écouteurs pour l'édition
$('#edit_payment-type').on('change', updateEditDueDateField);

// Soumission du formulaire d'édition
$('#editPurchaseForm').on('submit', function (e) {
	e.preventDefault();

	$.ajax({
		url: $(this).attr('action'),
		method: 'POST',
		data: $(this).serialize(),
		success: function (response) {
			toastr.success(response.success);
			$('#purchaseEdit').modal('hide');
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

/*
*********************** NOTES IMPORTANTES ***************************
1. Séparation des fonctionnalités Add/Edit grâce aux préfixes 'edit_'
2. Gestion des dépendances entre champs (type paiement → date échéance)
3. Mécanisme de feedback utilisateur avec Toastr
4. Sécurité CSRF intégrée pour les requêtes sensibles
5. Optimisation des performances avec les délais de rechargement

POINTS D'ATTENTION :
- Le rechargement complet de la page pourrait être optimisé
- La gestion des erreurs pourrait être normalisée
- La logique de pré-remplissage du stock (ligne 20) mérite vérification
*/
// --------------------- MARQUER UN ACHAT COMME PAYÉ --------------------------
function markAsPaid(purchaseId) {
    Swal.fire({
        title: 'Confirmer le paiement',
        text: 'Voulez-vous marquer cet achat comme payé ?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui, marquer comme payé',
        cancelButtonText: 'Annuler',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/purchase/' + purchaseId + '/mark-as-paid',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    // Afficher un indicateur de chargement
                    $(`.payment-status[data-id="${purchaseId}"]`).html('<i class="bi bi-hourglass-split"></i> Traitement...');
                },
                success: function (response) {
                    toastr.success(response.success);
                    
                    // Mettre à jour visuellement le statut
                    const badge = $(`.payment-status[data-id="${purchaseId}"]`);
                    badge.removeClass('bg-danger').addClass('bg-success');
                    badge.html('<i class="bi bi-check-circle"></i> Payé');
                    badge.css('cursor', 'default');
                    badge.off('click'); // Supprimer l'événement click
                    
                    // Recharger après 1 seconde pour mettre à jour les totaux
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                },
                error: function (error) {
                    const errorMsg = error.responseJSON?.error || 'Erreur lors du traitement';
                    toastr.error(errorMsg);
                    
                    // Réinitialiser le badge
                    $(`.payment-status[data-id="${purchaseId}"]`).html('<i class="bi bi-x-circle"></i> Non Payé');
                }
            });
        }
    });
}

// // --------------------- GESTION DES NOTIFICATIONS POUR LES CRÉDITS NON PAYÉS ---------
// function checkUnpaidPurchases() {
//     $.ajax({
//         url: '/admin/purchases/unpaid-count',
//         method: 'GET',
//         success: function(response) {
//             if (response.count > 0) {
//                 // Afficher une notification
//                 showUnpaidAlert(response.count, response.total);
//             }
//         }
//     });
// }

// function showUnpaidAlert(count, total) {
//     const alertHtml = `
//         <div class="alert alert-warning alert-dismissible fade show" role="alert">
//             <i class="bi bi-exclamation-triangle me-2"></i>
//             <strong>Attention !</strong> Vous avez ${count} achat(s) en crédit non payé(s) pour un total de ${total} €.
//             <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
//         </div>
//     `;
    
//     // Ajouter l'alerte en haut de la section
//     $('.section').prepend(alertHtml);
// }

// Vérifier les achats non payés au chargement de la page
$(document).ready(function() {
    // Vérifier après 1 seconde pour laisser le temps au reste de charger
    setTimeout(checkUnpaidPurchases, 1000);
});