// THE CODE THAT MAKE THE EXECUTE THE READ ALL FUNCTION

document.getElementById("clearAllButton").addEventListener("click", function () {
	const notificationIds = [];
	document.querySelectorAll('.tb-row').forEach(row => {
		notificationIds.push(row.getAttribute('data-id'));
	});

	const url = this.getAttribute("data-url");
	const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

	if (notificationIds.length > 0) {
		fetch(url, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-CSRF-TOKEN': csrfToken,
			},
			body: JSON.stringify({ notificationIds: notificationIds })
		})
			.then(response => response.json())
			.then(data => {
				toastr.success('All notifications has been cleared ');
				location.reload();
			})
			.catch(error => {
				console.error('Error deleting notifications:', error);
			});
	} else {
		toastr.info('There is no notifications to clear ');
	}
});