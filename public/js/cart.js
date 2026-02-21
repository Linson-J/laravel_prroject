// cart.js - drop into public/js/cart.js and ensure <script src="{{ asset('js/cart.js') }}"></script> is present

(() => {
  // configuration
  const GIFT_CHARGE_PER_ITEM = 50;

  // helpers
  const toNumber = v => {
    const n = parseFloat(String(v).replace(/[^0-9.-]+/g, ''));
    return Number.isFinite(n) ? n : 0;
  };

  const formatInt = n => Math.round(n); // gives whole rupee; change if decimals needed

  // DOM getters
  const cartContainer = document.querySelector('.cart-container');
  if (!cartContainer) return; // nothing to do

  // query helpers - support multiple class name variants from your blades
  const findItems = () =>
    Array.from(cartContainer.querySelectorAll('.cart-row, .cart-card, .cart-item'));

  // update one row's totals (line-total and gift-charge elements)
  function updateRowTotals(row) {
    const priceEl = row.querySelector('.product-price, .price, p.product-price');
    const priceText = priceEl ? priceEl.textContent || priceEl.innerText : '';
    // attempt to extract number from price text (e.g. "₹123" or "123")
    const price = toNumber(priceText) || toNumber(row.dataset.price) || 0;

    const qtyInput = row.querySelector('.qty-input');
    const qty = Math.max(1, Number(qtyInput ? qtyInput.value : (row.dataset.qty || 1)));

    const giftCheck = row.querySelector('.gift-check');
    const giftOn = giftCheck ? giftCheck.checked : (row.dataset.gift === '1' || false);

    const lineTotalEl = row.querySelector('.line-total');
    const giftChargeEl = row.querySelector('.gift-charge');

    const lineTotal = formatInt(price * qty);
    const giftCharge = giftOn ? (GIFT_CHARGE_PER_ITEM * qty) : 0;

    if (lineTotalEl) lineTotalEl.textContent = lineTotal;
    if (giftChargeEl) giftChargeEl.textContent = giftCharge;

    // store latest values on row dataset (useful if you want to post later)
    row.dataset._lastLine = lineTotal;
    row.dataset._lastGift = giftCharge;

    return { lineTotal, giftCharge, qty, price };
  }

  // recalc whole cart and update summary
  function recalcCart() {
    const items = findItems();
    let subtotal = 0;
    let giftTotal = 0;

    items.forEach(row => {
      const { lineTotal, giftCharge } = updateRowTotals(row);
      subtotal += lineTotal;
      giftTotal += giftCharge;
    });

    const grandTotal = formatInt(subtotal + giftTotal);

    // update DOM summary elements (support both id names used)
    const subtotalEl = document.getElementById('subtotal') || cartContainer.querySelector('.subtotal');
    const giftTotalEl = document.getElementById('giftTotal') || cartContainer.querySelector('.giftTotal');
    const grandEl = document.getElementById('grandTotal') || cartContainer.querySelector('.grandTotal');

    if (subtotalEl) subtotalEl.textContent = subtotal;
    if (giftTotalEl) giftTotalEl.textContent = giftTotal;
    if (grandEl) grandEl.textContent = grandTotal;

    return { subtotal, giftTotal, grandTotal };
  }

  // Remove row from DOM
  function removeRow(row) {
    row.remove();
    recalcCart();
  }

  // Attach event listeners (delegation)
  function attachListeners() {
    // clicks for + and - (supports .inc/.dec and .qty-btn.inc/dec)
    cartContainer.addEventListener('click', function (e) {
      const incBtn = e.target.closest('.inc, .qty-btn.inc');
      const decBtn = e.target.closest('.dec, .qty-btn.dec');
      const removeBtn = e.target.closest('.remove-btn, .remove');

      if (incBtn) {
        const row = incBtn.closest('.cart-row, .cart-card, .cart-item');
        if (!row) return;
        const qtyInput = row.querySelector('.qty-input');
        if (!qtyInput) return;
        qtyInput.value = Math.max(1, Number(qtyInput.value || 0) + 1);
        recalcCart();
      }

      if (decBtn) {
        const row = decBtn.closest('.cart-row, .cart-card, .cart-item');
        if (!row) return;
        const qtyInput = row.querySelector('.qty-input');
        if (!qtyInput) return;
        const newVal = Math.max(1, Number(qtyInput.value || 0) - 1);
        qtyInput.value = newVal;
        recalcCart();
      }

      if (removeBtn) {
        const row = removeBtn.closest('.cart-row, .cart-card, .cart-item');
        if (!row) return;
        // optional: confirm removal
        if (confirm('Remove this item from the cart?')) {
          removeRow(row);
        }
      }
    });

    // input changes on quantity fields
    cartContainer.addEventListener('input', function (e) {
      if (e.target.matches('.qty-input')) {
        const input = e.target;
        let val = parseInt(input.value, 10);
        if (!Number.isFinite(val) || val < 1) val = 1;
        input.value = val;
        recalcCart();
      }
    });

    // changes on gift checkboxes
    cartContainer.addEventListener('change', function (e) {
      if (e.target.matches('.gift-check')) {
        recalcCart();
      }
    });
  }

  // init: ensure numeric price is available on each row (fallback)
  function initializeRows() {
    findItems().forEach(row => {
      // if row has data-price, ok. Otherwise try to read price from visible element and attach to dataset
      if (!row.dataset.price) {
        const priceEl = row.querySelector('.product-price, .price, p');
        if (priceEl) {
          const p = toNumber(priceEl.textContent || priceEl.innerText);
          if (p) row.dataset.price = p;
        }
      }
      // ensure qty input has min and default
      const qtyInput = row.querySelector('.qty-input');
      if (qtyInput) {
        if (!qtyInput.value || Number(qtyInput.value) < 1) qtyInput.value = 1;
        qtyInput.setAttribute('min', '1');
      }
    });
  }

  // startup
  initializeRows();
  attachListeners();
  recalcCart();

  // expose recalc to window for debugging if needed
  window.cart_recalc = recalcCart;
})();
