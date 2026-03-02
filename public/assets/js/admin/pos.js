$(document).ready(function () {
    const barcodeInput = $('#barcodeInput');
    const cartBody = $('#cartBody');
    const pausedBody = $('#pausedBody')
    const taxInput = $('#tax');
    const discountInput = $('#discount');
    const infoCard = $('.info-card');
    let products = [];
    let services = [];

    // Variables pour la gestion multi-devises
    // Récupérer la devise sauvegardée dans sessionStorage, HTG par défaut
    let saleCurrency = sessionStorage.getItem('saleCurrency') || 'HTG';
    let exchangeRates = {
        rate_sale: 0,
        rate_buying: 0
    };

    // Variable pour gérer le verrouillage contre le double traitement barcode
    let isProcessingBarcode = false;

    //  VARIABLES DE VERROUILLAGE 
    let isSubmittingPayment = false;
    let currentPaymentToken = null;

    // loaded all products on page load
    loadAllProducts();

    // Charger les taux de change
    loadExchangeRates();

    // disabled some functionalities on page load
    disabledBtns();

    // Load all of the paused transaction
    updatePauseTable();

    // Fetch the cashier settings
    fetchSettings();

    // Send a heartbeat to the station for online status
    sendHeartbeat();

    /* setting this variable to FALSE & make it false by DEFAULT.
                    * it will prevent the `ADM Acount Check` MODAL to relaunch even after an ADM gave access to a cashier to add 'tax or discount' on an invoice
    */
    isAdminAccessGranted = false;


    let cart = JSON.parse(sessionStorage.getItem('cart')) || [];
    
    // Mettre à jour l'affichage de la devise au chargement
    updateCurrencyBadge(saleCurrency);
    updateCartTable(); // Update the cart on page load


    // --------------- ADD PRODUCT TO CART FROM ITEM LOOKUP MODAL -
    $(document).on('click', '#itemLookupTable .add-to-cart', async function () {
        let barcode = $(this).data('barcode');
        const product = products.find(prod => String(prod.barcode) === String(barcode));

        if (product) {
            await addToCart(product);
            // CORRECTION : Mettre à jour la quantité correctement
            const currentCartQty = getCartQuantity(product.id, 'product');
            const newStock = product.quantity - currentCartQty;
            updateItemLookupQuantity(product.barcode, newStock);
            $(this).val('');
        } else {
            alert('Product not found');
        }
    });


    // --------------- ADD SERVICE TO CART FROM SERVICE LOOKUP MODAL -
    $(document).on('click', '.add-service-to-cart', async function () {
        const serviceId = $(this).data('serviceid');
        const service = services.find(s => s.id === serviceId);
        const button = $(this);

        if (service) {
            // Changer temporairement le bouton pour indiquer l'ajout
            const originalText = button.html();
            button.html('<i class="fas fa-check"></i> Ajouté');
            button.prop('disabled', true).removeClass('btn-success').addClass('btn-secondary');

            await addServiceToCart(service);

            // Remettre le bouton à son état initial après 1.5 secondes
            setTimeout(() => {
                button.html(originalText);
                button.prop('disabled', false).removeClass('btn-secondary').addClass('btn-success');
            }, 1500);

            // Remettre le focus sur le champ de recherche pour faciliter l'ajout d'autres services
            setTimeout(() => {
                $('#itemServiceTable_filter input').focus();
            }, 100);

        } else {
            toastr.error('Service non trouvé');
        }
    });

    $(document).ready(function () {
        var activeInput = $("#barcodeInput");
        var barcodeInput = $("#barcodeInput");
        var taxInput = $("#tax");
        var debounceTimer;
        var debounceDelay = 1000;


        //proccess barcode
        function processBarcode() {
            // Empêcher le double traitement
            if (isProcessingBarcode) return;

            isProcessingBarcode = true;

            try {
                const barcode = barcodeInput.val().trim();
                if (barcode.length >= 6) {
                    const product = products.find(prod => prod.barcode === barcode);
                    if (product) {
                        // Vérifier si le produit est en stock
                        if (product.quantity <= 0) {
                            toastr.error('Ce produit est en rupture de stock');
                            barcodeInput.val('');
                            isProcessingBarcode = false;
                            return;
                        }

                        // Vérifier si le produit est déjà dans le panier
                        const cart = JSON.parse(sessionStorage.getItem('cart')) || [];
                        const existingItem = cart.find(item => item.id === product.id && item.type === 'product');

                        // Si le produit existe déjà dans le panier, incrémenter la quantité
                        if (existingItem) {
                            const newQty = existingItem.quantity + 1;
                            // Vérifier si la nouvelle quantité ne dépasse pas le stock
                            if (newQty > product.quantity) {
                                toastr.error('Quantité insuffisante en stock');
                                // Ne pas vider le champ ici car l'utilisateur pourrait vouloir corriger
                                isProcessingBarcode = false;
                                return;
                            }
                            // Mettre à jour la quantité dans le panier
                            existingItem.quantity = newQty;
                            sessionStorage.setItem('cart', JSON.stringify(cart));

                            // Mettre à jour l'affichage
                            updateCartTable();

                            // CORRECTION : Mettre à jour la quantité dans le modal ITEM LOOKUP
                            const newStock = product.quantity - newQty;
                            updateItemLookupQuantity(product.barcode, newStock);

                            // Toast pour produit existant
                            toastr.success('Produit ajouté au panier');
                            barcodeInput.val('');
                        } else {
                            // Ajouter le produit au panier en utilisant la fonction addToCart
                            // Nous allons appeler addToCart et vérifier si l'ajout a réussi
                            // Note: addToCart est asynchrone et peut échouer (par exemple, taux de change manquant)
                            // Nous utilisons alors une promesse pour attendre le résultat
                            (async () => {
                                try {
                                    // Nous allons stocker la taille du panier avant l'ajout
                                    const cartBefore = JSON.parse(sessionStorage.getItem('cart')) || [];
                                    const cartBeforeLength = cartBefore.length;

                                    // Appeler addToCart
                                    await addToCart(product);

                                    // Vérifier si le panier a été mis à jour (taille augmentée)
                                    const cartAfter = JSON.parse(sessionStorage.getItem('cart')) || [];
                                    const cartAfterLength = cartAfter.length;

                                    if (cartAfterLength > cartBeforeLength) {
                                        // L'ajout a réussi, vider le champ
                                        barcodeInput.val('');
                                    } else {
                                        // L'ajout a échoué (par exemple, taux de change manquant)
                                        // Ne pas vider le champ, l'erreur est déjà affichée par addToCart
                                        // Laisser le code-barres pour que l'utilisateur puisse réessayer
                                        console.log("L'ajout a échoué, le code-barres n'est pas vidé");
                                    }
                                } catch (error) {
                                    console.error('Erreur lors de l\'ajout au panier:', error);
                                    // Ne pas vider le champ en cas d'erreur
                                }
                            })();
                        }
                    } else {
                        toastr.error('Code-barres invalide, produit non trouvé');
                        barcodeInput.val(''); // VIDER LE CHAMP QUAND LE CODE-BARRES EST INVALIDE
                    }
                }
            } catch (error) {
                console.error('Error processing barcode:', error);
                toastr.error('Erreur lors du traitement du code-barres');
                barcodeInput.val(''); // VIDER LE CHAMP EN CAS D'ERREUR
            } finally {
                // Réinitialiser le verrou après un délai
                setTimeout(() => {
                    isProcessingBarcode = false;
                }, 500);
            }
        }
        barcodeInput.on('input', function () {
            clearTimeout(debounceTimer);
            if ($(this).val().trim().length > 0) {
                debounceTimer = setTimeout(processBarcode, debounceDelay);
            }
        });

        barcodeInput.on('keypress', function (e) {
            if (e.which === 13) {
                e.preventDefault();
                processBarcode();
            }
        });

        $("input").on("focus", function () {
            activeInput = $(this);
        });

        $(".numeric-keypad .btn").click(function (e) {
            e.preventDefault();

            var buttonText = $(this).text().trim();

            if (activeInput.length === 0) return;

            if (buttonText === "C") {
                activeInput.val(activeInput.val().slice(0, -1));
            } else if (buttonText === "CE") {
                activeInput.val("");
            } else {
                activeInput.val(activeInput.val() + buttonText);
            }

            if (activeInput.attr("id") === "barcodeInput") {
                clearTimeout(debounceTimer);
                if (activeInput.val().trim().length > 0) {
                    debounceTimer = setTimeout(processBarcode, debounceDelay);
                }
            }
            else if (activeInput.attr("id") === "tax") {
                clearTimeout(debounceTimer);
                // Déclencher l'événement input pour mettre à jour les calculs
                taxInput.trigger('input');
                debounceTimer = setTimeout(function () {
                    updateCartTotals(JSON.parse(sessionStorage.getItem('cart')) || [], true);
                }, debounceDelay);
            }
            else if (activeInput.attr("id") === "discount") {
                clearTimeout(debounceTimer);
                // Déclencher l'événement input pour mettre à jour les calculs
                discountInput.trigger('input');
                debounceTimer = setTimeout(function () {
                    updateCartTotals(JSON.parse(sessionStorage.getItem('cart')) || [], true);
                }, debounceDelay);
            }
        });

        taxInput.on('input', function () {
            let taxValue = $(this).val().trim();

            if (taxValue === "") {
                $(this).val("");
                sessionStorage.setItem('tax', "0");
            } else {
                sessionStorage.setItem('tax', taxValue);
            }

            updateCartTotals(JSON.parse(sessionStorage.getItem('cart')) || []);
        });
    });

    // Gérer les changements de quantité dans les inputs de quantité du panier
    cartBody.on('input', '.input-number', function () {
        const row = $(this).closest('tr');
        const productId = row.find('.remove-from-cart').data('id');
        const itemType = row.find('.remove-from-cart').data('type') || 'product';

        // Si c'est un service, ne pas permettre de changer la quantité
        if (itemType === 'service') {
            $(this).val(1);
            return;
        }

        const cart = JSON.parse(sessionStorage.getItem('cart')) || [];
        const item = cart.find(item => item.id === productId && item.type === itemType);
        const originalProduct = products.find(p => p.id === productId);
        const newQuantity = parseInt($(this).val());

        // Vérifier si la nouvelle quantité est valide
        if (!isNaN(newQuantity) && newQuantity >= 0) {
            // Vérifier si on ne dépasse pas le stock disponible
            if (!originalProduct || newQuantity > parseInt(originalProduct.quantity)) {
                toastr.error('Quantité insuffisante en stock');
                $(this).val(item.quantity);
                return;
            }

            // Mettre à jour la quantité en ENTIER
            const oldQuantity = item.quantity;
            item.quantity = newQuantity;

            // Mettre à jour le panier dans le sessionStorage
            sessionStorage.setItem('cart', JSON.stringify(cart));

            // Mettre à jour l'affichage du panier
            updateCartTable();

            // Mettre à jour la quantité dans le modal ITEM LOOKUP
            if (originalProduct) {
                const quantityChange = newQuantity - oldQuantity;
                const newStock = originalProduct.quantity - newQuantity;
                updateItemLookupQuantity(originalProduct.barcode, newStock);
            }
        } else {
            // Si la nouvelle quantité n'est pas valide, restaurer la quantité précédente
            $(this).val(item.quantity);
        }
    });

    // --------------- REMOVE ITEM FROM THE CART once 'remove button' is clicked -
    cartBody.on('click', '.remove-from-cart', function () {
        const productId = $(this).data('id');
        const itemType = $(this).data('type') || 'product';
        removeProduct(productId, itemType);
    });


    // --------------- EMPTY THE CART (once clicking on the `Empty Cart button`) -
    $('.empty-cart').click(function () {
        const cart = JSON.parse(sessionStorage.getItem('cart')) || [];

        // Restaurer toutes les quantités dans le modal ITEM LOOKUP
        cart.forEach(item => {
            if (item.type === 'product') {
                const originalProduct = products.find(p => p.id === item.id);
                if (originalProduct) {
                    updateItemLookupQuantity(originalProduct.barcode, originalProduct.quantity);
                }
            }
        });

        sessionStorage.removeItem('cart');
        updateCartTable();
        taxInput.val('');
        discountInput.val('');
        updateCartTotals([]);
        // NE PAS retirer la devise du sessionStorage - elle doit rester
    });


    // --------------- INCREASE / DECREASE QTY actions -
    cartBody.on('click', '.input-number-decrement', function () {
        const row = $(this).closest('tr');
        const productId = row.find('.remove-from-cart').data('id');
        const itemType = row.find('.remove-from-cart').data('type') || 'product';

        // Ne pas permettre de décrémenter pour les services
        if (itemType === 'service') {
            return;
        }

        const product = products.find(p => p.id === productId);
        decrementQuantity(product);
    });
    // -----------
    cartBody.on('click', '.input-number-increment', function () {
        const row = $(this).closest('tr');
        const productId = row.find('.remove-from-cart').data('id');
        const itemType = row.find('.remove-from-cart').data('type') || 'product';

        // Ne pas permettre d'incrémenter pour les services
        if (itemType === 'service') {
            return;
        }

        const product = products.find(p => p.id === productId);
        incrementQuantity(product);
    });


    // --------------- HANDLE THE QTY UPDATE (on input qty change)
    cartBody.on('input', '.input-number', function () {
        const productId = $(this).closest('tr').find('.remove-from-cart').data('id');
        const itemType = $(this).closest('tr').find('.remove-from-cart').data('type') || 'product';
        const cart = JSON.parse(sessionStorage.getItem('cart')) || [];
        const product = cart.find(item => item.id === productId && item.type === itemType);
        const newQuantity = parseInt($(this).val());

        if (!isNaN(newQuantity) && newQuantity >= 0) {
            // Pour les services, forcer la quantité à 1
            if (itemType === 'service') {
                $(this).val(1);
                return;
            }

            product.quantity = newQuantity;

            // update the CART (session)
            sessionStorage.setItem('cart', JSON.stringify(cart));

            // update the CART (table view)
            updateCartTable();
        }
        else {
            // keep the Prevent QTY once the qty provided ain't vali
            $(this).val(product.quantity);
        }
    });



    // ------------ LOAD ALL PRODUCTS FROM AN AJAX REQUEST -
    function loadAllProducts() {
        $.ajax({
            url: '/cart/allProducts',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    products = response.products;
                    services = response.services; // CHANGEMENT ICI: charger les services
                    console.log("this is the list of products =>", products);
                    console.log("this is the list of services =>", services);

                    // Initialiser les données du modal ITEM LOOKUP
                    initializeItemLookupData();
                }
            },
            error: function (xhr, status, error) {
                console.error('Error fetching products:', error);
            }
        });
    }

    // ------------ FONCTIONS POUR LA GESTION MULTI-DEVISES ------------

    // Fonction pour charger les taux de change
    async function loadExchangeRates() {
        try {
            const response = await fetch('/currency/exchangefetch?currency_id=2'); // USD
            const data = await response.json();
            if (data) {
                exchangeRates.rate_sale = parseFloat(data.rate_sale) || 0;
                exchangeRates.rate_buying = parseFloat(data.rate_buying) || 0;
                console.log('Taux de change chargés:', exchangeRates);
                
                // Mettre à jour l'affichage du taux selon la devise actuelle
                updateExchangeRateDisplay(saleCurrency);
            }
        } catch (error) {
            console.error('Erreur chargement taux:', error);
        }
    }

    // Fonction pour convertir un prix selon les règles
    function convertPrice(itemPrice, itemCurrency, targetCurrency) {
        const price = parseFloat(itemPrice);

        // Même devise → pas de conversion
        if (itemCurrency === targetCurrency) {
            return price;
        }

        // Conversion selon les règles
        if (targetCurrency === 'HTG' && itemCurrency === 'USD') {
            // USD vers HTG : prix × rate_sale
            return price * exchangeRates.rate_sale;
        } else if (targetCurrency === 'USD' && itemCurrency === 'HTG') {
            // HTG vers USD : prix ÷ rate_buying
            return exchangeRates.rate_buying > 0 ? price / exchangeRates.rate_buying : price;
        }

        return price;
    }

    // Fonction pour mettre à jour le badge de devise
    function updateCurrencyBadge(currency) {
        const badge = $('#currentSaleCurrency');
        badge.text(currency);
        
        if (currency === 'HTG') {
            badge.removeClass('bg-warning').addClass('bg-success');
        } else {
            badge.removeClass('bg-success').addClass('bg-warning');
        }
    }

    // Fonction pour mettre à jour l'affichage du taux de change
    function updateExchangeRateDisplay(currency) {
        if (currency === 'USD' && exchangeRates.rate_buying > 0) {
            $('#activeExchange').text(exchangeRates.rate_buying.toFixed(2));
        } else if (currency === 'HTG' && exchangeRates.rate_sale > 0) {
            $('#activeExchange').text(exchangeRates.rate_sale.toFixed(2));
        }
    }

    // Fonction pour mettre à jour la devise de vente
    function updateSaleCurrency(currency) {
        saleCurrency = currency;

        // SAUVEGARDER dans sessionStorage
        sessionStorage.setItem('saleCurrency', currency);

        // Mettre à jour l'affichage dans la navbar
        updateCurrencyBadge(currency);

        // Mettre à jour l'affichage du taux de change
        updateExchangeRateDisplay(currency);

        // Recalculer les prix du panier
        updateCartPrices();

        // Mettre à jour les totaux
        updateCartTotals(JSON.parse(sessionStorage.getItem('cart')) || []);
    }

    // Recalculer tous les prix du panier
    function updateCartPrices() {
        const cart = JSON.parse(sessionStorage.getItem('cart')) || [];

        cart.forEach(item => {
            // Déterminer la devise de l'article
            const itemCurrency = item.currency_id === 1 ? 'HTG' : 'USD';

            // Convertir le prix si nécessaire
            if (itemCurrency !== saleCurrency) {
                item.converted_price = convertPrice(item.price, itemCurrency, saleCurrency);
            } else {
                item.converted_price = parseFloat(item.price);
            }
        });

        sessionStorage.setItem('cart', JSON.stringify(cart));
        updateCartTable();
    }

    // Gestion du modal de sélection de devise
    $(document).ready(function () {
        // Charger les taux au démarrage
        loadExchangeRates();

        // Option de devise sélectionnée
        $('.currency-option').click(function () {
            const currency = $(this).data('currency');
            $(`input[name="selectedCurrency"][value="${currency}"]`).prop('checked', true);
        });

        // Confirmation de la devise
        $('#confirmCurrency').click(function () {
            const selectedCurrency = $('input[name="selectedCurrency"]:checked').val();

            $.ajax({
                url: '/pos/set-currency',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    currency: selectedCurrency
                },
                success: function (response) {
                    if (response.success) {
                        updateSaleCurrency(selectedCurrency);
                        $('#currencySelectionModal').modal('hide');
                        toastr.success('Devise de vente mise à jour');
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function (xhr) {
                    toastr.error('Erreur lors de la mise à jour de la devise');
                }
            });
        });
    });

    // ------------ FUNCTION TO INITIALIZE ITEM LOOKUP DATA -
    function initializeItemLookupData() {
        // Ajouter l'attribut data-barcode aux lignes du tableau ITEM LOOKUP
        $('#itemLookupTable tbody tr').each(function () {
            const barcode = $(this).find('td:first').text().trim();
            $(this).attr('data-barcode', barcode);
        });
    }

    // ------------ FUNCTION TO GET QUANTITY IN CART -
    function getCartQuantity(itemId, type) {
        const cart = JSON.parse(sessionStorage.getItem('cart')) || [];
        const item = cart.find(item => item.id === itemId && item.type === type);
        return item ? parseInt(item.quantity) : 0;
    }

    // ------------ FUNCTION TO UPDATE QUANTITY IN ITEM LOOKUP MODAL -
    function updateItemLookupQuantity(barcode, newQuantity) {
        // Trouver la ligne dans le tableau ITEM LOOKUP avec le code-barres correspondant
        const row = $(`#itemLookupTable tbody tr[data-barcode="${barcode}"]`);
        if (row.length) {
            // Mettre à jour le badge de quantité dans le modal
            const quantityBadge = row.find('td:eq(3) .badge');
            const alertThreshold = parseInt(row.find('td:eq(4)').text().trim());

            if (quantityBadge.length) {
                // CORRECTION : Assurer que la quantité n'est pas négative
                const safeQuantity = Math.max(0, newQuantity);
                quantityBadge.text(safeQuantity);

                // Changer la couleur du badge en fonction du niveau de stock
                if (safeQuantity <= 0) {
                    quantityBadge.removeClass('bg-success bg-warning').addClass('bg-danger');
                    row.find('.add-to-cart').prop('disabled', true).addClass('disabled');
                } else if (safeQuantity <= alertThreshold) {
                    quantityBadge.removeClass('bg-success bg-danger').addClass('bg-warning');
                    row.find('.add-to-cart').prop('disabled', false).removeClass('disabled');
                } else {
                    quantityBadge.removeClass('bg-danger bg-warning').addClass('bg-success');
                    row.find('.add-to-cart').prop('disabled', false).removeClass('disabled');
                }
            }
        }
    }

    // ------------ FUNCTION TO ADD PRODUCT TO CART -

    // async function addToCart(product) {
    //     try {
    //         // Vérifier si le produit est en stock
    //         const originalProduct = products.find(p => p.id === product.id);

    //         if (!originalProduct || originalProduct.quantity <= 0) {
    //             toastr.error('Ce produit est en rupture de stock');
    //             return;
    //         }

    //         const cart = JSON.parse(sessionStorage.getItem("cart")) || [];
    //         const existingItem = cart.find(item => item.id === product.id && item.type === 'product');

    //         // Vérification du taux de change pour les devises non-HTG
    //         if (product.currency_id !== 1) {
    //             try {
    //                 const response = await fetch(`/currency/exchangefetch?currency_id=${product.currency_id}`);
    //                 const data = await response.json();

    //                 // Vérifier si le taux existe
    //                 if (!data || !data.rate_sale) {
    //                     toastr.error('Taux de change non disponible pour ce produit. Impossible d\'ajouter au panier.');
    //                     return; // Ne pas ajouter au panier
    //                 }

    //                 const rate = parseFloat(data.rate_sale);
    //                 if (!rate || rate <= 0) {
    //                     toastr.error('Taux de change invalide. Impossible d\'ajouter au panier.');
    //                     return; // Ne pas ajouter au panier
    //                 }
    //             } catch (err) {
    //                 console.error("Currency fetch failed:", err);
    //                 toastr.error('Impossible de récupérer le taux de change. Le produit ne peut pas être ajouté.');
    //                 return; // Ne pas ajouter au panier
    //             }
    //         }

    //         if (existingItem) {
    //             // Vérifier si on ne dépasse pas le stock disponible
    //             if (existingItem.quantity + 1 > originalProduct.quantity) {
    //                 toastr.error('Quantité insuffisante en stock');
    //                 return;
    //             }
    //             existingItem.quantity++;

    //             // CORRECTION : Mettre à jour la quantité dans le modal ITEM LOOKUP
    //             const newStock = originalProduct.quantity - existingItem.quantity;
    //             updateItemLookupQuantity(originalProduct.barcode, newStock);
    //         } else {
    //             // Créer une copie du produit pour le panier
    //             const cartProduct = { ...product };
    //             cartProduct.quantity = 1;
    //             cartProduct.type = 'product';

    //             // Déterminer la devise de l'article
    //             const itemCurrency = cartProduct.currency_id === 1 ? 'HTG' : 'USD';

    //             // Convertir le prix selon la devise de vente
    //             cartProduct.converted_price = convertPrice(cartProduct.price, itemCurrency, saleCurrency);
    //             cartProduct.itemCurrency = itemCurrency;

    //             cart.push(cartProduct);

    //             // CORRECTION : Mettre à jour la quantité dans le modal ITEM LOOKUP
    //             const newStock = originalProduct.quantity - 1;
    //             updateItemLookupQuantity(originalProduct.barcode, newStock);
    //         }

    //         sessionStorage.setItem("cart", JSON.stringify(cart));
    //         updateCartTable();
    //     } catch (error) {
    //         console.error('Error adding to cart:', error);
    //         toastr.error('Erreur lors de l\'ajout au panier');
    //     }
    // }
    async function addToCart(product) {
    try {
        // Vérification du stock
        const originalProduct = products.find(p => p.id === product.id);
        if (!originalProduct || originalProduct.quantity <= 0) {
            toastr.error('Ce produit est en rupture de stock');
            return;
        }

        // ID de la devise de vente
        const saleCurrencyId = saleCurrency === 'HTG' ? 1 : 2;
        const productCurrencyId = product.currency_id;

        // Si les devises sont différentes, vérifier le taux de change
        if (productCurrencyId !== saleCurrencyId) {
            // Recharger les taux s'ils sont à zéro
            if (exchangeRates.rate_sale === 0 && exchangeRates.rate_buying === 0) {
                await loadExchangeRates();
            }

            // Vérifier le taux spécifique selon la direction
            if (productCurrencyId === 2 && saleCurrencyId === 1) { // USD → HTG
                if (exchangeRates.rate_sale <= 0) {
                    toastr.error('Taux de vente (USD → HTG) non disponible. Impossible d\'ajouter au panier.');
                    return;
                }
            } else if (productCurrencyId === 1 && saleCurrencyId === 2) { // HTG → USD
                if (exchangeRates.rate_buying <= 0) {
                    toastr.error('Taux d\'achat (HTG → USD) non disponible. Impossible d\'ajouter au panier.');
                    return;
                }
            } else {
                // Pour d'autres devises (si présentes), on peut faire un appel spécifique
                try {
                    const response = await fetch(`/currency/exchangefetch?currency_id=${productCurrencyId}`);
                    const data = await response.json();
                    if (!data || (!data.rate_sale && !data.rate_buying)) {
                        toastr.error('Taux de change non disponible pour ce produit.');
                        return;
                    }
                } catch (err) {
                    toastr.error('Erreur de récupération du taux de change.');
                    return;
                }
            }
        }

        // Ajout au panier (inchangé)
        const cart = JSON.parse(sessionStorage.getItem("cart")) || [];
        const existingItem = cart.find(item => item.id === product.id && item.type === 'product');

        if (existingItem) {
            if (existingItem.quantity + 1 > originalProduct.quantity) {
                toastr.error('Quantité insuffisante en stock');
                return;
            }
            existingItem.quantity++;
            const newStock = originalProduct.quantity - existingItem.quantity;
            updateItemLookupQuantity(originalProduct.barcode, newStock);
        } else {
            const cartProduct = { ...product, quantity: 1, type: 'product' };
            const itemCurrency = cartProduct.currency_id === 1 ? 'HTG' : 'USD';
            cartProduct.converted_price = convertPrice(cartProduct.price, itemCurrency, saleCurrency);
            cartProduct.itemCurrency = itemCurrency;
            cart.push(cartProduct);
            updateItemLookupQuantity(originalProduct.barcode, originalProduct.quantity - 1);
        }

        sessionStorage.setItem("cart", JSON.stringify(cart));
        updateCartTable();

    } catch (error) {
        console.error('Error adding to cart:', error);
        toastr.error('Erreur lors de l\'ajout au panier');
    }
}
    // ------------ FUNCTION TO ADD SERVICE TO CART -

    // async function addServiceToCart(service) {
    //     try {
    //         const cart = JSON.parse(sessionStorage.getItem("cart")) || [];

    //         // Vérifier si le service est déjà dans le panier
    //         const existingService = cart.find(item => item.id === service.id && item.type === 'service');

    //         if (existingService) {
    //             toastr.warning('Ce service est déjà dans le panier');
    //             return;
    //         }

    //         // Vérification du taux de change pour les devises non-HTG
    //         if (service.currency_id !== 1) {
    //             try {
    //                 const response = await fetch(`/currency/exchangefetch?currency_id=${service.currency_id}`);
    //                 const data = await response.json();

    //                 // Vérifier si le taux existe
    //                 if (!data || !data.rate_sale) {
    //                     toastr.error('Taux de change non disponible pour ce service. Impossible d\'ajouter au panier.');
    //                     return; // Ne pas ajouter au panier
    //                 }

    //                 const rate = parseFloat(data.rate_sale);
    //                 if (!rate || rate <= 0) {
    //                     toastr.error('Taux de change invalide. Impossible d\'ajouter au panier.');
    //                     return; // Ne pas ajouter au panier
    //                 }
    //             } catch (err) {
    //                 console.error("Currency fetch failed:", err);
    //                 toastr.error('Impossible de récupérer le taux de change. Le service ne peut pas être ajouté.');
    //                 return; // Ne pas ajouter au panier
    //             }
    //         }

    //         // Créer une copie du service pour le panier
    //         const cartService = {
    //             id: service.id,
    //             name: service.name,
    //             price: service.price,
    //             currency_id: service.currency_id,
    //             quantity: 1,
    //             type: 'service',
    //             product_name: service.name
    //         };

    //         // Déterminer la devise du service
    //         const itemCurrency = cartService.currency_id === 1 ? 'HTG' : 'USD';

    //         // Convertir le prix selon la devise de vente
    //         cartService.converted_price = convertPrice(cartService.price, itemCurrency, saleCurrency);
    //         cartService.itemCurrency = itemCurrency;

    //         cart.push(cartService);
    //         sessionStorage.setItem("cart", JSON.stringify(cart));
    //         updateCartTable();
    //     } catch (error) {
    //         console.error('Error adding service to cart:', error);
    //         toastr.error('Erreur lors de l\'ajout du service');
    //     }
    // }
async function addServiceToCart(service) {
    try {
        const cart = JSON.parse(sessionStorage.getItem("cart")) || [];

        // Vérifier si le service est déjà dans le panier
        const existingService = cart.find(item => item.id === service.id && item.type === 'service');
        if (existingService) {
            toastr.warning('Ce service est déjà dans le panier');
            return;
        }

        // --- VÉRIFICATION DES TAUX DE CHANGE (améliorée) ---
        // ID de la devise de vente (1 = HTG, 2 = USD)
        const saleCurrencyId = saleCurrency === 'HTG' ? 1 : 2;
        const serviceCurrencyId = service.currency_id;

        // Si les devises sont différentes, vérifier le taux de change
        if (serviceCurrencyId !== saleCurrencyId) {
            // Recharger les taux s'ils sont à zéro
            if (exchangeRates.rate_sale === 0 && exchangeRates.rate_buying === 0) {
                await loadExchangeRates();
            }

            // Vérifier le taux spécifique selon la direction
            if (serviceCurrencyId === 2 && saleCurrencyId === 1) { // USD → HTG
                if (exchangeRates.rate_sale <= 0) {
                    toastr.error('Taux de vente (USD → HTG) non disponible. Impossible d\'ajouter ce service.');
                    return;
                }
            } else if (serviceCurrencyId === 1 && saleCurrencyId === 2) { // HTG → USD
                if (exchangeRates.rate_buying <= 0) {
                    toastr.error('Taux d\'achat (HTG → USD) non disponible. Impossible d\'ajouter ce service.');
                    return;
                }
            } else {
                // Pour d'autres devises (si présentes), appel spécifique
                try {
                    const response = await fetch(`/currency/exchangefetch?currency_id=${serviceCurrencyId}`);
                    const data = await response.json();
                    if (!data || (!data.rate_sale && !data.rate_buying)) {
                        toastr.error('Taux de change non disponible pour ce service.');
                        return;
                    }
                } catch (err) {
                    toastr.error('Erreur de récupération du taux de change.');
                    return;
                }
            }
        }

        // Créer une copie du service pour le panier
        const cartService = {
            id: service.id,
            name: service.name,
            price: service.price,
            currency_id: service.currency_id,
            quantity: 1,
            type: 'service',
            product_name: service.name
        };

        // Déterminer la devise du service
        const itemCurrency = cartService.currency_id === 1 ? 'HTG' : 'USD';

        // Convertir le prix selon la devise de vente
        cartService.converted_price = convertPrice(cartService.price, itemCurrency, saleCurrency);
        cartService.itemCurrency = itemCurrency;

        cart.push(cartService);
        sessionStorage.setItem("cart", JSON.stringify(cart));
        updateCartTable();

        toastr.success('Service ajouté au panier');

    } catch (error) {
        console.error('Error adding service to cart:', error);
        toastr.error('Erreur lors de l\'ajout du service');
    }
}
    // ------------ FUNCTION TO REMOVE ITEM TO THE CART  (html view & sessionStorage) -
    function removeProduct(itemId, type = 'product') {
        let cart = JSON.parse(sessionStorage.getItem('cart')) || [];

        // Si c'est un produit, restaurer la quantité dans le modal ITEM LOOKUP
        if (type === 'product') {
            const item = cart.find(item => item.id === itemId && item.type === type);
            if (item) {
                // Find the original product to get barcode
                const originalProduct = products.find(p => p.id === itemId);
                if (originalProduct) {
                    // Restore quantity in item lookup modal
                    const newStock = parseInt(originalProduct.quantity);
                    updateItemLookupQuantity(originalProduct.barcode, newStock);
                }
            }
        }

        // Supprimer l'item du panier
        cart = cart.filter(item => !(item.id === itemId && item.type === type));
        sessionStorage.setItem('cart', JSON.stringify(cart));
        updateCartTable();
    }

    // ------------ FUNCTIONs TO INCREMENT / DECREMENT THE QTY -
    function incrementQuantity(product) {
        const cart = JSON.parse(sessionStorage.getItem('cart')) || [];
        const item = cart.find(item => item.id === product.id && item.type === 'product');

        if (item) {
            const originalProduct = products.find(p => p.id === product.id);

            // Version ENTIER
            const newQuantity = parseInt(item.quantity) + 1;

            if (!originalProduct || newQuantity > parseInt(originalProduct.quantity)) {
                toastr.error('Quantité insuffisante en stock');
                return;
            }

            item.quantity = newQuantity;
            sessionStorage.setItem('cart', JSON.stringify(cart));
            updateCartTable();

            // Update quantity in item lookup modal
            updateItemLookupQuantity(product.barcode, originalProduct.quantity - newQuantity);
        }
    }

    function decrementQuantity(product) {
        const cart = JSON.parse(sessionStorage.getItem('cart')) || [];
        const item = cart.find(item => item.id === product.id && item.type === 'product');

        if (item && parseInt(item.quantity) > 1) {
            // Version ENTIER
            const newQuantity = parseInt(item.quantity) - 1;
            item.quantity = newQuantity;
            sessionStorage.setItem('cart', JSON.stringify(cart));
            updateCartTable();

            // Update quantity in item lookup modal
            const originalProduct = products.find(p => p.id === product.id);
            if (originalProduct) {
                updateItemLookupQuantity(product.barcode, originalProduct.quantity - newQuantity);
            }
        }
    }

    // ------------ FUNCTION TO UPDATE  THE CART (html view & sessionStorage) -
    function updateCartTable() {
        disabledBtns();

        const activeExchRate = parseFloat(document.getElementById('activeExchange').innerHTML);
        const cart = JSON.parse(sessionStorage.getItem('cart')) || [];

        cartBody.empty();

        cart.forEach(function (item, index) {
            const row = $('<tr></tr>');
            row.append(`<td>${index + 1}</td>`);

            // Nom de l'item
            if (item.type === 'product') {
                row.append(`<td class="fw-bold">${item.product_name}</td>`);
            } else if (item.type === 'service') {
                row.append(`<td class="fw-bold">${item.name}</td>`);
            } else {
                row.append(`<td class="fw-bold">${item.product_name || item.name}</td>`);
            }

            // Gestion de la quantité selon le type
            if (item.type === 'service') {
                // Pour les services: quantité fixe à 1, pas de boutons
                row.append(`<td class="fw-bold text-center">1</td>`);
            } else {
                // Pour les produits: avec boutons +/-
                const quantityInput = $(`<input class="input-number text" type="number" value="${parseInt(item.quantity)}" min="1" max="1000">`);
                const decrementBtn = $('<span class="input-number-decrement">–</span>');
                const incrementBtn = $('<span class="input-number-increment">+</span>');

                decrementBtn.click(() => {
                    if (item.type === 'product') {
                        decrementQuantity(item);
                    }
                });

                incrementBtn.click(() => {
                    if (item.type === 'product') {
                        incrementQuantity(item);
                    }
                });

                const quantityCell = $('<td></td>');
                quantityCell.append(decrementBtn, quantityInput, incrementBtn);
                row.append(quantityCell);
            }

            // Prix unitaire dans la devise de vente
            const displayedPrice = parseFloat(item.converted_price) || parseFloat(item.price);
            const displayedTotal = displayedPrice * parseInt(item.quantity);

            const priceCell = $(`<td><span class="fw-bold">${displayedPrice.toFixed(2)} ${saleCurrency}</span></td>`);
            const totalCell = $(`<td><span class="item-total fw-bold">${displayedTotal.toFixed(2)} ${saleCurrency}</span></td>`);

            row.append(priceCell);
            row.append(totalCell);

            // Bouton de suppression
            row.append(`
                <td>
                    <i class="fa fa-times text-center text-danger remove-from-cart cursor-pointer" 
                       data-id="${item.id}" 
                       data-type="${item.type || 'product'}" 
                       aria-hidden="true"></i>
                </td>
            `);

            cartBody.append(row);
        });

        updateCartTotals(cart);

        if (cart.length > 0) {
            infoCard.show();
        } else {
            infoCard.hide();
        }
    }

    // ------------ FUNCTION TO UPDATE `Subtotal` & `Total` -
    function updateCartTotals(cart, fromInput = false) {
        let totalItems = 0;
        let subtotal = 0;

        cart.forEach(function (item) {
            totalItems += parseInt(item.quantity);

            let itemPrice = parseFloat(item.converted_price) || parseFloat(item.price);
            subtotal += parseInt(item.quantity) * itemPrice;
        });

        // Récupérer les valeurs actuelles sans les écraser
        const taxValue = taxInput.val().trim();
        const tax = taxValue === "" ? 0 : parseFloat(taxValue) || 0;

        const discountValue = discountInput.val().trim();
        const discount = discountValue === "" ? 0 : parseFloat(discountValue) || 0;

        let total = subtotal;

        if (tax !== 0) {
            const subtotalWithTax = subtotal + (subtotal * tax / 100);
            if (discount !== 0) {
                const subtotalWithTaxAndDiscount = subtotalWithTax - (subtotalWithTax * discount / 100);
                total = parseFloat(subtotalWithTaxAndDiscount.toFixed(2));
            } else {
                total = parseFloat(subtotalWithTax.toFixed(2));
            }
        } else {
            if (discount !== 0) {
                total = parseFloat((subtotal - (subtotal * discount / 100)).toFixed(2));
            }
        }

        $('#itemCount').text(totalItems);
        $('#subTotal').text(subtotal.toFixed(2) + ' ' + saleCurrency);
        $('#grandTotal').text(total.toFixed(2) + ' ' + saleCurrency);

        // ⚠️ NE PAS écraser les valeurs si l'utilisateur est en train de saisir
        // Seulement mettre à jour si ce n'est pas déclenché par une saisie manuelle
        if (!fromInput) {
            // Si les champs sont vides, mettre 0.00, sinon garder la valeur actuelle
            if (taxInput.val().trim() === '') {
                $('#tax').val('0.00');
            }
            if (discountInput.val().trim() === '') {
                $('#discount').val('0.00');
            }
        }

        updateReceiptTotal(total);
    }

    // ------------ UPDATE `Subtotal` & `Total` ON PAGE LOAD -
    updateCartTotals(cart);

    // ------------ GESTION DES CHAMPS TAX ET DISCOUNT -
    taxInput.on('focus', function () {
        if ($(this).val() === '0.00') {
            $(this).val('');
        }
    });

    taxInput.on('blur', function () {
        if ($(this).val().trim() === '') {
            $(this).val('0.00');
        }
    });

    discountInput.on('focus', function () {
        if ($(this).val() === '0.00') {
            $(this).val('');
        }
    });

    discountInput.on('blur', function () {
        if ($(this).val().trim() === '') {
            $(this).val('0.00');
        }
    });

    // Mettre à jour les totaux avec le flag fromInput = true
    taxInput.on('input', function () {
        let taxValue = $(this).val().trim();

        if (taxValue === "") {
            sessionStorage.setItem('tax', "0");
        } else {
            sessionStorage.setItem('tax', taxValue);
        }

        updateCartTotals(JSON.parse(sessionStorage.getItem('cart')) || [], true);
    });

    discountInput.on('input', function () {
        let discountValue = $(this).val().trim();

        if (discountValue === "") {
            sessionStorage.setItem('discount', "0");
        } else {
            sessionStorage.setItem('discount', discountValue);
        }

        updateCartTotals(JSON.parse(sessionStorage.getItem('cart')) || [], true);
    });

    // ------------ UPDATE THE TOTAL IN THE PAYMENT MODAL -
    function updateReceiptTotal(total) {
        $('#receiptTotal').text(total.toFixed(2) + ' ' + saleCurrency);
    }

    // ------------ ACTION ON `tendered Amount`
    $(document).ready(function () {
        $('#tendered_amount').keyboard({
            layout: 'custom',
            customLayout: {
                'default': [
                    '1 2 3',
                    '4 5 6',
                    '7 8 9',
                    '0 . {bksp} '
                ]
            },
            restrictInput: true,
            preventPaste: true,
            autoAccept: true,
            usePreview: false,
            alwaysOpen: false,
            stayOpen: false,
            reposition: true,
            position: {
                of: window,
                my: 'center bottom',
                at: 'center bottom',
                at2: 'center bottom'
            },
            change: function (event, keyboard, el) {
                const tenderedAmountValue = $(el).val();
                let tenderedAmount = 0;

                if (tenderedAmountValue !== '') {
                    tenderedAmount = parseFloat(tenderedAmountValue);
                }

                const receiptTotal = parseFloat($('#receiptTotal').text().replace(saleCurrency, '').replace(',', ''));
                const change = tenderedAmount - receiptTotal;

                if (change < 0) {
                    $('#change-label').text('Short:');
                    $('#change').text((receiptTotal - tenderedAmount).toFixed(2) + ' ' + saleCurrency);
                } else {
                    $('#change-label').text('Change:');
                    $('#change').text(change.toFixed(2) + ' ' + saleCurrency);
                }
            }
        });

        // Gérer les changements dans le champ 'tendered_amount'
        $('#tendered_amount').on('input', function () {
            const tenderedAmountValue = $(this).val();
            let tenderedAmount = 0;

            if (tenderedAmountValue !== '') {
                tenderedAmount = parseFloat(tenderedAmountValue);
            }

            const receiptTotal = parseFloat($('#receiptTotal').text().replace(saleCurrency, ''));
            const change = tenderedAmount - receiptTotal;

            if (change < 0) {
                $('#change-label').text('Manquant:');
                $('#change').text((receiptTotal - tenderedAmount).toFixed(2) + ' ' + saleCurrency);
                $('#change').addClass('text-danger');
            } else {
                $('#change-label').text('Change:');
                $('#change').text(change.toFixed(2) + ' ' + saleCurrency);
                $('#change').removeClass('text-danger');
            }
        });
    });

    // function resetPaymentModal() {
    //     // Réinitialiser tous les champs
    //     $('#tendered_amount').val('');
    //     $('#customerId').val('');
    //     $('.customerName').val('');
    //     $('#creditAmount').val('');
    //     $('#payment_method').val('');

    //     // Réinitialiser le change-label et le montant du change
    //     $('#change-label').text('Change:');
    //     $('#change').text(saleCurrency + ' 0.00');
    //     $('#receiptTotal').text('');

    //     // Cacher toutes les sections de paiement
    //     $('.cashpayment').hide();
    //     $('.creditPayment').hide();
    //     $('.debitPayment').hide();

    //     // Afficher le message de sélection de méthode
    //     $('.methodNotSelected').show();
    //     $('.modalFooterPayment').hide();

    //     // 🔒 RÉINITIALISER LE TOKEN
    //     currentPaymentToken = null;
    // }
// function reset 
function resetPaymentModal() {
    // Réinitialiser tous les champs
    $('#tendered_amount').val('');
    $('#customerId').val('');
    $('.customerName').val('');
    $('#creditAmount').val('');
    $('#payment_method').val('');

    // Réinitialiser le change-label et le montant du change
    $('#change-label').text('Change:');
    $('#change').text(saleCurrency + ' 0.00');
    $('#receiptTotal').text('');

    // Réinitialiser l'affichage compact crédit
    $('#creditLimitCompact').text('');
    $('#saleTotalCompact').text('');
    $('#creditStatusCompact').text('').removeClass('text-success text-warning text-danger');
    $('#creditAmount').removeClass('credit-compact-safe credit-compact-warning credit-compact-danger');

    // Désélectionner visuellement le client dans la table (si DataTables)
    var customersTable = $('#customersTable').DataTable();
    customersTable.rows().nodes().to$().removeClass('selected'); // si vous utilisez une classe 'selected'
    // Alternative : si vous n'avez pas de classe de sélection, ce n'est pas nécessaire

    // Optionnel : effacer la recherche dans DataTables
    customersTable.search('').columns().search('').draw();

    // Cacher toutes les sections de paiement
    $('.cashpayment').hide();
    $('.creditPayment').hide();
    $('.debitPayment').hide();

    // Afficher le message de sélection de méthode
    $('.methodNotSelected').show();
    $('.modalFooterPayment').hide();

    // 🔒 RÉINITIALISER LE TOKEN
    currentPaymentToken = null;
}
    // ------------ HANDLE PAYMENT SUBMISSION ------------
$('#paymentForm').on('submit', function (event) {
    event.preventDefault(); // 🔥 Bloque toute soumission native (clic ou Entrée)
       $(':focus').blur();     // 🔥 Évite qu'un bouton focusé ne déclenche un clic

    // 🔒 Vérifier si déjà en cours de soumission
    if (isSubmittingPayment) {
        toastr.warning('Vente déjà en cours de traitement...');
        return;
    }

    // 🔒 Verrouiller le formulaire
    isSubmittingPayment = true;
    const $btn = $('#submitPaymentBtn'); // Le bouton avec le nouvel ID
    $btn.prop('disabled', true).addClass('disabled');

    // 🔒 Générer un token unique pour cette transaction
    currentPaymentToken = crypto.randomUUID ? crypto.randomUUID() : generateUUID();

    // Validation du montant payé
    const paymentMethod = $('#payment_method').val();
    const grandTotal = parseFloat($('#grandTotal').text().replace(saleCurrency, ''));

    if (paymentMethod === 'Cash') {
        const tenderedAmount = parseFloat($('#tendered_amount').val()) || 0;
        if (tenderedAmount < grandTotal) {
            toastr.error('Le montant payé est insuffisant. Le montant minimum requis est: ' + saleCurrency + ' ' + grandTotal.toFixed(2));
            // 🔒 Déverrouiller en cas d'erreur
            isSubmittingPayment = false;
            $btn.prop('disabled', false).removeClass('disabled');
            return;
        }
    }

    let csrfToken = $('meta[name="csrf-token"]').attr('content');
    const cartData = JSON.parse(sessionStorage.getItem('cart')) || [];
    const tax = parseFloat(sessionStorage.getItem('tax')) || 0;
    const discount = parseFloat(sessionStorage.getItem('discount')) || 0;
    const subtotal = parseFloat($('#subTotal').text().replace(saleCurrency, ''));
    const total = parseFloat($('#grandTotal').text().replace(saleCurrency, ''));
    const customerId = $('#customerId').val() ? $('#customerId').val() : null;
    const tenderedAmount = $('#tendered_amount').val() || 0;
    const creditAmount = $('#creditAmount').val() || 0;

    // Construire les données à envoyer au serveur
    const formData = {
        _token: csrfToken,
        cartData: cartData,
        tax: tax,
        discount: discount,
        payment_method: paymentMethod,
        subtotal: subtotal,
        total: total,
        tendered_amount: tenderedAmount,
        customer_id: customerId,
        creditAmount: creditAmount,
        payment_token: currentPaymentToken,
        sale_currency: saleCurrency
    };

    $.ajax({
        url: '/sale/insert/invoice',
        method: 'POST',
        data: formData,
        dataType: 'json',
        success: function (response) {
            console.log(response);

            if (response.success === false && response.message && response.message.includes('déjà été traitée')) {
                toastr.warning('Transaction déjà enregistrée. Code vente: ' + (response.sale_code || 'N/A'));
            } else {
                // Mise à jour du crédit client
                if (response.customer_id) {
                    let row = $('#table').find(`button[data-customer_id="${response.customer_id}"]`).closest('tr');
                    if (row.length) {
                        row.find('td:eq(3)').text(response.new_limit_sale);
                    }
                }

                window.lastInvoiceData = {
                    sale_code: response.sale_code,
                    user: response.user,
                    settings: response.settings,
                    payment_method: response.payment_method,
                    sale_currency: response.sale_currency || saleCurrency,
                    customer_name: response.customer_name,
                    cart: cartData,
                    tax: response.tax || 0,
                    discount: response.discount || 0,
                    subtotal: response.subtotal || 0,
                    total: response.total || 0
                };

                receiptContent(
                    response.sale_code,
                    response.user,
                    response.settings,
                    response.payment_method,
                    response.customer_name,
                    response.sale_currency || saleCurrency
                );

                // Ajouter la ligne dans le tableau Daily Sales
                let totalItems = cartData.reduce((total, item) => total + parseInt(item.quantity), 0);
                let currentDate = new Date();
                let formattedDate = formatDateForTable(currentDate);

                let newRow = `
                <tr data-salecode="${response.sale_code}" 
                    data-clerk="${response.user}" 
                    data-sale-items='${JSON.stringify(cartData)}' 
                    data-tax="${tax}" 
                    data-discount="${discount}" 
                    data-subtotal="${subtotal}" 
                    data-total="${response.total}" 
                    data-tendered="${tenderedAmount}" 
                    data-invoicedate="${formattedDate}" 
                    data-payment_method="${response.payment_method}" 
                    data-sale_currency="${response.sale_currency || saleCurrency}"
                    data-customer_name="${response.customer_name || ''}">
                    <td class="fw-bold">${response.sale_code}</td>
                    <td class="fw-bold">${response.user}</td>
                    <td>${response.customer_name || '.....'}</td>
                    <td class="fw-bold">${totalItems}</td>
                    <td class="fw-bold fs-3">${response.sale_currency || saleCurrency}${parseFloat(response.total).toFixed(2)}</td>
                    <td class="fs-3">${formattedDate}</td>
                    <td>
                        <button class="btn btn-info reprint"><i class="fa fa-print"></i></button>
                        <button class="btn btn-warning reprintFacture"><i class="fa fa-file-pdf"></i></button>
                    </td>
                </tr>
                `;

                if ($("#table tbody").length) {
                    $("#table tbody").prepend(newRow);
                }

                if ($('#reportDay').hasClass('show')) {
                    refreshDailyReport();
                }

                // Restaurer les quantités dans le modal ITEM LOOKUP
                cartData.forEach(item => {
                    if (item.type === 'product') {
                        const originalProduct = products.find(p => p.id === item.id);
                        if (originalProduct) {
                            updateItemLookupQuantity(originalProduct.barcode, originalProduct.quantity);
                        }
                    }
                });

                sessionStorage.removeItem('cart');
                sessionStorage.removeItem('tax');
                sessionStorage.removeItem('discount');
                updateCartTable();
                taxInput.val('');
                discountInput.val('');

                resetPaymentModal();
                toastr.success('Vente complétée avec succès');
            }

            $('#PaymentModal').modal('hide');

            // 🔒 Déverrouiller après succès
            isSubmittingPayment = false;
            $btn.prop('disabled', false).removeClass('disabled');
            currentPaymentToken = null;
        },
        error: function (xhr, status, error) {
            let errorMessage = 'Vente non complétée, veuillez réessayer';
            if (xhr.status === 409) {
                errorMessage = xhr.responseJSON?.message || 'Cette transaction existe déjà';
                if (xhr.responseJSON?.sale_code) {
                    errorMessage += '. Code vente: ' + xhr.responseJSON.sale_code;
                }
            } else if (xhr.responseJSON?.message) {
                errorMessage = xhr.responseJSON.message;
            }

            toastr.error(errorMessage);
            console.error('Error:', xhr.responseJSON?.error || error);

            // 🔒 Déverrouiller en cas d'erreur
            isSubmittingPayment = false;
            $btn.prop('disabled', false).removeClass('disabled');
        }
    });
});

// 🔒 Fonction de secours pour générer un UUID
function generateUUID() {
    return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
        var r = Math.random() * 16 | 0, v = c == 'x' ? r : (r & 0x3 | 0x8);
        return v.toString(16);
    });
}

// 🔒 Bloquer la touche Entrée pendant le traitement
$('#PaymentModal').on('keydown', function (e) {
    if (e.key === 'Enter' && isSubmittingPayment) {
        e.preventDefault();
        e.stopPropagation();
        toastr.warning('Veuillez attendre la fin du traitement en cours');
        return false;
    }
});

// 🔒 Réinitialiser le verrou quand le modal se ferme
$('#PaymentModal').on('hidden.bs.modal', function () {
    isSubmittingPayment = false;
    currentPaymentToken = null;

    // Réactiver le bouton
    $('#submitPaymentBtn')
        .prop('disabled', false)
        .removeClass('disabled');
});

    // ------------ POPULATE THE TABLE WHEN THE PAUSE BTN IS clicked (button)


    function updatePauseTable() {
        const pauseCartList = JSON.parse(sessionStorage.getItem('pausedTransList')) || [];
        const pausedBody = $("#pausedBody");
        pausedBody.empty();

        pauseCartList.forEach((transaction, index) => {
            let totalQty = 0;
            let totalPrice = 0;

            transaction.items.forEach(item => {
                totalQty += item.quantity;
                totalPrice += item.quantity * item.price;
            });

            pausedBody.append(`
            <tr>
                <td>${totalQty}</td>
                <td>${new Date(transaction.id).toLocaleString()}</td>
                <td>${saleCurrency} ${totalPrice.toFixed(2)}</td>
                <td>
                    <button class="btn btn-success resume-btn" data-index="${index}">
                        Resume
                    </button>
                </td>
            </tr>
        `);
        });

        $(".resume-btn").off().on("click", function () {
            resumeTrans($(this).data("index"));
        });
    }


    // ------------ FUNCION TO BEHIND THE FUNCTIONALITY OF THE PAUSE&RESUME (button)


    function PausedFunc() {
        let currCart = JSON.parse(sessionStorage.getItem('cart')) || [];
        if (currCart.length === 0) return;

        let pausedTransactions = JSON.parse(sessionStorage.getItem('pausedTransList')) || [];

        const pausedTransaction = {
            id: Date.now(),
            items: JSON.parse(JSON.stringify(currCart)) // 🔥 COPIE PROFONDE
        };

        pausedTransactions.push(pausedTransaction);

        sessionStorage.setItem('pausedTransList', JSON.stringify(pausedTransactions));
        sessionStorage.removeItem('cart');

        updateCartTable();
        updatePauseTable();
    }


    // ------------ RESUME BUTTON feature (button)


    function resumeTrans(index) {
        let pausedTransactions = JSON.parse(sessionStorage.getItem('pausedTransList')) || [];
        let selectedTransaction = pausedTransactions[index];
        if (!selectedTransaction) return;

        let currCart = JSON.parse(sessionStorage.getItem('cart')) || [];

        // 🚫 Une transaction est déjà active
        if (currCart.length > 0) {
            toastr.warning(
                "Une transaction est déjà en cours. Veuillez la terminer ou la mettre en pause avant d'en reprendre une autre."
            );
            return;
        }

        // ✅ Reprendre la transaction
        sessionStorage.setItem(
            'cart',
            JSON.stringify(JSON.parse(JSON.stringify(selectedTransaction.items)))
        );

        pausedTransactions.splice(index, 1);
        sessionStorage.setItem('pausedTransList', JSON.stringify(pausedTransactions));

        updateCartTable();
        updatePauseTable();
    }



    // ------------ SINGLE AND DBCLICKE FEATURE PAUSE (button)

    const pauseBtn = document.getElementById("pauseBtn");
    let clickTimeout;
    pauseBtn.addEventListener("click", function (event) {
        event.preventDefault();
        if (clickTimeout) {
            clearTimeout(clickTimeout);
        }
        clickTimeout = setTimeout(() => {
            PausedFunc()
        }, 250);
    });

    pauseBtn.addEventListener("dblclick", function (event) {
        event.preventDefault();
        clearTimeout(clickTimeout);
        let modal = new bootstrap.Modal(document.getElementById('pausedTrans'));
        modal.show();
    });

    // ----------PAYMENT TOGGLE OPTIONALITY ----------

    // ------------ SELECT CUSTOMER BUTTON feature (button)

    // Update the selectCustomer function to fetch and display the customer name
    // function selectCustomer(customerId) {
    //     const customerInput = document.getElementById('customerId');
    //     const customerNameInput = document.querySelector('.customerName');  // The input field to show the name
    //     const creditAmount = document.getElementById('creditAmount');
    //     const grandTotal = document.getElementById('grandTotal');

    //     customerInput.value = customerId;

    //     fetch(`/customers/fetch?id=${customerId}`)
    //         .then(response => response.json())
    //         .then(data => {
    //             if (data.success) {
    //                 customerNameInput.value = data.customer.first_name + ' ' + data.customer.last_name;
    //             } else {
    //                 console.error("Customer fetch failed");
    //             }
    //         })
    //         .catch(error => {
    //             console.error("Error fetching customer data:", error);
    //         });

    //     const grandTotalValue = parseFloat(grandTotal.innerText.replace(saleCurrency, '').replace(',', ''));

    //     if (!isNaN(grandTotalValue)) {
    //         creditAmount.value = grandTotalValue.toFixed(2);
    //     } else {
    //         console.error("Invalid grandTotal value:", grandTotal.innerText);
    //     }
    // }
   

    // Variable globale contenant les taux (chargés dans loadExchangeRates)


function selectCustomer(customerId) {
    const customerInput = document.getElementById('customerId');
    const customerNameInput = document.querySelector('.customerName');
    const creditAmount = document.getElementById('creditAmount');
    const grandTotal = document.getElementById('grandTotal');

    customerInput.value = customerId;

    // Trouver le client dans customersData (défini dans le HTML)
    const customer = customersData.find(c => c.id == customerId);
    if (customer) {
        customerNameInput.value = customer.first_name + ' ' + customer.last_name;

        const grandTotalValue = parseFloat(grandTotal.innerText.replace(/[^0-9.-]+/g, '')) || 0;
        const creditLimit = parseFloat(customer.limit_sale) || 0;
        const clientCurrency = customer.currency_abbrv || 'HTG';
        const saleCurrency = sessionStorage.getItem('saleCurrency') || 'HTG';

        let remainingAmount;
        let limitConverted;

        if (clientCurrency === saleCurrency) {
            // Même devise
            remainingAmount = creditLimit - grandTotalValue;
            limitConverted = creditLimit;
        } else {
            // Devises différentes → conversion de la limite
            if (clientCurrency === 'USD' && saleCurrency === 'HTG') {
                // USD → HTG : multiplier par rate_sale
                limitConverted = creditLimit * exchangeRates.rate_sale;
                remainingAmount = limitConverted - grandTotalValue;
            } else if (clientCurrency === 'HTG' && saleCurrency === 'USD') {
                // HTG → USD : diviser par rate_buying
                if (exchangeRates.rate_buying > 0) {
                    limitConverted = creditLimit / exchangeRates.rate_buying;
                    remainingAmount = limitConverted - grandTotalValue;
                } else {
                    // Fallback si taux absent
                    limitConverted = creditLimit;
                    remainingAmount = creditLimit - grandTotalValue;
                }
            } else {
                // Autres cas (si d'autres devises existent)
                limitConverted = creditLimit;
                remainingAmount = creditLimit - grandTotalValue;
            }
        }

        // Mettre à jour le champ caché (reste dans la devise de vente)
        creditAmount.value = remainingAmount.toFixed(2);

        // Mettre à jour l'affichage compact avec la limite convertie et le montant restant
        updateCompactCreditDisplay(limitConverted, grandTotalValue, remainingAmount, saleCurrency);
    } else {
        // Fallback à l'appel AJAX si le client n'est pas dans customersData
        fetch(`/customers/fetch?id=${customerId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    customerNameInput.value = data.customer.first_name + ' ' + data.customer.last_name;
                    const grandTotalValue = parseFloat(grandTotal.innerText.replace(/[^0-9.-]+/g, '')) || 0;
                    const creditLimit = parseFloat(data.customer.limit_sale) || 0;
                    const clientCurrency = data.customer.currency_abbrv || 'HTG';
                    const saleCurrency = sessionStorage.getItem('saleCurrency') || 'HTG';

                    let remainingAmount;
                    let limitConverted;

                    if (clientCurrency === saleCurrency) {
                        remainingAmount = creditLimit - grandTotalValue;
                        limitConverted = creditLimit;
                    } else {
                        if (clientCurrency === 'USD' && saleCurrency === 'HTG') {
                            limitConverted = creditLimit * exchangeRates.rate_sale;
                            remainingAmount = limitConverted - grandTotalValue;
                        } else if (clientCurrency === 'HTG' && saleCurrency === 'USD') {
                            if (exchangeRates.rate_buying > 0) {
                                limitConverted = creditLimit / exchangeRates.rate_buying;
                                remainingAmount = limitConverted - grandTotalValue;
                            } else {
                                limitConverted = creditLimit;
                                remainingAmount = creditLimit - grandTotalValue;
                            }
                        } else {
                            limitConverted = creditLimit;
                            remainingAmount = creditLimit - grandTotalValue;
                        }
                    }

                    creditAmount.value = remainingAmount.toFixed(2);
                    updateCompactCreditDisplay(limitConverted, grandTotalValue, remainingAmount, saleCurrency);
                }
            });
    }
}

// Mise à jour de l'affichage compact (inchangée mais utilise maintenant la bonne devise)
function updateCompactCreditDisplay(creditLimitConverted, saleTotal, remainingAmount, currency) {
    $('#creditLimitCompact').text(creditLimitConverted.toFixed(2) + ' ' + currency);
    $('#saleTotalCompact').text(saleTotal.toFixed(2) + ' ' + currency);

    var creditInput = $('#creditAmount');
    var statusElement = $('#creditStatusCompact');

    creditInput.removeClass('credit-compact-safe credit-compact-warning credit-compact-danger');
    statusElement.removeClass('text-success text-warning text-danger');

    if (remainingAmount >= 0) {
        if (remainingAmount >= saleTotal * 2) {
            creditInput.addClass('credit-compact-safe');
            statusElement.text('✅ Suffisant').addClass('text-success');
        } else {
            creditInput.addClass('credit-compact-warning');
            statusElement.text('⚠️ Limite proche').addClass('text-warning');
        }
    } else {
        creditInput.addClass('credit-compact-danger');
        var deficit = Math.abs(remainingAmount);
        statusElement.text('❌ Déficit: ' + deficit.toFixed(2) + ' ' + currency).addClass('text-danger');
    }
}

    let selectCustomerButtons = document.querySelectorAll('.customerSelect');

    selectCustomerButtons.forEach(button => {
        button.addEventListener('click', function () {
            const customerId = this.dataset.customer_id;
            selectCustomer(customerId);
            console.log(customerId);
        });
    });
});

// Fonction pour formater la date pour le tableau Daily Sales
function formatDateForTable(date) {
    const day = date.getDate();
    const month = date.toLocaleString('default', { month: 'long' });
    const year = date.getFullYear();
    let hours = date.getHours();
    const minutes = date.getMinutes().toString().padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12; // l'heure '0' devient '12'
    const strTime = hours + ':' + minutes + ' ' + ampm;
    return day + ' ' + month + ' ' + year + ' - ' + strTime;
}



// Fonction pour rafraîchir le rapport quotidien
function refreshDailyReport() {
    // Afficher l'indicateur de chargement et cacher le tableau
    $('#dailySalesLoading').show();
    $('#dailySalesTableContainer').hide();

    $.ajax({
        url: '/sale/daily-report',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                updateReportTable(response.data, response.summary);
                // Masquer l'indicateur de chargement et afficher le tableau
                $('#dailySalesLoading').hide();
                $('#dailySalesTableContainer').show();
                console.log("Daily Sales data refreshed successfully");
            }
        },
        error: function (xhr, status, error) {
            console.error("Error refreshing daily report:", error);
            toastr.error('Erreur lors du rafraîchissement des données');
            // En cas d'erreur, masquer l'indicateur de chargement
            $('#dailySalesLoading').hide();
        }
    });
}

// Fonction pour mettre à jour le tableau
function updateReportTable(data, summary) {
    const tableBody = $('#table tbody');
    tableBody.empty();

    data.forEach(sale => {
        // Calculer le nombre total d'articles
        let totalItems = sale.product_details.reduce((total, item) => total + parseInt(item.quantity), 0);

        // Formater la date
        let date = new Date(sale.created_at);
        let formattedDate = formatDateForTable(date);

        let row = `
        <tr data-salecode="${sale.sale_code}" 
            data-clerk="${sale.clerk_name}" 
            data-sale-items='${JSON.stringify(sale.product_details)}' 
            data-tax="${sale.tax}" 
            data-discount="${sale.discount}" 
            data-subtotal="${sale.subtotal}" 
            data-total="${sale.total}" 
            data-tendered="${sale.tendered_amount}" 
            data-invoicedate="${formattedDate}" 
            data-payment_method="${sale.payment_method}" 
            data-sale_currency="${sale.sale_currency || 'HTG'}"
            data-customer_name="${sale.customer_name || ''}">
            <td class="fw-bold">${sale.sale_code}</td>
            <td class="fw-bold">${sale.clerk_name}</td>
            <td>${sale.customer_name || '.....'}</td>
            <td class="fw-bold">${totalItems}</td>
            <td class="fw-bold fs-3">${sale.sale_currency || 'HTG'}${parseFloat(sale.total).toFixed(2)}</td>
            <td class="fs-3">${formattedDate}</td>
            <td>
                <button class="btn btn-info reprint"><i class="fa fa-print"></i></button>
                <button class="btn btn-warning reprintFacture"><i class="fa fa-file-pdf"></i></button>
            </td>
        </tr>
        `;
        tableBody.append(row);
    });

    // Mettre à jour les résumés si vous en avez dans le modal
    if (summary) {
        $('#totalTransactions').text(summary.total_transactions);
        $('#totalSales').text((sale.sale_currency || 'HTG') + ' ' + summary.total_sales.toFixed(2));
        $('#totalItems').text(summary.total_items);
        $('#salespersonName').text(summary.full_name);
    }
}

// Initialiser le modal Daily Sales
$(document).ready(function () {
    // Quand le modal Daily Sales s'ouvre
    $('#dailySales').on('shown.bs.modal', function () {
        // Rafraîchir les données automatiquement
        refreshDailyReport();
    });

    // Recherche dans le tableau Daily Sales
    $('#searchInput').on('keyup', function () {
        var value = $(this).val().toLowerCase();
        $('#table tbody tr').filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});
// ------------- FUNCTION TO GET THE CURRENT DATE & TIME (for the receipt) -
function receiptContent(saleCode, user, settings, paymentMethod, customerName, saleCurrency = 'HTG') {
    const cart = JSON.parse(sessionStorage.getItem('cart')) || [];

    // Access the content div
    const contentDiv = document.getElementById('receiptBody');
    contentDiv.innerHTML = '';

    // Inject company data into modal
    if (settings.logo) {
        document.getElementById('receiptLogo').src = `/assets/img/setting/${settings.logo}`;
    }
    document.getElementById('receiptTitle').innerText = settings.company_name;
    document.getElementById('receiptDesc').innerHTML = `
    ${settings.company_address}<br>
    ${settings.company_phone}<br>
    ${settings.company_email}
    `;
    document.getElementById('receiptSlogan').innerHTML = `
    ${settings.company_description}
    `;

    // ------ the receipt INFO
    let invoiceNumber = saleCode;
    let dateTime = getStaticDateTime();
    let clerk = user;
    let station = document.getElementById('CurrentActiveStation')?.textContent.trim() || 'N/A';

    let subtotal = parseFloat($('#subTotal').text().replace(saleCurrency, ''));
    let tax = parseFloat($('#tax').val()) || 0;
    let discount = parseFloat($('#discount').val()) || 0;
    let grandTotal = parseFloat($('#grandTotal').text().replace(saleCurrency, ''));
    let tenderedAmount = parseFloat($('#tendered_amount').val()) || 0;

    $('#receiptNo').text(invoiceNumber);

    // Afficher le change seulement pour les paiements cash
    if (paymentMethod === 'Cash') {
        $('#changee').text(saleCurrency + ' ' + (tenderedAmount - grandTotal).toFixed(2));
    } else {
        $('#changee').text(saleCurrency + ' 0.00');
        $('#changee').closest('.summary').hide(); // Cacher la ligne de change
    }

    const receiptInfoHTML = `
    <p style="font-size: 14px;">
      <span class="span-one">Invoice#:</span> <span class="span-two">${invoiceNumber}</span> <br>
      <span class="span-one">Date & Time:</span> <span class="span-two">${dateTime}</span> <br>
      <span class="span-one">Clerk:</span> <span class="span-two">${clerk}</span> <br>
      <span class="span-one">Station:</span> <span class="span-two">${station}</span>
      ${paymentMethod === 'Credit' ? `<br><span class="span-one">Customer:</span> <span class="span-two">${customerName || 'N/A'}</span>` : ''}
      <br><span class="span-one">Devise:</span> <span class="span-two">${saleCurrency}</span>
    </p>
    <div class="separator-one"></div>
    `;

    contentDiv.innerHTML += receiptInfoHTML;

    // Create and append each item using forEach
    cart.forEach(item => {
        // Validation robuste du prix
        let itemPrice = 0;
        let itemName = '';

        try {
            if (item.type === 'service') {
                itemName = item.name || item.product_name;
            } else {
                itemName = item.product_name;
            }

            if (item.converted_price) {
                itemPrice = parseFloat(item.converted_price);
            } else if (item.price) {
                itemPrice = parseFloat(item.price);
            }

            // S'assurer que c'est un nombre valide
            if (isNaN(itemPrice)) {
                itemPrice = 0;
            }
        } catch (error) {
            console.error('Error parsing price:', error);
            itemPrice = 0;
        }

        const itemHTML = `<table style="width: 100%; font-family: 'Courier New', monospace; font-size: 14px; border-bottom: 1px dashed #ccc; margin-bottom: 4px;">
    <tr>
        <td colspan="3" style="word-break: break-word; font-weight: bold;">${itemName}</td>
    </tr>
    <tr>
        <td style="text-align: left; white-space: nowrap; width: 40%;">${saleCurrency} ${itemPrice.toFixed(2)}</td>
        <td style="text-align: center; white-space: nowrap; width: 20%;">${item.quantity}</td>
        <td style="text-align: right; white-space: nowrap; width: 40%;">${saleCurrency} ${(itemPrice * item.quantity).toFixed(2)}</td>
    </tr>
</table>`;

        contentDiv.innerHTML += itemHTML;
    });

    // variable to check whether `tax` or `discount` > 0 to display the subtotal in the receipt
    const displaySubtotal = tax > 0 || discount > 0;

    // ------- Add the summary section
    let summaryHTML = `
    <div class="summary" style="font-size: 14px;">
      <span>Total Item(s)</span>
      <span>${cart.length}</span>
    </div>

    ${displaySubtotal ? `
      <div class="summary" style="font-size: 14px;">
      <span>SUBTOTAL</span>
      <span>${saleCurrency} ${subtotal.toFixed(2)}</span>
      </div>
    ` : ''}

    ${tax > 0 ? `
      <div class="summary" style="font-size: 14px;">
      <span>Tax(%)</span>
      <span>${tax.toFixed(2)}</span>
      </div>
    ` : ''}

    ${discount > 0 ? `
      <div class="summary" style="font-size: 14px;">
      <span>Discount(%)</span>
      <span>${discount.toFixed(2)}</span>
      </div>
    ` : ''}

    <div class="summary" style="font-size: 15px; font-weight: bold;">
      <span>TOTAL</span>
      <span>${saleCurrency} ${grandTotal.toFixed(2)}</span>
    </div>
    <div class="separator-two"></div>
    `;

    // Ajouter les informations de paiement selon la méthode
    if (paymentMethod === 'Cash') {
        summaryHTML += `
        <div class="summary" style="font-size: 14px;">
          <span>Cash</span>
          <span>${saleCurrency} ${tenderedAmount.toFixed(2)}</span>
        </div>
        <div class="summary" style="font-size: 14px;">
          <span>Change</span>
          <span>${saleCurrency} ${(tenderedAmount - grandTotal).toFixed(2)}</span>
        </div>
        `;
    } else if (paymentMethod === 'Credit') {
        summaryHTML += `
        <div class="summary" style="font-size: 14px; color: red; font-weight: bold;">
          <span>PAYMENT METHOD</span>
          <span>CREDIT</span>
        </div>
        `;
        // J'ai supprimé la ligne du client ici car il est déjà affiché en haut
    }

    contentDiv.innerHTML += summaryHTML;

    $('#receiptModal').modal('show');
}

//  ------------ FUNCTION TO POPULATE DATAS TO THE `receipt content modal`  to generate a PROFORMA-

function fetchSettings() {
    $.ajax({
        url: '/settings/fetch', // your actual route
        method: 'GET',
        dataType: 'json',
        success: function (settings) {
            sessionStorage.setItem('company_settings', JSON.stringify(settings));
            console.log('Settings stored in sessionStorage.');
        },
        error: function (xhr, status, error) {
            console.error('Error loading settings:', error);
            toastr.error('Unable to fetch settings: ' + error);
        }
    });
}

// --GENERATE THE DATA INSIDE OF THE PROFORMA RECEIPT

function genProforma(currentEmployee) {
    const settings = JSON.parse(sessionStorage.getItem('company_settings'));
    if (!settings) {
        toastr.error('Company settings not found in session. Please refresh the page.');
        return;
    }

    const cart = JSON.parse(sessionStorage.getItem('cart')) || [];
    const saleCurrency = sessionStorage.getItem('saleCurrency') || 'HTG';

    console.log('this is the settings' + settings)

    const contentDiv = document.getElementById('proformaReceiptBody');
    contentDiv.innerHTML = '';
    $('#proformaReceiptNo').text('');
    $('#proformaChangee').text('');

    // Set receipt header content
    if (settings?.logo) {
        document.getElementById('proformaReceiptLogo').src = `/assets/img/setting/${settings.logo}`;
    }
    document.getElementById('proformaReceiptTitle').innerText = settings?.company_name || 'Company Name';
    document.getElementById('proformaReceiptDesc').innerHTML = `
        ${settings?.company_address || ''}<br>
        ${settings?.company_phone || ''}<br>
        ${settings?.company_email || ''}
    `;
    document.getElementById('proformaReceiptSlogan').innerHTML = `
    ${settings.company_description}
    `;

    // Create invoice info
    let saleCode = String(Math.floor(Math.random() * 10000000)).padStart(8, '0');
    let invoiceNumber = "PRM-" + saleCode;
    let dateTime = getStaticDateTime();
    let station = document.getElementById('CurrentActiveStation')?.textContent.trim() || 'N/A';

    let subtotal = parseFloat($('#subTotal').text().replace(saleCurrency, '')) || 0;
    let tax = parseFloat($('#tax').val()) || 0;
    let discount = parseFloat($('#discount').val()) || 0;
    let grandTotal = parseFloat($('#grandTotal').text().replace(saleCurrency, '')) || 0;

    $('#proformaReceiptNo').text(invoiceNumber);
    $('#proformaChangee').text(saleCurrency + '-' + grandTotal.toFixed(2));

    // Receipt header info
    const receiptInfoHTML = `
        <p style="font-size: 14px;">
            <span class="span-one">Invoice#:</span> <span class="span-two">${invoiceNumber}</span> <br>
            <span class="span-one">Date & Time:</span> <span class="span-two">${dateTime}</span> <br>
            <span class="span-one">Station:</span> <span class="span-two">${station}</span>
            <br><span class="span-one">Devise:</span> <span class="span-two">${saleCurrency}</span>
        </p>
        <div class="separator-one"></div>
    `;
    contentDiv.innerHTML += receiptInfoHTML;

    // Line items in table format
    cart.forEach(item => {
        let itemPrice;
        let itemName;

        if (item.type === 'service') {
            itemName = item.name;
        } else {
            itemName = item.product_name;
        }

        if (item.converted_price) {
            itemPrice = parseFloat(item.converted_price) || 0;
        } else {
            itemPrice = parseFloat(item.price) || 0;
        }

        const itemHTML = `
<table style="width: 100%; font-family: 'Courier New', monospace; font-size: 14px; border-bottom: 1px dashed #ccc; margin-bottom: 4px;">
    <tr>
        <td colspan="3" style="word-break: break-word; font-weight: bold;">${itemName}</td>
    </tr>
    <tr>
        <td style="text-align: left; white-space: nowrap; width: 40%;">${saleCurrency} ${itemPrice.toFixed(2)}</td>
        <td style="text-align: center; white-space: nowrap; width: 20%;">${item.quantity}</td>
        <td style="text-align: right; white-space: nowrap; width: 40%;">${saleCurrency} ${(itemPrice * item.quantity).toFixed(2)}</td>
    </tr>
</table>
`;
        contentDiv.innerHTML += itemHTML;
    });

    const displaySubtotal = tax > 0 || discount > 0;

    // Summary
    const summaryHTML = `
        <div class="summary" style="font-size: 14px;">
            <span>Total Item(s)</span>
            <span>${cart.length}</span>
        </div>

        ${displaySubtotal ? `
            <div class="summary" style="font-size: 14px;">
                <span>SUBTOTAL</span>
                <span>${saleCurrency} ${subtotal.toFixed(2)}</span>
            </div>
        ` : ''}

        ${tax > 0 ? `
            <div class="summary" style="font-size: 14px;">
                <span>Tax(%)</span>
                <span>${tax.toFixed(2)}</span>
            </div>
        ` : ''}

        ${discount > 0 ? `
            <div class="summary" style="font-size: 14px;">
                <span>Discount(%)</span>
                <span>${discount.toFixed(2)}</span>
            </div>
        ` : ''}

        <div class="summary" style="font-size: 15px; font-weight: bold;">
            <span>TOTAL</span>
            <span>${saleCurrency} ${grandTotal.toFixed(2)}</span>
        </div>

        <div class="separator-two"></div>
        <p style="text-align: center;" class="fw-bold fs-6">
            This PROFORMA is valid for only 3 DAYS
        </p>
    `;
    contentDiv.innerHTML += summaryHTML;

    $('#proformaReceiptModal').modal('show');
}

// --PRINT FACTURE FOR THE SELLING POINT

function printFacture() {
    if (!window.lastInvoiceData) {
        toastr.error('No invoice data available. Please complete a sale first.');
        return;
    }

    const { sale_code, user, settings, payment_method, sale_currency, customer_name, cart, tax, discount, subtotal, total } = window.lastInvoiceData;

    let invoiceNumber = "FAC-" + sale_code;
    let dateTime = getStaticDateTime();
    let station = document.getElementById('CurrentActiveStation')?.textContent.trim() || 'N/A';

    // Récupérer le taux de change actuel
    const activeExchangeRate = parseFloat(document.getElementById('activeExchange')?.innerHTML) || 0;

    // Calculer l'équivalent en USD si nécessaire
    let equivalentOtherCurrency = 0;
    let exchangeInfo = '';

    if (sale_currency === 'HTG' && activeExchangeRate > 0) {
        equivalentOtherCurrency = total / activeExchangeRate;
        exchangeInfo = `
            <div class="exchange-info">Taux de change (HTG/USD): ${activeExchangeRate.toFixed(2)}</div>
            <div class="exchange-info"><strong>Total équivalent: USD ${equivalentOtherCurrency.toFixed(2)}</strong></div>
        `;
    } else if (sale_currency === 'USD' && activeExchangeRate > 0) {
        equivalentOtherCurrency = total * activeExchangeRate;
        exchangeInfo = `
            <div class="exchange-info">Taux de change (USD/HTG): ${(1 / activeExchangeRate).toFixed(2)}</div>
            <div class="exchange-info"><strong>Total équivalent: HTG ${equivalentOtherCurrency.toFixed(2)}</strong></div>
        `;
    }

    let factureHTML = `
<html>
<head>
    <title>${settings.company_name} - ${invoiceNumber}</title>
    <style>
    @page { size: A4; margin: 15mm; }
    body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 16px; color: #333; }
    .header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 30px;
    border-bottom: 2px solid #444;
    padding-bottom: 10px;
    position: relative;
}
.header img {
    max-width: 200px;
    height: auto;
    display: block;
}
.header-content {
    flex: 1;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.header-content h1 {
    margin: 0;
    font-size: 32px;
    letter-spacing: 2px;
}
.header-content p {
    margin: 5px 0 0 0;
    font-size: 15px;
    color: #666;
}
    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 25px;
        font-size: 16px;
        line-height: 1.5;
    }
    .invoice-left {
        text-align: left;
    }
    .invoice-right {
        text-align: right;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    thead {
        background: #f5f5f5;
    }
    table, th, td {
        border: 1px solid #ccc;
    }
    th {
        padding: 10px;
        text-align: center;
        font-weight: bold;
        background: #eaeaea;
        font-size: 16px;
    }
    td {
        padding: 8px;
        text-align: center;
        font-size: 15px;
    }
    .summary {
        margin-top: 20px;
        width: 100%;
    }
    .summary div {
        text-align: right;
        margin: 5px 0;
        font-size: 18px;
    }
    .summary strong {
        font-size: 20px;
        color: #000;
    }
    .footer {
        text-align: center;
        margin-top: 40px;
        font-size: 14px;
        color: #555;
        border-top: 1px solid #ddd;
        padding-top: 10px;
    }
    .invoice-number {
        font-size: 18px;
        font-weight: bold;
    }
    .station-info {
        font-size: 16px;
    }
    .customer-info {
        font-size: 16px;
    }
    .date-info {
        font-size: 16px;
    }
    .exchange-info {
        font-size: 16px;
        color: #555;
        margin-top: 10px;
    }
    .service-badge {
        background-color: #17a2b8;
        color: white;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 12px;
        margin-left: 5px;
    }
    .currency-info {
        font-size: 16px;
        font-weight: bold;
        color: #007bff;
        margin: 5px 0;
    }
    </style>
</head>
<body>
    <div class="header">
    <img src="${window.location.origin}/assets/img/setting/${settings.logo}" alt="Company Logo">
    <div class="header-content">
        <h1>${settings.company_name}</h1>
        <p>
            ${settings.company_address || ''}<br>
            ${settings.company_phone || ''} | ${settings.company_email || ''}
        </p>
    </div>
</div>

    <div class="invoice-header">
        <div class="invoice-left">
            <div class="invoice-number"><strong>Invoice #:</strong> ${invoiceNumber}</div>
            <div class="station-info"><strong>Station:</strong> ${station}</div>
            ${customer_name ? `<div class="customer-info"><strong>Customer:</strong> ${customer_name}</div>` : ''}
            <div class="currency-info"><strong>Devise:</strong> ${sale_currency}</div>
        </div>
        <div class="invoice-right">
            <div class="date-info"><strong>Date:</strong> ${dateTime}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Type</th>
                <th>Description</th>
                <th>Quantité</th>
                <th>Prix Unitaire (${sale_currency})</th>
                <th>Total (${sale_currency})</th>
            </tr>
        </thead>
        <tbody>
`;

    cart.forEach(item => {
        let itemPrice = item.converted_price ? parseFloat(item.converted_price) || 0 : parseFloat(item.price) || 0;

        let itemName = item.type === 'service' ? item.name : item.product_name;
        let itemType = item.type === 'service' ? 'Service' : 'Produit';

        factureHTML += `
            <tr>
                <td>${itemType}</td>
                <td style="text-align:left;">${itemName}</td>
                <td>${item.quantity}</td>
                <td>${itemPrice.toFixed(2)}</td>
                <td>${(itemPrice * item.quantity).toFixed(2)}</td>
            </tr>
        `;
    });

    factureHTML += `
        </tbody>
    </table>

    <div class="summary">
        <div>Subtotal: ${sale_currency} ${subtotal.toFixed(2)}</div>
        ${tax > 0 ? `<div>Tax (${tax}%): ${sale_currency} ${(subtotal * (tax / 100)).toFixed(2)}</div>` : ''}
        ${discount > 0 ? `<div>Discount (${discount}%): ${sale_currency} ${(subtotal * (discount / 100)).toFixed(2)}</div>` : ''}
        <div><strong>Total: ${sale_currency} ${total.toFixed(2)}</strong></div>

        <!-- Ajout des informations de taux de change -->
        ${exchangeInfo}
    </div>

    <div class="footer">
        <p>Merci pour votre confiance.</p>
    </div>
</body>
</html>
`;

    const printWindow = window.open('', '', 'width=800,height=1000');
    printWindow.document.write(factureHTML);
    printWindow.document.close();

    printWindow.onload = function () {
        printWindow.focus();
        printWindow.print();
    };
}

// --PRINT PROFORMA FOR THE PROFORMA PARTS

function printProforma() {
    const settings = JSON.parse(sessionStorage.getItem('company_settings'));
    const cart = JSON.parse(sessionStorage.getItem('cart')) || [];
    const saleCurrency = sessionStorage.getItem('saleCurrency') || 'HTG';

    if (!settings) {
        toastr.error('Company settings not found. Please refresh the page.');
        return;
    }

    let saleCode = String(Math.floor(Math.random() * 10000000)).padStart(8, '0');
    let invoiceNumber = "FAC-" + saleCode;
    let dateTime = getStaticDateTime();

    let station = document.getElementById('CurrentActiveStation')?.textContent.trim() || 'N/A';

    let subtotal = parseFloat($('#subTotal').text().replace(saleCurrency, '')) || 0;
    let tax = parseFloat($('#tax').val()) || 0;
    let discount = parseFloat($('#discount').val()) || 0;
    let grandTotal = parseFloat($('#grandTotal').text().replace(saleCurrency, '')) || 0;

    // Récupérer le taux de change actuel
    const activeExchangeRate = parseFloat(document.getElementById('activeExchange')?.innerHTML) || 0;

    // Calculer l'équivalent
    let equivalentOtherCurrency = 0;
    let exchangeInfo = '';

    if (saleCurrency === 'HTG' && activeExchangeRate > 0) {
        equivalentOtherCurrency = grandTotal / activeExchangeRate;
        exchangeInfo = `
            <div class="exchange-info">Taux de change (HTG/USD): ${activeExchangeRate.toFixed(2)}</div>
            <div class="exchange-info"><strong>Total équivalent: USD ${equivalentOtherCurrency.toFixed(2)}</strong></div>
        `;
    } else if (saleCurrency === 'USD' && activeExchangeRate > 0) {
        equivalentOtherCurrency = grandTotal * activeExchangeRate;
        exchangeInfo = `
            <div class="exchange-info">Taux de change (USD/HTG): ${(1 / activeExchangeRate).toFixed(2)}</div>
            <div class="exchange-info"><strong>Total équivalent: HTG ${equivalentOtherCurrency.toFixed(2)}</strong></div>
        `;
    }

    let factureHTML = `
<html>
<head>
  <title>Proforma - ${invoiceNumber}</title>
  <style>
    @page { size: A4; margin: 15mm; }
    body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 16px; color: #333; }
    .header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 30px;
    border-bottom: 2px solid #444;
    padding-bottom: 10px;
    position: relative;
}
.header img {
    max-width: 200px;
    height: auto;
    display: block;
}
.header h1 {
    margin: 0;
    font-size: 28px;
    letter-spacing: 2px;
    text-align: center;
    flex: 1;
}
.header p {
    margin: 5px 0 0 0;
    font-size: 13px;
    color: #666;
    text-align: center;
    flex: 1;
}
.company-info {
    text-align: center;
    margin-bottom: 25px;
    font-size: 12px;
    line-height: 1.5;
}
    .invoice-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 25px;
      font-size: 16px;
      line-height: 1.5;
    }
    .invoice-left {
      text-align: left;
    }
    .invoice-right {
      text-align: right;
    }
    .company-info {
      text-align: center;
      margin-bottom: 25px;
      font-size: 12px;
      line-height: 1.5;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    thead {
      background: #f5f5f5;
    }
    table, th, td {
      border: 1px solid #ccc;
    }
    th {
      padding: 10px;
      text-align: center;
      font-weight: bold;
      background: #eaeaea;
      font-size: 16px;
    }
    td {
      padding: 8px;
      text-align: center;
      font-size: 15px;
    }
    .summary {
      margin-top: 20px;
      width: 100%;
    }
    .summary div {
      text-align: right;
      margin: 5px 0;
      font-size: 18px;
    }
    .summary strong {
      font-size: 20px;
      color: #000;
    }
    .footer {
      text-align: center;
      margin-top: 40px;
      font-size: 14px;
      color: #555;
      border-top: 1px solid #ddd;
      padding-top: 10px;
    }
    .invoice-number {
      font-size: 18px;
      font-weight: bold;
    }
    .station-info {
      font-size: 16px;
    }
    .date-info {
      font-size: 16px;
    }
    .exchange-info {
      font-size: 16px;
      color: #555;
      margin-top: 10px;
    }
    .service-badge {
        background-color: #17a2b8;
        color: white;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 12px;
        margin-left: 5px;
    }
    .currency-info {
        font-size: 16px;
        font-weight: bold;
        color: #007bff;
        margin: 5px 0;
    }
  </style>
</head>
<body>
  <div class="header">
    <img src="${window.location.origin}/assets/img/setting/${settings.logo}" alt="Company Logo">
    <div style="flex: 1; text-align: center;">
        <h1>PROFORMA</h1>
        <p>
            <strong>${settings.company_name}</strong><br>
            ${settings.company_address || ''}<br>
            ${settings.company_phone || ''} | ${settings.company_email || ''}
        </p>
    </div>
</div>

  <div class="invoice-header">
    <div class="invoice-left">
      <div class="invoice-number"><strong>Invoice #:</strong> ${invoiceNumber}</div>
      <div class="station-info"><strong>Station:</strong> ${station}</div>
      <div class="currency-info"><strong>Devise:</strong> ${saleCurrency}</div>
    </div>
    <div class="invoice-right">
      <div class="date-info"><strong>Date:</strong> ${dateTime}</div>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>Type</th>
        <th>Description</th>
        <th>Quantité</th>
        <th>Prix Unitaire (${saleCurrency})</th>
        <th>Total (${saleCurrency})</th>
      </tr>
    </thead>
    <tbody>
`;

    cart.forEach(item => {
        let itemPrice = item.converted_price ? parseFloat(item.converted_price) || 0 : parseFloat(item.price) || 0;

        let itemName = item.type === 'service' ? item.name : item.product_name;
        let itemType = item.type === 'service' ? 'Service' : 'Produit';

        factureHTML += `
    <tr>
      <td>${itemType}</td>
      <td style="text-align:left;">${itemName}</td>
      <td>${item.quantity}</td>
      <td>${itemPrice.toFixed(2)}</td>
      <td>${(itemPrice * item.quantity).toFixed(2)}</td>
    </tr>
  `;
    });

    factureHTML += `
    </tbody>
  </table>

  <div class="summary">
    <div>Subtotal: ${saleCurrency} ${subtotal.toFixed(2)}</div>
    ${tax > 0 ? `<div>Tax: ${tax.toFixed(2)}%</div>` : ''}
    ${discount > 0 ? `<div>Discount: ${discount.toFixed(2)}%</div>` : ''}
    <div><strong>Total: ${saleCurrency} ${grandTotal.toFixed(2)}</strong></div>

    <!-- Ajout des informations de taux de change -->
    ${exchangeInfo}
  </div>

  <div class="footer">
    <p>Merci pour votre confiance.</p>
  </div>
</body>
</html>
`;

    const printWindow = window.open('', '', 'width=800,height=1000');
    printWindow.document.write(factureHTML);
    printWindow.document.close();

    printWindow.onload = function () {
        printWindow.focus();
        printWindow.print();
    };
}

// --FUNCTION TO POPULATE DATAS INSIDE OF THE REPRINT FACTURE

function printFactureReprint(
    saleCode,
    clerk,
    saleItems,
    tax,
    discount,
    subtotal,
    grandTotal,
    tenderedAmount,
    dateInvoice,
    paymentMethod,
    customerName,
    saleCurrency = 'HTG' // Paramètre avec valeur par défaut
) {
    // Load settings (still from session, unless you also pass it in)
    const settings = JSON.parse(sessionStorage.getItem("company_settings"));
    if (!settings) {
        toastr.error("Company settings not found. Please refresh the page.");
        return;
    }

    let invoiceNumber = "FAC-" + saleCode;
    let station = document.getElementById('CurrentActiveStation')?.textContent.trim() || 'N/A';

    let factureHTML = `
<html>
<head>
<title>Facture - ${invoiceNumber}</title>
<style>
    @page { size: A4; margin: 15mm; }
    body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 16px; color: #333; }
    .header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 30px;
    border-bottom: 2px solid #444;
    padding-bottom: 10px;
    position: relative;
}
.header img {
    max-width: 200px;
    height: auto;
    display: block;
}
.header h1 {
    margin: 0;
    font-size: 28px;
    letter-spacing: 2px;
    text-align: center;
    flex: 1;
}
.header p {
    margin: 5px 0 0 0;
    font-size: 13px;
    color: #666;
    text-align: center;
    flex: 1;
}
    .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 25px;
            font-size: 16px;
            line-height: 1.5;
    }
    .invoice-left {
            text-align: left;
    }
    .invoice-right {
            text-align: right;
    }
    table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
    }
    thead {
            background: #f5f5f5;
    }
    table, th, td {
            border: 1px solid #ccc;
    }
    th {
            padding: 10px;
            text-align: center;
            font-weight: bold;
            background: #eaeaea;
            font-size: 16px;
    }
    td {
            padding: 8px;
            text-align: center;
            font-size: 15px;
    }
    .summary {
            margin-top: 20px;
            width: 100%;
    }
    .summary div {
            text-align: right;
            margin: 5px 0;
            font-size: 18px;
    }
    .summary strong {
            font-size: 20px;
            color: #000;
    }
    .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
            color: #555;
            border-top: 1px solid #ddd;
            padding-top: 10px;
    }
    .invoice-number {
        font-size: 18px;
        font-weight: bold;
    }
    .station-info {
        font-size: 16px;
    }
    .customer-info {
        font-size: 16px;
    }
    .date-info {
        font-size: 16px;
    }
    .service-badge {
        background-color: #17a2b8;
        color: white;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 12px;
        margin-left: 5px;
    }
    .currency-info {
        font-size: 16px;
        font-weight: bold;
        color: #007bff;
        margin: 5px 0;
    }
</style>
</head>
<body>
<div class="header">
    <img src="${window.location.origin}/assets/img/setting/${settings.logo}" alt="Company Logo">
    <div style="flex: 1; text-align: center;">
        <h1>FACTURE</h1>
        <p>
            <strong>${settings.company_name}</strong><br>
            ${settings.company_address || ''}<br>
            ${settings.company_phone || ''} | ${settings.company_email || ''}
        </p>
    </div>
</div>

<div class="invoice-header">
    <div class="invoice-left">
        <div class="invoice-number"><strong>Invoice #:</strong> ${invoiceNumber}</div>
        <div class="station-info"><strong>Station:</strong> ${station}</div>
        ${customerName ? `<div class="customer-info"><strong>Customer:</strong> ${customerName}</div>` : ''}
        <div class="currency-info"><strong>Devise:</strong> ${saleCurrency}</div>
        </div>
    <div class="invoice-right">
        <div class="date-info"><strong>Date:</strong> ${dateInvoice}</div>
    </div>
</div>

<table>
    <thead>
            <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire (${saleCurrency})</th>
                    <th>Total (${saleCurrency})</th>
            </tr>
    </thead>
    <tbody>
`;

    let computedSubtotal = 0;

    saleItems.forEach(item => {
        // Utiliser le prix converti si disponible, sinon le prix unitaire
        let itemPrice = item.converted_price ? parseFloat(item.converted_price) || 0 : parseFloat(item.unit_price) || 0;

        let itemName = item.type === 'service' ? item.name : item.product_name;
        let itemType = item.type === 'service' ? 'Service' : 'Produit';

        computedSubtotal += itemPrice * item.quantity;

        factureHTML += `
            <tr>
                    <td>${itemType}</td>
                    <td style="text-align:left;">${itemName}</td>
                    <td>${item.quantity}</td>
                    <td>${itemPrice.toFixed(2)}</td>
                    <td>${(itemPrice * item.quantity).toFixed(2)}</td>
            </tr>
    `;
    });

    // Compute tax and discount amounts
    let taxAmount = (computedSubtotal * (tax / 100));
    let discountAmount = (computedSubtotal * (discount / 100));
    let finalTotal = computedSubtotal + taxAmount - discountAmount;

    factureHTML += `
    </tbody>
</table>

<div class="summary">
    <div>Subtotal: ${saleCurrency} ${computedSubtotal.toFixed(2)}</div>
    ${tax > 0 ? `<div>Tax (${tax}%): ${saleCurrency} ${taxAmount.toFixed(2)}</div>` : ""}
    ${discount > 0 ? `<div>Discount (${discount}%): ${saleCurrency} ${discountAmount.toFixed(2)}</div>` : ""}
    <div><strong>Total: ${saleCurrency} ${finalTotal.toFixed(2)}</strong></div>
</div>

<div class="footer">
    <p>Merci pour votre confiance.</p>
</div>
</body>
</html>
`;

    const printWindow = window.open("", "", "width=800,height=1000");
    printWindow.document.write(factureHTML);
    printWindow.document.close();

    printWindow.onload = function () {
        printWindow.focus();
        printWindow.print();
    };
}

//  ------------ FUNCTION TO POPULATE DATAS TO THE `receipt content modal` to reprint a receipt -
function receiptContentReprint(saleCode, clerk, saleItems, tax, discount, subtotal, grandTotal, tenderedAmount, dateInvoice, paymentMethod, customerName, saleCurrency = 'HTG') {
    // Access the content div
    const settings = JSON.parse(sessionStorage.getItem('company_settings'));
    if (!settings) {
        toastr.error('Company settings not found in session. Please refresh the page.');
        return;
    }

    // Access the content div
    const contentDiv = document.getElementById('receiptBody');
    contentDiv.innerHTML = '';

    if (settings.logo) {
        document.getElementById('receiptLogo').src = `/assets/img/setting/${settings.logo}`;
    }
    document.getElementById('receiptTitle').innerText = settings.company_name;
    document.getElementById('receiptDesc').innerHTML = `
    ${settings.company_address}<br>
    ${settings.company_phone}<br>
    ${settings.company_email}
    `;
    document.getElementById('receiptSlogan').innerHTML = `
    ${settings.company_description}
    `;

    let station = document.getElementById('CurrentActiveStation')?.textContent.trim() || 'N/A';

    $('#receiptNo').text(saleCode);
    if (paymentMethod === 'Cash') {
        $('#changee').text(saleCurrency + ' ' + (tenderedAmount - grandTotal).toFixed(2));
    } else {
        $('#changee').text(saleCurrency + ' 0.00');
        $('#changee').closest('.summary').hide();
    }

    const receiptInfoHTML = `
    <p style="font-size: 14px;">
      <span class="span-one">Invoice#:</span> <span class="span-two">${saleCode}</span> <br>
      <span class="span-one">Date & Time:</span> <span class="span-two">${dateInvoice}</span> <br>
      <span class="span-one">Clerk:</span> <span class="span-two">${clerk}</span> <br>
      <span class="span-one">Station:</span> <span class="span-two">${station}</span>
      ${paymentMethod === 'Credit' ? `<br><span class="span-one">Customer:</span> <span class="span-two">${customerName || 'N/A'}</span>` : ''}
      <br><span class="span-one">Devise:</span> <span class="span-two">${saleCurrency}</span>
    </p>
    <div class="separator-one"></div>
    `;

    contentDiv.innerHTML = receiptInfoHTML; // Clear previous content and set new receipt info

    // Create and append each item using forEach
    saleItems.forEach(item => {
        let itemPriceReprint = item.converted_price ? parseFloat(item.converted_price) || 0 : parseFloat(item.unit_price) || 0;

        let itemName = item.type === 'service' ? item.name : item.product_name;

        const itemHTML = `<table style="width: 100%; font-family: 'Courier New', monospace; font-size: 14px; border-bottom: 1px dashed #ccc; margin-bottom: 4px;">
    <tr>
        <td colspan="3" style="word-break: break-word; font-weight: bold;">${itemName}</td>
    </tr>
    <tr>
        <td style="text-align: left; white-space: nowrap; width: 40%;">${saleCurrency} ${itemPriceReprint.toFixed(2)}</td>
        <td style="text-align: center; white-space: nowrap; width: 20%;">${item.quantity}</td>
        <td style="text-align: right; white-space: nowrap; width: 40%;">${saleCurrency} ${(itemPriceReprint * item.quantity).toFixed(2)}</td>
    </tr>
</table>`;

        contentDiv.innerHTML += itemHTML;
    });

    // variable to check whether `tax` or `discount` > 0 to display the subtotal in the receipt
    const displaySubtotal = tax > 0 || discount > 0;

    // ------- Add the summary section
    let summaryHTML = `
                    <div class="summary">
                                    <span>Total Item(s)</span>
                                    <span>${saleItems.length}</span>
                    </div>

                    ${displaySubtotal ? `
                                    <div class="summary">
                                                    <span>SUBTOTAL</span>
                                                    <span>${saleCurrency} ${subtotal.toFixed(2)}</span>
                                    </div>
                    ` : ''}

                    ${tax > 0 ? `
                                    <div class="summary">
                                                    <span>Tax(%)</span>
                                                    <span>${tax.toFixed(2)}</span>
                                    </div>
                    ` : ''}

                    ${discount > 0 ? `
                                    <div class="summary">
                                                    <span>Discount(%)</span>
                                                    <span>${discount.toFixed(2)}</span>
                                    </div>
                    ` : ''}

                    <div class="summary">
                                    <span>TOTAL</span>
                                    <span>${saleCurrency} ${grandTotal.toFixed(2)}</span>
                    </div>
                    <div class="separator-two"></div>

    `;

    if (paymentMethod === 'Cash') {
        summaryHTML += `
        <div class="summary" style="font-size: 14px;">
          <span>Cash</span>
          <span>${saleCurrency} ${tenderedAmount.toFixed(2)}</span>
        </div>
        <div class="summary" style="font-size: 14px;">
          <span>Change</span>
          <span>${saleCurrency} ${(tenderedAmount - grandTotal).toFixed(2)}</span>
        </div>
        `;
    } else if (paymentMethod === 'Credit') {
        summaryHTML += `
        <div class="summary" style="font-size: 14px; color: red; font-weight: bold;">
          <span>PAYMENT METHOD</span>
          <span>CREDIT</span>
        </div>
        `;
    }

    contentDiv.innerHTML += summaryHTML;

    // Hide the current modal and show the receipt modal
    $('#dailySales').modal('hide');
    $('#receiptModal').modal('show');
}



// ------------ PRINT THE RECEIPT WITHOUT SHOWING THE `dialog box` WITH `QZ tray` -
function printReceiptAuto() {
    try {
        printJS({
            printable: 'receiptContent',
            type: 'html',
            targetStyles: ['*'],
            style: `
  @media print {
    @page {
      size: 72mm auto;
      margin: 0;
    }

    body {
      margin: 0;
      padding: 0;
      text-align: center;
      -webkit-print-color-adjust: exact;
      font-family: 'Courier New', monospace !important;
    }

    #receiptContent {
      margin: 0 auto;
      width: 100%;
      max-width: 72mm;
      box-sizing: border-box;
      text-align: left;
      font-size: 16px;
      font-family: 'Courier New', monospace !important;
    }

    #receiptContent * {
      font-family: 'Courier New', monospace !important;
    }

    .line-item, .summary {
      display: flex;
      justify-content: space-between;
      font-size: 16px;
      font-family: 'Courier New', monospace !important;
    }

    .prod-name {
      font-weight: bold;
    }

    .separator-one, .separator-two {
      width: 100%;
      height: 1px;
      border-top: 1px dashed #999;
      margin: 4px 0;
    }
  }
`
        });
    } catch (e) {
        console.error("Print failed:", e);
    }
}

// ------------ PRINT THE RECEIPT WHEN CLICKED ON THE `print receipt button` -
document.getElementById('printReceipt').addEventListener('click', function () {
    printJS({
        printable: 'receiptContent',
        type: 'html',
        targetStyles: ['*'],
        style: `
  @media print {
    @page {
      size: 80mm auto;
      margin: 0;
    }

    body {
      margin: 0;
      padding: 0;
      text-align: center;
      -webkit-print-color-adjust: exact;
      font-family: 'Courier New', monospace !important;
    }

    #receiptContent {
      margin: 0 auto;
      width: 100%;
      max-width: 72mm;
      box-sizing: border-box;
      text-align: left;
      font-size: 16px;
      font-family: 'Courier New', monospace !important;
    }

    #receiptContent * {
      font-family: 'Courier New', monospace !important;
    }

    .line-item, .summary {
      display: flex;
      justify-content: space-between;
      font-size: 16px;
      font-family: 'Courier New', monospace !important;
    }

    .prod-name {
      font-weight: bold;
    }

    .separator-one, .separator-two {
      width: 100%;
      height: 1px;
      border-top: 1px dashed #999;
      margin: 4px 0;
    }
  }
`
    });
});

// ------------ PRINT THE PROFORMA RECEIPT WITHOUT SHOWING THE `dialog box` WITH `QZ tray` -
document.getElementById('proformaPrintReceipt').addEventListener('click', function () {
    printJS({
        printable: 'ProformaReceiptContent',
        type: 'html',
        targetStyles: ['*'],
        style: `
  @media print {
    @page {
      size: 72mm auto;
      margin: 0;
    }

    body {
      margin: 0;
      padding: 0;
      text-align: center;
      -webkit-print-color-adjust: exact;
    }

    #ProformaReceiptContent {
      margin: 0 auto;
      width: 100%;
      max-width: 72mm;
      box-sizing: border-box;
      text-align: left;
      font-size: 20px;
    }

    .line-item, .summary {
      display: flex;
      justify-content: space-between;
      font-size: 20px;
    }

    .prod-name {
      font-weight: bold;
    }

    .separator-one, .separator-two {
      width: 100%;
      height: 1px;
      border-top: 1px dashed #999;
      margin: 4px 0;
    }
  }
`
    });
});

//  ------------ DISABLED `cash button` & `empty cart button` once cart is empty -
function disabledBtns() {
    let cart = JSON.parse(sessionStorage.getItem('cart')) || [];
    let Pausedtransaction = JSON.parse(sessionStorage.getItem('pausedTransList')) || [];

    if (cart.length <= 0) {
        $('#cash-btn').addClass('disabled');
        $('#empty-btn').addClass('disabled');
        $('#proforma-btn').addClass('disabled');
    } else {
        $('#cash-btn').removeClass('disabled');
        $('#empty-btn').removeClass('disabled');
        $('#proforma-btn').removeClass('disabled');
    }

    if (cart.length > 0 || Pausedtransaction.length > 0) {
        console.log('pauseBtn enabled');
        $('#pauseBtn').removeClass('disabled');
    } else {
        console.log('pauseBtn disabled');
        $('#pauseBtn').addClass('disabled');
    }
}

// ------------ FUNCION TO SHOWN AN `ADM MODAL` WHEN CLICKED ON `tax` or `discount` (cashier dont have permission to perform those kinda actions)
function admAccountCheck(inputId) {
    let currentUserRole = $('#currentUserRole').val();

    if (isAdminAccessGranted || currentUserRole != 3) {
        $('#' + inputId).removeAttr('readonly');
    } else {
        $('#admAccountCheck').modal('show');
    }
}

// ------------ FUNCION TO SUBMIT THE ADM MODAL CREDENTIALS (for permissons)
$('#admCheck').submit(function (e) {
    e.preventDefault();

    let email = $('#admEmail').val();
    let password = $('#admPswd').val();
    let csrfToken = $('meta[name="csrf-token"]').attr('content');  // Retrieve CSRF token

    const formData = {
        _token: csrfToken,
        adm_email: email,
        adm_pswd: password,
    };

    $.ajax({
        url: '/user/admAccount',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                isAdminAccessGranted = true; // setting the value to TRUE for isAdminAccessGranted
                $('#tax, #discount').removeAttr('readonly');
                $('#admAccountCheck').find('input').val(''); // clearing all inputs before closing the modal

                $('#admAccountCheck').modal('hide');
                toastr.success(response.message || 'Access Granted');
            } else {
                toastr.error(response.message || 'Noooooooo');
            }
        },
        error: function (xhr, status, error) {
            toastr.error('Error: ' + error); // Show general error if the request fails
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const methodNotSelected = document.querySelector('.methodNotSelected');
    const cashPayment = document.querySelector('.cashpayment');
    const creditPayment = document.querySelector('.creditPayment');
    const debitPayment = document.querySelector('.debitPayment');
    const modalFooterPayment = document.querySelector('.modalFooterPayment');
    const paymentMethodInput = document.getElementById('payment_method');
    const customerId = document.getElementById('customerId');
    const creditInput = document.getElementById('creditAmount');
    const customerName = document.querySelector('.customerName')

    const cashBtn = document.getElementById('cashBtn');
    const creditBtn = document.getElementById('creditBtn');
    const debitBtn = document.getElementById('debitBtn');

    let previousMethod = null;

    function hideAllPayments() {
        if (cashPayment) cashPayment.style.display = 'none';
        if (creditPayment) creditPayment.style.display = 'none';
        if (debitPayment) debitPayment.style.display = 'none';
    }

    function showPaymentMethod(method, methodDiv) {
        if (previousMethod === 'Credit' && method === 'Cash') {
            if (customerId) customerId.value = '';
            if (creditInput) creditInput.value = '';
            if (customerName) customerName.value = '';
        }

        hideAllPayments();
        if (methodNotSelected) methodNotSelected.style.display = 'none';
        if (methodDiv) methodDiv.style.display = 'block';
        if (modalFooterPayment) modalFooterPayment.style.display = 'flex';
        if (paymentMethodInput) paymentMethodInput.value = method;

        previousMethod = method;
    }

    if (cashBtn) cashBtn.addEventListener('click', () => showPaymentMethod('Cash', cashPayment));
    if (creditBtn) creditBtn.addEventListener('click', () => showPaymentMethod('Credit', creditPayment));
    if (debitBtn) debitBtn.addEventListener('click', () => showPaymentMethod('Debit', debitPayment));
});

function sendHeartbeat() {
    fetch('/station/heartbeat', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
        .then(res => res.json())
        .then(data => console.log("Heartbeat sent", data))
        .catch(err => console.log("an heartbeat error as occured", err))
}

setInterval(() => {
    sendHeartbeat()
}, 30000);

// Selectize Function
$(function () {
    if (typeof $.fn.selectize === 'function') {
        const selectizeOptions = typeof options !== 'undefined' ? options : {};
        $(".selectize").selectize(selectizeOptions);
    } else {
        console.error('Selectize library is not loaded.');
    }
});

// FUNCTION FOR OPTIMIZED CUSTOMER SELECT
document.addEventListener('DOMContentLoaded', () => {
    $('.selectizeCustomer').selectize({
        valueField: 'value',
        labelField: 'text',
        searchField: 'text',
        create: false,
        preload: true,
        maxOptions: 25,
        load: function (query, callback) {
            $.ajax({
                url: customerSearchRoute,
                type: 'GET',
                dataType: 'json',
                data: { q: query || '' },
                success: function (res) {
                    callback(res);
                },
                error: function () {
                    callback([]);
                }
            });
        }
    });

    // ====EXCHANGE CURRENCY PART====
    //FUNCTION FOR FETCHING RATE
    function updateRate() {
        const currencyId = $('#currency_idSelect').val();
        const typeExchange = $('#type_exchangeSelect').val();

        if (typeExchange && currencyId) {
            $('#taux-display')
                .text('...')
                .css({ opacity: 0.6, fontStyle: 'italic' });

            $.ajax({
                url: rateFetchingRoute,
                method: 'GET',
                data: {
                    currency_id: currencyId,
                    typeExchange: typeExchange,
                },
                success: function (response) {
                    console.log(response)
                    if (response.error) {
                        toastr.error('Currency does not contain an exchange rate.');
                        $('#taux-display').text('—');
                        return;
                    }
                    $('#exchangeRateId').val(response.exchange_rate_id)
                    let rate = 0;
                    if (typeExchange == 1) {
                        rate = response.rate_buying;
                        $('#exchangeRateValue').val(response.rate_buying)
                    } else if (typeExchange == 2) {
                        rate = response.rate_sale;
                        $('#exchangeRateValue').val(response.rate_sale)
                    }

                    $('#taux-display')
                        .text(rate)
                        .css({ opacity: 1, });

                    calculateEquivalent();
                },
                error: function (xhr) {
                    if (xhr.status === 404) {
                        toastr.error('Selected Currency does not contain an exhange rate')
                    } else {
                        toastr.error('An Expected error as occured')
                    }
                    $('#taux-display').text('—');
                }
            });
        }
    }

    $('#type_exchangeSelect, #currency_idSelect').on('change', updateRate);
    $('#exchange_amount').on('input', calculateEquivalent);
});

function calculateEquivalent() {
    const rateDisplay = $('#taux-display').text();
    const exchangeAmount = parseFloat($('#exchange_amount').val());
    const typeExchange = $('#type_exchangeSelect').val();

    if (!rateDisplay || !exchangeAmount) {
        $('#equivalent-display').text('—');
        $('#equivalent_amountId').val(0);
        return;
    }

    const rate = parseFloat(rateDisplay.split(' ')[0]);
    let equivalent = 0;
    let currencySymbol = '';

    if (typeExchange == 1) { //rate buying calculation
        equivalent = exchangeAmount * rate;
        currencySymbol = 'HTG';
    } else if (typeExchange == 2) { //rate selling calculation
        equivalent = exchangeAmount / rate;
        currencySymbol = '$';
    }

    $('#equivalent-display').text(equivalent.toFixed(2) + ' ' + currencySymbol);
    $('#equivalent_amountId').val(equivalent.toFixed(2));
}

$(document).ready(function () {
    // Exchange Adding Function
    $('#ExchCurrAddForm').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let url = form.attr('action');
        let data = form.serialize();

        $.ajax({
            url: url,
            method: 'POST',
            data: data,
            success: function (response) {
                console.log(response);
                const exchange = response.data;

                form[0].reset();
                $('.modal').modal('hide');
                toastr.success('Exchange Currency Added successfully!');
                exchangeReceiptContent(exchange);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, message) {
                        toastr.error(message[0]);
                    });
                } else {
                    toastr.error('Something went wrong.');
                }
            }
        });
    });

    // --BUTTON FOR THE EXCHANGE_CURRENCY MODAL TRIGGER(DBCLICK)
    const exchangeCurrencyBtn = document.getElementById("exchangeCurrency-btn");
    let clickTimeout;

    exchangeCurrencyBtn.addEventListener("click", function (event) {
        event.preventDefault();
        if (clickTimeout) clearTimeout(clickTimeout);

        clickTimeout = setTimeout(() => {
            let modal1 = new bootstrap.Modal(document.getElementById('exchangeCurrencyModal'));
            modal1.show();
        }, 250);
    });

    exchangeCurrencyBtn.addEventListener("dblclick", function (event) {
        event.preventDefault();
        clearTimeout(clickTimeout);

        let modal2 = new bootstrap.Modal(document.getElementById('exchangeModalId'));
        modal2.show();
    });
});

/**
 * ============================================================
 * Génère dynamiquement le contenu du reçu de change (exchange)
 * à partir des données envoyées par le backend.
 *
 *  - Cette fonction :
 *  - Vide le contenu précédent du reçu
 *  - Récupère les paramètres de l'entreprise (sessionStorage)
 *  - Formate les informations du change (montant, devise, taux)
 *  - Injecte les données dans le DOM
 *  - Ouvre le modal d'aperçu du reçu
 * ============================================================
 */
function exchangeReceiptContent(exchangeData) {
    const contentDiv = document.getElementById('exchangeReceiptBody');
    contentDiv.innerHTML = '';

    const settings = JSON.parse(sessionStorage.getItem('company_settings')) || {};

    // Extract from backend data
    const exchange_code = exchangeData.code || 'N/A';
    const amount = exchangeData.exchange_amount || '0';
    const rateValue = exchangeData.exchange_value || 'N/A';
    const rateText = exchangeData.type_exchange === "1" ? `${rateValue}` : `${rateValue}`;
    const converted_amount = exchangeData.equivalent_amount || '0';
    const from_currency = exchangeData.type_exchange === "1" ? 'USD' : 'HTG';
    const to_currency = exchangeData.type_exchange === "1" ? 'HTG' : 'USD';
    const user = exchangeData.customer_fullname || 'Unknown';
    const dateTime = new Date(exchangeData.created_at).toLocaleString();

    // Inject company info
    if (settings.logo) {
        document.getElementById('exchangeReceiptLogo').src = `/assets/img/setting/${settings.logo}`;
    }
    document.getElementById('exchangeReceiptTitle').innerText = settings.company_name || '';
    document.getElementById('exchangeReceiptDesc').innerHTML = `
        ${settings.company_address || ''}<br>
        ${settings.company_phone || ''}<br>
        ${settings.company_email || ''}
    `;
    document.getElementById('exchangeReceiptSlogan').innerHTML = settings.company_description || '';

    // --- Exchange info avec police monospace
    const receiptInfoHTML = `
        <div style="font-family: 'Courier New', monospace; font-size: 14px;">
            <div><strong>Exchange #:</strong> ${exchange_code}</div>
            <div><strong>Date & Time:</strong> ${dateTime}</div>
            <div><strong>Customer:</strong> ${user}</div>
        </div>
        <hr style="border-top: 1px dashed #999;">
    `;

    const exchangeHTML = `
        <table style="width: 100%; font-family: 'Courier New', monospace; font-size: 14px; margin: 10px 0;">
            <tr>
                <td style="text-align: left; padding: 3px 0;"><strong>From:</strong></td>
                <td style="text-align: right; padding: 3px 0;">${amount} ${from_currency}</td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 3px 0;"><strong>To:</strong></td>
                <td style="text-align: right; padding: 3px 0;">${to_currency}</td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 3px 0;"><strong>Rate:</strong></td>
                <td style="text-align: right; padding: 3px 0;">${rateText}</td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 3px 0; border-top: 1px dashed #ccc;"><strong>TOTAL:</strong></td>
                <td style="text-align: right; padding: 3px 0; border-top: 1px dashed #ccc; font-weight: bold;">${converted_amount} ${to_currency}</td>
            </tr>
        </table>
    `;

    contentDiv.innerHTML = `
        <div style="font-family: 'Courier New', monospace;">
            ${receiptInfoHTML}
            ${exchangeHTML}
        </div>
    `;

    $('#exchangeReceiptModal').modal('show');
}

/**
 * ============================================================
 * Impression automatique du reçu de change courant
 *
 *  Utilise printJS
 *  Format thermique 72mm
 *  Police monospace obligatoire (tickets)
 * ============================================================
 */
function exchangeCurrprintReceiptAuto() {
    try {
        printJS({
            printable: 'exchangeReceiptContent',
            type: 'html',
            targetStyles: ['*'],
            style: `
  @media print {
    @page {
      size: 72mm auto;
      margin: 0;
    }

    body {
      margin: 0;
      padding: 0;
      text-align: center;
      -webkit-print-color-adjust: exact;
      font-family: 'Courier New', monospace !important;
    }

    #exchangeReceiptContent {
      margin: 0 auto;
      width: 100%;
      max-width: 72mm;
      box-sizing: border-box;
      text-align: left;
      font-size: 16px;
      font-family: 'Courier New', monospace !important;
    }

    #exchangeReceiptContent * {
      font-family: 'Courier New', monospace !important;
    }

    .line-item, .summary {
      display: flex;
      justify-content: space-between;
      font-size: 16px;
      font-family: 'Courier New', monospace !important;
    }

    .separator-one, .separator-two {
      width: 100%;
      height: 1px;
      border-top: 1px dashed #999;
      margin: 4px 0;
    }
  }
`
        });
    } catch (e) {
        console.error("Print failed:", e);
    }
}

/**
 * ============================================================
 * Génère le reçu de RE-IMPRESSION (historique)
 *
 *  Utilisé lorsqu'on réimprime un échange déjà existant
 *  Les données sont passées directement en paramètres
 * ============================================================
 */
function exchangeReceiptReprint(code, clerk, customer, currency, type, rate, amount, equivalent, created) {
    const contentDiv = document.getElementById('exchangeReceiptBody');
    contentDiv.innerHTML = '';

    const settings = JSON.parse(sessionStorage.getItem('company_settings')) || {};

    const exchange_code = code || 'N/A';
    const rateValue = rate || 'N/A';
    const rateText = type == "Rate Buying" ? `${rateValue}` : `${rateValue}`;
    const converted_amount = equivalent || '0';
    const from_currency = type === "Rate Buying" ? 'USD' : 'HTG';
    const to_currency = type == "Rate Buying" ? 'HTG' : 'USD';
    const user = customer || 'Unknown';
    const dateTime = created;

    // Inject company info
    if (settings.logo) {
        document.getElementById('exchangeReceiptLogo').src = `/assets/img/setting/${settings.logo}`;
    }
    document.getElementById('exchangeReceiptTitle').innerText = settings.company_name || '';
    document.getElementById('exchangeReceiptDesc').innerHTML = `
        ${settings.company_address || ''}<br>
        ${settings.company_phone || ''}<br>
        ${settings.company_email || ''}
    `;
    document.getElementById('exchangeReceiptSlogan').innerHTML = settings.company_description || '';

    // --- Exchange info avec police monospace
    const receiptInfoHTML = `
        <div style="font-family: 'Courier New', monospace; font-size: 14px;">
            <div><strong>Exchange #:</strong> ${exchange_code}</div>
            <div><strong>Date & Time:</strong> ${dateTime}</div>
            <div><strong>Customer:</strong> ${user}</div>
        </div>
        <hr style="border-top: 1px dashed #999;">
    `;

    const exchangeHTML = `
        <table style="width: 100%; font-family: 'Courier New', monospace; font-size: 14px; margin: 10px 0;">
            <tr>
                <td style="text-align: left; padding: 3px 0;"><strong>From:</strong></td>
                <td style="text-align: right; padding: 3px 0;">${amount} ${from_currency}</td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 3px 0;"><strong>To:</strong></td>
                <td style="text-align: right; padding: 3px 0;">${to_currency}</td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 3px 0;"><strong>Rate:</strong></td>
                <td style="text-align: right; padding: 3px 0;">${rateText}</td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 3px 0; border-top: 1px dashed #ccc;"><strong>TOTAL:</strong></td>
                <td style="text-align: right; padding: 3px 0; border-top: 1px dashed #ccc; font-weight: bold;">${converted_amount} ${to_currency}</td>
            </tr>
        </table>
    `;

    contentDiv.innerHTML = `
        <div style="font-family: 'Courier New', monospace;">
            ${receiptInfoHTML}
            ${exchangeHTML}
        </div>
    `;

    $('#exchangeReceiptModal').modal('show');
}

/**
 * ============================================================
 * Impression automatique d'un reçu RE-IMPRIMÉ
 * (historique / duplicata)
 * ============================================================
 */
function exchangeCurrReprintReceiptAuto() {
    try {
        printJS({
            printable: 'exchangeReceiptReprint',
            type: 'html',
            targetStyles: ['*'],
            style: `
  @media print {
    @page {
      size: 72mm auto;
      margin: 0;
    }

    body {
      margin: 0;
      padding: 0;
      text-align: center;
      -webkit-print-color-adjust: exact;
      font-family: 'Courier New', monospace !important;
    }

    #exchangeReceiptReprint {
      margin: 0 auto;
      width: 100%;
      max-width: 72mm;
      box-sizing: border-box;
      text-align: left;
      font-size: 16px;
      font-family: 'Courier New', monospace !important;
    }

    #exchangeReceiptReprint * {
      font-family: 'Courier New', monospace !important;
    }

    .line-item, .summary {
      display: flex;
      justify-content: space-between;
      font-size: 16px;
      font-family: 'Courier New', monospace !important;
    }

    .separator-one, .separator-two {
      width: 100%;
      height: 1px;
      border-top: 1px dashed #999;
      margin: 4px 0;
    }
  }
`
        });
    } catch (e) {
        console.error("Print failed:", e);
    }
}