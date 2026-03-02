<div class="modal fade" id="factureModal" tabindex="-1" aria-labelledby="factureModalLabel" aria-hidden="true"
	data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-dark text-white">
				<h1 class="modal-title fs-5" id="factureModalLabel">Factures</h1>
				<div id="searchContainer" class="col-md-6 text-start">
					<input type="search" class="form-control" id="searchInput">
				</div>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div style="height: 80vh; overflow-y: auto;" class="card">
				<div class="card-body">
					<div class="selectedItem mb-3 p-2 border rounded">
						<h5>Selected Items</h5>
						<div id="selectedItemsList" style="display:flex; flex-wrap:wrap; gap:10px;"></div>
					</div>
					<hr class="fw-bold" style="border: 1px solid black">

					<table id="factureTable" class="table table-striped table-bordered mt-2" style="width:100%">
						<thead class="table-light">
							<tr>
								<th>Barre Code</th>
								<th>Product</th>
								<th>Price</th>
								<th>Quantity</th>
								<th>Alert Threshold</th>
								<th>Category</th>
								<th>Subcategory</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($itemLookupData as $itemLookup_prod)
							@if ($itemLookup_prod->quantity > 0)
							<tr>
								<td>{{ $itemLookup_prod->barcode }}</td>
								<td>{{ $itemLookup_prod->product_name }}</td>
								<td>
									{{ number_format($itemLookup_prod->price, 2) }}
									{{ $itemLookup_prod->currency->symbol ?? $itemLookup_prod->currency->currency_abbrv
									}}
								</td>
								<td>
									<span class="badge bg-success">{{ $itemLookup_prod->quantity }}</span>
								</td>
								<td>{{ $itemLookup_prod->alert_threshold }}</td>
								<td>{{ $itemLookup_prod->subcategory->category->name }}</td>
								<td>{{ $itemLookup_prod->subcategory->name }}</td>
								<td>
									<button data-barcode="{{ $itemLookup_prod->barcode }}"
										data-name="{{ $itemLookup_prod->product_name }}"
										class="btn btn-info btn-sm add-to-list text-center">
										<i class="fas fa-plus"></i> Add To List
									</button>
								</td>
							</tr>
							@endif
							@endforeach
						</tbody>
					</table>
				</div>

				<div class="card-footer" style="display: flex; justify-content: flex-end; gap: 10px;">
					<button class="btn btn-danger btn-glass">Cancel</button>
					<button class="btn btn-primary btn-glass">Generate</button>
				</div>
			</div>
		</div>
	</div>
</div>