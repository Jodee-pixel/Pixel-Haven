// Static design previews only: never submit or store credentials or messages.
'use strict';
const previewNotice = document.querySelector('#preview-status');
function showPreviewNotice() {
  if (!previewNotice) return;
  previewNotice.textContent = 'Design preview only. No information was sent or saved. Use the PHP website in XAMPP for this action.';
  previewNotice.hidden = false;
  previewNotice.scrollIntoView({block: 'nearest'});
}
document.querySelectorAll('[data-preview-form]').forEach(form => {
  form.addEventListener('submit', event => { event.preventDefault(); showPreviewNotice(); });
  form.querySelectorAll('[data-preview-submit]').forEach(button => button.addEventListener('click', () => { if (form.reportValidity()) showPreviewNotice(); }));
});
document.querySelectorAll('[data-preview-action]').forEach(button => button.addEventListener('click', showPreviewNotice));
const params = new URLSearchParams(location.search);
const previewCategory = document.querySelector('#category');
if (document.querySelector('#search') && previewCategory && [...previewCategory.options].some(o => o.value === params.get('category'))) {
  previewCategory.value = params.get('category');
  previewCategory.dispatchEvent(new Event('change'));
}
const previewSubject = document.querySelector('#subject');
if (previewSubject && params.has('product')) previewSubject.value = ('Product inquiry: ' + params.get('product')).slice(0,150);

const cartItemsContainer = document.querySelector('.cart-items');

if (cartItemsContainer) {
  const formatPrice = cents => `EC$${(cents / 100).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })}`;

  const updateCart = () => {
    const items = [...cartItemsContainer.querySelectorAll('[data-cart-item]')];
    let totalCents = 0;

    items.forEach(item => {
      const quantityInput = item.querySelector('input[name="quantity"]');
      const quantity = Math.max(
        1,
        Math.min(100, Number.parseInt(quantityInput?.value, 10) || 1)
      );
      const unitPriceCents = Math.round(Number(item.dataset.unitPrice) * 100);
      const lineCents = unitPriceCents * quantity;

      if (quantityInput) quantityInput.value = String(quantity);
      item.querySelector('.cart-subtotal').textContent = formatPrice(lineCents);
      totalCents += lineCents;
    });

    document.querySelector('#cart-total').textContent = formatPrice(totalCents);
    document.querySelector('#cart-empty').hidden = items.length !== 0;
    document.querySelector('.cart-layout').hidden = items.length === 0;
  };

  cartItemsContainer.querySelectorAll('[data-cart-update]').forEach(form => {
    form.addEventListener('submit', event => {
      event.preventDefault();
      if (form.reportValidity()) updateCart();
    });

    form.querySelector('input[name="quantity"]')?.addEventListener('change', () => {
      if (form.reportValidity()) updateCart();
    });
  });

  cartItemsContainer.querySelectorAll('[data-cart-remove]').forEach(button => {
    button.addEventListener('click', () => {
      button.closest('[data-cart-item]').remove();
      updateCart();
    });
  });

  document.querySelector('[data-cart-clear]')?.addEventListener('click', () => {
    cartItemsContainer.replaceChildren();
    updateCart();
  });

  updateCart();
}
