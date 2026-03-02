$(document).ready(() => {
	// !!THE ADD FUNCTION IS INSIDE OF THE POS.JS FILE!!

	// --DELETE FUNCTION
	$(".exchangeCurrencyDel").on('click', function (e) {
		e.preventDefault();
		let echangeCurrId = $(this).data('id');

		Swal.fire({
			title: 'Confirmation',
			text: 'Do you really want to delete this Exchange Currency ?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes',
			cancelButtonText: 'No'
		}).then((result) => {
			if (result.isConfirmed) {
				Swal.fire({
					title: 'Deleted!',
					text: 'Exchange Currency has been deleted.',
					icon: 'success',
					confirmButtonText: 'OK'
				}).then(() => {
					window.location.href = delExchangeUrl + '?echangeCurrId=' + echangeCurrId;
				});
			}
		});
	});
});
