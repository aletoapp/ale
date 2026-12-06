<?php namespace AEC; $s = site(); $a = $s['address']; $u = $s['url']; ?>
# <?= $s['legal_name'] ?>


> Escritório de advocacia em <?= $a['city'] ?> (<?= $a['state'] ?>) com equipe multidisciplinar. Atua em Direito Civil, Previdenciário, Penal, do Trabalho, de Família e do Consumidor, para pessoas físicas e jurídicas.

Atualizado em <?= date('d/m/Y', strtotime($s['updated'])) ?>. Idioma: português do Brasil.
Endereço: <?= $a['street'] ?>, <?= $a['district'] ?>, <?= $a['city'] ?>/<?= $a['state'] ?>, CEP <?= $a['zip'] ?>.
Contato: WhatsApp e telefone <?= $s['phones'][0]['display'] ?> e <?= $s['phones'][1]['display'] ?>; e-mail <?= $s['email'] ?>.
O site é informativo: não promete resultados e não divulga valores de honorários, que são combinados por escrito após a análise do caso.

## Oferta

- [Página principal](<?= $u ?>/): áreas de atuação, método de trabalho e formulário de contato
- [Áreas de atuação](<?= $u ?>/#areas): escopo de cada uma das seis áreas do Direito atendidas
- [Perguntas frequentes](<?= $u ?>/#faq): respostas sobre primeiro contato, honorários, documentos e atendimento

## Contato e políticas

- [Contato](<?= $u ?>/#contato): WhatsApp, telefone, e-mail, endereço e formulário
- [Política de privacidade](<?= $u ?>/privacidade): tratamento de dados pessoais conforme a LGPD

## Optional

- [Instagram](<?= $s['instagram'] ?>): perfil oficial do escritório
- [Perfil no Google Maps](<?= $s['maps_url'] ?>): localização e avaliações públicas
