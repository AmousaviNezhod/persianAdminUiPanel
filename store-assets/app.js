(() => {
  const catalog = window.SportShoes;
  const $ = (selector, root = document) => root.querySelector(selector);
  const money = catalog.formatPrice;
  const imageFor = (product, size = 850) => product.image.replace('w=900', `w=${size}`);
  const setupHome = () => {
    const slider = $('.hero-slider');
    if (!slider) return;
    const slides = Array.from(slider.querySelectorAll('.hero-slide'));
    const dots = Array.from(slider.querySelectorAll('.hero-dot'));
    if (!slides.length) return;
    let active = 0;
    const paint = (index) => {
      active = (index + slides.length) % slides.length;
      slides.forEach((slide, position) => slide.classList.toggle('active', position === active));
      dots.forEach((dot, position) => dot.classList.toggle('active', position === active));
    };
    dots.forEach((dot, position) => dot.addEventListener('click', () => paint(position)));
    $('[data-hero-prev]', slider).addEventListener('click', () => paint(active - 1));
    $('[data-hero-next]', slider).addEventListener('click', () => paint(active + 1));
    paint(0);
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) window.setInterval(() => paint(active + 1), 6500);
  };
  const setupDetails = () => {
    const addButton = $('[data-detail-add]');
    const quantity = $('[data-quantity-value]');
    const sizes = $('[data-detail-sizes]');
    if (!addButton || !quantity) return;
    let count = 1;
    $('[data-quantity-minus]').addEventListener('click', () => { count = Math.max(1, count - 1); quantity.value = count; });
    $('[data-quantity-plus]').addEventListener('click', () => { count = Math.min(10, count + 1); quantity.value = count; });
    if (sizes) sizes.addEventListener('click', (event) => {
      const button = event.target.closest('[data-size]');
      if (!button) return;
      sizes.querySelectorAll('[data-size]').forEach((item) => { item.classList.remove('active'); item.setAttribute('aria-pressed', 'false'); });
      button.classList.add('active');
      button.setAttribute('aria-pressed', 'true');
    });
    addButton.addEventListener('click', () => { addButton.dataset.quantity = count; addButton.dataset.size = $('[data-size].active')?.dataset.size || ''; });
  };
  const quickModal = $('[data-quick-modal]');
  const closeQuick = () => {
    if (!quickModal) return;
    quickModal.classList.remove('open');
    quickModal.setAttribute('aria-hidden', 'true');
    document.documentElement.classList.remove('quick-open');
  };
  const openQuick = (reference) => {
    const product = catalog.products.find((item) => item.id === reference);
    if (!product || !quickModal) return;
    $('[data-quick-image]', quickModal).src = product.image;
    $('[data-quick-image]', quickModal).alt = `کفش ورزشی ${product.name}`;
    $('[data-quick-meta]', quickModal).textContent = `${product.brand} · ${product.category}`;
    $('[data-quick-title]', quickModal).textContent = product.name;
    $('[data-quick-desc]', quickModal).textContent = product.description;
    $('[data-quick-color]', quickModal).textContent = `رنگ: ${product.color}`;
    $('[data-quick-stock]', quickModal).textContent = product.stock > 0 ? `${new Intl.NumberFormat('fa-IR').format(product.stock)} جفت موجود` : 'ناموجود';
    $('[data-quick-price]', quickModal).textContent = money(product.price);
    $('[data-quick-link]', quickModal).href = `product.php?id=${product.id}`;
    const sizesBox = $('[data-quick-sizes]', quickModal);
    sizesBox.innerHTML = '';
    product.sizes.forEach((size, index) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'size-option' + (index === 0 ? ' active' : '');
      button.dataset.quickSize = size;
      button.setAttribute('aria-pressed', index === 0 ? 'true' : 'false');
      button.textContent = size;
      sizesBox.appendChild(button);
    });
    const add = $('[data-quick-add]', quickModal);
    add.dataset.addCart = product.id;
    add.dataset.size = product.sizes[0] || '';
    add.disabled = product.stock < 1;
    add.textContent = product.stock > 0 ? 'افزودن به سبد خرید' : 'ناموجود';
    quickModal.classList.add('open');
    quickModal.setAttribute('aria-hidden', 'false');
    document.documentElement.classList.add('quick-open');
    window.setTimeout(() => $('.quick-close', quickModal)?.focus(), 60);
  };
  const renderCart = () => {
    const drawer = $('[data-cart-drawer]'); const entries = catalog.readCart(); const container = $('[data-cart-items]');
    if (!drawer || !container || !$('[data-cart-total]')) { catalog.updateCartCount(); return; }
    container.innerHTML = entries.length ? entries.map((entry) => { const product = catalog.products.find((item) => item.id === entry.id); return product ? `<div class="cart-line"><img src="${imageFor(product, 160)}" alt=""><div><strong>${product.name}</strong><span>${entry.size ? `سایز ${entry.size} · ` : ''}${new Intl.NumberFormat('fa-IR').format(entry.quantity)} عدد</span><b>${money(product.price * entry.quantity)}</b></div><button type="button" data-remove-cart="${entry.id}" data-size="${entry.size || ''}" aria-label="حذف ${product.name}">×</button></div>` : ''; }).join('') : '<p class="cart-empty">سبد خرید شما هنوز خالی است.</p>';
    $('[data-cart-total]').textContent = entries.length ? `جمع تقریبی: ${money(entries.reduce((sum, entry) => sum + (catalog.products.find((item) => item.id === entry.id)?.price || 0) * entry.quantity, 0))}` : '';
    catalog.updateCartCount(); drawer.setAttribute('aria-hidden', drawer.classList.contains('open') ? 'false' : 'true');
  };
  const renderPanelCart = () => {
    const container = $('[data-panel-cart-items]');
    if (!container) return;
    const entries = catalog.readCart();
    const rows = entries.map((entry) => {
      const product = catalog.products.find((item) => item.id === entry.id);
      if (!product) return '';
      return `<div class="panel-cart-item"><img src="${imageFor(product, 160)}" alt=""><div class="panel-cart-info"><strong>${product.name}</strong><span>${entry.size ? `سایز ${entry.size} · ` : ''}${new Intl.NumberFormat('fa-IR').format(entry.quantity)} عدد</span></div><b>${money(product.price * entry.quantity)}</b><button type="button" class="panel-cart-remove" data-remove-cart="${entry.id}" data-size="${entry.size || ''}" aria-label="حذف ${product.name}">×</button></div>`;
    }).join('');
    container.innerHTML = rows || '<div class="panel-cart-empty">سبد خریدت خالیه. از صفحه محصولات یکی انتخاب کن.</div>';
    const totalCount = entries.reduce((sum, entry) => sum + entry.quantity, 0);
    const totalPrice = entries.reduce((sum, entry) => sum + ((catalog.products.find((item) => item.id === entry.id)?.price || 0) * entry.quantity), 0);
    const countEl = $('[data-panel-cart-count]');
    if (countEl) countEl.textContent = new Intl.NumberFormat('fa-IR').format(totalCount);
    const totalEl = $('[data-panel-cart-total]');
    if (totalEl) totalEl.textContent = money(totalPrice);
  };
  const notify = (message) => { const toast = $('[data-toast]'); if (!toast) return; toast.textContent = message; toast.classList.add('show'); window.clearTimeout(notify.timer); notify.timer = window.setTimeout(() => toast.classList.remove('show'), 2600); };
  const setupScrollReveal = () => {
    const targets = document.querySelectorAll('.store-main > section, .store-main > .page-heading, .product-card, .contact-card, .contact-form, .admin-card');
    targets.forEach((element, index) => {
      element.classList.add('reveal-on-scroll');
      element.style.setProperty('--reveal-delay', `${Math.min(index % 3, 2) * 70}ms`);
    });
    document.documentElement.classList.add('motion-ready');
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      targets.forEach((element) => element.classList.add('is-visible'));
      return;
    }
    const observer = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        currentObserver.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
    targets.forEach((element) => observer.observe(element));
  };
  document.addEventListener('click', (event) => {
    const quick = event.target.closest('[data-quick-view]');
    if (quick) { event.preventDefault(); openQuick(quick.dataset.quickView); return; }
    if (event.target.closest('[data-quick-close]')) { closeQuick(); return; }
    const quickSize = event.target.closest('[data-quick-size]');
    if (quickSize) {
      quickModal.querySelectorAll('[data-quick-size]').forEach((item) => { item.classList.remove('active'); item.setAttribute('aria-pressed', 'false'); });
      quickSize.classList.add('active');
      quickSize.setAttribute('aria-pressed', 'true');
      $('[data-quick-add]', quickModal).dataset.size = quickSize.dataset.quickSize;
      return;
    }
    const add = event.target.closest('[data-add-cart]');
    if (add) { event.preventDefault(); const reference = add.dataset.addCart; const id = reference.includes('?') ? new URL(reference, location.href).searchParams.get('id') : reference; const success = catalog.addToCart(id, Number(add.dataset.quantity || 1), add.dataset.size || null); renderCart(); notify(success ? 'به سبد خرید اضافه شد.' : 'این محصول در حال حاضر موجود نیست.'); if (add.closest('[data-quick-modal]')) closeQuick(); }
    if (event.target.closest('[data-open-cart]')) { const drawer = $('[data-cart-drawer]'); if (!drawer) return; drawer.classList.add('open'); document.documentElement.classList.add('cart-open'); $('[data-cart-backdrop]')?.classList.add('open'); drawer.setAttribute('aria-hidden', 'false'); renderCart(); $('[data-close-cart].cart-drawer-close')?.focus(); }
    if (event.target.closest('[data-close-cart]')) { $('[data-cart-drawer]')?.classList.remove('open'); document.documentElement.classList.remove('cart-open'); $('[data-cart-backdrop]')?.classList.remove('open'); $('[data-cart-drawer]')?.setAttribute('aria-hidden', 'true'); $('[data-open-cart]')?.focus(); }
    const remove = event.target.closest('[data-remove-cart]');
    if (remove) { catalog.saveCart(catalog.readCart().filter((entry) => !(entry.id === remove.dataset.removeCart && String(entry.size || '') === remove.dataset.size))); renderCart(); }
    if (event.target.closest('[data-mobile-menu]')) {
      const drawer = $('[data-mobile-drawer]'); const backdrop = $('[data-mobile-menu-backdrop]');
      const opening = !drawer?.classList.contains('open');
      if (drawer) { drawer.classList.toggle('open', opening); drawer.setAttribute('aria-hidden', String(!opening)); }
      backdrop?.classList.toggle('open', opening);
      if (opening) $('[data-mobile-menu-close]')?.focus();
    }
    if (event.target.closest('[data-mobile-menu-close]')) {
      $('[data-mobile-drawer]')?.classList.remove('open'); $('[data-mobile-drawer]')?.setAttribute('aria-hidden', 'true'); $('[data-mobile-menu-backdrop]')?.classList.remove('open'); $('[data-mobile-menu]')?.focus();
    }
    const heart = event.target.closest('.product-heart'); if (heart) { event.preventDefault(); heart.classList.toggle('liked'); heart.textContent = heart.classList.contains('liked') ? '♥' : '♡'; }
    const link = event.target.closest('a[href]');
    if (link && !event.defaultPrevented && event.button === 0 && !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey && !link.target && !link.hasAttribute('download')) {
      const destination = new URL(link.href, location.href);
      if (destination.origin === location.origin && (destination.pathname !== location.pathname || destination.search !== location.search) && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        event.preventDefault(); document.documentElement.classList.add('page-leaving'); window.setTimeout(() => location.assign(destination.href), 180);
      }
    }
  });
  document.addEventListener('DOMContentLoaded', () => {
    const nav = document.body.dataset.page; document.querySelectorAll(`[data-nav="${nav}"]`).forEach((link) => link.classList.add('active'));
    renderCart();
    renderPanelCart();
    if (document.body.dataset.page === 'home') setupHome();
    if (document.body.dataset.page === 'details') setupDetails();
    setupScrollReveal();
    document.addEventListener('sport-shoes:cart', renderCart);
    document.addEventListener('sport-shoes:cart', renderPanelCart);
    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape') return;
      if (quickModal?.classList.contains('open')) closeQuick();
      if ($('[data-cart-drawer]')?.classList.contains('open')) { $('[data-cart-drawer]')?.classList.remove('open'); document.documentElement.classList.remove('cart-open'); $('[data-cart-backdrop]')?.classList.remove('open'); $('[data-cart-drawer]')?.setAttribute('aria-hidden', 'true'); $('[data-open-cart]')?.focus(); }
      if ($('[data-mobile-drawer]')?.classList.contains('open')) { $('[data-mobile-drawer]')?.classList.remove('open'); $('[data-mobile-drawer]')?.setAttribute('aria-hidden', 'true'); $('[data-mobile-menu-backdrop]')?.classList.remove('open'); $('[data-mobile-menu]')?.focus(); }
    });
  });
})();
