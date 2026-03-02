<!-- Modal de sélection de devise -->
<div class="modal fade" id="currencySelectionModal" tabindex="-1" aria-labelledby="currencySelectionLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="currencySelectionLabel">
                    <i class="fas fa-money-bill-wave me-2"></i>{{ __('page.Currency Selection') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <p class="fs-5">{{ __('page.In which currency would you like to make the sale?') }}</p>
                </div>
                
                <div class="row g-3 mb-4">
                    <!-- Option HTG -->
                    <div class="col-md-6">
                        <div class="card currency-option h-100" data-currency="HTG">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-money-bill fs-1 text-success"></i>
                                </div>
                                <h4 class="card-title">HTG</h4>
                                <p class="card-text">{{ __('page.Haitian gourd') }}</p>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="selectedCurrency" id="currencyHTG" value="HTG" {{ $saleCurrency == 'HTG' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="currencyHTG">
                                        {{ __('page.Select') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Option USD -->
                    <div class="col-md-6">
                        <div class="card currency-option h-100" data-currency="USD">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="fas fa-dollar-sign fs-1 text-primary"></i>
                                </div>
                                <h4 class="card-title">USD</h4>
                                <p class="card-text">{{ __('page.American Dollar') }}</p>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="selectedCurrency" id="currencyUSD" value="USD" {{ $saleCurrency == 'USD' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="currencyUSD">
                                        {{ __('page.Select') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-info-circle me-2"></i>
                        {{ __('page.The system will automatically convert prices according to the configured exchange rates.') }}
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('page.Cancel') }}</button>
                <button type="button" class="btn btn-primary" id="confirmCurrency">
                    {{ __('page.Save') }}
                </button>
            </div>
        </div>
    </div>
</div>