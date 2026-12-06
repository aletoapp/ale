<?php namespace AEC; $u = site()['url']; ?>
# Augusto & Costa — política de acesso (Dossiê 06 · SEO/AEO/GEO)
# Busca (Google, Bing, IA com busca) e acesso a pedido = PERMITIDOS | treino de modelos = BLOQUEADO
# Reconfira os tokens atuais na documentação de cada fornecedor antes de alterar.

User-agent: *
Allow: /
Disallow: /api/
Disallow: /obrigado

# Treino de modelos
User-agent: GPTBot
Disallow: /

User-agent: ClaudeBot
Disallow: /

User-agent: Google-Extended
Disallow: /

User-agent: Applebot-Extended
Disallow: /

User-agent: CCBot
Disallow: /

# Busca de IA (pode citar e linkar o site)
User-agent: OAI-SearchBot
Allow: /

User-agent: Claude-SearchBot
Allow: /

User-agent: PerplexityBot
Allow: /

# Acesso a pedido do usuário
User-agent: ChatGPT-User
Allow: /

User-agent: Claude-User
Allow: /

User-agent: Perplexity-User
Allow: /

Sitemap: <?= $u ?>/sitemap.xml
