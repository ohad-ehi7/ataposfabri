function toggleFilter(containerId, populateFunction) {
    var container = document.getElementById(containerId);
    if (container.style.display === 'none') {
        container.style.display = 'block';
        populateFunction(); // Remplir la liste déroulante lorsque le filtre est activé
    } else {
        container.style.display = 'none';
    }
}

function populateOptions(tableId, columnIdx, selectId) {
    var uniqueItems = [];

    $('#' + tableId + ' tbody tr').each(function () {
        var item = $(this).find('td:eq(' + columnIdx + ')').text().trim();
        if (!uniqueItems.includes(item)) {
            uniqueItems.push(item);
        }
    });

    var select = $('#' + selectId);
    select.empty();
    uniqueItems.forEach(function (item) {
        select.append($('<option>', {
            value: item,
            text: item
        }));
    });
}

function applyFilter(tableId, columnIdx, selectId) {
    var selectedItems = $('#' + selectId).val();

    $('#' + tableId + ' tbody tr').each(function () {
        var item = $(this).find('td:eq(' + columnIdx + ')').text().trim();
        if (selectedItems && !selectedItems.includes(item)) {
            $(this).hide();
        } else {
            $(this).show();
        }
    });
}

function populateCategories() {
    populateOptions('table', 0, 'categoryFilter');
}

function populateProducts() {
    populateOptions('table', 1, 'productFilter');
}


// Ajouter la colonne pour que le fichier la prendre en compte par ici
$(document).ready(function () {
    populateCategories();
    populateProducts();
});

$(document).on('change', '#categoryFilter', function () {
    applyFilter('table', 0, 'categoryFilter');
});

$(document).on('change', '#productFilter', function () {
    applyFilter('table', 1, 'productFilter');
});