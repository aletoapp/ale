/* ════════════════════════════════════════════════════════════════
   Augusto & Costa — app.js (ES module, sem dependências além do Lenis)
   Progressive enhancement: o site funciona 100% sem este arquivo.
   ════════════════════════════════════════════════════════════════ */

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;
const safe = (fn) => { try { return fn(); } catch { return null; } };
const store = {
  get: (k) => safe(() => localStorage.getItem(k)),
  set: (k, v) => safe(() => localStorage.setItem(k, v)),
  sget: (k) => safe(() => sessionStorage.getItem(k)),
  sset: (k, v) => safe(() => sessionStorage.setItem(k, v)),
};
const config = safe(() => JSON.parse($('#aec-config')?.textContent || '{}')) || {};
const root = document.documentElement;

/* ───────────── Rolagem suave (Lenis) ───────────── */
let lenis = null;
if (!reduced && window.Lenis) {
  lenis = new window.Lenis({ duration: 1.15, easing: (t) => 1 - Math.pow(1 - t, 4), smoothWheel: true });
  const raf = (t) => { lenis.raf(t); requestAnimationFrame(raf); };
  requestAnimationFrame(raf);
}
const headerH = () => parseFloat(getComputedStyle(root).getPropertyValue('--header-h')) * 16 || 76;
const scrollToEl = (el) => {
  if (!el) return;
  if (lenis) lenis.scrollTo(el, { offset: -(headerH() + 8), duration: 1.4 });
  else el.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
};

/* ───────────── Âncoras (home) ───────────── */
const isHome = document.body.classList.contains('home');
$$('a[href*="#"]').forEach((a) => {
  a.addEventListener('click', (e) => {
    const url = new URL(a.href, location.href);
    if (url.pathname !== location.pathname || !url.hash || url.origin !== location.origin) return;
    const target = $(url.hash);
    if (!target) return;
    e.preventDefault();
    closeMenu();
    scrollToEl(target);
    history.pushState(null, '', url.hash);
  });
});

/* ───────────── Cabeçalho + progresso ───────────── */
const header = $('[data-header]');
const progress = $('.progress i');
const fab = $('[data-fab]');
const hero = $('[data-hero]');
let heroBottom = hero ? hero.offsetHeight * 0.7 : 600;
const onScroll = () => {
  const y = window.scrollY;
  header?.classList.toggle('is-scrolled', y > 24);
  const max = document.documentElement.scrollHeight - innerHeight;
  progress?.style.setProperty('--p', max > 0 ? Math.min(1, y / max).toFixed(4) : 0);
  fab?.classList.toggle('is-visible', y > heroBottom);
};
addEventListener('scroll', onScroll, { passive: true });
addEventListener('resize', () => { heroBottom = hero ? hero.offsetHeight * 0.7 : 600; onScroll(); });
onScroll();
if (!isHome) fab?.classList.add('is-visible');

/* ───────────── Menu móvel ───────────── */
const menuBtn = $('[data-menu]');
const drawer = $('#drawer');
function closeMenu() {
  if (!drawer || drawer.hidden) return;
  drawer.hidden = true;
  menuBtn?.setAttribute('aria-expanded', 'false');
  menuBtn?.setAttribute('aria-label', 'Abrir menu');
  lenis?.start();
}
menuBtn?.addEventListener('click', () => {
  const open = drawer.hidden;
  drawer.hidden = !open;
  menuBtn.setAttribute('aria-expanded', String(open));
  menuBtn.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
  open ? lenis?.stop() : lenis?.start();
});
addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMenu(); });

/* ───────────── Entrada + revelação ───────────── */
const ready = () => requestAnimationFrame(() => requestAnimationFrame(() => root.classList.add('is-ready')));
(document.fonts?.ready ?? Promise.resolve()).then(ready);
setTimeout(ready, 1200); // rede de segurança

if ('IntersectionObserver' in window) {
  const io = new IntersectionObserver((entries) => {
    entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
  $$('.reveal').forEach((el) => io.observe(el));
} else {
  $$('.reveal').forEach((el) => el.classList.add('is-in'));
}

/* ───────────── Herói: brilho que segue o cursor, tilt e botões magnéticos ───────────── */
if (hero && finePointer && !reduced) {
  hero.addEventListener('pointermove', (e) => {
    const r = hero.getBoundingClientRect();
    hero.style.setProperty('--mx', `${((e.clientX - r.left) / r.width * 100).toFixed(1)}%`);
    hero.style.setProperty('--my', `${((e.clientY - r.top) / r.height * 100).toFixed(1)}%`);
  }, { passive: true });

  const tilt = $('[data-tilt]');
  const art = $('.hero__art');
  if (tilt && art) {
    art.addEventListener('pointermove', (e) => {
      const r = art.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      tilt.style.transform = `perspective(700px) rotateY(${(x * 8).toFixed(2)}deg) rotateX(${(-y * 8).toFixed(2)}deg)`;
    }, { passive: true });
    art.addEventListener('pointerleave', () => { tilt.style.transform = ''; });
  }

  $$('[data-magnetic]').forEach((b) => {
    b.addEventListener('pointermove', (e) => {
      const r = b.getBoundingClientRect();
      const x = (e.clientX - (r.left + r.width / 2)) * 0.18;
      const y = (e.clientY - (r.top + r.height / 2)) * 0.28;
      b.style.transform = `translate(${x.toFixed(1)}px, ${y.toFixed(1)}px)`;
    });
    b.addEventListener('pointerleave', () => { b.style.transform = ''; });
  });
}

/* ───────────── FAB: fallback sem Popover API ───────────── */
if (fab && !('popover' in HTMLElement.prototype)) {
  const btn = $('.fab__btn', fab);
  const first = $('.fab__menu a', fab);
  btn?.addEventListener('click', () => first && window.open(first.href, '_blank', 'noopener'));
  $('.fab__menu', fab)?.setAttribute('hidden', '');
}

/* ───────────── Triagem → mensagem de WhatsApp ───────────── */
const triage = $('[data-triage]');
if (triage) {
  triage.addEventListener('submit', (e) => e.preventDefault());
  const hint = $('[data-triage-hint]', triage);
  const ready$ = $('[data-triage-ready]', triage);
  const msgEl = $('[data-triage-msg]', triage);
  const wa = $('[data-triage-wa]', triage);
  const formLink = $('[data-triage-form]', triage);
  const waNumber = (new URL($('a[href^="https://wa.me/"]')?.href || 'https://wa.me/5527997025053')).pathname.slice(1);

  const buildMessage = () => {
    const area = triage.querySelector('input[name=area]:checked');
    const urg = triage.querySelector('input[name=urgencia]:checked');
    if (!area || !urg) return null;
    const parts = ['Olá! Encontrei o site da Augusto & Costa.'];
    parts.push(area.dataset.label ? `Preciso de orientação em ${area.dataset.label}.` : 'Ainda não sei qual é a área do meu caso e gostaria de ajuda para entender.');
    parts.push(`${urg.dataset.label}.`);
    parts.push('Podemos conversar?');
    return { text: parts.join(' '), area: area.value, urg: urg.value };
  };
  triage.addEventListener('change', () => {
    const m = buildMessage();
    if (!m) return;
    hint.hidden = true;
    ready$.hidden = false;
    msgEl.textContent = m.text;
    wa.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(m.text)}`;
    formLink.dataset.area = m.area;
    formLink.dataset.urg = m.urg;
  });
  formLink?.addEventListener('click', () => {
    const f = $('#form-contato');
    if (!f) return;
    if (formLink.dataset.area) f.elements.area.value = formLink.dataset.area;
    if (formLink.dataset.urg) f.elements.urgencia.value = formLink.dataset.urg;
  });
}

// "Preferir ser contatado" dentro de cada área
$$('[data-pick-area]').forEach((b) => b.addEventListener('click', () => {
  const f = $('#form-contato');
  if (f) f.elements.area.value = b.dataset.pickArea;
  scrollToEl($('#contato'));
  setTimeout(() => $('#f-nome')?.focus({ preventScroll: true }), 900);
}));

/* ───────────── Formulário de contato ───────────── */
const form = $('[data-lead-form]');
if (form) {
  const status = $('[data-status]', form);
  const submit = $('[data-submit]', form);
  const tel = form.elements.telefone;

  // máscara de telefone BR
  tel?.addEventListener('input', () => {
    let d = tel.value.replace(/\D/g, '').slice(0, 11);
    if (d.length > 6) d = d.replace(/^(\d{2})(\d{4,5})(\d{0,4}).*/, '($1) $2-$3');
    else if (d.length > 2) d = d.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
    tel.value = d.replace(/-$/, '');
  });

  // UTMs persistentes na sessão
  const utm = safe(() => JSON.parse(store.sget('aec_utm') || '{}')) || {};
  const qs = new URLSearchParams(location.search);
  ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'].forEach((k) => { if (qs.get(k)) utm[k] = qs.get(k); });
  store.sset('aec_utm', JSON.stringify(utm));

  const setErr = (name, msg) => {
    const el = $(`[data-err="${name}"]`, form);
    if (el) el.textContent = msg || '';
    form.elements[name]?.closest('.field')?.classList.toggle('is-invalid', !!msg);
    form.elements[name]?.setAttribute('aria-invalid', msg ? 'true' : 'false');
  };
  const clientValidate = () => {
    let ok = true;
    const nome = form.elements.nome.value.trim();
    const digits = form.elements.telefone.value.replace(/\D/g, '');
    const mail = form.elements.email.value.trim();
    setErr('nome', nome.length < 3 ? 'Informe seu nome.' : '');
    setErr('telefone', !/^[1-9]{2}9?\d{8}$/.test(digits) ? 'Informe um WhatsApp válido com DDD.' : '');
    setErr('email', mail && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail) ? 'E-mail inválido.' : '');
    setErr('consent', form.elements.consent.checked ? '' : 'É necessário autorizar o contato para continuar.');
    ['nome', 'telefone', 'email', 'consent'].forEach((n) => { if ($(`[data-err="${n}"]`, form)?.textContent) ok = false; });
    return ok;
  };
  ['nome', 'telefone', 'email'].forEach((n) => form.elements[n]?.addEventListener('blur', clientValidate));

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    status.className = 'form__status';
    status.textContent = '';
    if (!clientValidate()) {
      status.classList.add('is-err');
      status.textContent = 'Confira os campos destacados.';
      form.querySelector('.is-invalid input, .is-invalid textarea')?.focus();
      return;
    }
    submit.setAttribute('aria-busy', 'true');
    const body = Object.fromEntries(new FormData(form).entries());
    body.consent = form.elements.consent.checked ? 1 : 0;
    Object.assign(body, utm);
    try {
      const res = await fetch(form.action, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify(body) });
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.ok) {
        status.classList.add('is-ok');
        status.innerHTML = '';
        status.append('Recebemos o seu contato. A equipe retorna em breve. Para ganhar tempo, ');
        const a = Object.assign(document.createElement('a'), { href: data.wa_url || '#', target: '_blank', rel: 'noopener', textContent: 'continue pelo WhatsApp' });
        status.append(a, '.');
        track('generate_lead', { method: 'form' }, 'Lead');
        form.reset();
        $$('.field', form).forEach((f) => f.classList.remove('is-invalid'));
      } else {
        if (data.errors) Object.entries(data.errors).forEach(([k, v]) => setErr(k, v));
        status.classList.add('is-err');
        status.textContent = data.error || 'Não foi possível enviar agora. Tente pelo WhatsApp.';
      }
    } catch {
      status.classList.add('is-err');
      status.textContent = 'Sem conexão no momento. Você pode falar direto pelo WhatsApp.';
    } finally {
      submit.removeAttribute('aria-busy');
    }
  });
}

/* ───────────── Medição com consentimento (LGPD · Consent Mode v2) ───────────── */
const hasTrackers = !!(config.ga4 || config.pixel);
let trackersLoaded = false;
function loadTrackers() {
  if (trackersLoaded) return;
  trackersLoaded = true;
  if (config.ga4) {
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    gtag('consent', 'default', { ad_storage: 'granted', analytics_storage: 'granted', ad_user_data: 'granted', ad_personalization: 'granted' });
    gtag('js', new Date());
    gtag('config', config.ga4, { anonymize_ip: true });
    const s = Object.assign(document.createElement('script'), { async: true, src: `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(config.ga4)}` });
    document.head.append(s);
  }
  if (config.pixel) {
    /* eslint-disable */
    !function (f, b, e, v, n, t, s) { if (f.fbq) return; n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); }; if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0'; n.queue = []; t = b.createElement(e); t.async = !0; t.src = v; s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t, s); }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
    /* eslint-enable */
    fbq('init', config.pixel);
    fbq('track', 'PageView');
  }
}
function track(name, params = {}, fbEvent) {
  if (!trackersLoaded) return;
  if (window.gtag) gtag('event', name, params);
  if (window.fbq && fbEvent) fbq('track', fbEvent, params);
}
if (hasTrackers) {
  const banner = $('[data-consent]');
  const choice = store.get('aec_consent');
  if (choice === 'granted') loadTrackers();
  else if (!choice && banner) {
    setTimeout(() => { banner.hidden = false; }, 1600);
    $('[data-consent-accept]', banner)?.addEventListener('click', () => { store.set('aec_consent', 'granted'); banner.hidden = true; loadTrackers(); });
    $('[data-consent-deny]', banner)?.addEventListener('click', () => { store.set('aec_consent', 'denied'); banner.hidden = true; });
  }
}
// Cliques rastreáveis (só disparam se houve consentimento)
document.addEventListener('click', (e) => {
  const el = e.target.closest('[data-track]');
  if (!el) return;
  const name = el.dataset.track;
  const isWa = name.startsWith('whatsapp');
  track(isWa ? 'click_whatsapp' : `click_${name}`, { location: name }, isWa ? 'Contact' : undefined);
});
