const wishlistStorageKey = 'puffer-wishlist';

function readWishlist() {
  const saved = localStorage.getItem(wishlistStorageKey);
  if (!saved) return [];
  const wishlist = JSON.parse(saved);
  if (!Array.isArray(wishlist)) throw new Error('Saved wishlist data is invalid.');
  return wishlist;
}

function writeWishlist(wishlist) {
  localStorage.setItem(wishlistStorageKey, JSON.stringify(wishlist));
  refreshWishlist();
}

function refreshWishlist() {
  const wishlist = readWishlist();
  document.querySelectorAll('[data-wishlist-toggle]').forEach((button) => {
    const saved = wishlist.some((item) => (typeof item === 'string' ? item : item.id) === button.dataset.wishlistToggle);
    button.setAttribute('aria-pressed', String(saved));
    button.setAttribute('aria-label', `${saved ? 'Remove' : 'Add'} ${button.dataset.wishlistName || 'product'} ${saved ? 'from' : 'to'} wishlist`);
    const icon = button.querySelector('i');
    if (icon) {
      icon.className = saved ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
    } else {
      button.textContent = saved ? '♥' : '♡';
    }
  });

  const grid = document.querySelector('#wishlist-grid');
  if (!grid) return;

  const products = wishlist.filter((item) => typeof item === 'object');
  const empty = document.querySelector('#wishlist-empty');
  if (empty) empty.hidden = products.length > 0;
  grid.replaceChildren();

  products.forEach((product) => {
    const card = document.createElement('article');
    card.className = 'product-card fashion-product-card';
    const photo = document.createElement('div');
    photo.className = 'product-photo product-card-media';
    const imageLink = document.createElement('a');
    imageLink.className = 'product-card-image';
    imageLink.href = product.url;
    const image = document.createElement('img');
    image.src = product.image;
    image.alt = product.name;
    image.loading = 'lazy';
    imageLink.append(image);
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'wishlist-toggle';
    remove.setAttribute('aria-label', `Remove ${product.name} from wishlist`);
    remove.setAttribute('aria-pressed', 'true');
    remove.dataset.wishlistToggle = product.id;
    remove.dataset.wishlistName = product.name;
    const heart = document.createElement('i');
    heart.className = 'fa-solid fa-heart';
    heart.setAttribute('aria-hidden', 'true');
    remove.append(heart);
    photo.append(remove, imageLink);

    const meta = document.createElement('div');
    meta.className = 'product-meta product-card-meta';
    const description = document.createElement('div');
    description.className = 'product-card-description';
    const brand = document.createElement('p');
    brand.className = 'product-card-brand';
    brand.textContent = 'OriLove';
    const title = document.createElement('h3');
    const link = document.createElement('a');
    link.href = product.url;
    link.textContent = product.name;
    title.append(link);
    description.append(brand, title);
    const price = document.createElement('div');
    price.className = 'product-card-price';
    const amount = document.createElement('strong');
    amount.textContent = `৳${Number(product.price).toFixed(2)}`;
    price.append(amount);
    meta.append(description, price);

    const actions = document.createElement('div');
    actions.className = 'product-card-actions is-wishlist-card';
    const details = document.createElement('a');
    details.className = 'product-card-details';
    details.href = product.url;
    details.textContent = 'VIEW DETAILS';
    actions.append(details);

    card.append(photo, meta, actions);
    grid.append(card);
  });
}

document.addEventListener('click', (event) => {
  const button = event.target.closest('[data-wishlist-toggle]');
  if (!button) return;

  const wishlist = readWishlist();
  const id = button.dataset.wishlistToggle;
  const index = wishlist.findIndex((item) => (typeof item === 'string' ? item : item.id) === id);

  if (index >= 0) {
    wishlist.splice(index, 1);
  } else {
    wishlist.push({
      id,
      name: button.dataset.wishlistName || 'Product',
      url: button.dataset.wishlistUrl || '#',
      image: button.dataset.wishlistImage || '',
      price: button.dataset.wishlistPrice || 0
    });
  }

  writeWishlist(wishlist);
});

document.querySelectorAll('[data-demo-form]').forEach((form) => {
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    form.querySelector('[role="status"]').textContent = form.dataset.successMessage;
    form.reset();
  });
});

refreshWishlist();
