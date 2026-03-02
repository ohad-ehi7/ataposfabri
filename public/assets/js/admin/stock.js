$(document).ready(function () {
    // Initialiser DataTable avec pagination
    var table = $('#stockTable').DataTable({
        pageLength: 250, // 250 éléments par page
        lengthMenu: [[10, 20, 50, 100, 250], [10, 20, 50, 100, 250]], // Options de pagination
        pagingType: "full_numbers",
        info: false, // Désactiver l'affichage "Affichage de X à Y sur Z entrées"
        lengthChange: false, // Désactiver le sélecteur d'entrées
        language: {
            paginate: {
                previous: "&laquo;",
                next: "&raquo;"
            },
            zeroRecords: "Aucun enregistrement correspondant trouvé",
            emptyTable: "Aucune donnée disponible dans le tableau",
            // Retirer les textes info et lengthMenu
        },
        order: [[8, 'desc']] // Tri par date de mise à jour décroissante
    });

    // 🔹 Initialisation Selectize pour les filtres
    var categorySelect = $('#categoryFilter').selectize({
        allowEmptyOption: true,
        placeholder: "Choisir une sous-catégorie...",
        onChange: function (value) {
            var text = value ? this.getItem(value).text() : '';
            table.column(0).search(text ? '^' + text + '$' : '', true, false).draw();
        }
    })[0].selectize;

    var productSelect = $('#productFilter').selectize({
        allowEmptyOption: true,
        placeholder: "Choisir un produit...",
        onChange: function (value) {
            var text = value ? this.getItem(value).text() : '';
            table.column(1).search(text ? '^' + text + '$' : '', true, false).draw();
        }
    })[0].selectize;

    // 🔹 Bouton Reset Filters
    $('#resetFilters').on('click', function () {
        categorySelect.clear();
        productSelect.clear();
        table.columns().search('').draw();
    });

    // 🔹 Gestion des boutons Edit/Save/Cancel
    $('tbody').on('click', '.edit-btn', function () {
        var row = $(this).closest('tr');
        row.find('input').prop('disabled', false);
        row.find('.edit-btn').hide();
        row.find('.save-btn, .cancel-btn').show();
    });

    $('tbody').on('click', '.cancel-btn', function () {
        var row = $(this).closest('tr');
        row.find('input[name="quantity"]').val(row.find('input[name="quantity"]').data('original-value'));
        row.find('input[name="alert_threshold"]').val(row.find('input[name="alert_threshold"]').data('original-value'));
        row.find('input').prop('disabled', true);
        row.find('.save-btn, .cancel-btn').hide();
        row.find('.edit-btn').show();
    });
});