<?php
namespace AEC;
$s = site();
view('_head', ['page' => [
    'title' => 'Contato recebido | Augusto & Costa – Advogados',
    'description' => 'Recebemos o seu contato.',
    'path' => '/obrigado',
    'noindex' => true,
    'body_class' => 'legal-page',
]]);
?>
<main id="conteudo" class="legal legal--center">
  <div class="wrap wrap--narrow">
    <p class="kicker"><span>✓</span>Contato recebido</p>
    <h1 class="title">Obrigado. <em>Já vamos olhar o seu caso.</em></h1>
    <p>A equipe retorna pelos dados informados. Para ganhar tempo, você pode continuar a conversa agora pelo WhatsApp.</p>
    <p class="legal__actions">
      <a class="btn btn--gold btn--lg" href="<?= e(wa(0, wa_default_text())) ?>" target="_blank" rel="noopener"><svg class="ico" aria-hidden="true"><use href="#i-wa"/></svg>Continuar no WhatsApp</a>
      <a class="btn btn--line btn--lg" href="/">Voltar ao site</a>
    </p>
  </div>
</main>
<?php view('_foot'); ?>
