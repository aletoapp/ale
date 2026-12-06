<?php
namespace AEC;
/** @var array $page */
$s = site();
$page += [
    'title' => 'Augusto & Costa – Advogados | Advocacia em Serra, ES',
    'description' => 'Advocacia em Serra (ES) com equipe multidisciplinar: Civil, Previdenciário, Penal, Trabalho, Família e Consumidor. Atendimento por WhatsApp.',
    'path' => '/',
    'noindex' => false,
    'schema' => false,
    'body_class' => '',
];
$canonical = abs_url($page['path'] === '/' ? '' : $page['path']);
$canonical = rtrim($canonical, '/') . ($page['path'] === '/' ? '/' : '');
$n = nonce();
?><!doctype html>
<html lang="pt-BR" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['description']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="robots" content="<?= $page['noindex'] ? 'noindex, follow' : 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1' ?>">
<meta name="theme-color" content="#070A12">
<meta name="color-scheme" content="dark light">
<meta name="author" content="<?= e($s['legal_name']) ?>">
<meta name="format-detection" content="telephone=no">
<?php if ($s['gsc_token']): ?><meta name="google-site-verification" content="<?= e($s['gsc_token']) ?>">
<?php endif; ?>

<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="<?= e($s['legal_name']) ?>">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e(abs_url('assets/img/og-cover.png')) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Augusto & Costa – Advogados: o exercício da lei em favor dos seus direitos">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($page['title']) ?>">
<meta name="twitter:description" content="<?= e($page['description']) ?>">
<meta name="twitter:image" content="<?= e(abs_url('assets/img/og-cover.png')) ?>">

<meta name="geo.region" content="BR-ES">
<meta name="geo.placename" content="Serra">

<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/assets/img/favicon-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="alternate" type="text/plain" href="/llms.txt" title="llms.txt">

<link rel="preload" href="/assets/fonts/instrument-serif-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/geist-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('css/main.css') ?>">

<?php if ($page['schema']): ?>
<script type="application/ld+json" nonce="<?= $n ?>">
<?= Schema::json() ?>

</script>
<?php endif; ?>
<script nonce="<?= $n ?>">document.documentElement.classList.add('js')</script>
</head>
<body class="<?= e($page['body_class']) ?>">
<?php require __DIR__ . '/_icons.php'; ?>
<a class="skip" href="#conteudo">Pular para o conteúdo</a>
<div class="progress" aria-hidden="true"><i></i></div>

<header class="site-header" data-header>
  <div class="wrap bar">
    <a class="brand" href="/" aria-label="Augusto &amp; Costa Advogados — início">
      <span class="brand__name">Augusto <em>&amp;</em> Costa</span>
      <span class="brand__sub"><i></i>Advogados<i></i></span>
    </a>
    <nav class="nav" aria-label="Principal">
      <a href="/#areas">Áreas de atuação</a>
      <a href="/#diferenciais">Escritório</a>
      <a href="/#metodo">Método</a>
      <a href="/#faq">Dúvidas</a>
      <a href="/#contato">Contato</a>
    </nav>
    <a class="btn btn--sm btn--gold header-cta" href="<?= e(wa(0, wa_default_text())) ?>" target="_blank" rel="noopener" data-track="whatsapp_header">
      <svg class="ico" aria-hidden="true"><use href="#i-wa"/></svg><span>WhatsApp</span>
    </a>
    <button class="menu-btn" type="button" aria-label="Abrir menu" aria-expanded="false" aria-controls="drawer" data-menu><i></i><i></i></button>
  </div>
</header>

<div class="drawer" id="drawer" hidden>
  <nav aria-label="Menu móvel">
    <a href="/#areas">Áreas de atuação</a>
    <a href="/#diferenciais">Escritório</a>
    <a href="/#metodo">Método</a>
    <a href="/#faq">Dúvidas</a>
    <a href="/#contato">Contato</a>
  </nav>
  <a class="btn btn--gold btn--block" href="<?= e(wa(0, wa_default_text())) ?>" target="_blank" rel="noopener"><svg class="ico" aria-hidden="true"><use href="#i-wa"/></svg>Falar pelo WhatsApp</a>
</div>
