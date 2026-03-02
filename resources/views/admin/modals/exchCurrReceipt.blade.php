<div class="modal fade" id="exchangeReceiptModal" tabindex="-1" role="dialog"
	aria-labelledby="exchangeReceiptModalLabel" aria-hidden="true" data-bs-keyboard="false">
	<div class="modal-dialog" role="document">
		<div style="height: 90vh; overflow-y: auto;" class="modal-content">
			<div class="modal-header" id="ModalHeaderExchangeReceipt">
				<h5 class="modal-title" id="exchangeReceiptModalLabel"
					style="display: flex; justify-content: center; align-items: center; width: 100%;">
					<button type="button" class="btn btn-primary btn-lg" id="printExchangeReceipt">
						<i class="fa fa-print"></i> Print
					</button>
				</h5>
			</div>

			<div class="modal-body d-flex justify-content-center">
				<div id="exchangeReceiptContent" class="receipt p-3 bg-white"
					style="color: #000; background-color: #f0f0f0; width: 90%; font-size: 20px; font-weight:bold; font-family: 'Courier New', monospace;">

					<!-- Header -->
					<div class="header text-center mb-2">
						<div id="exchangeReceiptLogoContainer" class="mb-2">
							<img id="exchangeReceiptLogo" src="" alt="Company Logo" style="max-width: 170px;" />
						</div>
						<h5 id="exchangeReceiptTitle" class="mb-0 fw-bold text-uppercase"></h5>
						<small id="exchangeReceiptDesc" class="text-muted d-block"></small>
					</div>

					<hr class="my-2" />

					<!-- Body -->
					<div class="content" id="exchangeReceiptBody"></div>

					<!-- Footer -->
					<div style="width: 95%; margin-left: 25px" class="footer text-center mt-3">
						<p id="exchangeReceiptSlogan" class="d-block text-center">
							THANK YOU FOR CHOOSING OUR EXCHANGE SERVICE <br>
							<span id="exchangeCompanyContact" style="font-size: 14px;"></span>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>