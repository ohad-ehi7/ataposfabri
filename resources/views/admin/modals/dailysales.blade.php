<!-- DAILY SALES MODAL HTML -->
<div class="modal fade" id="dailySales" tabindex="-1" aria-labelledby="dailySalesModalLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="dailySalesModalLabel">Daily Sales</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div style="height: 80vh; overflow-y: auto;" class="card">
                <div class="card-body">
                    <table id="dailyTable" class="table table-striped table-bordered dt-responsive nowrap"
                        style="width:100%">
                        <thead>
                            <tr>
                                <th class="fw-bold fs-4">Invoice No</th>
                                <th class="fw-bold fs-4">Clerk</th>
                                <th class="fw-bold fs-4">Customer</th>
                                <th class="fw-bold fs-4">Items</th>
                                <th class="fw-bold fs-4">Total</th>
                                <th class="fw-bold fs-4">Date</th>
                                <th class="fw-bold fs-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($salesData as $dailySales)
                                <tr data-salecode="{{ $dailySales['sale_code'] }}"
                                    data-clerk="{{ $dailySales['clerk_name'] }}"
                                    data-sale-items="{{ json_encode($dailySales['product_details']) }}"
                                    data-tax="{{ $dailySales['tax'] }}" 
                                    data-discount="{{ $dailySales['discount'] }}"
                                    data-subtotal="{{ $dailySales['subtotal'] }}"
                                    data-total="{{ $dailySales['total'] }}"
                                    data-tendered="{{ $dailySales['tendered_amount'] }}"
                                    data-invoicedate="{{ date('d/m/Y, h:i A', strtotime($dailySales['created_at'])) }}"
                                    data-payment_method="{{ $dailySales['payment_method'] }}"
                                    data-sale_currency="{{ $dailySales['sale_currency'] ?? 'HTG' }}"
                                    data-customer_name="{{ $dailySales['customer_name'] ?? '...' }}">
                                    <td class="fw-bold">{{ $dailySales['sale_code'] }}</td>
                                    <td class="fw-bold">{{ $dailySales['clerk_name'] ?? '.....' }}</td>
                                    <td>{{ $dailySales['customer_name'] ?? '.....' }}</td>
                                    <td class="fw-bold">{{ $dailySales['total_items'] }}</td>
                                    <!-- CORRECTION: Afficher la devise correcte -->
                                    <td class="fw-bold fs-3">{{ $dailySales['sale_currency'] ?? 'HTG' }} {{ number_format($dailySales['total'], 2) }}</td>
                                    <td class="fs-3">
                                        {{ date('d F Y - h:i A', strtotime($dailySales['created_at'])) }}</td>
                                    <td>
                                        <button class="btn btn-info"><i class="fa fa-print reprint"></i></button>
                                        <button class="btn btn-warning"><i
                                                class="fa fa-file-pdf reprintFacture"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
