# Augusto & Costa – Advogados · Landing Page de Elite (PHP 8.1+)

Recriação do site conforme o **Dossiê da Conversão** (Motor Estratégico + Kit Jurídico + SEO·AEO·GEO·llms.txt) e o dossiê informativo da A&C. Layout, paleta e copy novos; fatos (áreas, contatos, endereço) preservados do material oficial.

## Stack (sem build, sem Node em produção)
| Camada | Escolha | Por quê |
|---|---|---|
| Servidor | **PHP 8.1+ puro**, front controller, views isoladas | Roda em qualquer hospedagem; zero framework para uma LP |
| CSS | **CSS nativo moderno** (`@layer`, tokens, `:has()`, `details[name]`, `popover`, scroll-driven animations) | ~35 KB, sem dependência |
| JS | **ES module vanilla** (~12 KB) + **Lenis 1.3** (rolagem suave) | Sem jQuery/WordPress; site funciona sem JS |
| Fontes | **Instrument Serif + Geist**, hospedadas localmente | LGPD (sem Google Fonts) e desempenho |
| E-mail | **PHPMailer 6.9.3** (embutido) via SMTP | Entrega confiável dos leads |
| Segurança | CSP com nonce, HSTS, CSRF stateless (HMAC), honeypot, tempo mínimo, rate limit por IP | Formulário sem spam |
| Medição | GA4 + Meta Pixel **somente após consentimento** (Consent Mode) | LGPD |

## Estrutura
```
public/        ← DocumentRoot (index.php, assets/, .htaccess, manifest)
app/           ← config.php (fatos do escritório), lib/, views/
storage/       ← leads (.jsonl), logs, cache  (bloqueado ao público)
.env.example   ← copie para .env
```

## Publicar
1. Envie tudo; aponte o domínio para a pasta **`public/`** (ideal). Se só puder usar `public_html`, o `.htaccess` da raiz já redireciona e bloqueia `app/` e `storage/`.
2. `cp .env.example .env` e preencha **SMTP**, `MAIL_FROM` (e-mail do próprio domínio), `OAB_SOCIEDADE`, `GA4_ID`, `META_PIXEL_ID`, `GOOGLE_SITE_VERIFICATION`.
3. Permissão de escrita em `storage/` (755/775). Teste o formulário e confirme o e-mail.
4. Local: `php -S 127.0.0.1:8000 -t public public/router.php`.
5. Nginx: ver `nginx.conf.example`.

## Checklist SEO · AEO · GEO (Dossiê 06)
- [x] HTML semântico, H1 único, texto essencial no HTML (sem depender de JS)
- [x] JSON-LD `LegalService` + `WebSite` + `WebPage` + `FAQPage` + `BreadcrumbList`, ficha de entidade única
- [x] `robots.txt`: busca de IA e acesso a pedido **permitidos**; treino (GPTBot, ClaudeBot, Google-Extended, CCBot, Applebot-Extended) **bloqueado**
- [x] `sitemap.xml`, `llms.txt` (spec v2.1, opcional), canonical, Open Graph 1200×630
- [x] FAQ visível com as objeções reais (preço, chance, documentos) — respostas diretas
- [ ] **Você**: Search Console (verificar + habilitar IA generativa), Perfil da Empresa com NAP idêntico ao site, teste de citação mensal (AI Mode, ChatGPT, Perplexity, Claude), Lighthouse 90+ em produção

## Decisões éticas (OAB · Provimento 205/2021)
Sem promessa de resultado, sem comparação, sem valores/“grátis”, sem depoimentos transcritos, sem casos inventados. Nota do Google (5,0 · 78) é dado público agregado, configurável no `.env`.

## ⚠ Pendências para os sócios validarem antes de publicar
1. **Nº de inscrição da sociedade na OAB/ES** (não consta no dossiê; opcional) → `.env`.
2. **“Atendimento 24 h”** aparece no Google, mas **não foi afirmado no site** (ninguém deve prometer o que não cumpre). Confirmando, é só adicionar.
3. Copy do FAQ (honorários “combinados por escrito”, retenção de 24 meses na privacidade) — revisar com o jurídico.
4. Avaliações do Google: atualize `GOOGLE_RATING` / `GOOGLE_REVIEWS` a cada ~90 dias.
5. Fotos reais da equipe/escritório elevam muito a conversão — o site antigo usava imagens de banco; optei por identidade tipográfica até haver fotografia profissional.
6. Telefones, e-mail e Instagram foram mantidos como no site antigo; o e-mail é @gmail — recomenda-se e-mail no domínio.
