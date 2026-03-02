// ---ADD FUNCTION

$(document).ready(function () {
	$('#addExchangeRateForm').on('submit', function (e) {
		e.preventDefault();

		let form = $(this);
		let url = form.attr('action');
		let data = form.serialize();

		$.ajax({
			url: url,
			method: 'POST',
			data: data,
			success: function (response) {
				form[0].reset();
				$('.modal').modal('hide');
				toastr.success('ExchangeRate Added successfully!');
				location.reload();
			},
			error: function (xhr) {
				if (xhr.status === 422) {
					const errors = xhr.responseJSON.errors;
					$.each(errors, function (key, message) {
						toastr.error(message[0]);
					});
				} else {
					toastr.error('Something went wrong.');
				}
			}
		});
	});
});


// ---DELETE FUNCTION

	$(document).ready(()=>{
		$(".exchangeCurrencyRow").on('contextmenu', function(e){
			e.preventDefault(); // prevent the menu to display on 'right click'
			let exchange_id = $(this).data('id');

			// Show a SweetAlert confirmation dialog
			Swal.fire({
				title: 'Confirmation',
				text: 'Do you really want to delete this ExchangeRate ?',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Yes',
				cancelButtonText: 'No'
			}).then((result) => {
				// If the user confirms the action
				if (result.isConfirmed) {
					console.log(exchange_id);
					window.location.href = deleteExchangeUrl+'?exchange_id='+exchange_id;
				}
			});
		});
	});


// ---UPDATE FUNCTION
$(document).ready(function () {
	$('#updExchangeRateForm').on('submit', function (e) {
		e.preventDefault();

		let form = $(this);
		let url = form.attr('action');
		let data = form.serialize();

		$.ajax({
			url: url,
			method: 'POST',
			data: data,
			success: function (response) {
				form[0].reset();
				$('.modal').modal('hide');
				toastr.success('Exchange updated successfully!');
				location.reload();
			},
			error: function (xhr) {
				if (xhr.status === 422) {
					const errors = xhr.responseJSON.errors;
					$.each(errors, function (key, message) {
						toastr.error(message[0]);
					});
				} else {
					toastr.error('Something went wrong.');
				}
			}
		});
	});
});

// ---UPDATE MODAL POPULATION

	$(document).ready(() => {
	$(document).on('dblclick', '.exchangeCurrencyRow', function () {
		let exchangeID = $(this).data('id');
		let currency_id = $(this).data('currency_id');
		let rate_buying = $(this).data('rate_buying');
		let rate_sales = $(this).data('rate_sales');

		console.log(exchangeID, currency_id, rate_buying, rate_sales)

		$('#exchangeID').val(exchangeID);
		$('#updCurrencyID').val(currency_id);
		$('#updRateBuying').val(rate_buying);
		$('#updRateSale').val(rate_sales);


		// launch the 'Edit Modal'
		$('#exchangeRateUpd').modal('show');
	});
});