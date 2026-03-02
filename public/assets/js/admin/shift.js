// - <Script> ------------------

	// ------------- SHOW MODAL TO EDIT Shift (on double clicked on the html row) -------------
	$(document).ready( ()=>{
		$(document).on('dblclick', '.tb-row', function(){
			// getting the values from the 'datasets'
			let shiftId = $(this).data('id');
			let shiftName = $(this).data('name');
			let startAt = $(this).data('startat');
			let endAt = $(this).data('endat');

			// setting up those values to their respective IDs in the 'Edit Modal'
			$('#id').val(shiftId);
			$('#shift_name').val(shiftName);
			$('#start_at').val(startAt);
			$('#end_at').val(endAt);

			// launch the 'Edit Modal'
			$('#shiftEdit').modal('show');
		});
	});

	// ----------- FUNCTION TO DELETE SHIFT ON 'table row right click' (Including  a confirm Dialog) -----------
	$(document).ready(()=>{
		$(".tb-row").on('contextmenu', function(e){
			e.preventDefault(); // prevent the menu to display on 'right click'
			let shiftId = $(this).data('id');

			// Show a SweetAlert confirmation dialog
			Swal.fire({
				title: 'Confirmation',
				text: 'Do you really want to delete this shift ?',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Yes',
				cancelButtonText: 'No'
			}).then((result) => {
				// If the user confirms the action
				if (result.isConfirmed) {
					console.log(shiftId);
					window.location.href = deleteShiftUrl+'?shiftId='+shiftId;
				}
			});
		});
	});

	// ------------- PREVENT THE MODAL TO DISMISS ONCE IT FOUND ERROR IN THE REQUEST WHEN ADDING A NEW 'SHIFT'
	$(document).ready(function() {
		$('#shiftAdd').on('submit', 'form', function(e) {
			e.preventDefault(); // Prevent default form submission
			
			const formData = $(this).serialize(); // Get form data
			
			$.ajax({
				url: $(this).attr('action'), // Form action URL
				method: 'POST',
				data: formData,
				success: function(response) {
					toastr.success('Shift added successfully');
					location.reload();
					// Handle successful form submission (e.g., close modal, display success message)
					$('#shiftAdd').modal('hide');
				},
				error: function(error) {
					// Handle errors (e.g., display error messages within the modal)
					const errors = error.responseJSON.errors; // Assuming Laravel returns JSON errors
					// Loop through errors and display them in the modal
					let errorMessage = '';
					for (const field in errors) {
						errorMessage += `<h6>${errors[field][0]}</h6>`;
					}
					console.log(errorMessage);
					$('#shiftCheckoutAdd').html(errorMessage);
				}
			});
		});
		
		// ------------- PREVENT THE MODAL TO DISMISS ONCE IT FOUND ERROR IN THE REQUEST WHEN EDITING A NEW 'SHIFT'
		$('#shiftEdit').on('submit', 'form', function(e) {
			e.preventDefault(); // Prevent default form submission
			
			const formData = $(this).serialize(); // Get form data
			$.ajax({
				url: $(this).attr('action'), // Form action URL
				method: 'POST',
				data: formData,
				success: function(response) {
					toastr.success('Shift edited successfully');
					location.reload();
					// Handle successful form submission (e.g., close modal, display success message)
					$('#shiftEdit').modal('hide');
				},
				error: function(error) {
					// Handle errors (e.g., display error messages within the modal)
					const errors = error.responseJSON.errors; // Assuming Laravel returns JSON errors
					
					// Loop through errors and display them in the modal
					let errorMessage = '';
					for (const field in errors) {
						errorMessage += `<h6>${errors[field][0]}</h6>`;
					}
					
					$('#shiftCheckoutEdit').html(errorMessage);
				}
			});
		});
	});

// ------------------ </Script> -