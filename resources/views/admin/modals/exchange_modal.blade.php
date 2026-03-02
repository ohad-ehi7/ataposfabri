<!-- EXCHANGE CURRENCY MODAL -->
<div class="modal fade" id="exchangeModalId" tabindex="-1" aria-labelledby="exchangeCurrencyModalLabel"
	aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
		<div class="modal-content border-0 shadow-lg rounded-4">

			<div class="modal-header bg-primary text-white">
				<h1 class="modal-title fs-5 fw-bold d-flex align-items-center gap-2" id="exchangeCurrencyModalLabel">
					<i class="bi bi-currency-exchange"></i> Exchange Currency History
				</h1>
				<button type="button" id="printExchangeBtn" class="btn btn-danger btn-sm me-2">
					<i class="bi bi-printer"></i> Imprimer
				</button>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
					aria-label="Close"></button>
			</div>

			<div class="modal-body p-0">
				<div class="card border-0 rounded-0" style="height: 80vh;">
					<div class="table-responsive" style="max-height: 80vh; overflow-y: auto;">
						<table id="exchangeTable" class="table table-hover table-striped align-middle mb-0 text-center">
							<thead class="table-light sticky-top">
								<tr>
									<th class="fw-bold text-uppercase">Code</th>
									<th class="fw-bold text-uppercase">Clerk</th>
									<th class="fw-bold text-uppercase">Customer</th>
									<th class="fw-bold text-uppercase">Currency</th>
									<th class="fw-bold text-uppercase">Type</th>
									<th class="fw-bold text-uppercase">Rate</th>
									<th class="fw-bold text-uppercase">Amount</th>
									<th class="fw-bold text-uppercase">Equivalent</th>
									<th class="fw-bold text-uppercase">Created</th>
									<th class="fw-bold text-uppercase">Action</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($exchangeData as $fetchSingleExchange)
								<tr class="align-middle">
									<td><span class="badge bg-secondary px-3 py-2 text-white">{{
											$fetchSingleExchange['code'] }}</span>
									</td>
									<td>{{ $fetchSingleExchange['user_name'] }}</td>
									<td>{{ $fetchSingleExchange['customer_fullname'] }}</td>
									<td>
										<span class="fw-semibold">{{ $fetchSingleExchange['currency_name'] }}</span>
										{{-- <small class="text-muted">[{{ $fetchSingleExchange['currency_code']
											}}]</small> --}}
									</td>
									<td>
										<span
											class="badge {{ $fetchSingleExchange['type_exchange'] == 1 ? 'bg-success' : 'bg-warning text-dark' }}">
											{{ $fetchSingleExchange['type_exchange'] == 1
											? 'Rate Buying'
											: 'Rate
											Selling' }}
										</span>
									</td>
									<td class="text-primary fw-semibold">
										{{ $fetchSingleExchange['exchange_rate_value'] }}
										<small class="text-muted">{{ $fetchSingleExchange['rate_currency_abbrv']
											}}</small>
									</td>
									<td class="text-success fw-semibold">
										{{ $fetchSingleExchange['exchange_amount'] }}
										<small class="text-muted">{{ $fetchSingleExchange['amount_currency_abbrv']
											}}</small>
									</td>
									<td class="text-info fw-semibold">
										{{ $fetchSingleExchange['equivalent_amount'] }}
										<small class="text-muted">{{ $fetchSingleExchange['equivalent_currency_abbrv']
											}}</small>
									</td>
									<td><small class="text-muted">{{
											\Carbon\Carbon::parse($fetchSingleExchange['created_at'])->format('d M Y,
											h:i A') }}</small>
									</td>
									<td class="text-center">
										<div class="d-flex justify-content-center gap-2">
											<button class="btn btn-sm btn-outline-info btn-receipt exchangeReprint"
												title="Receipt">
												<i class="bi bi-receipt"></i> Receipt
											</button>
										</div>
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>


		</div>
	</div>
</div>

<script>
	document.addEventListener('DOMContentLoaded', function () {
    const printBtn = document.getElementById('printExchangeBtn');

    printBtn.addEventListener('click', function () {
        // Sélectionner le contenu à imprimer
        const tableContent = document.querySelector('#exchangeTable').outerHTML;

        // Obtenir la date du jour formatée
        const currentDate = new Date();
        const formattedDate = currentDate.toLocaleDateString('fr-FR', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // Ouvrir une nouvelle fenêtre pour impression
        const printWindow = window.open('', '', 'width=900,height=700');

        // Contenu de l’impression
        printWindow.document.write(`
            <html>
                <head>
                    <title>Exchange Currency History</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            text-align: center;
                            padding: 20px;
                        }
                        .header-title {
                            font-size: 20px;
                            font-weight: bold;
                            text-transform: uppercase;
                            margin-bottom: 5px;
                        }
                        .header-date {
                            font-size: 14px;
                            margin-bottom: 10px;
                        }
                        .separator {
                            border-top: 1px solid #000;
                            width: 100%;
                            margin: 10px 0 20px 0;
                        }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                            margin-top: 10px;
                        }
                        th, td {
                            border: 1px solid #ccc;
                            padding: 8px;
                            text-align: center;
                            font-size: 13px;
                        }
                        th {
                            background-color: #f2f2f2;
                            font-weight: bold;
                        }
                        small {
                            color: #666;
                        }
                    </style>
                </head>
                <body>
                    <div class="header-title">Exchange Currency History</div>
                    <div class="header-date">Date : ${formattedDate}</div>
                    <div class="separator"></div>
                    ${tableContent}
                </body>
            </html>
        `);

        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    });
});
</script>