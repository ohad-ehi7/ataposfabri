// ------------- SCRIPT POUR AFFICHER LES DÉTAILS DE VENTE (produits et services) -------------
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.table-row');

    rows.forEach(row => {
        row.addEventListener('click', function () {
            const itemsData = this.getAttribute('data-items');
            const saleCurrency = this.getAttribute('data-currency');

            const saleData = {
                subtotal: parseFloat(this.getAttribute('data-subtotal')),
                tax: parseFloat(this.getAttribute('data-tax')),
                discount: parseFloat(this.getAttribute('data-discount')),
                total: parseFloat(this.getAttribute('data-total')),
                currency: saleCurrency
            };

            function decodeHtml(html) {
                const txt = document.createElement('textarea');
                txt.innerHTML = html;
                return txt.value;
            }

            function formatAmount(amount, decimals = 2) {
                const num = parseFloat(amount);
                if (isNaN(num)) {
                    return '0.00';
                }
                return num.toLocaleString('en-US', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });
            }

            try {
                const decodedData = decodeHtml(itemsData);
                const items = JSON.parse(decodedData);
                const modalBody = document.querySelector('#saleDetails .modal-body');
                modalBody.innerHTML = '';

                // En-tête
                const headerRow = `
                    <div class="row mb-3" style="background-color: #f8f9fa; border-radius: 5px; padding: 10px 0;">
                        <div class="col text-center fw-bold text-primary">Type</div>
                        <div class="col text-center fw-bold text-primary">Code</div>
                        <div class="col text-center fw-bold text-primary">Nom</div>
                        <div class="col text-center fw-bold text-primary">Qté</div>
                        <div class="col text-center fw-bold text-primary">Prix unitaire</div>
                        <div class="col text-center fw-bold text-primary">Devise</div>
                        <div class="col text-center fw-bold text-primary">Sous-total</div>
                    </div>`;
                modalBody.insertAdjacentHTML('beforeend', headerRow);

                // Items (produits et services)
                items.forEach(item => {
                    const isUsd = item.currency_abbrv === 'USD';
                    const isSaleHtg = saleData.currency === 'HTG';

                    // Calculer le sous-total dans la devise de la vente
                    let itemSubtotal = 0;
                    let itemSubtotalCurrency = '';

                    if (isSaleHtg) {
                        // Si la vente est en HTG, utiliser converted_price (déjà en HTG)
                        itemSubtotal = parseFloat(item.converted_price);
                        itemSubtotalCurrency = 'HTG';
                    } else {
                        // Si la vente est en USD
                        if (isUsd) {
                            // Item en USD -> utiliser unit_price * quantity
                            itemSubtotal = parseFloat(item.unit_price) * parseInt(item.quantity);
                            itemSubtotalCurrency = 'USD';
                        } else {
                            // Item en HTG -> convertir en USD en utilisant rate_buying_used
                            const rate = parseFloat(item.rate_buying_used) || 1;
                            itemSubtotal = (parseFloat(item.unit_price) * parseInt(item.quantity)) / rate;
                            itemSubtotalCurrency = 'USD';
                        }
                    }

                    // Afficher le prix unitaire avec le taux si nécessaire
                    let unitPriceDisplay = `${formatAmount(item.unit_price)} ${item.currency_abbrv}`;
                    let rateToShow = 1;
                    let rateType = '';

                    if (isSaleHtg && isUsd) {
                        // Vente HTG, item USD → utiliser rate_sale_used
                        rateToShow = item.rate_sale_used || 1;
                        rateType = 'x';
                        unitPriceDisplay = `${formatAmount(item.unit_price)} ${rateType} ${formatAmount(rateToShow)} = ${formatAmount(item.unit_price * rateToShow)} HTG`;
                    } else if (!isSaleHtg && !isUsd) {
                        // Vente USD, item HTG → utiliser rate_buying_used
                        rateToShow = item.rate_buying_used || 1;
                        rateType = '÷';
                        unitPriceDisplay = `${formatAmount(item.unit_price)} ${rateType} ${formatAmount(rateToShow)} = ${formatAmount(item.unit_price / rateToShow)} USD`;
                    }

                    // Déterminer l'icône et la couleur selon le type
                    const typeIcon = item.type === 'service' ?
                        '<i class="fas fa-concierge-bell text-info"></i>' :
                        '<i class="fas fa-box text-success"></i>';
                    const typeLabel = item.type === 'service' ? 'Service' : 'Produit';
                    const typeBadge = item.type === 'service' ? 'bg-info' : 'bg-success';

                    const itemRow = `
                        <div class="row mb-2 align-items-center" style="border-bottom: 1px solid #eee; padding: 8px 0;">
                            <div class="col text-center">
                                <span class="badge ${typeBadge}">
                                    ${typeIcon} ${typeLabel}
                                </span>
                            </div>
                            <div class="col text-center"><span class="badge bg-light text-dark">${item.barcode || 'N/A'}</span></div>
                            <div class="col text-center">${item.name}</div>
                            <div class="col text-center">${item.quantity}</div>
                            <div class="col text-center text-danger fw-bold">${unitPriceDisplay}</div>
                            <div class="col text-center">${item.currency_abbrv}</div>
                            <div class="col text-center text-success fw-bold">${formatAmount(itemSubtotal)} ${itemSubtotalCurrency}</div>
                        </div>`;
                    modalBody.insertAdjacentHTML('beforeend', itemRow);
                });

                // Section des totaux
                const totalsSection = `
                    <div class="row mt-4 pt-3" style="border-top: 2px solid #dee2e6;">
                        <div class="col-8"></div>
                        <div class="col-4">
                            <div class="row mb-2">
                                <div class="col-6 text-end fw-bold">Sous-total:</div>
                                <div class="col-6 text-end">${formatAmount(saleData.subtotal)} ${saleData.currency}</div>
                            </div>
                            ${saleData.discount > 0 ? `
                                <div class="row mb-2">
                                    <div class="col-6 text-end fw-bold text-warning">Discount (${formatAmount(saleData.discount, 1)}%):</div>
                                    <div class="col-6 text-end text-warning">-${formatAmount(saleData.subtotal * saleData.discount / 100)} ${saleData.currency}</div>
                                </div>
                            ` : ''}
                            ${saleData.tax > 0 ? `
                                <div class="row mb-2">
                                    <div class="col-6 text-end fw-bold text-info">Tax (${formatAmount(saleData.tax, 1)}%):</div>
                                    <div class="col-6 text-end text-info">+${formatAmount((saleData.subtotal - (saleData.subtotal * saleData.discount / 100)) * saleData.tax / 100)} ${saleData.currency}</div>
                                </div>
                            ` : ''}
                            <div class="row mt-2 pt-2" style="border-top: 1px solid #ccc;">
                                <div class="col-6 text-end fw-bold" style="font-size: 1.1rem;">Total:</div>
                                <div class="col-6 text-end fw-bold text-success" style="font-size: 1.2rem;">
                                    ${formatAmount(saleData.total)} ${saleData.currency}
                                </div>
                            </div>
                        </div>
                    </div>`;
                modalBody.insertAdjacentHTML('beforeend', totalsSection);

            } catch (e) {
                console.error("Format JSON invalide dans l'attribut data-items", e);
                const modalBody = document.querySelector('#saleDetails .modal-body');
                modalBody.innerHTML =
                    `<div class="alert alert-danger">Erreur lors du chargement des détails: ${e.message}</div>`;
            }
        });
    });
});