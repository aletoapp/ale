<?php
declare(strict_types=1);

namespace AEC;

/** Escapa para HTML. */
function e(?string $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL absoluta a partir de um caminho. */
function abs_url(string $path = '/'): string
{
    return site()['url'] . '/' . ltrim($path, '/');
}

/** Asset com cache-busting por mtime (cache imutável via .htaccess). */
function asset(string $path): string
{
    $file = __DIR__ . '/../../public/assets/' . ltrim($path, '/');
    $v = is_file($file) ? (string)filemtime($file) : '0';
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

/** Nonce CSP da requisição. */
function nonce(): string
{
    static $n = null;
    return $n ??= rtrim(strtr(base64_encode(random_bytes(16)), '+/', '-_'), '=');
}

/** Link wa.me com mensagem pré-preenchida. */
function wa(int $phone = 0, string $text = ''): string
{
    $p = site()['phones'][$phone]['wa'];
    return 'https://wa.me/' . $p . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

function wa_default_text(): string
{
    return 'Olá! Encontrei o site da Augusto & Costa e gostaria de falar sobre o meu caso.';
}

/** Cabeçalhos de segurança (CSP com nonce, HSTS, etc.). */
function security_headers(): void
{
    if (headers_sent()) return;
    $n = nonce();
    $csp = implode('; ', [
        "default-src 'self'",
        "script-src 'self' 'nonce-{$n}' https://www.googletagmanager.com https://connect.facebook.net",
        "style-src 'self'",
        "style-src-attr 'unsafe-inline'",
        "img-src 'self' data: https://www.google-analytics.com https://www.googletagmanager.com https://www.facebook.com",
        "font-src 'self'",
        "connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://www.googletagmanager.com https://www.facebook.com https://connect.facebook.net",
        "frame-ancestors 'none'",
        "base-uri 'self'",
        "form-action 'self' https://wa.me",
        "object-src 'none'",
        'upgrade-insecure-requests',
    ]);
    header('Content-Security-Policy: ' . $csp);
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), interest-cohort=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    if (site()['env'] === 'production') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
    header_remove('X-Powered-By');
}

/* ───────────── CSRF stateless (HMAC) — compatível com cache de página ───────────── */

function secret(): string
{
    $f = dirname(__DIR__, 2) . '/storage/data/.secret';
    if (!is_file($f)) {
        @mkdir(dirname($f), 0750, true);
        file_put_contents($f, bin2hex(random_bytes(32)), LOCK_EX);
        @chmod($f, 0640);
    }
    return trim((string)file_get_contents($f));
}

function form_token(): string
{
    $ts = time();
    return $ts . '.' . hash_hmac('sha256', (string)$ts, secret());
}

function form_token_valid(string $t, int $minAge = 3, int $maxAge = 14400): bool
{
    if (!preg_match('/^(\d{9,11})\.([a-f0-9]{64})$/', $t, $m)) return false;
    $age = time() - (int)$m[1];
    return $age >= $minAge && $age <= $maxAge
        && hash_equals(hash_hmac('sha256', $m[1], secret()), $m[2]);
}

/** IP do visitante (considera proxy reverso/Cloudflare). */
function client_ip(): string
{
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = trim(explode(',', (string)$_SERVER[$k])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
        }
    }
    return '0.0.0.0';
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function log_line(string $channel, string $msg): void
{
    $f = dirname(__DIR__, 2) . '/storage/logs/' . $channel . '.log';
    @file_put_contents($f, '[' . date('c') . '] ' . $msg . PHP_EOL, FILE_APPEND | LOCK_EX);
}

/** Renderiza uma view isolada. */
function view(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require __DIR__ . '/../views/' . $name . '.php';
}

/** "Direito do Trabalho" → "Trabalho" */
function area_short(string $nome): string
{
    return preg_replace('/^Direito (do |da )?/u', '', $nome);
}
