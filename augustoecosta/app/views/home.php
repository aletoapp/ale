<?php
namespace AEC;

$s = site();
$areas = areas();
$faq = faq();
$a = $s['address'];
$rating = $s['rating'];
$ratingTxt = str_replace('.', ',', $rating['value']);

view('_head', ['page' => [
    'title' => 'Augusto & Costa – Advogados | Advocacia em Serra, ES',
    'description' => 'Advocacia em Serra (ES) com equipe multidisciplinar: Civil, Previdenciário, Penal, Trabalho, Família e Consumidor. Fale pelo WhatsApp.',
    'path' => '/',
    'schema' => true,
    'body_class' => 'home',
]]);
?>

<main id="conteudo">

  <!-- ═════════ HERO ═════════ -->
  <section class="hero" aria-labelledby="h1" data-hero>
    <div class="hero__glow" aria-hidden="true" data-glow></div>
    <div class="hero__grid" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
    <div class="grain" aria-hidden="true"></div>

    <div class="wrap hero__inner">
      <div class="hero__copy">
        <p class="eyebrow reveal"><span class="eyebrow__dot"></span>Advocacia · Serra, Espírito Santo</p>

        <h1 id="h1" class="display">
          <span class="line"><span class="w" style="--i:0">O</span> <span class="w" style="--i:1">exercício</span> <span class="w" style="--i:2">da</span> <span class="w" style="--i:3">lei</span></span>
          <span class="line"><span class="w" style="--i:4">em</span> <span class="w" style="--i:5">favor</span> <span class="w" style="--i:6">dos</span></span>
          <span class="line"><em class="w gold" style="--i:7">seus</em> <em class="w gold" style="--i:8">direitos.</em></span>
        </h1>

        <p class="lead reveal" style="--d:.55s">
          Quando o assunto é sério, você merece clareza, não juridiquês. Uma equipe multidisciplinar analisa o seu caso por todos os ângulos e mostra, em linguagem direta, qual é o próximo passo.
        </p>

        <div class="hero__cta reveal" style="--d:.7s">
          <a class="btn btn--gold btn--lg" href="<?= e(wa(0, wa_default_text())) ?>" target="_blank" rel="noopener" data-track="whatsapp_hero" data-magnetic>
            <svg class="ico" aria-hidden="true"><use href="#i-wa"/></svg>Falar sobre o meu caso
          </a>
          <a class="btn btn--line btn--lg" href="#areas">
            Ver áreas de atuação<svg class="ico" aria-hidden="true"><use href="#i-down"/></svg>
          </a>
        </div>

        <p class="hero__note reveal" style="--d:.8s">
          <svg class="ico" aria-hidden="true"><use href="#i-lock"/></svg>
          Sigilo profissional em todo contato. Atendimento por WhatsApp e telefone.
        </p>
      </div>

      <div class="hero__art reveal" style="--d:.3s" aria-hidden="true">
        <svg class="arch" viewBox="0 0 520 660" fill="none" role="presentation">
          <g class="arch__lines" stroke="currentColor" stroke-linecap="round">
            <path pathLength="1" d="M40 640V270a220 220 0 0 1 440 0v370" />
            <path pathLength="1" d="M88 640V274a172 172 0 0 1 344 0v366" style="--o:.7" />
            <path pathLength="1" d="M136 640V278a124 124 0 0 1 248 0v362" style="--o:.5" />
            <path pathLength="1" d="M184 640V282a76 76 0 0 1 152 0v358" style="--o:.35" />
            <path pathLength="1" d="M20 640h480M4 654h512M20 668h480" style="--o:.5" />
            <path pathLength="1" d="M260 36v78" style="--o:.6" />
          </g>
          <circle class="arch__dot" cx="260" cy="30" r="5" fill="currentColor" />
          <circle class="arch__ring" cx="260" cy="288" r="34" stroke="currentColor" stroke-dasharray="2 6" />
        </svg>
        <span class="arch__sect">§</span>

        <div class="proof-card" data-tilt>
          <div class="proof-card__stars" aria-hidden="true">
            <?php for ($i = 0; $i < 5; $i++): ?><svg class="ico"><use href="#i-star"/></svg><?php endfor; ?>
          </div>
          <strong><?= e($ratingTxt) ?> <small>de 5,0</small></strong>
          <span><?= (int)$rating['count'] ?> avaliações públicas de clientes no Google</span>
        </div>
      </div>
    </div>

    <ul class="wrap hero__facts" role="list">
      <li><b>06</b><span>áreas do Direito, em uma só equipe</span></li>
      <li><b>PF · PJ</b><span>pessoas físicas e empresas</span></li>
      <li><b>Judicial</b><span>e extrajudicial, em diversas instâncias</span></li>
    </ul>

    <a class="scroll-cue" href="#areas" aria-label="Rolar para as áreas de atuação"><i></i></a>
  </section>

  <!-- ═════════ FAIXA ═════════ -->
  <div class="marquee" aria-hidden="true">
    <div class="marquee__track">
      <?php for ($r = 0; $r < 2; $r++): ?>
        <div class="marquee__set">
          <?php foreach ($areas as $ar): ?><span><?= e(area_short($ar['nome'])) ?></span><i>§</i><?php endforeach; ?>
        </div>
      <?php endfor; ?>
    </div>
  </div>

  <!-- ═════════ ÁREAS ═════════ -->
  <section class="section section--paper" id="areas" aria-labelledby="areas-t">
    <div class="wrap">
      <header class="section__head split">
        <div>
          <p class="kicker"><span>§ 01</span>Áreas de atuação</p>
          <h2 class="title" id="areas-t">Seis frentes do Direito.<br><em>Uma estratégia para o seu caso.</em></h2>
        </div>
        <p class="section__sub">Escolha a área mais próxima da sua situação. Se você não sabe onde ela se encaixa, comece pela conversa: a equipe indica o caminho.</p>
      </header>

      <div class="areas" data-areas>
        <?php foreach ($areas as $i => $ar):
            $msg = "Olá! Gostaria de conversar com a equipe sobre {$ar['nome']}."; ?>
        <details class="area reveal" name="areas" <?= $i === 0 ? 'open' : '' ?> style="--i:<?= $i ?>">
          <summary>
            <span class="area__num"><?= e($ar['num']) ?></span>
            <span class="area__name"><?= e($ar['nome']) ?></span>
            <span class="area__sum"><?= e($ar['resumo']) ?></span>
            <span class="area__tog" aria-hidden="true"><svg class="ico"><use href="#i-plus"/></svg></span>
          </summary>
          <div class="area__body">
            <div class="area__col">
              <h3>Quando nos procuram</h3>
              <p><?= e($ar['situacoes']) ?></p>
            </div>
            <div class="area__col">
              <h3>O que está incluído</h3>
              <ul role="list">
                <?php foreach ($ar['escopo'] as $it): ?><li><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><?= e($it) ?></li><?php endforeach; ?>
              </ul>
            </div>
            <div class="area__col area__cta">
              <a class="link-arrow" href="<?= e(wa(0, $msg)) ?>" target="_blank" rel="noopener" data-track="whatsapp_area_<?= e($ar['slug']) ?>">
                Falar sobre <?= e(mb_strtolower($ar['nome'])) ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg>
              </a>
              <button type="button" class="link-arrow link-arrow--quiet" data-pick-area="<?= e($ar['slug']) ?>">Preferir ser contatado<svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></button>
            </div>
          </div>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ═════════ DIFERENCIAIS ═════════ -->
  <section class="section section--ink" id="diferenciais" aria-labelledby="dif-t">
    <div class="grain" aria-hidden="true"></div>
    <div class="wrap pillars">
      <header class="pillars__head">
        <p class="kicker"><span>§ 02</span>O escritório</p>
        <h2 class="title" id="dif-t">Uma assessoria profissional<br><em>muda o rumo de um caso.</em></h2>
        <p class="section__sub">Nosso trabalho começa antes do processo e continua depois dele: análise ampla, relação de confiança e responsabilidade técnica em cada decisão.</p>
        <a class="btn btn--line" href="<?= e(wa(0, wa_default_text())) ?>" target="_blank" rel="noopener" data-track="whatsapp_pillars">
          <svg class="ico" aria-hidden="true"><use href="#i-wa"/></svg>Conversar com a equipe
        </a>
      </header>

      <ol class="pillars__list" role="list">
        <li class="pillar reveal">
          <span class="pillar__n">01</span>
          <div>
            <h3>Equipe multidisciplinar integrada</h3>
            <p>Profissionais qualificados em diferentes ramos do Direito analisam o caso em conjunto. Assim, todas as nuances legais são consideradas antes de qualquer decisão.</p>
          </div>
        </li>
        <li class="pillar reveal">
          <span class="pillar__n">02</span>
          <div>
            <h3>Atendimento personalizado</h3>
            <p>Relações construídas sobre confiança, com suporte individualizado e acompanhamento próximo em cada etapa do processo. Você sabe onde o seu caso está.</p>
          </div>
        </li>
        <li class="pillar reveal">
          <span class="pillar__n">03</span>
          <div>
            <h3>Ética e responsabilidade profissional</h3>
            <p>Excelência técnica, transparência e integridade na defesa rigorosa dos interesses de pessoas físicas e jurídicas.</p>
          </div>
        </li>
        <li class="pillar reveal">
          <span class="pillar__n">04</span>
          <div>
            <h3>Atuação preventiva e contenciosa</h3>
            <p>Assessoria nas esferas extrajudicial e administrativa e atuação no contencioso judicial, em diversas instâncias. Muitas vezes, o melhor processo é o que se evita.</p>
          </div>
        </li>
      </ol>
    </div>
  </section>

  <!-- ═════════ TRIAGEM ═════════ -->
  <section class="section section--deep triage-sec" id="triagem" aria-labelledby="tri-t">
    <div class="triage__glow" aria-hidden="true"></div>
    <div class="wrap">
      <header class="section__head split">
        <div>
          <p class="kicker"><span>§ 03</span>Primeiro passo</p>
          <h2 class="title" id="tri-t">Descubra por onde começar.<br><em>Duas perguntas, nada mais.</em></h2>
        </div>
        <p class="section__sub">Suas respostas viram uma mensagem pronta para o WhatsApp. Nada é enviado ou armazenado até você decidir enviar.</p>
      </header>

      <form class="triage" data-triage aria-label="Triagem inicial do caso">
        <fieldset class="triage__step">
          <legend><span>1</span>Sobre o que é o seu caso?</legend>
          <div class="chips">
            <?php foreach ($areas as $ar): ?>
              <label class="chip"><input type="radio" name="area" value="<?= e($ar['slug']) ?>" data-label="<?= e($ar['nome']) ?>"><span><?= e(area_short($ar['nome'])) ?></span></label>
            <?php endforeach; ?>
            <label class="chip chip--ghost"><input type="radio" name="area" value="nao-sei" data-label=""><span>Ainda não sei</span></label>
          </div>
        </fieldset>

        <fieldset class="triage__step">
          <legend><span>2</span>Existe alguma data correndo?</legend>
          <div class="chips">
            <label class="chip"><input type="radio" name="urgencia" value="prazo" data-label="Há prazo, intimação ou audiência próximos"><span>Prazo, intimação ou audiência</span></label>
            <label class="chip"><input type="radio" name="urgencia" value="em-andamento" data-label="O caso já está em andamento"><span>O caso já está em andamento</span></label>
            <label class="chip"><input type="radio" name="urgencia" value="planejar" data-label="Quero me informar antes de decidir"><span>Quero me informar antes</span></label>
          </div>
        </fieldset>

        <div class="triage__result" aria-live="polite" data-triage-result>
          <p class="triage__hint" data-triage-hint>Selecione uma opção em cada pergunta para montar a sua mensagem.</p>
          <div class="triage__ready" hidden data-triage-ready>
            <blockquote data-triage-msg></blockquote>
            <div class="triage__actions">
              <a class="btn btn--gold btn--lg" href="#" target="_blank" rel="noopener" data-triage-wa data-track="whatsapp_triage">
                <svg class="ico" aria-hidden="true"><use href="#i-wa"/></svg>Enviar pelo WhatsApp
              </a>
              <a class="btn btn--line btn--lg" href="#contato" data-triage-form>Prefiro que me liguem</a>
            </div>
          </div>
        </div>
      </form>
    </div>
  </section>

  <!-- ═════════ MÉTODO ═════════ -->
  <section class="section section--paper" id="metodo" aria-labelledby="met-t">
    <div class="wrap">
      <header class="section__head split">
        <div>
          <p class="kicker"><span>§ 04</span>Como trabalhamos</p>
          <h2 class="title" id="met-t">Do primeiro contato à decisão:<br><em>três movimentos.</em></h2>
        </div>
        <p class="section__sub">Um caminho claro reduz a ansiedade. Você sempre sabe em que etapa está e o que vem a seguir.</p>
      </header>

      <ol class="steps" role="list" data-steps>
        <li class="step reveal">
          <span class="step__roman">I</span>
          <h3>Escuta e análise</h3>
          <p>Você conta a situação com as suas palavras. A equipe examina fatos e documentos e identifica a área envolvida e os prazos que importam.</p>
        </li>
        <li class="step reveal" style="--d:.12s">
          <span class="step__roman">II</span>
          <h3>Estratégia</h3>
          <p>Apresentamos possibilidades, riscos e caminhos em linguagem clara, para que a decisão seja sua e informada. Sem promessas de resultado.</p>
        </li>
        <li class="step reveal" style="--d:.24s">
          <span class="step__roman">III</span>
          <h3>Ação e acompanhamento</h3>
          <p>Conduzimos o caso na via adequada, extrajudicial, administrativa ou judicial, mantendo você informado em cada etapa.</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- ═════════ COMPROMISSOS + PROVA ═════════ -->
  <section class="section section--ink" id="compromissos" aria-labelledby="comp-t">
    <div class="grain" aria-hidden="true"></div>
    <div class="wrap">
      <header class="section__head center">
        <p class="kicker"><span>§ 05</span>Compromissos</p>
        <h2 class="title" id="comp-t">O que nós <em>não negociamos.</em></h2>
      </header>

      <ul class="vows" role="list">
        <li class="vow reveal">
          <svg class="ico ico--lg" aria-hidden="true"><use href="#i-lock"/></svg>
          <h3>Sigilo profissional</h3>
          <p>O que você conta ao escritório fica com o escritório. É dever legal e princípio de trabalho.</p>
        </li>
        <li class="vow reveal" style="--d:.08s">
          <svg class="ico ico--lg" aria-hidden="true"><use href="#i-scale"/></svg>
          <h3>Nenhuma promessa de resultado</h3>
          <p>A OAB proíbe, e a honestidade exige. Informamos possibilidades e riscos, sem garantias vazias.</p>
        </li>
        <li class="vow reveal" style="--d:.16s">
          <svg class="ico ico--lg" aria-hidden="true"><use href="#i-doc"/></svg>
          <h3>Honorários combinados por escrito</h3>
          <p>Transparência desde o início: o que será feito, como e por quanto, antes de começar.</p>
        </li>
        <li class="vow reveal" style="--d:.24s">
          <svg class="ico ico--lg" aria-hidden="true"><use href="#i-shield"/></svg>
          <h3>Proteção dos seus dados</h3>
          <p>Tratamento de dados pessoais conforme a LGPD, com finalidade clara. <a href="/privacidade">Ver política</a>.</p>
        </li>
      </ul>

      <a class="rating reveal" href="<?= e($s['maps_url']) ?>" target="_blank" rel="noopener" data-track="google_reviews">
        <span class="rating__score"><?= e($ratingTxt) ?></span>
        <span class="rating__body">
          <span class="rating__stars" aria-hidden="true"><?php for ($i = 0; $i < 5; $i++): ?><svg class="ico"><use href="#i-star"/></svg><?php endfor; ?></span>
          <b><?= (int)$rating['count'] ?> avaliações de clientes no Google</b>
          <small>Nota pública e verificável no Perfil da Empresa. Veja você mesmo.</small>
        </span>
        <span class="rating__go" aria-hidden="true"><svg class="ico"><use href="#i-arrow"/></svg></span>
      </a>
    </div>
  </section>

  <!-- ═════════ FAQ ═════════ -->
  <section class="section section--paper" id="faq" aria-labelledby="faq-t">
    <div class="wrap faq-wrap">
      <header class="faq__head">
        <p class="kicker"><span>§ 06</span>Dúvidas frequentes</p>
        <h2 class="title" id="faq-t">Respostas diretas,<br><em>antes de você perguntar.</em></h2>
        <p class="section__sub">Não encontrou a sua dúvida? Pergunte pelo WhatsApp. Respondemos com a mesma clareza.</p>
        <a class="link-arrow" href="<?= e(wa(0, 'Olá! Tenho uma dúvida antes de contratar.')) ?>" target="_blank" rel="noopener" data-track="whatsapp_faq">Tirar uma dúvida<svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </header>
      <div class="faq">
        <?php foreach ($faq as $i => $f): ?>
          <details class="qa" name="faq" <?= $i === 0 ? 'open' : '' ?>>
            <summary><span><?= e($f['q']) ?></span><i aria-hidden="true"><svg class="ico"><use href="#i-plus"/></svg></i></summary>
            <p><?= e($f['a']) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ═════════ CONTATO ═════════ -->
  <section class="section section--deep contact" id="contato" aria-labelledby="ct-t">
    <div class="triage__glow triage__glow--r" aria-hidden="true"></div>
    <div class="wrap contact__grid">
      <div class="contact__info">
        <p class="kicker"><span>§ 07</span>Contato</p>
        <h2 class="title" id="ct-t">Conte o que está acontecendo.<br><em>Indicamos o próximo passo.</em></h2>
        <p class="section__sub">O caminho mais rápido é o WhatsApp. Se preferir, deixe seus dados e a equipe retorna.</p>

        <ul class="cards" role="list">
          <?php foreach ($s['phones'] as $i => $p): ?>
          <li><a class="card" href="<?= e(wa($i, wa_default_text())) ?>" target="_blank" rel="noopener" data-track="whatsapp_contact_<?= $i + 1 ?>">
            <svg class="ico" aria-hidden="true"><use href="#i-wa"/></svg>
            <span><small>WhatsApp · <?= e($p['label']) ?></small><b><?= e($p['display']) ?></b></span>
            <svg class="ico card__go" aria-hidden="true"><use href="#i-arrow"/></svg>
          </a></li>
          <?php endforeach; ?>
          <li><a class="card" href="mailto:<?= e($s['email']) ?>" data-track="email">
            <svg class="ico" aria-hidden="true"><use href="#i-mail"/></svg>
            <span><small>E-mail</small><b><?= e($s['email']) ?></b></span>
            <svg class="ico card__go" aria-hidden="true"><use href="#i-arrow"/></svg>
          </a></li>
          <li><a class="card" href="<?= e($s['maps_url']) ?>" target="_blank" rel="noopener" data-track="maps">
            <svg class="ico" aria-hidden="true"><use href="#i-pin"/></svg>
            <span><small>Escritório · Como chegar</small><b><?= e($a['street']) ?></b><em><?= e($a['district']) ?> · <?= e($a['city']) ?>/<?= e($a['state']) ?> · CEP <?= e($a['zip']) ?></em></span>
            <svg class="ico card__go" aria-hidden="true"><use href="#i-arrow"/></svg>
          </a></li>
          <li><a class="card" href="<?= e($s['instagram']) ?>" target="_blank" rel="noopener me" data-track="instagram">
            <svg class="ico" aria-hidden="true"><use href="#i-ig"/></svg>
            <span><small>Instagram</small><b>@augusto.costa.advogados</b></span>
            <svg class="ico card__go" aria-hidden="true"><use href="#i-arrow"/></svg>
          </a></li>
        </ul>
      </div>

      <form class="form" id="form-contato" action="/api/lead" method="post" novalidate data-lead-form>
        <h3 class="form__title">Prefiro que entrem em contato</h3>
        <input type="hidden" name="_t" value="<?= e(form_token()) ?>">
        <input type="hidden" name="origem" value="form-contato">
        <div class="hp" aria-hidden="true"><label>Não preencha<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        <div class="field">
          <input id="f-nome" name="nome" type="text" autocomplete="name" placeholder=" " required minlength="3" maxlength="90">
          <label for="f-nome">Seu nome</label>
          <small class="err" data-err="nome"></small>
        </div>
        <div class="field">
          <input id="f-tel" name="telefone" type="tel" inputmode="tel" autocomplete="tel-national" placeholder=" " required data-mask="phone">
          <label for="f-tel">WhatsApp com DDD</label>
          <small class="err" data-err="telefone"></small>
        </div>
        <div class="field">
          <input id="f-mail" name="email" type="email" autocomplete="email" placeholder=" ">
          <label for="f-mail">E-mail <span>(opcional)</span></label>
          <small class="err" data-err="email"></small>
        </div>
        <div class="field field--select">
          <select id="f-area" name="area" required>
            <option value="nao-sei">Ainda não sei</option>
            <?php foreach ($areas as $ar): ?><option value="<?= e($ar['slug']) ?>"><?= e($ar['nome']) ?></option><?php endforeach; ?>
          </select>
          <label for="f-area">Área do caso</label>
        </div>
        <div class="field field--select">
          <select id="f-urg" name="urgencia">
            <option value="">Selecione</option>
            <option value="prazo">Há prazo, intimação ou audiência próximos</option>
            <option value="em-andamento">O caso já está em andamento</option>
            <option value="planejar">Quero me informar antes de decidir</option>
          </select>
          <label for="f-urg">Existe alguma data correndo? <span>(opcional)</span></label>
        </div>
        <div class="field">
          <textarea id="f-msg" name="mensagem" rows="3" placeholder=" " maxlength="1200"></textarea>
          <label for="f-msg">Em poucas palavras, o que aconteceu? <span>(opcional)</span></label>
          <small class="hint">Não envie documentos nem dados sensíveis por aqui. Combinamos o melhor canal na conversa.</small>
        </div>

        <label class="consent-check">
          <input type="checkbox" name="consent" value="1" required>
          <span>Autorizo o escritório a entrar em contato pelos dados informados e declaro ter lido a <a href="/privacidade" target="_blank">política de privacidade</a>.</span>
        </label>
        <small class="err" data-err="consent"></small>

        <button class="btn btn--gold btn--lg btn--block" type="submit" data-submit>
          <span class="btn__label">Enviar contato</span>
          <span class="btn__spin" aria-hidden="true"></span>
        </button>
        <p class="form__status" role="status" aria-live="polite" data-status></p>
      </form>
    </div>
  </section>

</main>

<?php view('_foot'); ?>
