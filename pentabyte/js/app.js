document.addEventListener('DOMContentLoaded', () => {
  let cart = JSON.parse(localStorage.getItem('cart')) || [];

  const addToCartButtons = document.querySelectorAll('.add-to-cart');

  addToCartButtons.forEach(button => {
    button.addEventListener('click', (e) => {
      // Ler dados do botão (dataset) ou extrair do DOM como fallback
      const id = button.dataset.id || 'prod-' + Date.now();
      const name = button.dataset.name || (button.closest('.product-item')?.querySelector('h3')?.textContent || 'Produto');
      const priceRaw = button.dataset.price || (button.closest('.product-item')?.querySelector('.price')?.textContent || '0');
      // Tenta extrair número do preço (removendo símbolos)
      const price = parseFloat(String(priceRaw).replace(/[^0-9.,]/g, '').replace(',', '.')) || 0;

      // Se o produto já existe no carrinho, incrementa quantidade
      const existing = cart.find(p => p.id === id);
      if (existing) {
        existing.qty = (existing.qty || 1) + 1;
      } else {
        cart.push({ id, name: name.trim(), price: Number(price), qty: 1 });
      }

      localStorage.setItem('cart', JSON.stringify(cart));
      updateCartCount();

      // feedback simples
      button.textContent = 'Adicionado';
      setTimeout(() => button.textContent = 'Adicionar ao Carrinho', 900);
    });
  });

  function updateCartCount() {
    const cartCountElement = document.getElementById('cart-count');
    if (cartCountElement) cartCountElement.textContent = cart.reduce((s,p) => s + (p.qty||1), 0);
  }

  updateCartCount();
});
