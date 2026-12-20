(() => {
  const catalog = window.SportShoes;
  const $ = (selector, root = document) => root.querySelector(selector);
  const money = catalog.formatPrice;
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
    addButton.addEventListener('click', () => {
      const size = $('[data-size].active')?.dataset.size || '';
      const back = encodeURIComponent(location.pathname + location.search);
      location.href = `cart/add.php?slug=${encodeURIComponent(addButton.dataset.detailAdd)}&quantity=${count}&size=${encodeURIComponent(size)}&back=${back}`;
    });
  };
  const setupSlider = () => {
    const slider = $('[data-home-slider]');
    if (!slider) return;
    const slides = Array.from(slider.querySelectorAll('.home-slide'));
    const dots = Array.from(document.querySelectorAll('[data-slider-dot]'));
    if (slides.length < 2) return;
    let active = 0;
    let timer;
    const show = (index) => {
      active = (index + slides.length) % slides.length;
      slides.forEach((slide, position) => slide.classList.toggle('active', position === active));
      dots.forEach((dot, position) => dot.classList.toggle('active', position === active));
    };
    const start = () => {
      window.clearInterval(timer);
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      timer = window.setInterval(() => show(active + 1), 6000);
    };
    $('[data-slider-prev]')?.addEventListener('click', () => { show(active - 1); start(); });
    $('[data-slider-next]')?.addEventListener('click', () => { show(active + 1); start(); });
    dots.forEach((dot, position) => dot.addEventListener('click', () => { show(position); start(); }));
    const visual = slider.closest('.home-hero-visual');
    visual?.addEventListener('mouseenter', () => window.clearInterval(timer));
    visual?.addEventListener('mouseleave', start);
    start();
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
    add.dataset.product = product.id;
    add.dataset.size = product.sizes[0] || '';
    add.disabled = product.stock < 1;
    add.textContent = product.stock > 0 ? 'افزودن به سبد خرید' : 'ناموجود';
    quickModal.classList.add('open');
    quickModal.setAttribute('aria-hidden', 'false');
    document.documentElement.classList.add('quick-open');
    window.setTimeout(() => $('.quick-close', quickModal)?.focus(), 60);
  };
  const setupScrollReveal = () => {
    const targets = document.querySelectorAll('.store-main > section, .store-main > .page-heading, .product-card, .contact-card, .contact-form, .dashboard-card');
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
    const quickAdd = event.target.closest('[data-quick-add]');
    if (quickAdd) {
      event.preventDefault();
      if (quickAdd.disabled) return;
      const back = encodeURIComponent(location.pathname + location.search);
      location.href = `cart/add.php?slug=${encodeURIComponent(quickAdd.dataset.product)}&quantity=1&size=${encodeURIComponent(quickAdd.dataset.size || '')}&back=${back}`;
      return;
    }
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
    setupSlider();
    if (document.body.dataset.page === 'details') setupDetails();
    setupScrollReveal();
    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape') return;
      if (quickModal?.classList.contains('open')) closeQuick();
      if ($('[data-mobile-drawer]')?.classList.contains('open')) { $('[data-mobile-drawer]')?.classList.remove('open'); $('[data-mobile-drawer]')?.setAttribute('aria-hidden', 'true'); $('[data-mobile-menu-backdrop]')?.classList.remove('open'); $('[data-mobile-menu]')?.focus(); }
    });
  });
})();
