// ============================================
// VARIABLES GLOBALES (définies dans Blade)
// ============================================
// let deleteCusUrl = "{{ route('admin.customer.del') }}";
// let customerDetailUrlBase = "{{ url('customer/details') }}";

let currentCurrencyAbbrv = ''; // sera mis à jour après chargement
let currentCustomerId = null;
let currentSaleId = null;
let allSalesData = [];

// ============================================
// ADD CUSTOMER (AJAX)
// ============================================
$(document).ready(function () {
    $('#customerAddForm').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            success: function (response) {
                toastr.success('Customer added successfully');
                $('#customerAdd').modal('hide');
                location.reload();
            },
            error: function (error) {
                const errors = error.responseJSON.errors;
                $('small.text-danger').html('');
                for (const field in errors) {
                    $(`#error-${field}`).html(errors[field][0]);
                }
            }
        });
    });
});

// ============================================
// DATATABLE INITIALISATION
// ============================================
$(document).ready(function () {
    var table = $('.dataTable').DataTable({
        pageLength: 100,
        pagingType: "full_numbers",
        info: false,
        language: {
            paginate: {
                previous: "&laquo;",
                next: "&raquo;"
            },
            search: "_INPUT_",
            searchPlaceholder: "Rechercher...",
            lengthMenu: "Afficher _MENU_ entrées",
            zeroRecords: "Aucun enregistrement correspondant trouvé",
            emptyTable: "Aucune donnée disponible dans le tableau"
        },
        lengthChange: false,
        order: [[6, 'desc']],
        columnDefs: [
            {
                targets: 6,
                type: 'datetime',
                render: function (data, type, row) {
                    return data;
                }
            }
        ],
        initComplete: function () {
            $(this.api().table().container())
                .find('.dataTables_paginate')
                .addClass('d-flex justify-content-end');

            var filter = $('.dataTables_filter');
            filter.find('label').contents().filter(function () {
                return this.nodeType === 3;
            }).remove();
            filter.find('input').addClass('form-control').css('padding-left', '');
            $('#searchContainer').empty().append(filter);
        }
    });

    // --- EXPORT PDF ---
    $('#exportPdf').click(function () {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        doc.setFontSize(16);
        doc.text($('#table-title').val() || 'Liste des clients', 14, 15);

        let data = [];
        table.rows({ search: 'applied' }).every(function () {
            let rowData = this.data();
            data.push([
                rowData[0], rowData[1], rowData[2], rowData[3], rowData[4], rowData[5], rowData[6]
            ]);
        });

        const headers = [['Submit By', 'Full Name', 'Phone', 'Address', 'Limit Sales', 'Status', 'Created Date']];
        doc.autoTable({
            head: headers,
            body: data,
            startY: 25,
            styles: { fontSize: 8 },
            headStyles: { fillColor: [59, 125, 221] }
        });
        doc.save('clients.pdf');
    });

    // --- EXPORT EXCEL ---
    $('#exportExcel').click(function () {
        let data = [];
        data.push(['Submit By', 'Full Name', 'Phone', 'Address', 'Limit Sales', 'Status', 'Created Date']);
        table.rows({ search: 'applied' }).every(function () {
            let rowData = this.data();
            data.push([
                rowData[0], rowData[1], rowData[2], rowData[3], rowData[4], rowData[5], rowData[6]
            ]);
        });

        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        XLSX.utils.book_append_sheet(wb, ws, 'Clients');
        XLSX.writeFile(wb, 'clients.xlsx');
    });

    // --- IMPRESSION ---
    $('#print').click(function () {
        var printWindow = window.open('', '_blank');
        var title = $('#table-title').val() || 'Liste des clients';
        var tableHtml = $('.dataTable').clone();
        tableHtml.find('thead tr th:last-child, tbody tr td:last-child').remove();
        printWindow.document.write(`
            <html>
            <head><title>${title}</title>
            <style>
                body { font-family: Arial, sans-serif; }
                h1 { text-align: center; }
                table { border-collapse: collapse; width: 100%; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
            </style>
            </head>
            <body>
                <h1>${title}</h1>
                ${tableHtml.prop('outerHTML')}
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    });
});

// ============================================
// UPDATE CUSTOMER (double‑clic)
// ============================================
$(document).ready(() => {
    $(document).on('dblclick', '.customerRow', function () {
        let custId = $(this).data('id');
        let first_name = $(this).data('firstname');
        let last_name = $(this).data('lastname');
        let nif_cin = $(this).data('nifcin');
        let phone = $(this).data('phone');
        let address = $(this).data('address');
        let limitSale = $(this).data('limitsale');
        let status = $(this).data('status');
        let currencyId = $(this).data('currencyid');

        $('#CustomerId').val(custId);
        $('#first-name').val(first_name);
        $('#last-name').val(last_name);
        $('#nif_cin').val(nif_cin);
        $('#phone').val(phone);
        $('#address').val(address);
        $('#limitSale').val(limitSale);
        $('#status').val(status);
        $('#currency_id').val(currencyId);

        $('#customerUpd').modal('show');
    });
});

// ============================================
// DELETE CUSTOMER (clic droit)
// ============================================
$(document).ready(() => {
    $(".customerRow").on('contextmenu', function (e) {
        e.preventDefault();
        let custId = $(this).data('id');
        Swal.fire({
            title: 'Confirmation',
            text: 'Do you really want to delete this customer ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = deleteCusUrl + '?custId=' + custId;
            }
        });
    });
});

// ============================================
// UPDATE LIMIT SALE (en direct)
// ============================================
$(document).ready(function () {
    $(document).on('click', '.edit-btn', function (e) {
        const $row = $(this).closest('tr');
        $row.find('.editable-input').prop('disabled', false).focus();
        $row.find('.edit-btn').hide();
        $row.find('.save-btn').show();
        $row.find('.cancel-btn').show();
    });

    $(document).on('click', '.cancel-btn', function () {
        const $row = $(this).closest('tr');
        const $input = $row.find('.editable-input');
        $input.val($input.data('original')).prop('disabled', true);
        $row.find('.edit-btn').show();
        $row.find('.save-btn').hide();
        $row.find('.cancel-btn').hide();
    });

    $(document).on('click', '.save-btn', function () {
        const $row = $(this).closest('tr');
        const customerId = $row.data('id');
        const $input = $row.find('.editable-input');
        const limitSaleValue = $input.val();

        if (!limitSaleValue || limitSaleValue < 0) {
            toastr.error('Veuillez entrer une valeur valide', 'Erreur');
            return;
        }

        const url = `/customer/limit_sale/${customerId}`;
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ limit_sale: limitSaleValue })
        })
        .then(response => {
            if (!response.ok) throw new Error('Erreur réseau');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                $input.data('original', limitSaleValue).prop('disabled', true);
                $row.find('.edit-btn').show();
                $row.find('.save-btn').hide();
                $row.find('.cancel-btn').hide();
                toastr.success(data.message, 'Succès');
            } else {
                toastr.error('Échec : ' + data.message, 'Erreur');
            }
        })
        .catch(error => {
            console.error('Erreur fetch :', error);
            toastr.error('Erreur de communication avec le serveur', 'Erreur');
        });
    });
});

// ============================================
// UPDATE FORM (édition client)
// ============================================
$(document).ready(function () {
    $('#customerUpdForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        const formData = form.serialize();
        form.find('small.text-danger').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            success: function (response) {
                toastr.success('Customer updated successfully');
                location.reload();
                $('#customerUpd').modal('hide');
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const field in errors) {
                        $(`#error-update-${field}`).text(errors[field][0]);
                    }
                } else {
                    toastr.error('Something went wrong');
                }
            }
        });
    });
});

// ============================================
// CUSTOMER DETAILS MODAL (avec montants convertis)
// ============================================
document.addEventListener('DOMContentLoaded', function () {
    const customerDetailsBtn = document.querySelectorAll('.customerDetailBtn');

    customerDetailsBtn.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            currentCustomerId = this.dataset.customerid;
            loadCustomerDetails(currentCustomerId);
        });
    });

    // Changement du type de paiement
    $('#payment_type').change(function () {
        if ($(this).val() === 'cash') {
            $('#payment_details_group').hide();
            $('#payment_details').removeAttr('required');
        } else {
            $('#payment_details_group').show();
            $('#payment_details').attr('required', 'required');
        }
    });

    // Soumission du paiement
    $('#paymentForm').on('submit', function (e) {
        e.preventDefault();

        const amountPaid = parseFloat($('#amount_paid').val()) || 0;
        const totalAmount = parseFloat($('#paymentTotal').text());
        const alreadyPaid = parseFloat($('#alreadyPaid').text());
        const paymentType = $('#payment_type').val();

        if (!paymentType) {
            toastr.error('Please select a payment method');
            return;
        }
        if (amountPaid <= 0) {
            toastr.error('Please enter a valid amount');
            return;
        }
        const remainingAmount = totalAmount - alreadyPaid;
        if (amountPaid > remainingAmount) {
            toastr.error(`Amount paid cannot exceed remaining amount of ${remainingAmount.toFixed(2)}`);
            return;
        }

        const formData = {
            payment_type: paymentType,
            amount_paid: amountPaid,
            payment_details: $('#payment_details').val(),
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        const submitBtn = $(this).find('button[type="submit"]');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');

        fetch(`/update-payment-status/${currentSaleId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': formData._token
            },
            body: JSON.stringify(formData)
        })
            .then(response => response.json())
            .then(data => {
                submitBtn.prop('disabled', false).html('Save Payment');
                if (data.success) {
                    toastr.success(data.message);
                    $('#paymentModal').modal('hide');
                    if (data.new_limit_sale !== undefined && data.customer_id) {
                        updateCustomerLimitSale(data.customer_id, data.new_limit_sale);
                    }
                    if (currentCustomerId) {
                        loadCustomerDetails(currentCustomerId);
                    }
                } else {
                    toastr.error(data.message);
                }
            })
            .catch(err => {
                console.error("Error:", err);
                submitBtn.prop('disabled', false).html('Save Payment');
                toastr.error('An error occurred while processing payment');
            });
    });
});

// Charge les détails du client (avec sa devise)
function loadCustomerDetails(customerId) {
    let url = customerDetailUrlBase + '/' + customerId;
    fetch(url, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => response.json())
        .then(data => {
            console.log('Customer Details:', data);
            // Stocker la devise du client
            currentCurrencyAbbrv = data.customer?.currency_abbrv || 'HTG';
            allSalesData = data.sales || [];

            updateCustomerSummary(allSalesData, currentCurrencyAbbrv);
            updateCustomerDetailsTable(allSalesData, currentCurrencyAbbrv);
            attachPaymentEventListeners();
            attachSearchAndExportListeners();
        })
        .catch(error => {
            console.error('Error:', error);
            toastr.error('Impossible de charger les détails du client');
        });
}

// Mise à jour du sommaire avec les montants convertis
function updateCustomerSummary(data, currency) {
    let totalSales = data.length;
    let totalAmount = 0;
    let totalPaid = 0;
    let totalBalance = 0;

    data.forEach(sale => {
        const amount = parseFloat(sale.amount_in_customer_currency || sale.total);
        const paid = parseFloat(sale.paid_in_customer_currency || 0);
        totalAmount += amount;
        totalPaid += paid;
        totalBalance += amount - paid;
    });

    document.getElementById('totalSales').textContent = totalSales;
    document.getElementById('totalAmount').textContent = currency + ' ' + totalAmount.toFixed(2);
    document.getElementById('totalPaid').textContent = currency + ' ' + totalPaid.toFixed(2);
    document.getElementById('totalBalance').textContent = currency + ' ' + totalBalance.toFixed(2);
}

// Remplit le tableau des ventes avec les montants convertis
function updateCustomerDetailsTable(data, currency) {
    const tbody = document.getElementById('customerDetailTbody');
    if (!tbody) return;
    tbody.innerHTML = '';

    let totalGeneral = 0;
    let totalPaid = 0;
    let totalBalance = 0;

    data.forEach(detail => {
        const row = document.createElement('tr');
        const rawDate = detail.created_at;
        const formattedDate = new Date(rawDate).toLocaleString();

        // Utiliser les montants convertis
        const amount = parseFloat(detail.amount_in_customer_currency || detail.total);
        const paid = parseFloat(detail.paid_in_customer_currency || 0);
        const balance = amount - paid;

        totalGeneral += amount;
        totalPaid += paid;
        totalBalance += balance;

        let buttonText, buttonClass, buttonTitle;
        if (detail.is_paid === 1) {
            buttonText = detail.payment_method || 'Paid';
            buttonClass = 'btn-success';
            buttonTitle = 'Full payment completed';
        } else if (paid > 0) {
            buttonText = `${detail.payment_method || 'Credit'} Partiel (${paid.toFixed(2)})`;
            buttonClass = 'btn-warning update-payment-btn';
            buttonTitle = `Partial payment - Paid: ${paid.toFixed(2)}, Balance: ${balance.toFixed(2)}`;
        } else {
            buttonText = 'Not Paid';
            buttonClass = 'btn-danger update-payment-btn';
            buttonTitle = 'No payment made';
        }

        row.innerHTML = `
            <td>${detail.sale_code}</td>
            <td>${detail.total_items}</td>
            <td class="total-amount">${currency} ${amount.toFixed(2)}</td>
            <td>${detail.payment_method || 'Credit'}</td>
            <td>
                <button class="btn btn-sm ${buttonClass}"
                        data-sale_id="${detail.id}"
                        data-total="${amount}"
                        data-paid="${paid}"
                        data-payment_method="${detail.payment_method || ''}"
                        title="${buttonTitle}">
                    ${buttonText}
                </button>
            </td>
            <td>${currency} ${paid.toFixed(2)}</td>
            <td>${currency} ${balance.toFixed(2)}</td>
            <td>${formattedDate}</td>
        `;
        tbody.appendChild(row);
    });

    // Ligne de totaux
    const totalRow = document.createElement('tr');
    totalRow.className = 'table-info fw-bold';
    totalRow.innerHTML = `
        <td colspan="2" class="text-end"><strong>Total Général:</strong></td>
        <td><strong>${currency} ${totalGeneral.toFixed(2)}</strong></td>
        <td colspan="2"></td>
        <td><strong>${currency} ${totalPaid.toFixed(2)}</strong></td>
        <td><strong>${currency} ${totalBalance.toFixed(2)}</strong></td>
        <td></td>
    `;
    tbody.appendChild(totalRow);
}

// Attache les événements de paiement
function attachPaymentEventListeners() {
    document.querySelectorAll('.update-payment-btn').forEach(button => {
        button.addEventListener('click', function () {
            currentSaleId = this.dataset.sale_id;
            const totalAmount = parseFloat(this.dataset.total);          // déjà en devise client
            const alreadyPaid = parseFloat(this.dataset.paid || 0);      // déjà en devise client
            const remainingAmount = totalAmount - alreadyPaid;

            $('#paymentModal').modal('show');
            $('#paymentTotal').text(totalAmount.toFixed(2));
            $('#paymentRemaining').text(remainingAmount.toFixed(2));
            $('#alreadyPaid').text(alreadyPaid.toFixed(2));
            $('#amount_paid').val(remainingAmount > 0 ? remainingAmount.toFixed(2) : '');
            $('#amount_paid').attr({
                'min': '0.01',
                'max': remainingAmount,
                'placeholder': `Enter amount (max: ${remainingAmount.toFixed(2)})`
            });
            $('#payment_details').val('');
            $('#payment_details_group').hide();

            const currentPaymentMethod = this.dataset.payment_method;
            if (currentPaymentMethod && ['cash', 'cheque', 'virement'].includes(currentPaymentMethod.toLowerCase())) {
                $('#payment_type').val(currentPaymentMethod.toLowerCase());
            } else {
                $('#payment_type').val('cash');
            }

            if ($('#payment_type').val() === 'cash') {
                $('#payment_details_group').hide();
                $('#payment_details').removeAttr('required');
            } else {
                $('#payment_details_group').show();
                $('#payment_details').attr('required', 'required');
            }
        });
    });
}

// Attache les événements de recherche et export
function attachSearchAndExportListeners() {
    const searchInput = document.getElementById('customerDetailsSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            filterSalesTable(this.value.toLowerCase());
        });
    }

    const resetBtn = document.getElementById('resetSearch');
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            resetSearch();
        });
    }

    const exportPdfBtn = document.getElementById('exportDetailsPdf');
    if (exportPdfBtn) {
        exportPdfBtn.addEventListener('click', function () {
            exportDetailsToPdf();
        });
    }

    const exportExcelBtn = document.getElementById('exportDetailsExcel');
    if (exportExcelBtn) {
        exportExcelBtn.addEventListener('click', function () {
            exportDetailsToExcel();
        });
    }
}

// Filtre le tableau des ventes
function filterSalesTable(searchTerm) {
    const filteredData = allSalesData.filter(sale => {
        return (
            sale.sale_code.toLowerCase().includes(searchTerm) ||
            sale.payment_method?.toLowerCase().includes(searchTerm) ||
            (sale.amount_in_customer_currency?.toString().includes(searchTerm)) ||
            (sale.paid_in_customer_currency?.toString().includes(searchTerm)) ||
            sale.created_at.toLowerCase().includes(searchTerm)
        );
    });
    updateCustomerDetailsTable(filteredData, currentCurrencyAbbrv);

    const noResults = document.getElementById('noResults');
    const tableBody = document.getElementById('customerDetailTbody');
    if (filteredData.length === 0) {
        noResults.style.display = 'block';
        tableBody.style.display = 'none';
    } else {
        noResults.style.display = 'none';
        tableBody.style.display = '';
    }
}

// Réinitialise la recherche
function resetSearch() {
    const searchInput = document.getElementById('customerDetailsSearch');
    if (searchInput) searchInput.value = '';
    updateCustomerDetailsTable(allSalesData, currentCurrencyAbbrv);
    const noResults = document.getElementById('noResults');
    const tableBody = document.getElementById('customerDetailTbody');
    noResults.style.display = 'none';
    tableBody.style.display = '';
}

// Export PDF des détails client
function exportDetailsToPdf() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    doc.setFontSize(16);
    doc.text('Customer Sales Details', 14, 15);
    doc.setFontSize(10);
    doc.text(`Total Sales: ${document.getElementById('totalSales').textContent}`, 14, 25);
    doc.text(`Total Amount: ${document.getElementById('totalAmount').textContent}`, 14, 32);
    doc.text(`Total Paid: ${document.getElementById('totalPaid').textContent}`, 14, 39);
    doc.text(`Total Balance: ${document.getElementById('totalBalance').textContent}`, 14, 46);

    const headers = [['Sale Code', 'Items', 'Amount', 'Payment', 'Status', 'Paid', 'Balance', 'Date']];
    const tableData = allSalesData.map(sale => {
        const amount = parseFloat(sale.amount_in_customer_currency || sale.total);
        const paid = parseFloat(sale.paid_in_customer_currency || 0);
        const balance = amount - paid;
        const status = sale.is_paid === 1 ? 'Paid' : (paid > 0 ? 'Partial' : 'Not Paid');
        return [
            sale.sale_code,
            sale.total_items.toString(),
            currentCurrencyAbbrv + ' ' + amount.toFixed(2),
            sale.payment_method || 'Credit',
            status,
            currentCurrencyAbbrv + ' ' + paid.toFixed(2),
            currentCurrencyAbbrv + ' ' + balance.toFixed(2),
            new Date(sale.created_at).toLocaleDateString()
        ];
    });

    doc.autoTable({
        head: headers,
        body: tableData,
        startY: 50,
        styles: { fontSize: 8 },
        headStyles: { fillColor: [59, 125, 221] }
    });
    doc.save(`customer-sales-${currentCustomerId}-${new Date().toISOString().split('T')[0]}.pdf`);
}

// Export Excel des détails client
function exportDetailsToExcel() {
    const data = allSalesData.map(sale => {
        const amount = parseFloat(sale.amount_in_customer_currency || sale.total);
        const paid = parseFloat(sale.paid_in_customer_currency || 0);
        const balance = amount - paid;
        const status = sale.is_paid === 1 ? 'Paid' : (paid > 0 ? 'Partial' : 'Not Paid');
        return {
            'Sale Code': sale.sale_code,
            'Total Items': sale.total_items,
            'Total Amount': currentCurrencyAbbrv + ' ' + amount.toFixed(2),
            'Payment Method': sale.payment_method || 'Credit',
            'Status': status,
            'Amount Paid': currentCurrencyAbbrv + ' ' + paid.toFixed(2),
            'Balance': currentCurrencyAbbrv + ' ' + balance.toFixed(2),
            'Created Date': new Date(sale.created_at).toLocaleString()
        };
    });

    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.json_to_sheet(data);
    XLSX.utils.book_append_sheet(wb, ws, 'Customer Sales');
    XLSX.writeFile(wb, `customer-sales-${currentCustomerId}-${new Date().toISOString().split('T')[0]}.xlsx`);
}

// Mise à jour du limit_sale dans le tableau principal après paiement
function updateCustomerLimitSale(customerId, newLimitSale) {
    const customerRow = document.querySelector(`.customerRow[data-id="${customerId}"]`);
    if (customerRow) {
        const inputField = customerRow.querySelector('.editable-input');
        if (inputField) {
            inputField.value = newLimitSale;
            inputField.setAttribute("data-original", newLimitSale);
            customerRow.setAttribute("data-limitsale", newLimitSale);
            console.log(`Limit sale updated for customer ${customerId}: ${newLimitSale}`);
        }
    }
}