$(document).ready(function () {

	// Créer l'élément de recherche
	var searchHtml = '<div class="text-right">';
	searchHtml += '<input type="search" id="searchInput" class="form-control" placeholder="Quick and easy search...">';
	searchHtml += '</div>';
	$('#searchContainer').html(searchHtml);

	// Initialiser DataTables
	var table = $('#table').DataTable({
		dom: 'Brt',
		ordering: true
	});

	// Lier l'élément de recherche personnalisé à la fonction de recherche de DataTables
	$('#searchInput').on('keyup', function () {
		table.search(this.value).draw();
	});

	// Filtrer par date lors du changement dans le champ de saisie de date
	$('#dateFilter').on('change', function () {
		var dateValue = this.value;
		table.column(0).search(dateValue).draw();
	});
});