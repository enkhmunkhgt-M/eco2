/* =========================================================
   ECO2.MN — Хөдөлгөөн, сагс, слайдер
   Ямар нэг сан (library) ашиглаагүй, цэвэр JavaScript.
   ========================================================= */
(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const money = n => Number(n).toLocaleString('en-US').replace(/,/g, ',') + '₮';
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const base = ($('#cartDrawer') && $('#cartDrawer').dataset.base) || '';
  const icon = n => `<svg class="ic"><use href="#i-${n}"/></svg>`;

  /* ---------- Toast мэдэгдэл ---------- */
  const toastEl = $('#toast');
  let toastTimer;
  function toast(msg) {
    if (!toastEl) return;
    toastEl.innerHTML = icon('check') + '<span>' + esc(msg) + '</span>';
    toastEl.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove('show'), 2600);
  }

  /* ---------- Толгой хэсэг scroll ---------- */
  const header = $('#header');
  const toTop = $('#toTop');
  const onScroll = () => {
    const y = window.scrollY;
    header && header.classList.toggle('is-scrolled', y > 40);
    toTop && toTop.classList.toggle('show', y > 600);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  toTop && toTop.addEventListener('click', () => window.scrollTo({ top: 0 }));

  /* ---------- Drawer-ууд (цэс, сагс, шүүлтүүр) ---------- */
  function openLayer(el) { if (!el) return; el.classList.add('open'); el.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; }
  function closeLayer(el) { if (!el) return; el.classList.remove('open'); el.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; }
  const drawer = $('#drawer'), cartDrawer = $('#cartDrawer'), filters = $('#filters');
  $$('[data-open-drawer]').forEach(b => b.addEventListener('click', () => openLayer(drawer)));
  $$('[data-close-drawer]').forEach(b => b.addEventListener('click', () => closeLayer(drawer)));
  $$('[data-open-cart]').forEach(b => b.addEventListener('click', () => { renderMini(); openLayer(cartDrawer); }));
  $$('[data-close-cart]').forEach(b => b.addEventListener('click', () => closeLayer(cartDrawer)));
  $$('[data-open-filters]').forEach(b => b.addEventListener('click', () => openLayer(filters)));
  $$('[data-close-filters]').forEach(b => b.addEventListener('click', () => closeLayer(filters)));
  [drawer, cartDrawer].forEach(el => el && el.addEventListener('click', e => { if (e.target === el) closeLayer(el); }));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') [drawer, cartDrawer, filters].forEach(closeLayer); });

  /* Мега цэс (мэдрэгч дэлгэцэнд дарж нээх) */
  $$('.mega').forEach(m => {
    const btn = $('.mega-btn', m);
    btn.addEventListener('click', () => { const o = m.classList.toggle('open'); btn.setAttribute('aria-expanded', o); });
    document.addEventListener('click', e => { if (!m.contains(e.target)) m.classList.remove('open'); });
  });

  /* ---------- Hero слайдер ---------- */
  $$('[data-slider]').forEach(sl => {
    const slides = $$('.slide', sl), dots = $$('[data-dot]', sl);
    if (slides.length < 2) return;
    let i = 0, timer;
    const go = n => {
      slides[i].classList.remove('is-active'); dots[i] && dots[i].classList.remove('is-active');
      i = (n + slides.length) % slides.length;
      slides[i].classList.add('is-active'); dots[i] && dots[i].classList.add('is-active');
    };
    const play = () => { clearInterval(timer); timer = setInterval(() => go(i + 1), 6000); };
    $('[data-next]', sl).addEventListener('click', () => { go(i + 1); play(); });
    $('[data-prev]', sl).addEventListener('click', () => { go(i - 1); play(); });
    dots.forEach(d => d.addEventListener('click', () => { go(+d.dataset.dot); play(); }));
    sl.addEventListener('mouseenter', () => clearInterval(timer));
    sl.addEventListener('mouseleave', play);
    let x0 = null; // гар утсанд шудрах
    sl.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
    sl.addEventListener('touchend', e => {
      if (x0 === null) return;
      const dx = e.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 40) { go(i + (dx < 0 ? 1 : -1)); play(); }
      x0 = null;
    });
    play();
  });

  /* ---------- Хэвтээ эгнээ (rail) ---------- */
  $$('[data-rail]').forEach(r => {
    const t = $('.rail-track', r), p = $('[data-rail-prev]', r), n = $('[data-rail-next]', r);
    const upd = () => {
      p.disabled = t.scrollLeft < 8;
      n.disabled = t.scrollLeft + t.clientWidth >= t.scrollWidth - 8;
    };
    p.addEventListener('click', () => t.scrollBy({ left: -t.clientWidth * .9 }));
    n.addEventListener('click', () => t.scrollBy({ left: t.clientWidth * .9 }));
    t.addEventListener('scroll', upd, { passive: true });
    window.addEventListener('resize', upd);
    upd();
  });

  /* ---------- Scroll-оор гарч ирэх хөдөлгөөн ---------- */
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(en => {
      if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -40px 0px' });
    $$('.reveal').forEach((el, k) => { el.style.transitionDelay = (k % 5) * 60 + 'ms'; io.observe(el); });
  } else $$('.reveal').forEach(el => el.classList.add('in'));

  /* ---------- Тоолуур (countdown) ---------- */
  $$('[data-countdown]').forEach(c => {
    const end = new Date(c.dataset.countdown).getTime();
    const pad = v => String(v).padStart(2, '0');
    const tick = () => {
      let s = Math.max(0, Math.floor((end - Date.now()) / 1000));
      $('[data-d]', c).textContent = pad(Math.floor(s / 86400)); s %= 86400;
      $('[data-h]', c).textContent = pad(Math.floor(s / 3600)); s %= 3600;
      $('[data-m]', c).textContent = pad(Math.floor(s / 60));
      $('[data-s]', c).textContent = pad(s % 60);
    };
    tick(); setInterval(tick, 1000);
  });

  /* ---------- Табууд ---------- */
  $$('[data-tabs]').forEach(t => {
    $$('[data-tab]', t).forEach(b => b.addEventListener('click', () => {
      $$('[data-tab]', t).forEach(x => x.classList.toggle('on', x === b));
      $$('[data-pane]', t).forEach(p => p.classList.toggle('on', p.dataset.pane === b.dataset.tab));
    }));
  });

  /* ---------- Зургийн галерей + томруулах ---------- */
  $$('[data-gallery]').forEach(g => {
    const main = $('[data-g-main]', g), box = $('.g-main', g);
    $$('[data-g-thumb]', g).forEach(b => b.addEventListener('click', () => {
      $$('[data-g-thumb]', g).forEach(x => x.classList.toggle('on', x === b));
      main.style.opacity = 0;
      setTimeout(() => { main.src = b.dataset.gThumb; main.style.opacity = 1; }, 180);
    }));
    box.addEventListener('click', () => box.classList.toggle('zoom'));
    box.addEventListener('mousemove', e => {
      if (!box.classList.contains('zoom')) return;
      const r = box.getBoundingClientRect();
      main.style.transformOrigin = `${((e.clientX - r.left) / r.width) * 100}% ${((e.clientY - r.top) / r.height) * 100}%`;
    });
    box.addEventListener('mouseleave', () => box.classList.remove('zoom'));
  });

  /* ---------- Тоо ширхэг ---------- */
  function bindQty(q, onChange) {
    const inp = $('input', q);
    const set = v => { inp.value = Math.max(1, Math.min(999, v | 0 || 1)); onChange && onChange(+inp.value); };
    $('[data-qty-minus]', q).addEventListener('click', () => set(+inp.value - 1));
    $('[data-qty-plus]', q).addEventListener('click', () => set(+inp.value + 1));
    inp.addEventListener('change', () => set(+inp.value));
  }
  $$('[data-qty]').forEach(q => bindQty(q));

  /* =========================================================
     САГС (localStorage дээр хадгална)
     ========================================================= */
  const KEY = 'eco2_cart';
  const load = () => { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } };
  const save = c => { try { localStorage.setItem(KEY, JSON.stringify(c)); } catch (e) {} updateCount(); };
  const count = c => c.reduce((a, b) => a + b.qty, 0);
  const total = c => c.reduce((a, b) => a + (b.price || 0) * b.qty, 0);
  const hasUnpriced = c => c.some(x => !x.price);

  function updateCount() {
    const n = count(load());
    $$('[data-cart-count]').forEach(el => {
      el.textContent = n;
      el.classList.add('bump'); setTimeout(() => el.classList.remove('bump'), 300);
    });
  }

  function addToCart(item, qty = 1) {
    const c = load();
    const ex = c.find(x => x.id === item.id);
    if (ex) ex.qty = Math.min(999, ex.qty + qty); else c.push({ ...item, qty });
    save(c);
  }

  document.addEventListener('click', e => {
    const b = e.target.closest('[data-add-cart]');
    if (!b) return;
    e.preventDefault();
    const item = JSON.parse(b.dataset.addCart);
    let qty = 1;
    if (b.hasAttribute('data-with-qty')) { const q = $('[data-qty-input]'); qty = q ? Math.max(1, +q.value | 0) : 1; }
    addToCart(item, qty);
    b.classList.add('added');
    setTimeout(() => b.classList.remove('added'), 900);
    toast('Сагсанд нэмэгдлээ');
    if (b.hasAttribute('data-with-qty')) { renderMini(); openLayer(cartDrawer); }
  });

  function itemUrl(x) { return base + '/product.php?slug=' + encodeURIComponent(x.slug); }

  function renderMini() {
    const list = $('[data-cart-list]'), tot = $('[data-cart-total]');
    if (!list) return;
    const c = load();
    if (!c.length) {
      list.innerHTML = `<div class="cart-empty-mini">${icon('cart')}<p>Сагс хоосон байна</p></div>`;
      tot.innerHTML = '';
      return;
    }
    list.innerHTML = c.map(x => `
      <div class="ci">
        <img src="${esc(x.img)}" alt="">
        <div><a class="ci-name" href="${itemUrl(x)}">${esc(x.name)}</a>
          <div class="ci-meta">${x.qty} ш · ${x.price ? money(x.price * x.qty) : 'Үнийн санал'}</div></div>
        <button class="ci-rm" data-rm="${x.id}" aria-label="Устгах">${icon('trash')}</button>
      </div>`).join('');
    tot.innerHTML = total(c) ? `<span>Нийт (урьдчилсан)</span><span>${money(total(c))}${hasUnpriced(c) ? ' +' : ''}</span>` : '<span>Нийт</span><span>Үнийн санал</span>';
  }

  document.addEventListener('click', e => {
    const rm = e.target.closest('[data-rm]');
    if (!rm) return;
    save(load().filter(x => x.id !== +rm.dataset.rm));
    renderMini(); renderPage();
  });

  /* ---------- Сагсны хуудас ---------- */
  const page = $('[data-cart-page]');
  function renderPage() {
    if (!page) return;
    const c = load(), list = $('[data-cart-page-list]'), empty = $('[data-cart-empty]'), form = $('[data-cart-form]');
    if (!c.length && !page.dataset.sent) {
      list.innerHTML = ''; empty.hidden = false; form.hidden = true; return;
    }
    empty.hidden = true; form.hidden = false;
    list.innerHTML = c.map(x => `
      <div class="cart-row">
        <img src="${esc(x.img)}" alt="">
        <div><a class="cart-row-name" href="${itemUrl(x)}">${esc(x.name)}</a>
          <div class="muted small">${x.price ? money(x.price) + ' / ш' : 'Үнийн санал авах'}</div></div>
        <div class="qty" data-cart-qty="${x.id}">
          <button type="button" data-qty-minus aria-label="Хасах">${icon('minus')}</button>
          <input type="number" value="${x.qty}" min="1" max="999" aria-label="Тоо">
          <button type="button" data-qty-plus aria-label="Нэмэх">${icon('plus')}</button>
        </div>
        <button class="ci-rm" data-rm="${x.id}" aria-label="Устгах">${icon('trash')}</button>
      </div>`).join('');
    $$('[data-cart-qty]', list).forEach(q => bindQty(q, v => {
      const cc = load(); const it = cc.find(x => x.id === +q.dataset.cartQty); if (it) it.qty = v; save(cc); renderSum();
    }));
    renderSum();
  }
  function renderSum() {
    const s = $('[data-cart-sum]'); if (!s) return;
    const c = load();
    s.innerHTML = `<div><span>Бүтээгдэхүүн</span><b>${count(c)} ш</b></div>` +
      (total(c) ? `<div><span>Урьдчилсан дүн</span><b>${money(total(c))}</b></div>` : '') +
      (hasUnpriced(c) ? `<div class="muted small">Зарим бүтээгдэхүүний үнийг инженер тооцож илгээнэ.</div>` : '');
  }
  if (page) {
    renderPage();
    $('[data-inquiry-form]').addEventListener('submit', async e => {
      e.preventDefault();
      const f = e.target, err = $('[data-form-error]'), btn = $('button[type=submit]', f);
      err.hidden = true; btn.disabled = true; btn.textContent = 'Илгээж байна…';
      const data = Object.fromEntries(new FormData(f));
      data.items = load().map(x => ({ id: x.id, qty: x.qty }));
      data.csrf = page.dataset.csrf;
      try {
        const r = await fetch(page.dataset.endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
        const j = await r.json();
        if (!j.ok) throw new Error(j.error || 'Алдаа гарлаа');
        page.dataset.sent = 1;
        localStorage.removeItem(KEY); updateCount();
        f.hidden = true; $('[data-cart-sum]').hidden = true;
        $('[data-inquiry-id]').textContent = '#' + j.id;
        $('[data-cart-success]').hidden = false;
        $('[data-cart-page-list]').innerHTML = '';
        $('h2', $('[data-cart-form]')).hidden = true;
      } catch (ex) {
        err.textContent = ex.message; err.hidden = false;
      } finally { btn.disabled = false; btn.textContent = 'Үнийн санал хүсэх'; }
    });
  }

  updateCount();
  if (/[?&]subscribed=1/.test(location.search)) toast('Бүртгүүлсэнд баярлалаа!');
})();
