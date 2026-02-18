document.addEventListener('DOMContentLoaded', function () {
  const orderButtons = document.querySelectorAll('.order-btn');
  const productIdInput = document.getElementById('modalProductId');

  orderButtons.forEach(btn => {
    btn.addEventListener('click', function () {
      if (productIdInput) {
        productIdInput.value = this.getAttribute('data-product-id') || '';
      }
    });
  });
});
