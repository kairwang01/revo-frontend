// Products page functionality
// endless scrolling buffet, bring snacks

// Map filter-chip keys to the category id used by the backend.
const FILTER_CATEGORY_ALIASES = {
  phone: 'smartphones',
  phones: 'smartphones',
  smartphone: 'smartphones',
  smartphones: 'smartphones',
  laptop: 'laptops',
  laptops: 'laptops',
  tablet: 'tablets',
  tablets: 'tablets',
  watch: 'wearables',
  wearable: 'wearables',
  wearables: 'wearables',
  accessory: 'accessories',
  accessories: 'accessories'
};

let allProducts = [];
let filteredProducts = [];
let currentCity = null;

document.addEventListener('DOMContentLoaded', async () => {
  await loadProducts();
  setupFilters();
  setupSearch(handleSearch);

  window.addEventListener('revo:city-changed', loadProducts);
});

async function loadProducts() {
  const grid = document.getElementById('products-grid');
  const emptyState = document.getElementById('empty-state');

  if (!grid) {
    return;
  }

  const loader = '<div class="loader-container"><div class="spinner"></div></div>';
  grid.innerHTML = loader;

  const city = cityStore.get();
  if (currentCity === city && allProducts.length) {
    filteredProducts = allProducts;
    renderProducts();
    return;
  }

  currentCity = city;
  allProducts = await api.getProducts({ city });
  filteredProducts = allProducts;

  renderProducts();
}

function renderProducts() {
  const grid = document.getElementById('products-grid');
  const emptyState = document.getElementById('empty-state');

  if (!grid) {
    return;
  }

  if (filteredProducts.length === 0) {
    grid.innerHTML = '';
    if (emptyState) toggleElement(emptyState, true);
    return;
  }

  if (emptyState) toggleElement(emptyState, false);
  grid.innerHTML = '';

  const fragment = document.createDocumentFragment();
  filteredProducts.forEach(product => {
    fragment.appendChild(createProductCard(product));
  });
  grid.appendChild(fragment);
}

function setupFilters() {
  const filterChips = document.querySelectorAll('.filter-chip');

  filterChips.forEach(chip => {
    chip.addEventListener('click', () => {
      filterChips.forEach(c => c.classList.remove('active'));
      chip.classList.add('active');

      const filter = chip.dataset.filter || 'all';
      const key = filter.toLowerCase();
      const category = FILTER_CATEGORY_ALIASES[key];

      if (filter === 'all') {
        filteredProducts = allProducts;
      } else if (category) {
        filteredProducts = allProducts.filter(p =>
          (p.category || '').toLowerCase() === category
        );
      } else {
        // Brand chips (e.g. "Apple", "Samsung") keep their exact match.
        filteredProducts = allProducts.filter(p =>
          (p.brand || '').toLowerCase() === key
        );
      }

      renderProducts();
    });
  });
}

function handleSearch(query) {
  if (!query) {
    filteredProducts = allProducts;
  } else {
    const search = query.toLowerCase();
    filteredProducts = allProducts.filter(p =>
      p.name.toLowerCase().includes(search) ||
      p.brand.toLowerCase().includes(search) ||
      p.model.toLowerCase().includes(search)
    );
  }
  renderProducts();
}
