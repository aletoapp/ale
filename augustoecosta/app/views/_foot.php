<?php
namespace AEC;
$s = site();
$a = $s['address'];
$n = nonce();
$cfg = ['ga4' => $s['ga4'], 'pixel' => $s['meta_pixel']];
$hasTrackers = $s['ga4'] !== '' || $s['meta_pixel'] !== '';
?>
<footer class="footer">
  <div class="wrap">
    <div class="footer__top">
      <div class="footer__brand">
        <span class="brand__name brand__name--lg">Augusto <em>&amp;</em> Costa</span>
        <span class="brand__sub"><i></i>Advogados<i></i></span>
        <p><?= e($s['tagline']) ?>.</p>
      </div>
      <nav class="footer__col" aria-label="Rodapé — navegação">
        <h2>Navegação</h2>
        <a href="/#areas">Áreas de atuação</a>
        <a href="/#diferenciais">Escritório</a>
        <a href="/#metodo">Método</a>
        <a href="/#faq">Dúvidas frequentes</a>
        <a href="/privacidade">Política de privacidade</a>
      </nav>
      <div class="footer__col">
        <h2>Contato</h2>
        <?php foreach ($s['phones'] as $pi => $p): ?>
          <a href="<?= e(wa($pi)) ?>" target="_blank" rel="noopener"><?= e($p['display']) ?></a>
        <?php endforeach; ?>
        <a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a>
        <a href="<?= e($s['instagram']) ?>" target="_blank" rel="noopener me">Instagram</a>
      </div>
      <address class="footer__col">
        <h2>Escritório</h2>
        <span><?= e($a['street']) ?></span>
        <span><?= e($a['district']) ?> · <?= e($a['city']) ?>/<?= e($a['state']) ?></span>
        <span>CEP <?= e($a['zip']) ?></span>
        <a href="<?= e($s['maps_url']) ?>" target="_blank" rel="noopener">Como chegar →</a>
      </address>
    </div>
    <div class="footer__legal">
      <p>Este site tem caráter exclusivamente informativo. Não constitui oferta de serviços, captação de clientela nem promessa de resultado, em conformidade com o Código de Ética e Disciplina da OAB e o Provimento nº 205/2021 do Conselho Federal da OAB. O sigilo profissional é dever inegociável.</p>
      <p>
        <?php if ($s['oab_sociedade']): ?><?= e($s['oab_sociedade']) ?> · <?php endif; ?>
        © <?= date('Y') ?> <?= e($s['legal_name']) ?>. Todos os direitos reservados.
      </p>
    </div>
  </div>
</footer>

<!-- Atalhos de contato -->
<div class="fab" data-fab>
  <div class="fab__menu" id="fab-menu" popover>
    <p>Falar com a equipe</p>
    <?php foreach ($s['phones'] as $i => $p): ?>
      <a href="<?= e(wa($i, wa_default_text())) ?>" target="_blank" rel="noopener" data-track="whatsapp_fab_<?= $i + 1 ?>">
        <svg class="ico" aria-hidden="true"><use href="#i-wa"/></svg>
        <span><b>WhatsApp</b><?= e($p['display']) ?></span>
      </a>
    <?php endforeach; ?>
    <a href="tel:<?= e($s['phones'][0]['tel']) ?>" data-track="phone_fab">
      <svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg>
      <span><b>Ligar</b><?= e($s['phones'][0]['display']) ?></span>
    </a>
  </div>
  <button class="fab__btn" type="button" popovertarget="fab-menu" aria-label="Abrir atalhos de contato">
    <svg class="ico" aria-hidden="true"><use href="#i-wa"/></svg><span>Falar agora</span>
  </button>
</div>

<?php if ($hasTrackers): ?>
<div class="consent" role="dialog" aria-modal="false" aria-labelledby="consent-t" data-consent hidden>
  <h2 id="consent-t">Sua privacidade</h2>
  <p>Usamos cookies de medição para entender como o site é utilizado e melhorar o atendimento. Você decide. Detalhes na <a href="/privacidade#cookies">política de privacidade</a>.</p>
  <div class="consent__actions">
    <button type="button" class="btn btn--ghost btn--sm" data-consent-deny>Recusar</button>
    <button type="button" class="btn btn--gold btn--sm" data-consent-accept>Aceitar</button>
  </div>
</div>
<?php endif; ?>

<script type="application/json" id="aec-config"><?= json_encode($cfg, JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="<?= asset('js/lenis.min.js') ?>" defer></script>
<script type="module" src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
