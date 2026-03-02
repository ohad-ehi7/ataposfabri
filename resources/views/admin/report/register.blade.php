@extends('admin.layouts.app')

@section('style')

	<link rel="stylesheet" href="{{ asset('assets/css/daterangepicker.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/datatables.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/robotoFont.css') }}">
@endsection

@section('content')
	<div class="pagetitle">
		<h1>{{ __('page.Register Report') }}</h1>
		<nav>
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('page.Dashboard') }}</a></li>
				<li class="breadcrumb-item active">{{ __('page.Register Report') }}</li>
			</ol>
		</nav>
	</div>

	<section class="section">
		<div class="row">
			<div class="col-lg-12">
				<div class="input-group justify-content-end mb-3">
					<button type="button" class="btn btn-outline-warning me-2" id="resetFilter">
						<i class="fa fa-refresh"></i>{{ __('page.Reset') }}
					</button>
					<button type="button" class="btn btn-primary" id="dashboard_date_filter">
						<span><i class="fa fa-calendar"></i>{{ __('page.Filter by date') }}</span>
						<i class="fa fa-caret-down"></i>
					</button>
				</div>

				<div class="card">
					<div class="card-body">
						<h5 class="card-title">{{ __('page.Register Summary') }} <small
								class="text-muted">({{ $date }})</small></h5>
						<div class="d-flex justify-content-end mb-2">
							<button id="exportPdf" class="btn btn-sm btn-outline-danger me-2">
								<i class="bi bi-file-earmark-pdf"></i> PDF
							</button>
							<button id="exportExcel" class="btn btn-sm btn-outline-success me-2">
								<i class="bi bi-file-earmark-excel"></i> XLSX
							</button>
							<button id="print" class="btn btn-sm btn-outline-primary">
								<i class="bi bi-printer"></i> PRINT
							</button>
						</div>

						<!-- Title for export -->
						<input type="hidden" id="table-title" value="Reports Register Summary - {{ $date }}">
						<table class="dataTable table table-striped table-hover dt-responsive nowrap">
							<thead>
								<tr>
									<th>{{ __('page.Date') }}</th>
									<th>{{ __('page.Payment Method') }}</th>
									<th>{{ __('page.Currency') }}</th>
									<th>{{ __('page.Transaction Count') }}</th>
									<th>{{ __('page.Total Amount') }}</th>
									<th>{{ __('page.Percentage') }}</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($transactions as $transaction)
									<tr>
										<td>{{ $transaction->sale_date }}</td>
										<td>{{ ucfirst($transaction->payment_method) }}</td>
										<td>{{ $transaction->currency }}</td>
										<td>{{ $transaction->count }}</td>
										<td>{{ number_format($transaction->total, 2) }} {{ $transaction->currency }}</td>
										<td>
											@php
												// Pourcentage par rapport au total de la devise (calculé plus tard)
												$totalForCurrency = $totalsByCurrency[$transaction->currency] ?? 0;
												$percentage = $totalForCurrency > 0 ? ($transaction->total / $totalForCurrency) * 100 : 0;
											@endphp
											{{ number_format($percentage, 1) }}%
										</td>
									</tr>
								@endforeach
							</tbody>
							<tfoot>
								<tr class="fw-bold">
									<td colspan="3" class="text-end">{{ __('page.TOTAL SALES') }}</td>
									<td>{{ $totalTransactions }}</td>
									<td>
										@foreach($totalsByCurrency as $curr => $amount)
											<div>{{ number_format($amount, 2) }} {{ $curr }}</div>
										@endforeach
									</td>
									<td></td>
								</tr>
								<tr class="fw-bold">
									<td colspan="3" class="text-end">{{ __('page.TOTAL PROFIT') }}</td>
									<td></td>
									<td>
										@foreach($profitsByCurrency as $curr => $profit)
											<div>{{ number_format($profit, 2) }} {{ $curr }}</div>
										@endforeach
									</td>
									<td></td>
								</tr>
							</tfoot>
						</table>

						<div class="mt-4" style="height: 300px;">
							<canvas id="paymentChart"></canvas>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection

@section('scripts')
	<script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
	<script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
	<script src="{{ asset('assets/js/cdn/dataTables.bs.min.js') }}"></script>
	<script src="{{ asset('assets/js/cdn/moment.min.js') }}"></script>
	<script src="{{ asset('assets/js/cdn/daterangepicker.js') }}"></script>
	<script src="{{ asset('assets/js/cdn/chart.js') }}"></script>
	<script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>

	<script src="{{ asset('assets/js/admin/daterangepicker.js') }}"></script>
	<script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>
	<script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
	<script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
	<script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

	<script>
		function reloadWithDate(date) {
			const url = new URL(window.location.href);
			url.searchParams.set('date', date);
			window.location.href = url.toString();
		}

		function resetData() {
			const url = new URL(window.location.href);
			url.searchParams.delete('date');
			window.location.href = url.toString();
		}

		$(document).ready(function () {
			// Daterangepicker
			$('#dashboard_date_filter').daterangepicker({
				singleDatePicker: true,
				showDropdowns: true,
				autoUpdateInput: true,
				locale: {
					format: 'YYYY-MM-DD',
					cancelLabel: 'Reset'
				}
			}, function (start, end, label) {
				if (label === 'Reset') {
					resetData();
				} else {
					reloadWithDate(start.format('YYYY-MM-DD'));
				}
			});

			$('#resetFilter').click(function () {
				resetData();
			});

			// --- Graphique (ventes par méthode+devise + profits par devise) ---
			const transactions = @json($transactions);
			const profitByCurrency = @json($profitsByCurrency); // ex: { "HTG": 123.45, "USD": 67.89 }

			let labels = [];
			let data = [];
			let backgroundColors = [];
			const colorPalette = [
				'#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b',
				'#6f42c1', '#858796', '#5a5c69', '#20c9a6', '#e83e8c'
			];

			// 1. Ajouter les ventes par méthode + devise
			transactions.forEach((t, index) => {
				const method = t.payment_method.charAt(0).toUpperCase() + t.payment_method.slice(1);
				labels.push(method + ' ' + t.currency);
				data.push(parseFloat(t.total));
				backgroundColors.push(colorPalette[index % colorPalette.length]);
			});

			// 2. Ajouter les profits par devise avec couleurs spécifiques
			const profitEntries = Object.entries(profitByCurrency);
			profitEntries.forEach(([currency, amount]) => {
				labels.push('Profit ' + currency);
				data.push(parseFloat(amount));
				if (currency === 'HTG') {
					backgroundColors.push('#5a5c69');
				} else if (currency === 'USD') {
					backgroundColors.push('#f6c23e');
				} else {
					backgroundColors.push('#b33939'); // couleur par défaut
				}
			});

			const ctx = document.getElementById('paymentChart').getContext('2d');
			const chart = new Chart(ctx, {
				type: 'doughnut',
				data: {
					labels: labels,
					datasets: [{
						label: 'Amount',
						data: data,
						backgroundColor: backgroundColors,
						hoverBackgroundColor: backgroundColors.map(c => c + 'dd'),
						hoverBorderColor: "rgba(234, 236, 244, 1)",
					}]
				},
				options: {
					maintainAspectRatio: false,
					plugins: {
						legend: {
							position: 'right',
							labels: {
								usePointStyle: true,
								padding: 20
							}
						},
						tooltip: {
							callbacks: {
								label: function (context) {
									let label = context.label || '';
									if (label) label += ': ';
									// Format monétaire (le symbole exact importe peu)
									label += new Intl.NumberFormat('en-US', {
										style: 'currency',
										currency: 'USD'
									}).format(context.raw);
									return label;
								}
							}
						}
					}
				}
			});

			// --- DataTable ---
			var table = $('.dataTable').DataTable({
				pagingType: "full_numbers",
				info: false,
				language: {
					paginate: {
						previous: "&laquo;",
						next: "&raquo;"
					}
				},
				lengthChange: false,
				searching: false,
				initComplete: function () {
					$(this.api().table().container())
						.find('.dataTables_paginate')
						.addClass('d-flex justify-content-end');
				}
			});
		});




		// assets/js/admin/export_file_buttons.js

/**
 * Exporte la table DataTable au format PDF via jsPDF + autoTable
 * Inclut les lignes du tfoot
 */
function exportToPDF(tableSelector = '.dataTable', title = 'Rapport') {
    const table = $(tableSelector).DataTable();
    const data = table.rows({ search: 'applied' }).data();

    if (data.length === 0 && $(tableSelector + ' tfoot tr').length === 0) {
        toastr.warning('Aucune donnée à exporter');
        return;
    }

    // Récupérer les en-têtes
    const headers = [];
    $(tableSelector + ' thead th').each(function() {
        headers.push($(this).text().trim());
    });

    // Récupérer les lignes du corps (filtrées)
    const bodyRows = [];
    $(table.rows({ search: 'applied' }).nodes()).each(function() {
        const cells = [];
        $(this).find('td').each(function() {
            let text = $(this).text().trim().replace(/\s+/g, ' ');
            cells.push(text);
        });
        bodyRows.push(cells);
    });

    // Récupérer les lignes du pied (tfoot)
    const footerRows = [];
    $(tableSelector + ' tfoot tr').each(function() {
        const cells = [];
        $(this).find('td').each(function() {
            let text = $(this).text().trim().replace(/\s+/g, ' ');
            cells.push(text);
        });
        footerRows.push(cells);
    });

    // Fusionner corps et pied
    const allRows = bodyRows.concat(footerRows);

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('landscape');

    doc.setFontSize(16);
    doc.text(title, 14, 15);
    doc.setFontSize(10);
    doc.text(`Généré le : ${new Date().toLocaleDateString()}`, 14, 22);

    doc.autoTable({
        head: [headers],
        body: allRows,
        startY: 30,
        theme: 'striped',
        styles: { fontSize: 8, cellPadding: 2 },
        headStyles: { fillColor: [41, 128, 185], textColor: 255 },
        // Style différent pour les lignes de pied
        didParseCell: function(data) {
            if (data.row.index >= bodyRows.length) {
                // C'est une ligne de pied
                data.cell.styles.fontStyle = 'bold';
                data.cell.styles.fillColor = [240, 240, 240];
            }
        },
        alternateRowStyles: { fillColor: [245, 245, 245] },
        margin: { left: 10, right: 10 },
        didDrawPage: function(data) {
            doc.setFontSize(8);
            doc.text(`Page ${data.pageNumber}`, doc.internal.pageSize.width - 20, doc.internal.pageSize.height - 10);
        }
    });

    doc.save(`${title.replace(/\s+/g, '_')}.pdf`);
}

/**
 * Exporte la table DataTable au format Excel (XLSX) avec tfoot
 */
function exportToExcel(tableSelector = '.dataTable', title = 'Rapport') {
    const table = $(tableSelector).DataTable();
    const data = table.rows({ search: 'applied' }).data();

    if (data.length === 0 && $(tableSelector + ' tfoot tr').length === 0) {
        toastr.warning('Aucune donnée à exporter');
        return;
    }

    const headers = [];
    $(tableSelector + ' thead th').each(function() {
        headers.push($(this).text().trim());
    });

    // Lignes du corps
    const bodyRows = [];
    $(table.rows({ search: 'applied' }).nodes()).each(function() {
        const row = [];
        $(this).find('td').each(function() {
            let text = $(this).text().trim().replace(/\s+/g, ' ');
            row.push(text);
        });
        bodyRows.push(row);
    });

    // Lignes du pied
    const footerRows = [];
    $(tableSelector + ' tfoot tr').each(function() {
        const row = [];
        $(this).find('td').each(function() {
            let text = $(this).text().trim().replace(/\s+/g, ' ');
            row.push(text);
        });
        footerRows.push(row);
    });

    const allRows = bodyRows.concat(footerRows);

    const wb = XLSX.utils.book_new();
    const wsData = [headers, ...allRows];
    const ws = XLSX.utils.aoa_to_sheet(wsData);

    const colWidths = [];
    headers.forEach((header, i) => {
        let maxLen = header.length;
        allRows.forEach(row => {
            if (row[i] && row[i].length > maxLen) maxLen = row[i].length;
        });
        colWidths.push({ wch: maxLen + 2 });
    });
    ws['!cols'] = colWidths;

    XLSX.utils.book_append_sheet(wb, ws, 'Rapport');
    XLSX.writeFile(wb, `${title.replace(/\s+/g, '_')}.xlsx`);
}

/**
 * Imprime la table DataTable avec tfoot
 */
function printTable(tableSelector = '.dataTable', title = 'Rapport') {
    const table = $(tableSelector).DataTable();
    const data = table.rows({ search: 'applied' }).data();

    if (data.length === 0 && $(tableSelector + ' tfoot tr').length === 0) {
        toastr.warning('Aucune donnée à imprimer');
        return;
    }

    const headers = [];
    $(tableSelector + ' thead th').each(function() {
        headers.push($(this).text().trim());
    });

    // Construire le HTML
    let html = `
        <html>
        <head>
            <title>${title}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h1 { font-size: 18px; margin-bottom: 5px; }
                .date { font-size: 12px; color: #666; margin-bottom: 20px; }
                table { border-collapse: collapse; width: 100%; font-size: 12px; }
                th { background-color: #2c3e50; color: white; padding: 8px; text-align: left; }
                td { border: 1px solid #ddd; padding: 6px; }
                tr:nth-child(even) { background-color: #f9f9f9; }
                tfoot tr { font-weight: bold; background-color: #e9ecef; }
                .footer { margin-top: 20px; font-size: 10px; text-align: center; color: #999; }
            </style>
        </head>
        <body>
            <h1>${title}</h1>
            <div class="date">Généré le : ${new Date().toLocaleDateString()}</div>
            <table>
                <thead><tr>${headers.map(h => `<th>${h}</th>`).join('')}</tr></thead>
                <tbody>
    `;

    $(table.rows({ search: 'applied' }).nodes()).each(function() {
        html += '<tr>';
        $(this).find('td').each(function() {
            let text = $(this).text().trim().replace(/\s+/g, ' ');
            html += `<td>${text}</td>`;
        });
        html += '</tr>';
    });

    html += `</tbody>`;

    // Ajouter le tfoot
    if ($(tableSelector + ' tfoot tr').length > 0) {
        html += `<tfoot>`;
        $(tableSelector + ' tfoot tr').each(function() {
            html += '<tr>';
            $(this).find('td').each(function() {
                let text = $(this).text().trim().replace(/\s+/g, ' ');
                html += `<td>${text}</td>`;
            });
            html += '</tr>';
        });
        html += `</tfoot>`;
    }

    html += `
            </table>
            <div class="footer">Rapport généré automatiquement</div>
        </body>
        </html>
    `;

    const printWindow = window.open('', '_blank');
    printWindow.document.write(html);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
}

// Attacher les événements aux boutons
$(document).ready(function() {
    $('#exportPdf').on('click', function() {
        const title = $('#table-title').val() || 'Rapport';
        exportToPDF('.dataTable', title);
    });

    $('#exportExcel').on('click', function() {
        const title = $('#table-title').val() || 'Rapport';
        exportToExcel('.dataTable', title);
    });

    $('#print').on('click', function() {
        const title = $('#table-title').val() || 'Rapport';
        printTable('.dataTable', title);
    });
});
	</script>
@endsection