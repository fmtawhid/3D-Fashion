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
    button.textContent = saved ? '♥' : '♡';
  });

  const grid = document.querySelector('#wishlist-grid');
  if (!grid) return;

  const products = wishlist.filter((item) => typeof item === 'object');
  const empty = document.querySelector('#wishlist-empty');
  if (empty) empty.hidden = products.length > 0;
  grid.replaceChildren();

  products.forEach((product) => {
    const card = document.createElement('article');
    card.className = 'product-card';
    const photo = document.createElement('div');
    photo.className = 'product-photo bg-[#e9e5dc]';
    const imageLink = document.createElement('a');
    imageLink.href = product.url;
    const image = document.createElement('img');
    image.src = product.image;
    image.alt = product.name;
    imageLink.append(image);
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'wishlist-toggle';
    remove.setAttribute('aria-label', `Remove ${product.name} from wishlist`);
    remove.setAttribute('aria-pressed', 'true');
    remove.dataset.wishlistToggle = product.id;
    remove.dataset.wishlistName = product.name;
    remove.textContent = '♥';
    photo.append(remove, imageLink);

    const meta = document.createElement('div');
    meta.className = 'product-meta';
    const title = document.createElement('h3');
    const link = document.createElement('a');
    link.href = product.url;
    link.textContent = product.name;
    title.append(link);
    const price = document.createElement('b');
    price.textContent = `$${Number(product.price).toFixed(2)}`;
    meta.append(title, price);
    card.append(photo, meta);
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
