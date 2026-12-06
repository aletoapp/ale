<?php
namespace AEC;
view('_head', ['page' => [
    'title' => 'Página não encontrada | Augusto & Costa – Advogados',
    'description' => 'A página procurada não foi encontrada.',
    'path' => '/404',
    'noindex' => true,
    'body_class' => 'legal-page',
]]);
?>
<main id="conteudo" class="legal legal--center">
  <div class="wrap wrap--narrow">
    <p class="kicker"><span>404</span>Página não encontrada</p>
    <h1 class="title">Este caminho <em>não existe.</em></h1>
    <p>O endereço pode ter mudado ou estar digitado de forma incorreta. Volte ao início ou fale com a equipe.</p>
    <p class="legal__actions">
      <a class="btn btn--gold btn--lg" href="/">Ir para o início</a>
      <a class="btn btn--line btn--lg" href="<?= e(wa(0, wa_default_text())) ?>" target="_blank" rel="noopener">Falar pelo WhatsApp</a>
    </p>
  </div>
</main>
<?php view('_foot'); ?>
