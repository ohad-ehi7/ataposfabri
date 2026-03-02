// ------------- SHOW MODAL TO EDIT `Subcategory` (on double clicked on the html row)
$(document).ready(() => {
    $(document).on('dblclick', '.tb-row', function () {
        // Récupération des données depuis les attributs data
        const subcategoryId = $(this).data('id');
        const categoryId = $(this).data('category');
        const subcategoryName = $(this).data('name');
        const description = $(this).data('description');

        // Injection des valeurs dans le formulaire d'édition
        $('#edit_id').val(subcategoryId);

        // Si le select est initialisé avec Selectize
        const $categorySelect = $('#edit_category_id');
        if ($categorySelect[0] && $categorySelect[0].selectize) {
            $categorySelect[0].selectize.setValue(categoryId, true);
        } else {
            $categorySelect.val(categoryId);
        }

        $('#edit_name').val(subcategoryName);
        $('#edit_description').val(description);

        // Affichage du modal d'édition
        $('#subcategoryEdit').modal('show');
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
        order: [[3, 'desc']], // Tri par défaut sur la 4ème colonne (index 3) en ordre décroissant
        columnDefs: [
            {
                targets: 3, // Cible la colonne des dates (index 3)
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

    // Ensure Selectize library is loaded and initialize with default options if 'options' is undefined
    $(function () {
        if (typeof $.fn.selectize === 'function') {
            const selectizeOptions = typeof options !== 'undefined' ? options : {};
            $(".selectize").selectize(selectizeOptions);
        } else {
            console.error('Selectize library is not loaded.');
        }
    });

});

// ------------- FUNCTION TO DELETE `Subcategory` ON 'table row right click' (Including confirm dialog)
$(".tb-row").on('contextmenu', function (e) {
    e.preventDefault();
    const subcategoryId = $(this).data('id');

    Swal.fire({
        title: 'Confirmation',
        text: 'Voulez-vous vraiment supprimer cette sous-catégorie ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: deleteSubcategoryUrl.replace(':id', subcategoryId),
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    toastr.success(response.success);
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


// ------------- PREVENT MODAL CLOSE WHEN FORM ERRORS OCCUR (Add Subcategory)
$(document).ready(function () {
    // -------- ADD SUBCATEGORY --------
    $('#subcategoryAdd form').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        const formData = form.serialize();

        // Efface uniquement les erreurs de l'add form
        form.find('small[id^="error-add"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            success: function () {
                toastr.success('Sous-catégorie ajoutée avec succès');
                $('#subcategoryAdd').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-add-${field}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('Une erreur est survenue, réessayez.');
                }
            }
        });
    });

    // -------- EDIT SUBCATEGORY --------
    $('#subcategoryEdit form').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        const formData = form.serialize();

        // Efface uniquement les erreurs de l'edit form
        form.find('small[id^="error-update"]').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            success: function () {
                toastr.success('Sous-catégorie mise à jour avec succès');
                $('#subcategoryEdit').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-update-${field}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('Une erreur est survenue, réessayez.');
                }
            }
        });
    });
});




// Fonctions d'export PDF, Excel et Impression
document.addEventListener('DOMContentLoaded', function () {
    // Export PDF
    document.getElementById('exportPdf').addEventListener('click', function () {
        exportToPDF();
    });

    // Export Excel
    document.getElementById('exportExcel').addEventListener('click', function () {
        exportToExcel();
    });

    // Impression
    document.getElementById('print').addEventListener('click', function () {
        printTable();
    });
});

// Fonction pour exporter en PDF (seulement les 3 premières colonnes)

// ----------- EXPORT AS PDF FUNCTION -----------
function exportToPDF(tableId, titleId) {
    const { jsPDF } = window.jspdf;

    // Récupérer le tableau
    const table = document.getElementById(tableId);
    if (!table) {
        console.warn("Le tableau spécifié est introuvable !"); // juste un avertissement dans la console
        return; // si tu veux continuer, tu peux aussi supprimer ce return
    }

    // Récupérer le titre (depuis input hidden OU élément normal)
    const titleElement = document.getElementById(titleId);
    const title = titleElement ? (titleElement.value || titleElement.innerText || "Sans titre") : "Sans titre";

    // Nom du fichier
    const fileName = generateFileName(title);

    // Marges
    const marginTop = 30;
    const marginLeft = 20;
    const marginRight = 20;

    // Création du PDF
    const pdf = new jsPDF('p', 'pt', 'a4');
    pdf.setFontSize(30);
    pdf.text(title, marginLeft, marginTop);

    // Convertir le tableau en image
    html2canvas(table, { scale: 2 }).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const pageWidth = pdf.internal.pageSize.getWidth();
        const imgWidth = pageWidth - marginLeft - marginRight;
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        const contentY = marginTop + 30;

        pdf.addImage(imgData, 'PNG', marginLeft, contentY, imgWidth, imgHeight);
        pdf.save(fileName + '.pdf');
    }).catch(err => {
        console.error("Erreur lors de la génération du PDF :", err);
        // pas besoin d'alerte si tu veux éviter les popups
    });
}


// ----------- GENERATE FILE NAME -----------
function generateFileName(title) {
    const date = new Date().toISOString().split("T")[0];
    return title.replace(/\s+/g, "_") + "_" + date;
}

// ----------- LISTEN TO BUTTON CLICK -----------
document.getElementById("exportPdf").addEventListener("click", function () {
    exportToPDF("table", "table-title");
});


// Fonction pour exporter en Excel (seulement les 3 premières colonnes)
function exportToExcel() {
    const table = document.querySelector('.dataTable');
    const data = [];
    const title = document.getElementById('table-title') ? document.getElementById('table-title').value : 'List Of Categories';

    // Parcourir les lignes du tableau (en-tête inclus)
    const rows = table.querySelectorAll('tr');
    rows.forEach(row => {
        const rowData = [];
        const cells = row.querySelectorAll('th, td');

        // Prendre seulement les 3 premières colonnes
        for (let i = 0; i < 3 && i < cells.length; i++) {
            rowData.push(cells[i].innerText);
        }

        data.push(rowData);
    });

    // Créer un classeur Excel
    const ws = XLSX.utils.aoa_to_sheet(data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Categories');

    // Exporter le fichier
    XLSX.writeFile(wb, title + '.xlsx');
}

// Fonction pour imprimer (seulement les 3 premières colonnes)
function printTable() {
    const originalTable = document.querySelector('.dataTable');
    const clonedTable = originalTable.cloneNode(true);

    // Cacher la 4ème colonne (Created Date) dans le clone
    const rows = clonedTable.querySelectorAll('tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td, th');
        if (cells.length > 3) {
            cells[3].style.display = 'none';
        }
    });

    // Créer une nouvelle fenêtre pour l'impression
    const printWindow = window.open('', '_blank');
    const title = document.getElementById('table-title') ? document.getElementById('table-title').value : 'List Of Categories';

    printWindow.document.write(`
        <html>
            <head>
                <title>${title}</title>
                <style>
                    body { font-family: Arial, sans-serif; }
                    table { width: 100%; border-collapse: collapse; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; }
                    @media print {
                        body { margin: 0; }
                    }
                </style>
            </head>
            <body>
                <h2>${title}</h2>
                <p> The Date : ${new Date().toLocaleDateString()}</p>
                ${clonedTable.outerHTML}
            </body>
        </html>
    `);

    printWindow.document.close();
    printWindow.focus();

    // Attendre que le contenu soit chargé avant d'imprimer
    printWindow.onload = function () {
        printWindow.print();
        printWindow.close();
    };
}
