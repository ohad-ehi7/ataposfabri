function displayDateTime(){
	let curDate = new Date();
	
	// Format date
	let options = { month: 'long', day: 'numeric' };
	let formattedDate = curDate.toLocaleDateString('en-US', options); // Output: "May 27"

	// Format time
	options = { hour: 'numeric', minute: 'numeric', second: 'numeric', hour12: true };
	let formattedTime = curDate.toLocaleTimeString('en-US', options); // Output: "12:00:52 PM"

	// Combine formatted date and time
	let formattedDateTime = `${formattedDate}, ${formattedTime}`;

	// setting the value the the view
	document.getElementById('curDateTime').innerText = formattedDateTime;
}

window.onload = function(){
	displayDateTime();
	setInterval(displayDateTime, 1000);
}