document.addEventListener('DOMContentLoaded', () => {
  let cart = JSON.parse(localStorage.getItem('cart')) || [];

  const itemsContainer = document.getElementById('cart-items');
  const totalElement = document.getElementById('cart-total');

  function formatCurrencyBR(value) {
    return 'R$ ' + Number(value).toFixed(2).replace('.', ',');
  }

  function save() {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCountInHeader();
  }

  function updateCartCountInHeader() {
    const badge = document.getElementById('cart-count');
    if (!badge) return;
    const totalQty = cart.reduce((s, p) => s + (p.qty || 1), 0);
    badge.textContent = totalQty;
  }

  function renderCart() {
    if (!itemsContainer) return;
    itemsContainer.innerHTML = '';
    if (!cart || cart.length === 0) {
      itemsContainer.innerHTML = '<div style="color:#666">Seu carrinho está vazio.</div>';
      if (totalElement) totalElement.textContent = 'Total: R$ 0,00';
      updateCartCountInHeader();
      return;
    }

    let total = 0;
    cart.forEach((item, index) => {
      const qty = item.qty || 1;
      const subtotal = Number(item.price || 0) * qty;
      total += subtotal;

      const el = document.createElement('div');
      el.className = 'cart-row';
      el.style.display = 'flex';
      el.style.justifyContent = 'space-between';
      el.style.alignItems = 'center';
      el.style.padding = '8px 0';
      el.style.borderBottom = '1px solid rgba(0,0,0,0.04)';

      el.innerHTML = `
        <div style="flex:1">
          <div style="font-weight:600;color:#062a4f">${escapeHtml(item.name)}</div>
          <div style="color:#666;font-size:0.9rem">${qty} x ${formatCurrencyBR(item.price)}</div>
        </div>
        <div style="text-align:right;min-width:120px">
          <div style="font-weight:700">${formatCurrencyBR(subtotal)}</div>
          <button class="remove-item" data-index="${index}" style="margin-top:6px;background:#ff6b6b;border:none;padding:6px 8px;border-radius:6px;color:#fff;cursor:pointer">Remover</button>
        </div>
      `;

      itemsContainer.appendChild(el);
    });

    if (totalElement) totalElement.textContent = 'Total: ' + formatCurrencyBR(total);
    // attach remove handlers
    const removeButtons = itemsContainer.querySelectorAll('.remove-item');
    removeButtons.forEach(btn => {
      btn.addEventListener('click', (e) => {
        const idx = Number(btn.dataset.index);
        if (!Number.isNaN(idx)) {
          cart.splice(idx, 1);
          save();
          renderCart();
        }
      });
    });

    updateCartCountInHeader();
  }

  function escapeHtml(text) {
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/\"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  // expor funções úteis globalmente se necessário
  window.__miniLojaCart = {
    getCart: () => JSON.parse(localStorage.getItem('cart')) || [],
    setCart: (c) => { cart = c || []; save(); renderCart(); }
  };

  renderCart();
});

function renderCart() {
    cartContainer.innerHTML = '';
    let total = 0;

    cart.forEach((item,index) => {
        const itemElement = document.createElement('div')
        itemElement.classList.add('cart-item');
        itemElement.innerHTML = `<span>${item.name} - R$${item.price.toFixed(2)}</span>
        <button class="remove-item" data-index="${index}">Remover</button>`;
        cartContainer.appendChild(itemElement);
        total += item.price;
    });

    totalElement.textContent = `Total: R$${total.toFixed(2)}`;
}

function removeItem(index) {
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
}

renderCart();