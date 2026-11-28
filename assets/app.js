(function () {
  'use strict';
  var base = document.body.dataset.base || '';
  var csrf = (document.querySelector('meta[name=csrf]') || {}).content || '';
  var $ = function (s, r) {
    return (r || document).querySelector(s);
  };
  var $$ = function (s, r) {
    return Array.prototype.slice.call((r || document).querySelectorAll(s));
  };
  var I18N = window.TP_I18N || {};
  function T(x) {
    return I18N[x] || x;
  }
  function store(k, v) {
    try {
      if (v === undefined) return localStorage.getItem(k);
      localStorage.setItem(k, v);
    } catch (e) {
      return null;
    }
  }

  /* ---- hero: rotating words + animated demo card ---- */
  var heroDemo = $('#heroDemo');
  if (heroDemo) {
    var scenes = $$('[data-scene]', heroDemo),
      words = $$('.hero-word'),
      dots = $$('[data-dot]', heroDemo),
      cur = 0,
      timer = null,
      held = false;
    var still = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    function show(n) {
      cur = (n + scenes.length) % scenes.length;
      scenes.forEach(function (sc, i) {
        sc.classList.remove('is-on');
        if (i === cur) {
          void sc.offsetWidth;
          sc.classList.add('is-on');
        }
      });
      words.forEach(function (w, i) {
        w.classList.toggle('is-on', i === cur);
      });
      dots.forEach(function (d, i) {
        d.classList.toggle('is-on', i === cur);
      });
    }
    function play() {
      clearInterval(timer);
      if (!still)
        timer = setInterval(function () {
          if (!held) show(cur + 1);
        }, 7500);
    }
    dots.forEach(function (d, i) {
      d.addEventListener('click', function () {
        show(i);
        play();
      });
    });
    heroDemo.addEventListener('mouseenter', function () {
      held = true;
    });
    heroDemo.addEventListener('mouseleave', function () {
      held = false;
    });
    play();
  }

  /* ---- page transitions + scroll reveal ---- */
  var calm = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) document.body.classList.remove('leaving');
  });
  if (!calm) {
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a[href]');
      if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      if (a.target && a.target !== '_self') return;
      if (a.hasAttribute('download') || /^(mailto:|tel:|javascript:)/i.test(a.getAttribute('href'))) return;
      var u;
      try {
        u = new URL(a.href, location.href);
      } catch (x) {
        return;
      }
      if (u.origin !== location.origin || (u.pathname === location.pathname && u.search === location.search)) return;
      e.preventDefault();
      document.body.classList.add('leaving');
      setTimeout(function () {
        location.href = a.href;
      }, 260);
    });
    if ('IntersectionObserver' in window) {
      var sel =
        'main h2, main h3, main .lift, main section > div > p, main li, main dl > div, main details, main table';
      var skip = '.scene, .scene *, #heroDemo, #heroDemo *, [data-no-reveal], [data-no-reveal] *';
      var items = [];
      $$(sel).forEach(function (n) {
        if (n.matches(skip)) return;
        if (n.closest('.page-hero')) return;
        var anc = n.parentElement && n.parentElement.closest('.rv-cand');
        items.push(n);
      });
      var io = new IntersectionObserver(
        function (es) {
          es.forEach(function (en) {
            if (en.isIntersecting) {
              en.target.classList.add('in');
              io.unobserve(en.target);
            }
          });
        },
        { threshold: 0.1, rootMargin: '0px 0px -5% 0px' }
      );
      var counters = new Map();
      items.forEach(function (n) {
        // skip nested candidates so only the outer block animates
        var p = n.parentElement;
        while (p && p !== document.body) {
          if (items.indexOf(p) > -1) return;
          p = p.parentElement;
        }
        var par = n.parentElement,
          k = counters.get(par) || 0;
        counters.set(par, k + 1);
        n.classList.add('rv');
        n.style.setProperty('--rd', Math.min(k, 6) * 0.07 + 's');
        io.observe(n);
      });
    }
  }

  /* ---- mobile nav drawer ---- */
  var nb = $('#navBtn'), drawer = $('#mobileNav'), navTimer = null;
  function navOpen() {
    clearTimeout(navTimer); drawer.classList.remove('hidden'); void drawer.offsetWidth;
    drawer.classList.add('is-open'); document.body.classList.add('nav-open'); nb.setAttribute('aria-expanded', 'true');
  }
  function navClose() {
    drawer.classList.remove('is-open'); document.body.classList.remove('nav-open'); nb.setAttribute('aria-expanded', 'false');
    navTimer = setTimeout(function () { drawer.classList.add('hidden'); }, 320);
  }
  if (nb && drawer) {
    nb.addEventListener('click', navOpen);
    $$('[data-nav-close]', drawer).forEach(function (b) { b.addEventListener('click', navClose); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && drawer.classList.contains('is-open')) navClose(); });
    window.addEventListener('resize', function () { if (window.innerWidth >= 1024 && drawer.classList.contains('is-open')) navClose(); });
    $$('[data-sub-toggle]', drawer).forEach(function (t) {
      t.addEventListener('click', function () {
        var sub = t.parentElement.querySelector('[data-sub]'), open = sub.classList.toggle('hidden') === false;
        t.setAttribute('aria-expanded', open); t.querySelector('i').style.transform = open ? 'rotate(180deg)' : '';
      });
    });
  }

  /* ---- consent + analytics (anonymous, first-party, no PII) ---- */
  var bar = $('#cookieBar');
  if (bar && !store('tp_consent')) bar.classList.remove('hidden');
  $$('[data-consent]').forEach(function (b) {
    b.addEventListener('click', function () {
      store('tp_consent', b.dataset.consent);
      bar.classList.add('hidden');
    });
  });
  function track(name, props) {
    if (store('tp_consent') !== 'granted') return;
    var body = JSON.stringify({ name: name, props: props || {}, page: location.pathname.replace(base, '') });
    if (navigator.sendBeacon) navigator.sendBeacon(base + '/api/event', new Blob([body], { type: 'application/json' }));
    else fetch(base + '/api/event', { method: 'POST', body: body, keepalive: true });
  }
  document.addEventListener('click', function (e) {
    var el = e.target.closest('[data-track]');
    if (el) track(el.dataset.track, { label: el.dataset.label || '' });
  });
  var started = {};
  document.addEventListener('focusin', function (e) {
    var f = e.target.closest('form[data-form]');
    if (f && !started[f.dataset.form]) {
      started[f.dataset.form] = 1;
      track('form_start', { form: f.dataset.form });
    }
  });

  function postJSON(path, data) {
    return fetch(base + path, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: JSON.stringify(data),
    }).then(function (r) {
      return r.json().catch(function () {
        return { ok: false, error: T('Unexpected response.') };
      });
    });
  }
  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text !== undefined) n.textContent = text;
    return n;
  }

  /* ---- animated success dialog ---- */
  function successDialog(form, d) {
    var prev = document.activeElement, ov = el('div', 'dlg-ov'), dlg = el('div', 'dlg');
    ov.setAttribute('role', 'dialog'); ov.setAttribute('aria-modal', 'true'); ov.setAttribute('aria-labelledby', 'dlgTitle');
    var cols = ['#3366ff', '#22c55e', '#f59e0b', '#ec4899', '#06b6d4', '#8b5cf6'];
    for (var i = 0; i < 22; i++) {
      var c = el('span', 'confetti'), ang = (i / 22) * Math.PI * 2, dist = 90 + Math.random() * 90;
      c.style.background = cols[i % cols.length];
      c.style.setProperty('--x', Math.round(Math.cos(ang) * dist) + 'px'); c.style.setProperty('--y', Math.round(Math.sin(ang) * dist - 30) + 'px'); c.style.setProperty('--r', Math.round(Math.random() * 540 - 270) + 'deg');
      c.style.animationDelay = (0.7 + Math.random() * 0.15) + 's'; dlg.appendChild(c);
    }
    var tk = el('div', 'tick'); tk.innerHTML = '<svg viewBox="0 0 100 100" width="92" height="92" aria-hidden="true"><circle cx="50" cy="50" r="46"/><path d="M30 52 l14 14 l27 -30"/></svg>'; dlg.appendChild(tk);
    var h = el('h2', 'pop mt-5 font-display text-2xl font-extrabold text-slate-900', T("Thank you - we've got it")); h.id = 'dlgTitle'; h.style.animationDelay = '.9s'; dlg.appendChild(h);
    var who = d.name ? d.name.split(' ')[0] : '';
    var p1 = el('p', 'pop mt-2 text-slate-600', (who ? who + ', ' : '') + (d.type === 'demo' ? T('your slot request is in. It is not booked until we confirm it.') : T('your message is in. A member of our team will reply within one business day.'))); p1.style.animationDelay = '1s'; dlg.appendChild(p1);
    if (d.slot_date) {
      var sel = form.querySelector('[name=slot_window]'), win = sel && sel.selectedIndex >= 0 ? sel.options[sel.selectedIndex].text : d.slot_window;
      var pr = d.slot_date.split('-'), when = new Date(+pr[0], +pr[1] - 1, +pr[2]).toLocaleDateString(document.documentElement.lang === 'hi' ? 'hi-IN' : 'en-IN', { weekday: 'long', day: 'numeric', month: 'long' });
      var card = el('div', 'pop mt-4 flex items-center gap-3 rounded-2xl bg-brand-50 p-4 text-left ring-1 ring-brand-100'); card.style.animationDelay = '1.1s';
      card.innerHTML = '<span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-600 text-white"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i></span>';
      var ct = el('div'); ct.appendChild(el('p', 'text-sm font-bold text-slate-900', when)); ct.appendChild(el('p', 'text-xs text-slate-600', win + ' IST')); card.appendChild(ct); dlg.appendChild(card);
    }
    if (d.email) {
      var em = el('p', 'pop mt-4 flex items-center justify-center gap-2 text-sm text-slate-500'); em.style.animationDelay = '1.2s';
      em.innerHTML = '<i class="fa-regular fa-envelope" aria-hidden="true"></i>'; em.appendChild(document.createTextNode(T('Confirmation sent to') + ' ' + d.email)); dlg.appendChild(em);
    }
    var row = el('div', 'pop mt-6 flex flex-col gap-3 sm:flex-row'); row.style.animationDelay = '1.3s';
    var home = el('a', 'flex-1 rounded-full bg-brand-600 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-brand-700', T('Back to home')); home.href = base + '/';
    var close = el('button', 'flex-1 rounded-full px-5 py-3 text-sm font-bold text-slate-700 ring-1 ring-slate-300 transition hover:bg-slate-50', T('Close')); close.type = 'button';
    row.appendChild(close); row.appendChild(home); dlg.appendChild(row);
    ov.appendChild(dlg); document.body.appendChild(ov); document.body.style.overflow = 'hidden';
    requestAnimationFrame(function () { ov.classList.add('on'); }); close.focus({ preventScroll: true });
    function done() { ov.classList.remove('on'); document.body.style.overflow = ''; document.removeEventListener('keydown', key); setTimeout(function () { ov.remove(); if (prev && prev.focus) prev.focus({ preventScroll: true }); }, 300); }
    function key(e) { if (e.key === 'Escape') done(); else if (e.key === 'Tab') { var f = [close, home]; var i = f.indexOf(document.activeElement); e.preventDefault(); f[(i + (e.shiftKey ? -1 : 1) + f.length) % f.length].focus(); } }
    document.addEventListener('keydown', key); close.addEventListener('click', done); ov.addEventListener('click', function (e) { if (e.target === ov) done(); });
    track('form_success_dialog', { form: d.type });
  }

  /* ---- form validation ---- */
  $$('form[data-form]').forEach(function (form) {
    var summary = null, busyBtn = form.querySelector('button:not([type=button])');
    function msg(t) { return T(t); }
    function ruleOf(el) { var r = (el.dataset.rule || '').split(':'); return { type: r[0], req: r.indexOf('req') > -1, min: +((r.filter(function (x) { return x.indexOf('min') === 0; })[0] || 'min0').slice(3)) }; }
    function check(el) {
      var v = (el.value || '').trim(), r = ruleOf(el), n = el.dataset.name;
      if (!v) return r.req ? msg('This field is required.') : '';
      if (r.type === 'email') {
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return msg('Enter a valid email address.');
      }
      if (r.type === 'tel') {
        var d = v.replace(/\D/g, ''), plus = v.charAt(0) === '+';
        if (!/^\+?[0-9 ()\-]{7,20}$/.test(v)) return msg('Enter a valid phone number.');
        if (plus && d.slice(0, 2) !== '91') { if (d.length < 8 || d.length > 15) return msg('Enter a valid phone number.'); }
        else { if (d.length === 12 && d.slice(0, 2) === '91') d = d.slice(2); if (d.length === 11 && d.charAt(0) === '0') d = d.slice(1); if (!/^[6-9][0-9]{9}$/.test(d)) return msg('Enter a valid phone number.'); }
      }
      if (n === 'name' || n === 'business') {
        if (v.length < 2 || !/\p{L}/u.test(v)) return msg('Please enter a valid name.');
        if (/https?:\/\/|www\./i.test(v)) return msg('Links are not allowed here.');
      }
      if (r.type === 'select' && el.selectedIndex >= 0 && el.options[el.selectedIndex].value === '' && r.req) return msg('Please choose a valid option.');
      if (r.min && v.length < r.min) return msg('Please add a little more detail.');
      if (r.type === 'textarea' && (v.match(/https?:\/\/|www\./gi) || []).length > 2) return msg('Please remove extra links - we cannot accept messages with many links.');
      if (r.type === 'date') {
        var p = v.split('-'), d0 = new Date(+p[0], +p[1] - 1, +p[2]), today = new Date(); today.setHours(0, 0, 0, 0);
        if (isNaN(d0) || d0.getDate() !== +p[2]) return msg('Enter a valid date.');
        if (d0 < today) return msg('Choose today or a future date.');
        if (d0 > new Date(today.getTime() + 120 * 864e5)) return msg('Choose a date within the next 4 months.');
        if (d0.getDay() === 0) return msg('We are closed on Sundays - please pick Monday to Saturday.');
      }
      if (n === 'slot_window') {
        var dt = form.querySelector('[name=slot_date]'), t = new Date(), pad = function (x) { return (x < 10 ? '0' : '') + x; };
        if (dt && dt.value === t.getFullYear() + '-' + pad(t.getMonth() + 1) + '-' + pad(t.getDate())) {
          var end = { morning: 12, afternoon: 17, evening: 19 }[v] || 24, ist = new Date(t.getTime() + (t.getTimezoneOffset() + 330) * 60000);
          if (ist.getHours() >= end) return msg('That time has already passed today - choose a later slot or another day.');
        }
      }
      return '';
    }
    function show(el, m) {
      var box = $('#e_' + el.dataset.name, form); if (!box) return;
      el.classList.remove('ring-red-400', 'bg-red-50/40', 'field-ok');
      if (m) { el.classList.add('ring-red-400', 'bg-red-50/40'); el.setAttribute('aria-invalid', 'true'); box.innerHTML = '<i class="fa-solid fa-circle-exclamation text-xs" aria-hidden="true"></i>'; box.appendChild(document.createTextNode(m)); box.classList.remove('hidden'); }
      else { el.removeAttribute('aria-invalid'); box.classList.add('hidden'); box.textContent = ''; if (el.value.trim()) el.classList.add('field-ok'); }
    }
    var fields = $$('[data-rule]', form);
    fields.forEach(function (el) {
      var touched = false;
      el.addEventListener('blur', function () { touched = true; show(el, check(el)); });
      el.addEventListener(el.tagName === 'SELECT' || el.type === 'date' ? 'change' : 'input', function () { if (touched || el.getAttribute('aria-invalid')) show(el, check(el)); });
      if (el.type === 'date') el.addEventListener('change', function () { var w = form.querySelector('[name=slot_window]'); if (w && w.value) show(w, check(w)); });
    });
    var consent = form.querySelector('[name=consent]');
    function consentErr(on) {
      var box = consent.closest('div'), p = box.querySelector('.consent-err');
      if (!p) { p = el('p', 'consent-err mt-2 flex items-center gap-1.5 text-sm text-red-600'); p.setAttribute('role', 'alert'); box.appendChild(p); }
      p.textContent = on ? msg('Consent is required so we can contact you.') : ''; p.style.display = on ? 'flex' : 'none';
    }
    if (consent) consent.addEventListener('change', function () { consentErr(!consent.checked); });
    form.addEventListener('submit', function (e) {
      var first = null, bad = 0;
      fields.forEach(function (el) { var m = check(el); show(el, m); if (m) { bad++; if (!first) first = el; } });
      if (consent && !consent.checked) { consentErr(true); bad++; if (!first) first = consent; }
      if (bad) {
        e.preventDefault();
        if (!summary) { summary = el('p', 'flex items-center gap-2 rounded-xl bg-red-50 p-3 text-sm text-red-700 sm:col-span-2'); summary.setAttribute('role', 'alert'); form.insertBefore(summary, form.firstChild.nextSibling); }
        summary.innerHTML = '<i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>'; summary.appendChild(document.createTextNode(msg('Please fix the highlighted fields.')));
        first.scrollIntoView({ behavior: 'smooth', block: 'center' }); setTimeout(function () { first.focus({ preventScroll: true }); }, 350);
        return;
      }
      e.preventDefault();
      if (form.dataset.sent) return;
      form.dataset.sent = '1';
      var label = busyBtn ? busyBtn.innerHTML : '';
      if (busyBtn) { busyBtn.disabled = true; busyBtn.classList.add('opacity-70', 'cursor-wait'); busyBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> ' + T('Sending…'); }
      function reopen(text) {
        delete form.dataset.sent;
        if (busyBtn) { busyBtn.disabled = false; busyBtn.classList.remove('opacity-70', 'cursor-wait'); busyBtn.innerHTML = label; }
        if (text) fail(text);
      }
      function fail(text) {
        if (!summary) { summary = el('p', 'flex items-center gap-2 rounded-xl bg-red-50 p-3 text-sm text-red-700 sm:col-span-2'); summary.setAttribute('role', 'alert'); form.insertBefore(summary, form.firstChild.nextSibling); }
        summary.innerHTML = '<i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>'; summary.appendChild(document.createTextNode(text));
        summary.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
      fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' } })
        .then(function (r) { return r.json().then(function (j) { return { j: j, status: r.status }; }, function () { return { j: null, status: r.status }; }); })
        .then(function (x) {
          if (x.j && x.j.ok) { if (summary) summary.remove(); summary = null; successDialog(form, x.j); form.reset(); fields.forEach(function (f) { f.classList.remove('field-ok'); }); delete form.dataset.sent; if (busyBtn) { busyBtn.disabled = false; busyBtn.classList.remove('opacity-70', 'cursor-wait'); busyBtn.innerHTML = label; } return; }
          if (x.j && x.j.errors) {
            var firstBad = null;
            Object.keys(x.j.errors).forEach(function (k) { var f = form.querySelector('[data-name="' + k + '"]'); if (f) { show(f, x.j.errors[k]); if (!firstBad) firstBad = f; } });
            reopen(x.j.errors._form || msg('Please fix the highlighted fields.'));
            if (firstBad) firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
          }
          reopen(x.status === 419 ? T('Session expired. Refresh the page.') : T('Something went wrong. Please try again.'));
        })
        .catch(function () { reopen(T('Network error. Please try again.')); });
    });
  });

  /* ---- chatbot demo ---- */
  var chatForm = $('#chatForm');
  if (chatForm) {
    var log = $('#chatLog'),
      input = $('#chatInput'),
      chips = $('#chatChips'),
      turns = 0,
      busy = false;
    var steps = $('#btsSteps'),
      btsEmpty = $('#btsEmpty'),
      btsConf = $('#btsConf'),
      btsTime = $('#btsTime');
    var firstLog = log.innerHTML,
      firstChips = chips.innerHTML;
    var sleep = function (ms) {
      return new Promise(function (r) {
        setTimeout(r, ms);
      });
    };
    function clock() {
      return new Date().toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
    }
    function toBottom() {
      log.scrollTo({ top: log.scrollHeight, behavior: 'smooth' });
    }
    function row(me) {
      var r = el('div', 'chat-row flex items-end gap-2' + (me ? ' flex-row-reverse' : ''));
      if (!me) {
        var av = el('span', 'grid h-8 w-8 shrink-0 place-items-center rounded-full bg-brand-600 text-xs text-white');
        av.innerHTML = '<i class="fa-solid fa-robot" aria-hidden="true"></i>';
        r.appendChild(av);
      }
      return r;
    }
    function bubble(text, me) {
      var r = row(me),
        col = el('div', 'max-w-[85%]');
      var b = el(
        'div',
        'rounded-2xl px-4 py-2.5 text-sm ' +
          (me
            ? 'rounded-br-sm bg-brand-600 text-white'
            : 'rounded-bl-sm bg-white text-slate-800 shadow-sm ring-1 ring-slate-200'),
        text
      );
      col.appendChild(b);
      col.appendChild(el('p', 'mt-1 px-1 text-[10px] text-slate-400' + (me ? ' text-right' : ''), clock()));
      r.appendChild(col);
      log.appendChild(r);
      toBottom();
      return { row: r, box: b, col: col };
    }
    function typing() {
      var r = row(false),
        b = el('div', 'flex gap-1 rounded-2xl rounded-bl-sm bg-white px-4 py-3.5 shadow-sm ring-1 ring-slate-200');
      b.innerHTML = '<span class="tdot"></span><span class="tdot"></span><span class="tdot"></span>';
      r.appendChild(b);
      log.appendChild(r);
      toBottom();
      return r;
    }
    function typeOut(node, text) {
      return new Promise(function (done) {
        var i = 0,
          n = Math.max(1, Math.round(text.length / 70));
        node.textContent = '';
        (function tick() {
          i += n;
          node.textContent = text.slice(0, i);
          toBottom();
          if (i < text.length) setTimeout(tick, 14);
          else done();
        })();
      });
    }
    /* behind the scenes panel */
    function btsReset() {
      steps.innerHTML = '';
      btsConf.classList.add('hidden');
      btsTime.classList.add('hidden');
      btsEmpty.classList.add('hidden');
      $('#btsConfBar').style.width = '0';
    }
    function step(icon, title, sub, running) {
      var li = el('li', 'bts-step flex items-start gap-3'),
        ic = el('span', 'grid h-9 w-9 shrink-0 place-items-center rounded-full text-sm');
      var tx = el('div', 'min-w-0'),
        t = el('p', 'text-sm font-semibold text-white', title),
        sb = el('p', 'break-words text-xs text-slate-400', sub || '');
      tx.appendChild(t);
      tx.appendChild(sb);
      li.appendChild(ic);
      li.appendChild(tx);
      steps.appendChild(li);
      var api = {
        set: function (kind, text) {
          var cls = {
            ok: 'bg-emerald-400/15 text-emerald-300',
            warn: 'bg-amber-400/15 text-amber-300',
            run: 'bg-brand-500/20 text-brand-300',
            info: 'bg-sky-400/15 text-sky-300',
          }[kind];
          ic.className = 'grid h-9 w-9 shrink-0 place-items-center rounded-full text-sm ' + cls;
          ic.innerHTML =
            kind === 'run'
              ? '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i>'
              : '<i class="fa-solid ' + icon + '" aria-hidden="true"></i>';
          if (text !== undefined) sb.textContent = text;
        },
      };
      api.set(running ? 'run' : 'ok');
      return api;
    }
    function setChips(list, label) {
      chips.innerHTML = '';
      if (!list.length) return;
      chips.appendChild(
        el('span', 'mr-1 self-center text-xs font-semibold text-slate-400', label || T('You might also ask:'))
      );
      list.forEach(function (c) {
        var b = el(
          'button',
          'rounded-full bg-brand-50 px-3.5 py-1.5 text-sm font-medium text-brand-700 ring-1 ring-brand-100 transition hover:bg-brand-100',
          c.q
        );
        b.type = 'button';
        b.dataset.suggest = c.q;
        if (c.id) b.dataset.faq = c.id;
        chips.appendChild(b);
      });
    }
    /* sandbox booking card (nothing is sent anywhere) */
    function bookingCard(col) {
      var card = el('div', 'mt-2 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200'),
        slot = '';
      var h = el('p', 'text-sm font-semibold text-slate-900');
      h.innerHTML = '<i class="fa-regular fa-calendar-check mr-1 text-brand-600" aria-hidden="true"></i>';
      h.appendChild(document.createTextNode(T('Book a visit (sandbox)')));
      var g = el('div', 'mt-3 grid gap-2 sm:grid-cols-2'),
        nm = el(
          'input',
          'rounded-lg border-0 bg-slate-100 px-3 py-2 text-sm ring-1 ring-transparent focus:bg-white focus:ring-2 focus:ring-brand-600'
        ),
        ph = nm.cloneNode();
      nm.placeholder = T('Your name');
      nm.maxLength = 40;
      ph.placeholder = T('Phone (fake is fine)');
      ph.maxLength = 15;
      g.appendChild(nm);
      g.appendChild(ph);
      var sl = el('div', 'mt-2 flex flex-wrap gap-2');
      ['Today, 5:00 PM', 'Tomorrow, 10:00 AM', 'Tomorrow, 4:00 PM'].forEach(function (x, i) {
        var b = el('button', 'rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-slate-300 transition', T(x));
        b.type = 'button';
        b.addEventListener('click', function () {
          slot = T(x);
          $$('button', sl).forEach(function (o) {
            o.className = 'rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-slate-300 transition';
          });
          b.className =
            'rounded-full bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-brand-600 transition';
        });
        sl.appendChild(b);
        if (i === 0) b.click();
      });
      var ok = el(
        'button',
        'mt-3 w-full rounded-full bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700',
        T('Confirm booking')
      );
      ok.type = 'button';
      var note = el('p', 'mt-2 text-[11px] text-slate-400', T('Sandbox - nothing is sent anywhere.'));
      ok.addEventListener('click', function () {
        var who = nm.value.trim() || T('Guest');
        card.innerHTML = '';
        var d = el('div', 'flex items-center gap-3');
        d.innerHTML =
          '<span class="grid h-10 w-10 place-items-center rounded-full bg-emerald-100 text-emerald-600"><i class="fa-solid fa-check" aria-hidden="true"></i></span>';
        var tx = el('div');
        tx.appendChild(el('p', 'text-sm font-semibold text-slate-900', T('Visit booked (sandbox)')));
        tx.appendChild(el('p', 'text-xs text-slate-500', who + ' · ' + slot));
        d.appendChild(tx);
        card.appendChild(d);
        var a = step('fa-address-card', T('Lead created in CRM (sandbox)'), who + ' · ' + slot, true);
        setTimeout(function () {
          a.set('ok');
        }, 600);
        var b2 = step(
          'fa-brands fa-whatsapp'.replace('fa-brands ', ''),
          T('WhatsApp confirmation queued (sandbox)'),
          T('Sent only after you confirm in a real deployment'),
          true
        );
        setTimeout(function () {
          b2.set('ok');
        }, 1100);
        bubble(
          T('Done!') +
            ' ' +
            who +
            ', ' +
            T('your visit is booked for') +
            ' ' +
            slot +
            '. ' +
            T('A coordinator will confirm by message.'),
          false
        );
        track('demo_booking', { demo: 'chatbot' });
      });
      card.appendChild(h);
      card.appendChild(g);
      card.appendChild(sl);
      card.appendChild(ok);
      card.appendChild(note);
      col.appendChild(card);
    }
    function handoffCard(col) {
      var card = el('div', 'mt-2 flex items-center gap-3 rounded-2xl bg-amber-50 p-3 ring-1 ring-amber-200');
      card.innerHTML =
        '<span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-amber-100 text-amber-700"><i class="fa-solid fa-headset" aria-hidden="true"></i></span>';
      var tx = el(
        'div',
        'flex-1 text-xs text-amber-900',
        T('In a real deployment, a team member would be offered here.')
      );
      card.appendChild(tx);
      var b = el(
        'button',
        'shrink-0 rounded-full bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white',
        T('Talk to a person')
      );
      b.type = 'button';
      b.addEventListener('click', function () {
        b.disabled = true;
        bubble(T('In a real deployment a team member would join this chat now with the full transcript.'), false);
      });
      card.appendChild(b);
      col.appendChild(card);
    }

    function ask(q, faq) {
      q = (q || '').trim();
      if (busy || !q) return;
      busy = true;
      chips.innerHTML = '';
      input.value = '';
      bubble(q, true);
      btsReset();
      step('fa-comment-dots', T('Question received'), '"' + q + '"');
      var s2 = step(
        'fa-magnifying-glass',
        T('Searching the knowledge base'),
        T('Looking through the approved FAQ…'),
        true
      );
      var ty = typing();
      var body = { message: q, first: turns === 0 };
      if (faq) body.faq = +faq;
      Promise.all([postJSON('/api/chat', body), sleep(1000)])
        .then(function (res) {
          var r = res[0];
          ty.remove();
          if (!r.ok) {
            s2.set('warn', r.error || T('Sorry, something went wrong.'));
            bubble(r.error || T('Sorry, something went wrong.'), false);
            return;
          }
          s2.set('ok', T('Checked') + ' ' + (r.kb_total || 10) + ' ' + T('approved answers'));
          var chain = Promise.resolve();
          var src = (r.sources && r.sources[0]) || null;
          if (r.intent === 'greeting' || r.intent === 'thanks' || r.intent === 'bye' || r.intent === 'about') {
            chain = chain
              .then(function () {
                return sleep(300);
              })
              .then(function () {
                step('fa-face-smile', T('Friendly reply'), T('No lookup needed for small talk'));
              });
          } else if (src && !r.handoff) {
            chain = chain
              .then(function () {
                return sleep(350);
              })
              .then(function () {
                step('fa-file-lines', T('Best match found'), src.title + ' (FAQ #' + src.id + ')');
                btsConf.classList.remove('hidden');
                $('#btsConfVal').textContent = (r.confidence || 0) + '%';
                setTimeout(function () {
                  $('#btsConfBar').style.width = (r.confidence || 0) + '%';
                }, 60);
              })
              .then(function () {
                return sleep(350);
              })
              .then(function () {
                step('fa-pen-nib', T('Answer written from that source only'), T('No guessing, no made-up facts'));
              });
          } else {
            chain = chain
              .then(function () {
                return sleep(350);
              })
              .then(function () {
                var w = step(
                  'fa-triangle-exclamation',
                  T('No reliable match'),
                  T('The question is outside the approved FAQ')
                );
                w.set('warn');
              })
              .then(function () {
                return sleep(350);
              })
              .then(function () {
                step('fa-headset', T('Offering a human handoff'), T('Safer than guessing')).set('info');
              });
          }
          chain.then(function () {
            btsTime.textContent = '⏱ ' + (r.ms > 100 ? (r.ms / 1000).toFixed(1) + ' s' : '< 0.1 s');
            btsTime.classList.remove('hidden');
          });
          var m = bubble('', false);
          return typeOut(m.box, r.answer || '').then(function () {
            if (src && !r.handoff) {
              var sc = el(
                'div',
                'mt-2 flex items-center gap-2 rounded-xl bg-brand-50 px-3 py-2 text-xs text-brand-800'
              );
              sc.innerHTML = '<i class="fa-regular fa-file-lines" aria-hidden="true"></i>';
              sc.appendChild(
                el('span', 'min-w-0 break-words', T('Source:') + ' ' + src.title + ' (FAQ #' + src.id + ')')
              );
              m.col.insertBefore(sc, m.col.lastChild);
            }
            if (r.handoff) handoffCard(m.col);
            if (src && src.id === 3 && !r.handoff) bookingCard(m.col);
            setChips(r.followups || []);
            toBottom();
            turns++;
            if (turns === 1) track('demo_start', { demo: 'chatbot' });
            if (turns >= 3) {
              var c = $('#chatCta');
              c.classList.remove('hidden');
              c.classList.add('flex');
              if (turns === 3) track('demo_complete', { demo: 'chatbot' });
            }
          });
        })
        .catch(function () {
          ty.remove();
          bubble(T('Network error. Please try again.'), false);
        })
        .then(function () {
          busy = false;
        });
    }
    chatForm.addEventListener('submit', function (e) {
      e.preventDefault();
      ask(input.value);
    });
    chips.addEventListener('click', function (e) {
      var b = e.target.closest('[data-suggest]');
      if (b) ask(b.dataset.suggest, b.dataset.faq);
    });
    $('#chatReset').addEventListener('click', function () {
      if (busy) return;
      log.innerHTML = firstLog;
      chips.innerHTML = firstChips;
      turns = 0;
      steps.innerHTML = '';
      btsConf.classList.add('hidden');
      btsTime.classList.add('hidden');
      btsEmpty.classList.remove('hidden');
      var c = $('#chatCta');
      c.classList.add('hidden');
      c.classList.remove('flex');
    });
  }

  /* ---- workflow simulator (all client-side, sandbox) ---- */
  var presets = $('#simPresets');
  if (presets) {
    var samples = [
      {
        cat: 'Property enquiry',
        conf: 0.92,
        fields: 'intent: site visit · budget: ~80 lakh · type: 2BHK',
        owner: 'Sales executive (real estate)',
        human: 'Agent reviews summary, confirms visit slot with the buyer.',
        approval: false,
      },
      {
        cat: 'Quotation request (RFQ)',
        conf: 0.88,
        fields: 'item: part A-114 · qty: 200',
        owner: 'Sales manager',
        human: 'Manager reviews AI-drafted quote and approves before it is sent.',
        approval: true,
      },
      {
        cat: 'Complaint / refund',
        conf: 0.61,
        fields: 'sentiment: negative · topic: refund',
        owner: 'Support lead (priority)',
        human: 'Low confidence & sensitive: routed straight to a person. No refund is issued automatically.',
        approval: true,
      },
    ];
    var steps = $('#simSteps');
    var run = function (i) {
      var s = samples[i];
      ['cat', 'fields', 'owner', 'human'].forEach(function (k) {
        s['_' + k] = T(s[k]);
      });
      steps.innerHTML = '';
      $('#simCta').classList.add('hidden');
      var seq = [
        [T('1. Enquiry received'), T('Arrives via website form / WhatsApp (sandbox message).')],
        [
          T('2. AI classification'),
          T('Category:') + ' ' + s._cat + ' · ' + T('confidence') + ' ' + Math.round(s.conf * 100) + '% · ' + s._fields,
        ],
        [
          T('3. Validation'),
          s.conf < 0.7
            ? T('Confidence below threshold → flagged for human review.')
            : T('Fields validated against schema; duplicates checked.'),
        ],
        [T('4. CRM record'), T('Lead created with source, consent and summary. Owner:') + ' ' + s._owner + '.'],
        [
          s.approval ? T('5. Approval step') : T('5. Notification'),
          s.approval
            ? T('A person must approve before anything is sent to the customer.')
            : T('Owner notified with an SLA timer.'),
        ],
        [T('6. Human follow-up'), s._human],
      ];
      track('demo_start', { demo: 'simulator' });
      seq.forEach(function (x, n) {
        setTimeout(function () {
          var li = el('li', 'rounded-xl border border-slate-200 p-4');
          li.appendChild(el('p', 'font-semibold text-slate-900', x[0]));
          li.appendChild(el('p', 'text-sm', x[1]));
          steps.appendChild(li);
          if (n === seq.length - 1) {
            $('#simCta').classList.remove('hidden');
            track('demo_complete', { demo: 'simulator' });
          }
        }, n * 600);
      });
    };
    $$('[data-sim]', presets).forEach(function (b) {
      b.addEventListener('click', function () {
        run(+b.dataset.sim);
      });
    });
  }

  /* ---- AI Business Assessment ---- */
  var assess = $('#assess');
  if (assess) {
    var qs = JSON.parse(assess.dataset.questions),
      form = $('#assessForm'),
      answers = {},
      rendered = false;
    function val(id) {
      return answers[id];
    }
    function visible(q) {
      if (!q.showIf) return true;
      return q.showIf.some(function (c) {
        var v = val(c[0]);
        return Array.isArray(v) && v.indexOf(c[1]) > -1;
      });
    }
    function draw() {
      form.innerHTML = '';
      qs.forEach(function (q) {
        if (!visible(q)) return;
        var fs = el('fieldset', 'rounded-2xl border border-slate-200 p-5'),
          lg = el('legend', 'px-2 font-semibold text-slate-900', q.q);
        fs.appendChild(lg);
        Object.keys(q.options).forEach(function (k) {
          var lab = el('label', 'mt-2 flex items-center gap-3 text-sm'),
            inp = document.createElement('input');
          inp.type = q.type === 'multi' ? 'checkbox' : 'radio';
          inp.name = q.id;
          inp.value = k;
          inp.className = 'h-4 w-4 border-slate-300 text-brand-600';
          var cur = val(q.id);
          inp.checked = q.type === 'multi' ? (cur || []).indexOf(k) > -1 : cur === k;
          inp.addEventListener('change', function () {
            if (!rendered) {
              rendered = true;
              track('demo_start', { demo: 'assessment' });
            }
            if (q.type === 'multi') {
              var a = answers[q.id] || [];
              var i = a.indexOf(k);
              if (inp.checked && i < 0) a.push(k);
              if (!inp.checked && i > -1) a.splice(i, 1);
              answers[q.id] = a;
            } else answers[q.id] = k;
            draw();
          });
          lab.appendChild(inp);
          lab.appendChild(el('span', '', q.options[k]));
          fs.appendChild(lab);
        });
        form.appendChild(fs);
      });
    }
    draw();
    $('#assessGo').addEventListener('click', function () {
      var btn = this;
      btn.disabled = true;
      var send = {};
      qs.forEach(function (q) {
        if (visible(q)) send[q.id] = answers[q.id] || (q.type === 'multi' ? [] : '');
      });
      postJSON('/api/assessment', { answers: send }).then(function (r) {
        btn.disabled = false;
        if (!r.ok) {
          alert(r.error || T('Something went wrong.'));
          return;
        }
        showReport(r.report, r.answers);
      });
    });
    function showReport(rep, ans) {
      var box = $('#assessResult');
      box.innerHTML = '';
      box.classList.remove('hidden');
      box.appendChild(el('h2', 'text-2xl font-bold text-slate-900', T('Your preliminary suggestion')));
      box.appendChild(el('p', 'mt-1 text-sm italic text-slate-500', rep.disclaimer));
      rep.recommendations.forEach(function (r, i) {
        var c = el('div', 'mt-4 rounded-2xl border border-slate-200 p-5');
        c.appendChild(el('p', 'text-xs font-bold text-brand-600', T('SUGGESTION') + ' ' + (i + 1) + ' · ' + r.status));
        var h = el('a', 'mt-1 block text-lg font-semibold text-slate-900 hover:text-brand-700', r.name);
        h.href = base + '/' + r.slug + '/';
        c.appendChild(h);
        c.appendChild(el('p', 'mt-1 text-sm', r.why));
        c.appendChild(el('p', 'mt-3 rounded-lg bg-slate-50 p-3 text-sm', T('Example workflow:') + ' ' + r.flow));
        box.appendChild(c);
      });
      if (rep.notes.length) {
        var ul = el('ul', 'mt-4 list-disc space-y-1 pl-5 text-sm');
        rep.notes.forEach(function (n) {
          ul.appendChild(el('li', '', n));
        });
        box.appendChild(ul);
      }
      var lf = el('form', 'mt-8 grid gap-4 rounded-2xl bg-brand-50 p-5 ring-1 ring-brand-200 sm:grid-cols-2');
      lf.innerHTML =
        '<h3 class="font-semibold text-slate-900 sm:col-span-2">' +
        T('Want to talk it through? Request a consultation') +
        '</h3>' +
        [
          'name:' + T('Your name'),
          'business:' + T('Business name'),
          'email:' + T('Work email'),
          'phone:' + T('Phone / WhatsApp (optional)'),
        ]
          .map(function (p) {
            var a = p.split(':');
            return (
              '<label class="text-sm font-medium">' +
              a[1] +
              '<input name="' +
              a[0] +
              '" type="' +
              (a[0] === 'email' ? 'email' : 'text') +
              '" class="mt-1 block w-full rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300"></label>'
            );
          })
          .join('') +
        '<label class="flex items-start gap-2 text-sm sm:col-span-2"><input type="checkbox" name="consent" class="mt-1"><span>' +
        T(
          'I agree to be contacted about this assessment and to the processing of my details as described in the Privacy Policy. I can withdraw consent at any time.'
        ) +
        '</span></label>' +
        '<p class="hidden text-sm text-red-600 sm:col-span-2" id="assessErr" role="alert"></p>' +
        '<div class="sm:col-span-2"><button class="rounded-lg bg-brand-600 px-5 py-3 font-semibold text-white hover:bg-brand-700">' +
        T('Request consultation') +
        '</button></div>';
      lf.addEventListener('submit', function (e) {
        e.preventDefault();
        var d = {
          answers: ans,
          consent: lf.consent.checked ? '1' : '',
          name: lf.name.value,
          business: lf.business.value,
          email: lf.email.value,
          phone: lf.phone.value,
        };
        postJSON('/api/assessment-lead', d).then(function (r) {
          var er = $('#assessErr', lf);
          if (r.ok) {
            lf.innerHTML =
              '<p class="sm:col-span-2 font-semibold text-green-700">' +
              T('Thank you - we will be in touch within one business day.') +
              '</p>';
            return;
          }
          er.classList.remove('hidden');
          er.textContent =
            Object.keys(r.errors || {})
              .map(function (k) {
                return r.errors[k];
              })
              .join(' ') || T('Could not submit.');
        });
      });
      box.appendChild(lf);
      box.scrollIntoView({ behavior: 'smooth' });
      track('demo_complete', { demo: 'assessment' });
    }
  }
})();
