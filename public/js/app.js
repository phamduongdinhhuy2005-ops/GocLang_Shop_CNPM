document.addEventListener('click', function (event) {
  const link = event.target.closest('[data-confirm]');
  if (link && !confirm(link.dataset.confirm)) event.preventDefault();
});

const menuToggle = document.querySelector('.menu-toggle');
const topbar = document.querySelector('.topbar');
if (menuToggle && topbar) {
  menuToggle.addEventListener('click', function () {
    const isOpen = topbar.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', String(isOpen));
  });
}

const adminNavToggle = document.querySelector('.admin-nav-toggle');
if (adminNavToggle && document.body.classList.contains('admin-app')) {
  adminNavToggle.addEventListener('click', function () {
    const isOpen = document.body.classList.toggle('admin-nav-open');
    adminNavToggle.setAttribute('aria-expanded', String(isOpen));
  });
  document.querySelectorAll('.admin-side-link').forEach(function (link) {
    link.addEventListener('click', function () {
      document.body.classList.remove('admin-nav-open');
      adminNavToggle.setAttribute('aria-expanded', 'false');
    });
  });
  document.addEventListener('click', function (event) {
    if (!document.body.classList.contains('admin-nav-open')) return;
    const sidebar = document.getElementById('admin-sidebar');
    if (!sidebar || sidebar.contains(event.target) || adminNavToggle.contains(event.target)) return;
    document.body.classList.remove('admin-nav-open');
    adminNavToggle.setAttribute('aria-expanded', 'false');
  });
}

function dismissFlash(el) {
  if (!el || el.classList.contains('is-hiding')) return;
  el.classList.add('is-hiding');
  setTimeout(function () {
    const stack = el.closest('.toast-stack');
    el.remove();
    if (stack && !stack.querySelector('.flash')) stack.remove();
  }, 320);
}

document.querySelectorAll('.flash').forEach(function (el) {
  el.querySelector('[data-toast-close]')?.addEventListener('click', function () {
    dismissFlash(el);
  });
  setTimeout(function () {
    dismissFlash(el);
  }, el.closest('.toast-stack') ? 4600 : 5200);
});

document.querySelectorAll('.product-gallery').forEach(function (gallery) {
  const main = gallery.querySelector('[data-gallery-main]');
  const defaultMainSrc = main?.src || '';
  const lightbox = document.querySelector('[data-lightbox]');
  const lightboxImage = document.querySelector('[data-lightbox-image]');
  gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (button) {
    button.addEventListener('click', function () {
      if (!main) return;
      if (button.classList.contains('active')) {
        main.src = defaultMainSrc;
        button.classList.remove('active');
        return;
      }
      main.src = button.dataset.galleryThumb;
      gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (thumb) { thumb.classList.remove('active'); });
      button.classList.add('active');
    });
  });
  gallery.querySelector('[data-lightbox-open]')?.addEventListener('click', function () {
    if (!main || !lightbox || !lightboxImage) return;
    lightboxImage.src = main.src;
    lightbox.hidden = false;
    document.body.classList.add('lightbox-open');
  });
});

document.querySelector('[data-lightbox-close]')?.addEventListener('click', function () {
  const lightbox = document.querySelector('[data-lightbox]');
  if (!lightbox) return;
  lightbox.hidden = true;
  document.body.classList.remove('lightbox-open');
});

document.querySelector('[data-lightbox]')?.addEventListener('click', function (event) {
  if (event.target === event.currentTarget) {
    event.currentTarget.hidden = true;
    document.body.classList.remove('lightbox-open');
  }
});

document.querySelectorAll('[data-topping-pager]').forEach(function (pager) {
  const items = Array.from(pager.querySelectorAll('[data-topping-item]'));
  const pageSize = Number(pager.dataset.pageSize) || 4;
  const prev = pager.querySelector('[data-topping-prev]');
  const next = pager.querySelector('[data-topping-next]');
  const label = pager.querySelector('[data-topping-page-label]');
  const totalPages = Math.max(1, Math.ceil(items.length / pageSize));
  let page = 1;

  const render = function () {
    items.forEach(function (item, index) {
      const visible = index >= (page - 1) * pageSize && index < page * pageSize;
      item.hidden = !visible;
    });
    if (label) label.textContent = page + '/' + totalPages;
    if (prev) prev.disabled = page <= 1;
    if (next) next.disabled = page >= totalPages;
  };

  prev?.addEventListener('click', function () {
    page = Math.max(1, page - 1);
    render();
  });
  next?.addEventListener('click', function () {
    page = Math.min(totalPages, page + 1);
    render();
  });
  render();
});

function escapeHtml(value) {
  return String(value ?? '').replace(/[&<>"']/g, function (char) {
    return {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    }[char];
  });
}

function formatPlainMoney(value) {
  return String(Math.round(Number(value) || 0));
}

function updateToppingCount(card) {
  const count = card.querySelectorAll('[data-topping-form="update"]').length;
  const counter = card.querySelector('[data-topping-count]');
  const emptyNote = card.querySelector('[data-empty-note]');
  if (counter) counter.textContent = count + ' mục';
  if (emptyNote) emptyNote.classList.toggle('is-hidden', count > 0);
  const addSort = card.querySelector('[data-topping-form="add"] input[name="sort_order"]');
  if (addSort) addSort.value = String(count + 1);
}

function toppingRowHtml(topping, csrf) {
  const checked = Number(topping.active) ? ' checked' : '';
  return `
    <form method="post" class="topping-row" data-topping-form="update">
      <input type="hidden" name="_csrf" value="${escapeHtml(csrf)}">
      <input type="hidden" name="mode" value="update_topping">
      <input type="hidden" name="id" value="${escapeHtml(topping.id)}">
      <input name="name" value="${escapeHtml(topping.name)}" aria-label="Tên topping">
      <input type="number" name="price" value="${escapeHtml(formatPlainMoney(topping.price))}" min="0" step="1000" aria-label="Giá topping">
      <input type="number" name="sort_order" value="${escapeHtml(topping.sort_order)}" min="0" aria-label="Thứ tự">
      <label class="switch-line"><input type="checkbox" name="active"${checked}> Hiện</label>
      <div class="row-actions">
        <button class="btn ghost-dark">Lưu</button>
        <button class="text-action danger" name="mode" value="delete_topping" data-confirm="Xóa topping này?">Xóa</button>
      </div>
    </form>
  `;
}

document.addEventListener('submit', async function (event) {
  const form = event.target.closest('[data-topping-form]');
  if (!form) return;

  event.preventDefault();
  const submitter = event.submitter;
  const formData = new FormData(form);
  if (submitter?.name) {
    formData.set(submitter.name, submitter.value);
  }

  form.classList.add('is-saving');
  try {
    const response = await fetch(form.action || window.location.href, {
      method: 'POST',
      body: formData,
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    });
    const payload = await response.json();
    if (!response.ok || !payload.ok) throw new Error(payload.error || 'Không lưu được topping.');

    const card = form.closest('[data-category-card]');
    if (payload.action === 'add') {
      const list = card.querySelector('[data-topping-list]');
      const csrf = form.querySelector('input[name="_csrf"]')?.value || '';
      list.insertAdjacentHTML('beforeend', toppingRowHtml(payload.topping, csrf));
      form.reset();
    } else if (payload.action === 'delete') {
      form.remove();
    } else if (payload.action === 'update') {
      form.classList.add('is-saved');
      setTimeout(function () { form.classList.remove('is-saved'); }, 700);
    }
    updateToppingCount(card);
  } catch (error) {
    alert(error.message);
  } finally {
    form.classList.remove('is-saving');
  }
});

document.querySelectorAll('[data-preview-input]').forEach(function (input) {
  const preview = document.getElementById(input.dataset.previewInput);
  const resolveImagePath = function (value) {
    const trimmed = value.trim();
    if (!trimmed || /^(https?:)?\/\//.test(trimmed) || /^(data|blob):/.test(trimmed) || trimmed.startsWith('/')) {
      return trimmed;
    }
    const appScript = document.querySelector('script[src*="public/js/app.js"]');
    const scriptPath = appScript ? new URL(appScript.src, window.location.href).pathname : '';
    const basePath = scriptPath.includes('/public/js/app.js') ? scriptPath.split('/public/js/app.js')[0] : '';
    return basePath + '/' + trimmed.replace(/^\/+/, '');
  };
  const updatePreview = function () {
    if (!preview) return;
    const nextSrc = resolveImagePath(input.value);
    preview.src = nextSrc;
    preview.closest('.image-preview')?.classList.toggle('is-empty', nextSrc === '');
  };
  input.addEventListener('input', updatePreview);
  updatePreview();
});

document.querySelectorAll('[data-purchase-form]').forEach(function (form) {
  const totalEl = form.querySelector('[data-purchase-total]');
  const breakdownEl = form.querySelector('[data-purchase-breakdown]');
  const headingPrice = document.querySelector('[data-product-price]');
  const basePrice = Number(form.dataset.basePrice) || 0;
  const money = function (value) {
    return new Intl.NumberFormat('vi-VN', { maximumFractionDigits: 0 }).format(Math.max(0, Math.round(value))) + 'đ';
  };
  const updateTotal = function () {
    const quantityInput = form.querySelector('[name="quantity"]');
    const maxQuantity = Number(quantityInput?.max);
    const quantity = maxQuantity === 0 ? 0 : Math.max(1, Number(quantityInput?.value) || 1);
    const sizeSelect = form.querySelector('[name="size"]');
    const sizeOption = sizeSelect?.selectedOptions?.[0];
    const sizeAdjust = Number(sizeOption?.dataset.priceAdjust) || 0;
    const optionLabel = form.querySelector('[name="option_label"]')?.value || 'Lượng đường';
    const optionSelect = form.querySelector('[name="sugar"]');
    const optionText = optionSelect?.value || '100%';
    const toppings = Array.from(form.querySelectorAll('[name="toppings[]"]:checked'));
    const toppingTotal = toppings.reduce(function (sum, item) {
      return sum + (Number(item.dataset.price) || 0);
    }, 0);
    const unitPrice = Math.max(0, basePrice + sizeAdjust + toppingTotal);
    const total = unitPrice * quantity;
    if (headingPrice) headingPrice.textContent = money(total);
    if (totalEl) totalEl.textContent = money(total);
    if (breakdownEl) {
      const toppingText = toppings.length ? toppings.length + ' topping' : 'chưa chọn topping';
      breakdownEl.textContent = 'Đơn giá ' + money(unitPrice) + ' × ' + quantity + ' | Size ' + (sizeSelect?.value || 'M') + ', ' + optionLabel + ' ' + optionText + ', ' + toppingText;
    }
  };
  form.addEventListener('input', updateTotal);
  form.addEventListener('change', updateTotal);
  updateTotal();
});

document.querySelectorAll('[data-cart-form]').forEach(function (form) {
  const shippingFee = Number(form.dataset.shippingFee) || 0;
  const subtotalEl = form.querySelector('[data-cart-subtotal]');
  const shippingEl = form.querySelector('[data-cart-shipping]');
  const grandTotalEl = form.querySelector('[data-cart-grand-total]');
  const countLabel = form.querySelector('[data-cart-count-label]');
  const cartBadge = document.querySelector('[data-cart-badge]');
  let saveTimer;

  const money = function (value) {
    return new Intl.NumberFormat('vi-VN', { maximumFractionDigits: 0 }).format(Math.max(0, Math.round(Number(value) || 0))) + 'đ';
  };

  const normalizeQuantity = function (input) {
    const min = Number(input.min || 0);
    const max = Number(input.max || 99);
    let value = Math.round(Number(input.value));
    if (!Number.isFinite(value)) value = min;
    value = Math.max(min, Math.min(max, value));
    input.value = String(value);
    return value;
  };

  const renderTotals = function () {
    let subtotal = 0;
    let count = 0;
    form.querySelectorAll('[data-cart-item]').forEach(function (item) {
      const input = item.querySelector('input[name^="quantity["]');
      const quantity = input ? normalizeQuantity(input) : 0;
      const unitPrice = Number(item.dataset.unitPrice) || 0;
      const lineTotal = unitPrice * quantity;
      count += quantity;
      subtotal += lineTotal;
      const lineTotalEl = item.querySelector('[data-cart-line-total]');
      if (lineTotalEl) lineTotalEl.textContent = money(lineTotal);
    });
    if (subtotalEl) subtotalEl.textContent = money(subtotal);
    if (shippingEl) shippingEl.textContent = money(shippingFee);
    if (grandTotalEl) grandTotalEl.textContent = money(subtotal + shippingFee);
    if (countLabel) countLabel.textContent = String(count);
    if (cartBadge) cartBadge.textContent = String(count);
  };

  const applyServerCart = function (payload) {
    if (!payload || !payload.ok || !payload.items) return;
    form.querySelectorAll('[data-cart-item]').forEach(function (item) {
      const input = item.querySelector('input[name^="quantity["]');
      const key = input?.name.match(/^quantity\[(.*)\]$/)?.[1];
      if (!key) return;
      if (!payload.items[key]) {
        item.remove();
        return;
      }
      input.value = String(payload.items[key].quantity);
    });
    if (countLabel) countLabel.textContent = String(payload.count ?? 0);
    if (cartBadge) cartBadge.textContent = String(payload.count ?? 0);
    if (subtotalEl) subtotalEl.textContent = money(payload.subtotal);
    if (shippingEl) shippingEl.textContent = money(payload.shippingFee ?? shippingFee);
    if (grandTotalEl) grandTotalEl.textContent = money(payload.grandTotal);
  };

  const saveCart = function () {
    const data = new FormData(form);
    fetch(form.action, {
      method: 'POST',
      body: data,
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
      .then(function (response) {
        const contentType = response.headers.get('content-type') || '';
        return contentType.includes('application/json') ? response.json() : null;
      })
      .then(applyServerCart)
      .catch(function () {
        form.classList.add('cart-save-failed');
      });
  };

  form.addEventListener('input', function (event) {
    if (!event.target.matches('input[name^="quantity["]')) return;
    form.classList.remove('cart-save-failed');
    renderTotals();
    clearTimeout(saveTimer);
    saveTimer = setTimeout(saveCart, 350);
  });

  form.addEventListener('change', function (event) {
    if (!event.target.matches('input[name^="quantity["]')) return;
    clearTimeout(saveTimer);
    renderTotals();
    saveCart();
  });

  renderTotals();
});

document.querySelectorAll('[data-preview-file]').forEach(function (input) {
  input.addEventListener('change', function () {
    const preview = document.getElementById(input.dataset.previewFile);
    const file = input.files && input.files[0];
    if (!preview || !file) return;
    preview.src = URL.createObjectURL(file);
    preview.closest('.image-preview')?.classList.remove('is-empty');
  });
});
