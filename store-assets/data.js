(() => {
  const products = window.SportShoesProducts || [];
  const formatPrice = (amount) => `${new Intl.NumberFormat('fa-IR').format(amount)} تومان`;
  window.SportShoes = { products, formatPrice };
})();
