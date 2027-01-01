// The cart lives in the browser until you check out.
(function () {
  var KEY = 'vulnshop_cart';
  var $ = function (id) { return document.getElementById(id); };
  function load() { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } }
  function save(cart) { localStorage.setItem(KEY, JSON.stringify(cart)); badge(); }
  function money(n) { return '₹' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
  function badge() {
    var n = load().reduce(function (s, i) { return s + i.qty; }, 0);
    $('cart-count').textContent = n; $('cart-count').hidden = !n;
  }
  function toast(text) {
    $('toast').textContent = text; $('toast').classList.add('on');
    setTimeout(function () { $('toast').classList.remove('on'); }, 2200);
  }
  function add(btn) {
    var d = btn.dataset, cart = load(), qty = Math.max(1, parseInt(($('qty') || {}).value, 10) || 1);
    if (!btn.hasAttribute('data-qty')) qty = 1;
    var hit = cart.find(function (i) { return i.id === d.id; });
    if (hit) hit.qty += qty; else cart.push({ id: d.id, name: d.name, price: Number(d.price), pic: d.pic, qty: qty });
    save(cart);
  }
  function el(tag, cls, text) { var e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; }
  function button(text, label, fn) { var b = el('button', '', text); b.type = 'button'; b.setAttribute('aria-label', label); b.onclick = fn; return b; }

  function drawCart() {
    var box = $('cart-items'); if (!box) return;
    var cart = load(), total = 0;
    $('cart-full').hidden = !cart.length; $('cart-empty').hidden = !!cart.length;
    box.replaceChildren();
    cart.forEach(function (i, n) {
      total += i.price * i.qty;
      var row = el('div', 'cart-row'), img = el('img'); img.src = i.pic; img.alt = '';
      var info = el('div'), a = el('a', '', i.name); a.href = '/products/' + encodeURIComponent(i.id); info.append(a);
      var rm = el('button', 'link', 'Remove'); rm.type = 'button'; rm.setAttribute('aria-label', 'Remove ' + i.name);
      rm.onclick = function () { var c = load(); c.splice(n, 1); save(c); drawCart(); };
      info.append(el('br'), rm);
      var q = el('div', 'qty'), step = function (by) { return function () { var c = load(); c[n].qty = Math.max(1, c[n].qty + by); save(c); drawCart(); }; };
      var num = el('input'); num.value = i.qty; num.readOnly = true; num.setAttribute('aria-label', 'Quantity of ' + i.name);
      q.append(button('−', 'One fewer ' + i.name, step(-1)), num, button('+', 'One more ' + i.name, step(1)));
      row.append(img, info, el('b', '', money(i.price * i.qty)), q); box.append(row);
    });
    $('cart-sub').textContent = $('cart-total').textContent = money(total);
    var f = $('checkout-items');
    if (f) {
      f.replaceChildren();
      var hidden = function (name, v) { var h = el('input'); h.type = 'hidden'; h.name = name; h.value = v; f.append(h); };
      cart.forEach(function (i, n) { hidden('items[' + n + '][product_id]', i.id); hidden('items[' + n + '][quantity]', i.qty); hidden('items[' + n + '][price]', i.price); });
      hidden('total', total);
    }
  }

  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-add]'); if (b) { add(b); if (b.dataset.add === 'buy') location.href = '/cart'; else toast('Added to your cart'); }
    var s = e.target.closest('[data-step]'); if (s) $('qty').value = Math.max(1, (parseInt($('qty').value, 10) || 1) + Number(s.dataset.step));
  });

  // Category and sort on the products page
  var grid = $('products'), sort = $('sort');
  if (grid && sort) {
    var items = Array.from(grid.children), cat = new URLSearchParams(location.search).get('category') || '';
    var shown = 0;
    items.forEach(function (i) { i.hidden = !!cat && i.dataset.category !== cat; if (!i.hidden) shown++; });
    if (cat && shown) $('products-title').textContent = cat;
    $('products-count').textContent = shown + (shown === 1 ? ' product' : ' products');
    document.querySelectorAll('.cats a').forEach(function (a) {
      var c = new URL(a.href).searchParams.get('category') || '';
      a.classList.toggle('on', a.pathname === location.pathname && c === cat);
    });
    sort.onchange = function () {
      var by = { low: function (a, b) { return a.dataset.price - b.dataset.price; }, high: function (a, b) { return b.dataset.price - a.dataset.price; }, name: function (a, b) { return a.dataset.name.localeCompare(b.dataset.name); } }[sort.value];
      (by ? items.slice().sort(by) : items).forEach(function (i) { grid.append(i); });
    };
  }

  if (document.querySelector('[data-order-placed]')) save([]);
  badge(); drawCart();
})();
