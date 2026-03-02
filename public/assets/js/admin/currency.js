// ---ADD FUNCTION

$(document).ready(function () {
	$('#addCurrencyForm').on('submit', function (e) {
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
				toastr.success('Currency Added successfully!');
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
		$(".currencyRow").on('contextmenu', function(e){
			e.preventDefault(); // prevent the menu to display on 'right click'
			let currId = $(this).data('id');

			// Show a SweetAlert confirmation dialog
			Swal.fire({
				title: 'Confirmation',
				text: 'Do you really want to delete this currency ?',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Yes',
				cancelButtonText: 'No'
			}).then((result) => {
				// If the user confirms the action
				if (result.isConfirmed) {
					console.log(currId);
					window.location.href = deleteCurrencyUrl+'?currId='+currId;
				}
			});
		});
	});



// ---UPDATE FUNCTION

$(document).ready(function () {
	$('#updCurrencyForm').on('submit', function (e) {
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
				toastr.success('Currency updated successfully!');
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




// ---POPULATE UPDATE MODAL
	$(document).ready(() => {
	$(document).on('dblclick', '.currencyRow', function () {
		let currId = $(this).data('id');
		let user_id = $(this).data('user_id');
		let currency_name = $(this).data('currency_name');
		let currency_abbrv = $(this).data('currency_abbvr');

		console.log(currId, user_id, currency_abbrv, currency_name)

		$('#currencyId').val(currId);
		$('#user-id').val(user_id);
		$('#currency-name').val(currency_name);
		$('#currencyAbbrv').val(currency_abbrv);


		// launch the 'Edit Modal'
		$('#currencyEdit').modal('show');
	});
});