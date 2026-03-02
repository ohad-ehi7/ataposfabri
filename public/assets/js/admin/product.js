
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
