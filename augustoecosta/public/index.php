<?php
declare(strict_types=1);

/**
 * Front controller — Augusto & Costa.
 * Todas as rotas passam por aqui (ver .htaccess / router para o servidor embutido).
 */

namespace AEC;

require_once __DIR__ . '/../app/bootstrap.php';

$path = rtrim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') ?: '/';

switch ($path) {
    case '/':
    case '/index.php':
        security_headers();
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: public, max-age=0, s-maxage=300, must-revalidate');
        view('home');
        break;

    case '/privacidade':
        security_headers();
        header('Content-Type: text/html; charset=utf-8');
        view('privacidade');
        break;

    case '/obrigado':
        security_headers();
        header('Content-Type: text/html; charset=utf-8');
        header('X-Robots-Tag: noindex, follow');
        view('obrigado');
        break;

    case '/api/lead':
        LeadHandler::handle();
        break;

    case '/robots.txt':
        header('Content-Type: text/plain; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        view('robots');
        break;

    case '/sitemap.xml':
        header('Content-Type: application/xml; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        view('sitemap');
        break;

    case '/llms.txt':
        header('Content-Type: text/plain; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        view('llms');
        break;

    default:
        http_response_code(404);
        security_headers();
        header('Content-Type: text/html; charset=utf-8');
        header('X-Robots-Tag: noindex');
        view('404');
}
