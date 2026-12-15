const products = {
  cloud: {
    id: 'cloud',
    name: 'The Cloud',
    color: 'Oat',
    price: 189,
    image: 'assets/img/front.png',
    description: 'Lightweight recycled-down warmth with a soft, everyday silhouette.'
  },
  alpine: {
    id: 'alpine',
    name: 'The Alpine',
    color: 'Midnight',
    price: 210,
    image: 'assets/img/side.png',
    description: 'A weather-ready shell built for cold commutes and long weekends.'
  },
  field: {
    id: 'field',
    name: 'The Field',
    color: 'Moss',
    price: 198,
    image: 'assets/img/back.jpg',
    description: 'An easy-moving layer with reliable protection for unpredictable days.'
  }
};

const cartStorageKey = 'puffer-cart';
const wishlistStorageKey = 'puffer-wishlist';
const orderStorageKey = 'puffer-last-order';
const money = (amount) => `$${amount.toFixed(2)}`;

function readCart() {
  const saved = localStorage.getItem(cartStorageKey);
  if (!saved) return [];
  const cart = JSON.parse(saved);
  if (!Array.isArray(cart)) throw new Error('Saved shopping bag data is invalid.');
  return cart;
}

function writeCart(cart) {
  localStorage.setItem(cartStorageKey, JSON.stringify(cart));
  refreshStorefront();
}

function readWishlist() {
  const saved = localStorage.getItem(wishlistStorageKey);
  if (!saved) return [];
  const wishlist = JSON.parse(saved);
  if (!Array.isArray(wishlist) || wishlist.some((id) => !products[id])) {
    throw new Error('Saved wishlist data is invalid.');
  }
  return wishlist;
}

function toggleWishlist(id) {
  if (!products[id]) throw new Error(`Unknown product: ${id}`);
  const wishlist = readWishlist();
  const index = wishlist.indexOf(id);
  if (index >= 0) wishlist.splice(index, 1);
  else wishlist.push(id);
  localStorage.setItem(wishlistStorageKey, JSON.stringify(wishlist));
  refreshWishlist();
}

function refreshWishlist() {
  const wishlist = readWishlist();
  document.querySelectorAll('[data-wishlist-toggle]').forEach((button) => {
    const id = button.dataset.wishlistToggle;
    const saved = wishlist.includes(id);
    button.setAttribute('aria-pressed', String(saved));
    button.setAttribute('aria-label', `${saved ? 'Remove' : 'Add'} ${products[id].name} ${saved ? 'from' : 'to'} wishlist`);
    button.textContent = saved ? '♥' : '♡';
  });
  const grid = document.querySelector('#wishlist-grid');
  if (!grid) return;
  const empty = document.querySelector('#wishlist-empty');
  if (empty) empty.hidden = wishlist.length > 0;
  grid.replaceChildren();
  wishlist.forEach((id) => {
    const product = products[id];
    const card = document.createElement('article');
    card.className = 'product-card wishlist-card';
    card.innerHTML = `
      <div class="product-photo photo-${id === 'cloud' ? 'cream' : id === 'alpine' ? 'blue' : 'olive'}">
        <button class="wishlist-toggle" type="button" aria-label="Remove ${product.name} from wishlist" aria-pressed="true" data-wishlist-toggle="${id}">♥</button>
        <a href="product.html?id=${id}"><img src="${product.image}" alt="${product.name}"></a>
        <button class="quick-add" type="button" data-add-to-cart="${id}">QUICK ADD +</button>
      </div>
      <div class="product-meta"><div><h3><a href="product.html?id=${id}">${product.name}</a></h3><p>${product.color}</p></div><b>${money(product.price)}</b></div>`;
    grid.append(card);
  });
}

function cartItemCount(cart) {
  return cart.reduce((total, item) => total + item.quantity, 0);
}

function cartTotals(cart) {
  const subtotal = cart.reduce((total, item) => {
    const product = products[item.id];
    if (!product) throw new Error(`Unknown product in shopping bag: ${item.id}`);
    return total + product.price * item.quantity;
  }, 0);
  const discount = localStorage.getItem('puffer-coupon') === 'ORILOVE10' ? subtotal * 0.1 : 0;
  const shipping = subtotal === 0 || subtotal >= 150 ? 0 : 12;
  return { subtotal, discount, shipping, total: subtotal - discount + shipping };
}

function addToCart(id, quantity, size) {
  const product = products[id];
  if (!product) throw new Error(`Unknown product: ${id}`);
  const cart = readCart();
  const existing = cart.find((item) => item.id === id && item.size === size);
  if (existing) existing.quantity += quantity;
  else cart.push({ id, quantity, size });
  writeCart(cart);
}

function renderCart() {
  const list = document.querySelector('#cart-items');
  if (!list) return;
  const cart = readCart();
  const empty = document.querySelector('#cart-empty');
  const checkoutLink = document.querySelector('#cart-checkout');
  if (empty) empty.hidden = cart.length > 0;
  if (checkoutLink) checkoutLink.hidden = cart.length === 0;
  list.replaceChildren();

  cart.forEach((item, index) => {
    const product = products[item.id];
    if (!product) throw new Error(`Unknown product in shopping bag: ${item.id}`);
    const line = document.createElement('article');
    line.className = 'cart-line';
    line.innerHTML = `
      <img src="${product.image}" alt="${product.name}">
      <div class="cart-line-info">
        <a href="product.html?id=${product.id}">${product.name}</a>
        <span>${product.color} / Size ${item.size}</span>
        <button type="button" data-remove-item="${index}">Remove</button>
      </div>
      <label>Qty
        <input type="number" min="1" max="10" value="${item.quantity}" data-cart-quantity="${index}" aria-label="Quantity of ${product.name}">
      </label>
      <strong>${money(product.price * item.quantity)}</strong>`;
    list.append(line);
  });

  const totals = cartTotals(cart);
  const subtotal = document.querySelector('#cart-subtotal');
  const discount = document.querySelector('#cart-discount');
  const shipping = document.querySelector('#cart-shipping');
  const total = document.querySelector('#cart-total');
  if (subtotal) subtotal.textContent = money(totals.subtotal);
  if (discount) {
    discount.hidden = totals.discount === 0;
    discount.querySelector('b').textContent = `−${money(totals.discount)}`;
  }
  if (shipping) shipping.textContent = totals.shipping === 0 ? 'Free' : money(totals.shipping);
  if (total) total.textContent = money(totals.total);
  renderCheckoutSummary(cart, totals);
}

function renderCheckoutSummary(cart, totals) {
  const summary = document.querySelector('#checkout-items');
  if (!summary) return;
  summary.innerHTML = cart.map((item) => {
    const product = products[item.id];
    return `<li><span>${product.name} · ${item.size} × ${item.quantity}</span><b>${money(product.price * item.quantity)}</b></li>`;
  }).join('');
  const subtotal = document.querySelector('#checkout-subtotal');
  const discount = document.querySelector('#checkout-discount');
  const shipping = document.querySelector('#checkout-shipping');
  const total = document.querySelector('#checkout-total');
  if (subtotal) subtotal.textContent = money(totals.subtotal);
  if (discount) {
    discount.hidden = totals.discount === 0;
    discount.querySelector('b').textContent = `−${money(totals.discount)}`;
  }
  if (shipping) shipping.textContent = totals.shipping === 0 ? 'Free' : money(totals.shipping);
  if (total) total.textContent = money(totals.total);
}

function refreshStorefront() {
  const cart = readCart();
  document.querySelectorAll('#bag-count').forEach((counter) => {
    counter.textContent = String(cartItemCount(cart));
  });
  renderCart();
}

document.addEventListener('click', (event) => {
  const wishlistButton = event.target.closest('[data-wishlist-toggle]');
  if (wishlistButton) toggleWishlist(wishlistButton.dataset.wishlistToggle);

  const addButton = event.target.closest('[data-add-to-cart]');
  if (addButton) {
    const productForm = addButton.closest('[data-product-form]');
    const quantity = productForm ? Number(productForm.querySelector('[name="quantity"]').value) : 1;
    const size = productForm ? productForm.querySelector('[name="size"]').value : 'M';
    addToCart(addButton.dataset.addToCart, quantity, size);
    const originalText = addButton.textContent;
    addButton.textContent = 'ADDED TO BAG ✓';
    window.setTimeout(() => { addButton.textContent = originalText; }, 1400);
  }

  const removeButton = event.target.closest('[data-remove-item]');
  if (removeButton) {
    const cart = readCart();
    cart.splice(Number(removeButton.dataset.removeItem), 1);
    writeCart(cart);
  }
});

document.addEventListener('change', (event) => {
  const quantityInput = event.target.closest('[data-cart-quantity]');
  if (!quantityInput) return;
  const quantity = Math.min(10, Math.max(1, Number(quantityInput.value) || 1));
  const cart = readCart();
  cart[Number(quantityInput.dataset.cartQuantity)].quantity = quantity;
  writeCart(cart);
});

const shopGrid = document.querySelector('[data-shop-grid]');
if (shopGrid) {
  const query = new URLSearchParams(window.location.search).get('q')?.trim().toLowerCase() || '';
  const searchInput = document.querySelector('#shop-search');
  if (searchInput) searchInput.value = query;
  const cards = [...shopGrid.querySelectorAll('[data-product-name]')];
  const filterProducts = () => {
    const selected = document.querySelector('#category-filter')?.value || 'all';
    const term = searchInput?.value.trim().toLowerCase() || '';
    cards.forEach((card) => {
      const matchesCategory = selected === 'all' || card.dataset.category === selected;
      const matchesQuery = card.dataset.productName.includes(term);
      card.hidden = !matchesCategory || !matchesQuery;
    });
    const noResults = document.querySelector('#shop-no-results');
    if (noResults) noResults.hidden = cards.some((card) => !card.hidden);
  };
  searchInput?.addEventListener('input', filterProducts);
  document.querySelector('#category-filter')?.addEventListener('change', filterProducts);
  document.querySelector('#sort-products')?.addEventListener('change', (event) => {
    const sorted = [...cards].sort((a, b) => {
      const difference = Number(a.dataset.price) - Number(b.dataset.price);
      return event.target.value === 'price-desc' ? -difference : difference;
    });
    sorted.forEach((card) => shopGrid.append(card));
  });
  filterProducts();
}

const productDetail = document.querySelector('[data-product-detail]');
if (productDetail) {
  const id = new URLSearchParams(window.location.search).get('id') || 'cloud';
  const product = products[id];
  if (!product) {
    productDetail.hidden = true;
    document.querySelector('#product-not-found').hidden = false;
  } else {
    productDetail.querySelector('[data-product-image]').src = product.image;
    productDetail.querySelector('[data-product-image]').alt = product.name;
    productDetail.querySelector('[data-product-name]').textContent = product.name;
    productDetail.querySelector('[data-product-color]').textContent = product.color;
    productDetail.querySelector('[data-product-description]').textContent = product.description;
    productDetail.querySelectorAll('[data-product-price]').forEach((price) => {
      price.textContent = money(product.price);
    });
    productDetail.querySelector('[data-add-to-cart]').dataset.addToCart = product.id;
    productDetail.querySelector('[data-wishlist-toggle]').dataset.wishlistToggle = product.id;
  }
}

const couponForm = document.querySelector('#coupon-form');
if (couponForm) {
  couponForm.addEventListener('submit', (event) => {
    event.preventDefault();
    const status = document.querySelector('#coupon-status');
    const code = new FormData(couponForm).get('coupon').toString().trim().toUpperCase();
    if (code === 'ORILOVE10') {
      localStorage.setItem('puffer-coupon', code);
      status.textContent = 'Code applied: 10% off your order.';
      status.dataset.valid = 'true';
    } else {
      localStorage.removeItem('puffer-coupon');
      status.textContent = 'That code is not valid. Try ORILOVE10.';
      status.dataset.valid = 'false';
    }
    refreshStorefront();
  });
}

const trackingForm = document.querySelector('#track-form');
trackingForm?.addEventListener('submit', (event) => {
  event.preventDefault();
  const status = document.querySelector('#track-status');
  const orderData = localStorage.getItem(orderStorageKey);
  if (!orderData) {
    status.textContent = 'No demo order is saved in this browser yet.';
    return;
  }
  const order = JSON.parse(orderData);
  const requestedNumber = new FormData(trackingForm).get('order').toString().trim().toUpperCase();
  status.textContent = requestedNumber === order.number.toUpperCase()
    ? `Order ${order.number} is confirmed in this preview. Carrier updates are not connected.`
    : 'We could not find that order number in this browser.';
});

const checkoutForm = document.querySelector('#checkout-form');
checkoutForm?.addEventListener('submit', (event) => {
  event.preventDefault();
  const cart = readCart();
  const status = document.querySelector('#checkout-status');
  if (cart.length === 0) {
    status.textContent = 'Your bag is empty. Add a jacket before placing your order.';
    return;
  }
  const formData = new FormData(checkoutForm);
  const order = {
    number: `PF-${Date.now().toString().slice(-8)}`,
    name: formData.get('name').toString(),
    email: formData.get('email').toString(),
    items: cart,
    total: cartTotals(cart).total
  };
  localStorage.setItem(orderStorageKey, JSON.stringify(order));
  localStorage.removeItem(cartStorageKey);
  localStorage.removeItem('puffer-coupon');
  window.location.href = 'order-success.html';
});

const lastOrder = localStorage.getItem(orderStorageKey);
if (document.querySelector('[data-order-number]')) {
  if (lastOrder) {
    const order = JSON.parse(lastOrder);
    document.querySelector('[data-order-number]').textContent = order.number;
    document.querySelector('[data-order-name]').textContent = order.name;
  } else {
    document.querySelector('[data-order-message]').textContent = 'There is no recent order saved in this browser. You can continue exploring the collection.';
    document.querySelector('[data-order-number-line]').hidden = true;
  }
}

document.querySelectorAll('[data-demo-form]').forEach((form) => {
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    form.querySelector('[role="status"]').textContent = form.dataset.successMessage;
    form.reset();
  });
});

refreshStorefront();
refreshWishlist();
