function getStaticDateTime() {
	let curDate = new Date();
	
	// Format date
	let day = ("0" + curDate.getDate()).slice(-2);
	let month = ("0" + (curDate.getMonth() + 1)).slice(-2);
	let year = curDate.getFullYear().toString().slice(-2);

	let formattedDate = `${day}/${month}/${year}`;

	// Format time
	let hours = curDate.getHours();
	let minutes = ("0" + curDate.getMinutes()).slice(-2);
	let ampm = hours >= 12 ? 'PM' : 'AM';
	hours = hours % 12;
	hours = hours ? hours : 12; // Handle midnight

	let formattedTime = `${("0" + hours).slice(-2)}:${minutes} ${ampm}`;

	// Combine formatted date and time
	let formattedDateTime = `${formattedDate}, ${formattedTime}`;

	// setting the value to the view
	return formattedDateTime;
}