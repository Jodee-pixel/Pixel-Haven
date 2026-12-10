// Static design previews only: never submit or store credentials or messages.
'use strict';
const previewNotice = document.querySelector('#preview-status');
function showPreviewNotice() {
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
