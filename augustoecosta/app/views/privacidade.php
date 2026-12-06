<?php
namespace AEC;
$s = site(); $a = $s['address'];
view('_head', ['page' => [
    'title' => 'Política de Privacidade | Augusto & Costa – Advogados',
    'description' => 'Como a Augusto & Costa – Advogados trata dados pessoais, cookies e contatos recebidos pelo site, conforme a LGPD (Lei nº 13.709/2018).',
    'path' => '/privacidade',
    'body_class' => 'legal-page',
]]);
?>
<main id="conteudo" class="legal">
  <div class="wrap wrap--narrow">
    <p class="kicker"><span>LGPD</span>Política de privacidade</p>
    <h1 class="title">Como tratamos os seus dados</h1>
    <p class="legal__meta">Versão de dezembro de 2026 · Aplicável ao site <?= e(preg_replace('#^https?://#', '', $s['url'])) ?></p>

    <p>Esta política explica, em linguagem direta, quais dados pessoais o site coleta, para quê, por quanto tempo e quais são os seus direitos, conforme a Lei Geral de Proteção de Dados (Lei nº 13.709/2018).</p>

    <h2>1. Quem é o controlador</h2>
    <p><strong><?= e($s['legal_name']) ?></strong>, com sede na <?= e($a['street']) ?>, <?= e($a['district']) ?>, <?= e($a['city']) ?>/<?= e($a['state']) ?>, CEP <?= e($a['zip']) ?>.
    Canal para assuntos de privacidade: <a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a>.</p>

    <h2>2. Quais dados coletamos</h2>
    <ul>
      <li><strong>Formulário de contato:</strong> nome, telefone/WhatsApp, e-mail (opcional), área do caso, indicação de urgência e mensagem (opcional). Registramos também o momento do envio e o seu consentimento.</li>
      <li><strong>Dados técnicos mínimos:</strong> um identificador anonimizado (hash) do endereço IP, usado exclusivamente para prevenir abuso e spam, e o tipo de navegador.</li>
      <li><strong>Medição de audiência (somente com o seu aceite):</strong> dados de navegação agregados por Google Analytics e, se habilitado, Meta Pixel.</li>
      <li><strong>WhatsApp e telefone:</strong> ao clicar em um botão de WhatsApp, você é direcionado ao aplicativo, que possui política própria. A conversa passa a ocorrer fora do site.</li>
    </ul>
    <p>Pedimos que <strong>não envie documentos nem dados sensíveis</strong> pelo formulário. O melhor canal para isso é combinado diretamente com a equipe.</p>

    <h2>3. Para que usamos</h2>
    <ul>
      <li>Responder ao seu contato e indicar o próximo passo (execução de procedimentos preliminares a pedido do titular, e consentimento, art. 7º, I e V).</li>
      <li>Segurança do site e prevenção de fraudes (legítimo interesse, art. 7º, IX).</li>
      <li>Entender como o site é usado e melhorá-lo, apenas se você aceitar os cookies de medição (consentimento).</li>
    </ul>
    <p>Não vendemos dados e não os utilizamos para decisões automatizadas.</p>

    <h2>4. Com quem compartilhamos</h2>
    <p>Apenas com operadores necessários ao serviço: provedor de hospedagem e de e-mail do escritório, e, quando você aceita cookies de medição, Google e Meta. O escritório também pode compartilhar dados quando exigido por lei ou por ordem de autoridade competente.</p>

    <h2>5. Por quanto tempo guardamos</h2>
    <p>Contatos que não resultam em contratação são mantidos por até 24 meses para fins de atendimento e registro, e depois eliminados. Se houver contratação, os dados passam a seguir os prazos legais e éticos de guarda da atividade advocatícia. Você pode pedir a exclusão antes disso, ressalvadas as obrigações legais.</p>

    <h2>6. Seus direitos</h2>
    <p>Nos termos do art. 18 da LGPD, você pode solicitar: confirmação de tratamento, acesso, correção, anonimização, portabilidade, eliminação, informação sobre compartilhamento e revogação do consentimento. Escreva para <a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a>. Também é possível reclamar à Autoridade Nacional de Proteção de Dados (ANPD).</p>

    <h2 id="cookies">7. Cookies</h2>
    <ul>
      <li><strong>Essenciais:</strong> o site funciona sem cookies de rastreamento. Não usamos cookies para publicidade sem o seu aceite.</li>
      <li><strong>Medição:</strong> Google Analytics e Meta Pixel só são carregados depois de você clicar em “Aceitar” no aviso. Sem aceite, nenhum script de terceiros de medição é executado.</li>
      <li><strong>Como mudar de ideia:</strong> apague os dados do site no seu navegador para ver o aviso novamente, ou ajuste os cookies nas configurações do navegador.</li>
    </ul>

    <h2>8. Segurança</h2>
    <p>Utilizamos conexão criptografada (HTTPS), proteção contra envios automatizados, limitação de acessos e armazenamento com acesso restrito. Nenhum sistema é infalível, mas tratamos a proteção dos dados como parte do dever de sigilo profissional.</p>

    <h2>9. Atualizações</h2>
    <p>Esta política pode ser atualizada. A data da versão vigente fica no topo desta página.</p>

    <p class="legal__back"><a class="link-arrow" href="/">← Voltar ao site</a></p>
  </div>
</main>
<?php view('_foot'); ?>
