// - <Script> ------------------

	// ------------- OUTPUT FILENAME CONSTRUCTION
	const title = document.getElementById('table-title').value;
	let curDate = new Date(); //getting the `current datetime` /#/ Output: `Mon May 27 2024 12:00:52 GMT-0400 (Eastern Daylight Time)`
	let datePart = curDate.toDateString(); //extract the date from the `current datetime` /#/ Output: `Mon May 27 2024`
	let timePart = curDate.toTimeString().split(' ')[0]; // extract time and remove timezone info /#/ Output: `12:03:39`
	let comb = title+'-'+datePart+'-'+timePart;
	let file_name = comb.toLowerCase().replace(/ /g, '_');

	// ----------- EXPORT THE TABLE AS PDF -----------
	document.getElementById('eportPdf').addEventListener('click', function() {
		const { jsPDF } = window.jspdf;
		const table = document.getElementById('table');

		// Define margins
		const marginTop = 30;
		const marginLeft = 20;
		const marginRight = 20;
		const marginBottom = 30;

		// Create a new jsPDF instance
		const pdf = new jsPDF('p', 'pt', 'a4');

		pdf.setFontSize(18);
		pdf.text(marginLeft, marginTop, title);

		html2canvas(table).then(canvas => {
			const imgData = canvas.toDataURL('image/png');

			// Calculate the width and height of the image in the PDF
			// const imgWidth = pdf.internal.pageSize.getWidth();  //when no margin is set
			const imgWidth = pdf.internal.pageSize.getWidth() - marginLeft - marginRight; //when margin is set
			const imgHeight = (canvas.height * imgWidth) / canvas.width;

			// Add some space below the title
			const contentY = marginTop + 30;

			// Add the image to the PDF
			// pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight); //when no margin set
			pdf.addImage(imgData, 'PNG', marginLeft, contentY, imgWidth, imgHeight);

			// Save the PDF
			pdf.save(file_name+'.pdf');
		});
	});

	// ----------- EXPORT THE TABLE AS XLSX -----------
	document.getElementById('exportExcel').addEventListener('click', function () {
		const table = document.getElementById('table');
		const wb = XLSX.utils.book_new();
		const ws = XLSX.utils.table_to_sheet(table);

		// Set column widths
		const wscols = [
			{ wch: 20 }, // "wch" is "width in characters"
			{ wch: 20 },
			{ wch: 20 }
		];
		ws['!cols'] = wscols;

		// Add styles to the worksheet
		const range = XLSX.utils.decode_range(ws['!ref']);
		for (let R = range.s.r; R <= range.e.r; ++R) {
			for (let C = range.s.c; C <= range.e.c; ++C) {
				const cell_address = { c: C, r: R };
				const cell_ref = XLSX.utils.encode_cell(cell_address);
				if (!ws[cell_ref]) continue;

				const cellStyle = {}; // Create an empty object to hold cell styles
			}
		}

		XLSX.utils.book_append_sheet(wb, ws, title);
		XLSX.writeFile(wb, file_name + '.xlsx');
	});

	// ----------- PRINT THE TABLE -----------
	// document.getElementById('print').addEventListener('click', function() {
	// 	const table = document.getElementById('table');
	// 	const title = document.getElementById('table-title').value;

	// 	html2canvas(table).then(canvas => {
	// 		const imgData = canvas.toDataURL('image/png');

	// 		// Create a new window
	// 		const printWindow = window.open('', '', 'width=800,height=600');

	// 		// Write the HTML content to the new window
	// 		printWindow.document.write('<html><head><title>' + title + '</title>');
	// 		printWindow.document.write('</head><body>');
	// 		printWindow.document.write('<h1>' + title + '</h1>');
	// 		printWindow.document.write('<img src="' + imgData + '"/>');
	// 		printWindow.document.write('</body></html>');

	// 		// Close the document to render the content
	// 		printWindow.document.close();

	// 		// Wait for the content to load, then trigger the print dialog
	// 		printWindow.onload = function() {
	// 			printWindow.print();
	// 			printWindow.close();
	// 		};
	// 	});
	// });
	document.getElementById('print').addEventListener('click', function() {
    // Créer un conteneur pour l'impression
    const printContent = `
        <div style="font-family: Arial, sans-serif; padding: 20px;">
            <h2 style="text-align: center; margin-bottom: 20px;">${document.getElementById('table-title').value || 'List Of Sales'}</h2>

            ${document.getElementById('table').outerHTML}

            <div style="text-align: right; margin-top: 20px; font-style: italic; font-size: 12px; color: #666;">
                ${new Date().toLocaleString()}
            </div>
        </div>
    `;

    // Ouvrir une nouvelle fenêtre pour l'impression
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>Print</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    @page { size: auto; margin: 10mm; }
                    body { margin: 0; padding: 15px; color: #000; }
                    table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
                    th, td { padding: 8px; border: 1px solid #ddd; }
                    th { background-color: #f2f2f2; font-weight: bold; }
                    .text-center { text-align: center; }
                    .text-danger { color: #dc3545; }
                    .text-success { color: #28a745; }
                    .fw-bold { font-weight: bold; }
                    .fst-italic { font-style: italic; }
                    .text-uppercase { text-transform: uppercase; }
                </style>
            </head>
            <body>
                ${printContent}
                <script>
                    window.onload = function() {
                        setTimeout(function() {
                            window.print();
                            window.close();
                        }, 200);
                    };
                </script>
            </body>
        </html>
    `);
    printWindow.document.close();
});

// ------------------ </Script> -
