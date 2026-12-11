<div class="ergo-summary-card mt-6" aria-live="polite">
    <p>Subtotal: <strong id="purchase-subtotal">{{ number_format($ordencompra->monto_subtotal ?? 0, 2) }}</strong></p>
    <p>IGV (18%): <strong id="purchase-tax">{{ number_format($ordencompra->monto_igv ?? 0, 2) }}</strong></p>
    <p class="ergo-summary-value">Total: <span id="purchase-total">{{ number_format($ordencompra->monto_total ?? 0, 2) }}</span></p>
</div>
