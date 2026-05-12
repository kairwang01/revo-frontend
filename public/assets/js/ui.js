// UI utility functions
// lil bag of tricks, handle with mild optimism

// Centralised handler for site-wide button hooks (back, reload, navigate).
// Lives in ui.js because some pages don't load main.js — every page loads this.
document.addEventListener('click', (event) => {
  const trigger = event.target.closest('[data-action]');
  if (!trigger) {
    return;
  }
  const action = trigger.dataset.action;

  if (action === 'back') {
    event.preventDefault();
    if (window.history.length > 1) {
      window.history.back();
    } else {
      window.location.href = trigger.dataset.fallback || './index.html';
    }
    return;
  }

  if (action === 'reload') {
    event.preventDefault();
    window.location.reload();
    return;
  }

  if (action === 'navigate' && trigger.dataset.href) {
    event.preventDefault();
    window.location.href = trigger.dataset.href;
  }
});

// Format money. Guards against NaN/Infinity/undefined.
function formatMoney(amount, currency = 'CAD') {
  const value = Number.isFinite(Number(amount)) ? Number(amount) : 0;
  return new Intl.NumberFormat('en-CA', {
    style: 'currency',
    currency: currency
  }).format(value);
}

// Escape user-provided strings before they go into innerHTML.
function escapeHtml(raw) {
  if (raw === undefined || raw === null) {
    return '';
  }
  return raw
    .toString()
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

// Show toast notification
function showToast(message, type = 'info') {
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.textContent = message;
  
  document.body.appendChild(toast);
  
  setTimeout(() => {
    toast.remove();
  }, 3000);
}

// Toggle element visibility
function toggleElement(element, show) {
  if (show) {
    element.classList.remove('hidden');
  } else {
    element.classList.add('hidden');
  }
}

let apiErrorNoticeShown = false;

window.addEventListener('revo:api-error', (event) => {
  if (apiErrorNoticeShown) {
    return;
  }
  apiErrorNoticeShown = true;

  const endpoint = event?.detail?.endpoint;
  const warning = endpoint
    ? `Live data is temporarily unavailable (failed to reach ${endpoint}).`
    : 'Live data is temporarily unavailable.';

  if (typeof showToast === 'function') {
    showToast(warning, 'error');
  } else {
    console.warn(warning);
  }
});

// Create product card element
function createProductCard(product) {
  const price = Number(product?.price);
  const original = Number(product?.originalPrice);
  const hasValidDiscount =
    Number.isFinite(price) && Number.isFinite(original) && original > price && original > 0;
  const discount = hasValidDiscount ? Math.round((1 - price / original) * 100) : 0;

  const id = encodeURIComponent(product?.id ?? '');
  const card = document.createElement('a');
  card.href = `./product-detail.html?id=${id}`;
  card.className = 'product-card';

  const safeName = escapeHtml(product?.name || 'Product');
  const safeBrand = escapeHtml(product?.brand || '');
  const safeModel = escapeHtml(product?.model || '');
  const safeImage = escapeHtml(product?.image || '');
  const subline = [safeBrand, safeModel].filter(Boolean).join(' · ');

  const originalLine = hasValidDiscount
    ? `<span class="text-muted" style="text-decoration:line-through;font-size:0.8rem;">${formatMoney(original)}</span>`
    : '';
  const discountBadge = hasValidDiscount
    ? `<span class="badge">${discount}% off</span>`
    : '';

  card.innerHTML = `
    <img src="${safeImage}" alt="${safeName}" loading="lazy">
    <div class="meta">
      <div class="text-muted">${subline}</div>
      <h3>${safeName}</h3>
      <div class="price-line">
        <strong class="price">${formatMoney(price)}</strong>
        ${originalLine}
        ${discountBadge}
      </div>
    </div>
  `;

  return card;
}

// Setup city dropdown
function setupCityDropdown() {
  const toggle = document.getElementById('city-toggle');
  const menu = document.getElementById('city-menu');
  const selectedCity = document.getElementById('selected-city');
  
  if (!toggle || !menu) return;
  
  // Set initial city
  const currentCity = cityStore.get();
  if (selectedCity) {
    selectedCity.textContent = currentCity;
  }
  
  // Toggle dropdown
  toggle.addEventListener('click', (e) => {
    e.stopPropagation();
    menu.classList.toggle('hidden');
  });
  
  // Close dropdown when clicking outside
  document.addEventListener('click', () => {
    menu.classList.add('hidden');
  });
  
  // Handle city selection
  const cityItems = menu.querySelectorAll('.dropdown-item');
  cityItems.forEach(item => {
    item.addEventListener('click', (e) => {
      e.stopPropagation();
      const city = item.dataset.city;
      cityStore.set(city);
      if (selectedCity) {
        selectedCity.textContent = city;
      }
      menu.classList.add('hidden');
      showToast(`City changed to ${city}`);
    });
  });
}

// Debounce function. Coalesces fast events into a single trailing call.
function debounce(func, wait) {
  let timeout;
  return function debounced(...args) {
    clearTimeout(timeout);
    timeout = setTimeout(() => func(...args), wait);
  };
}

// Setup search functionality
function setupSearch(onSearch, wait = 300) {
  const searchInput = document.getElementById('search-input');
  if (!searchInput || typeof onSearch !== 'function') return;

  const run = debounce((value) => onSearch(value), wait);
  searchInput.addEventListener('input', (e) => run(e.target.value));
}

// Get URL parameters
function getUrlParams() {
  return Object.fromEntries(new URLSearchParams(window.location.search));
}

// Scroll to top
function scrollToTop() {
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Check if user is authenticated and redirect if needed
function requireAuth() {
  if (!authStore.isAuthenticated()) {
    window.location.href = './login.html';
    return false;
  }
  return true;
}

// Some backends report `role: "admin"`, others `is_admin: true`.
// Treat either as admin so the UI flow stays consistent.
function isAdminUser(user) {
  if (!user) return false;
  if (user.role && user.role.toString().toLowerCase() === 'admin') return true;
  if (user.is_admin === true || user.isAdmin === true) return true;
  return false;
}
