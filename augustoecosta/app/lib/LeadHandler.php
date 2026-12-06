<?php
declare(strict_types=1);

namespace AEC;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

/**
 * Captação de leads (LGPD-first):
 *  - token HMAC + honeypot + tempo mínimo + rate limit por IP
 *  - consentimento explícito registrado
 *  - IP guardado apenas como hash; nada de dados sensíveis no e-mail além do informado
 */
final class LeadHandler
{
    private const VALID_AREAS = ['civil', 'previdenciario', 'penal', 'trabalho', 'familia', 'consumidor', 'nao-sei'];
    private const VALID_URGENCY = ['prazo', 'em-andamento', 'planejar'];

    public static function handle(): never
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            json_response(['ok' => false, 'error' => 'Método não permitido.'], 405);
        }

        $in = self::input();

        // Honeypot: robôs preenchem; humanos não veem.
        if (($in['website'] ?? '') !== '') {
            json_response(['ok' => true]); // finge sucesso
        }

        if (!form_token_valid((string)($in['_t'] ?? ''))) {
            json_response(['ok' => false, 'error' => 'Sessão expirada. Recarregue a página e tente novamente.'], 422);
        }

        if (!self::rateLimitOk()) {
            json_response(['ok' => false, 'error' => 'Muitas tentativas. Aguarde alguns minutos ou fale direto pelo WhatsApp.'], 429);
        }

        [$data, $errors] = self::validate($in);
        if ($errors) {
            json_response(['ok' => false, 'errors' => $errors, 'error' => 'Verifique os campos destacados.'], 422);
        }

        self::store($data);
        $mailed = self::notify($data);

        $areaName = self::areaName($data['area']);
        $text = "Olá! Meu nome é {$data['nome']}. Acabei de enviar o formulário no site"
              . ($areaName ? " sobre {$areaName}" : '') . ". Podemos conversar?";

        json_response([
            'ok' => true,
            'mailed' => $mailed,
            'wa_url' => wa(0, $text),
            'message' => 'Recebemos o seu contato. Para agilizar, você pode continuar a conversa pelo WhatsApp.',
        ]);
    }

    private static function input(): array
    {
        $ct = $_SERVER['CONTENT_TYPE'] ?? '';
        if (str_contains($ct, 'application/json')) {
            $raw = file_get_contents('php://input', false, null, 0, 20000);
            $j = json_decode($raw ?: '', true);
            return is_array($j) ? $j : [];
        }
        return $_POST;
    }

    /** @return array{0: array, 1: array} */
    private static function validate(array $in): array
    {
        $err = [];
        $nome = trim(preg_replace('/\s+/u', ' ', strip_tags((string)($in['nome'] ?? ''))));
        $tel  = preg_replace('/\D+/', '', (string)($in['telefone'] ?? ''));
        $mail = trim((string)($in['email'] ?? ''));
        $area = (string)($in['area'] ?? 'nao-sei');
        $urg  = (string)($in['urgencia'] ?? '');
        $msg  = trim(strip_tags((string)($in['mensagem'] ?? '')));

        if (mb_strlen($nome) < 3 || mb_strlen($nome) > 90) $err['nome'] = 'Informe seu nome.';
        if (str_starts_with($tel, '55') && strlen($tel) > 11) $tel = substr($tel, 2);
        if (!preg_match('/^[1-9]{2}9?\d{8}$/', $tel)) $err['telefone'] = 'Informe um WhatsApp válido com DDD.';
        if ($mail !== '' && !filter_var($mail, FILTER_VALIDATE_EMAIL)) $err['email'] = 'E-mail inválido.';
        if (!in_array($area, self::VALID_AREAS, true)) $area = 'nao-sei';
        if ($urg !== '' && !in_array($urg, self::VALID_URGENCY, true)) $urg = '';
        if (mb_strlen($msg) > 1200) $msg = mb_substr($msg, 0, 1200);
        if (empty($in['consent'])) $err['consent'] = 'É necessário autorizar o contato para continuar.';

        return [[
            'nome' => $nome, 'telefone' => $tel, 'email' => $mail, 'area' => $area,
            'urgencia' => $urg, 'mensagem' => $msg,
            'origem' => mb_substr(strip_tags((string)($in['origem'] ?? 'form')), 0, 40),
            'utm' => self::utm($in),
        ], $err];
    }

    private static function utm(array $in): array
    {
        $o = [];
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'] as $k) {
            if (!empty($in[$k])) $o[$k] = mb_substr(strip_tags((string)$in[$k]), 0, 120);
        }
        return $o;
    }

    private static function areaName(string $slug): string
    {
        foreach (areas() as $a) if ($a['slug'] === $slug) return $a['nome'];
        return '';
    }

    private static function rateLimitOk(): bool
    {
        $limit = max(1, site()['rate_limit']);
        $dir = dirname(__DIR__, 2) . '/storage/cache';
        @mkdir($dir, 0750, true);
        $f = $dir . '/rl_' . hash('sha256', client_ip() . secret()) . '.json';
        $now = time();
        $hits = [];
        if (is_file($f)) {
            $hits = array_values(array_filter((array)json_decode((string)file_get_contents($f), true), fn($t) => $t > $now - 600));
        }
        if (count($hits) >= $limit) return false;
        $hits[] = $now;
        file_put_contents($f, json_encode($hits), LOCK_EX);
        return true;
    }

    private static function store(array $d): void
    {
        $row = $d + [
            'ts' => date('c'),
            'ip_hash' => substr(hash('sha256', client_ip() . secret()), 0, 16),
            'ua' => mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 160),
            'consent' => true,
            'consent_text_version' => 'privacidade-2026-12',
        ];
        $f = dirname(__DIR__, 2) . '/storage/data/leads-' . date('Y-m') . '.jsonl';
        @mkdir(dirname($f), 0750, true);
        file_put_contents($f, json_encode($row, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

    private static function notify(array $d): bool
    {
        $s = site();
        $m = $s['mail'];
        $area = self::areaName($d['area']) ?: 'Ainda não sei';
        $urgMap = ['prazo' => 'Há prazo, intimação ou audiência próximos', 'em-andamento' => 'Caso em andamento', 'planejar' => 'Quer se informar / planejar'];
        $tel = $d['telefone'];
        $telFmt = '(' . substr($tel, 0, 2) . ') ' . (strlen($tel) === 11 ? substr($tel, 2, 5) . '-' . substr($tel, 7) : substr($tel, 2, 4) . '-' . substr($tel, 6));

        $rows = [
            'Nome' => $d['nome'], 'WhatsApp' => $telFmt, 'E-mail' => $d['email'] ?: '—',
            'Área' => $area, 'Urgência' => $urgMap[$d['urgencia']] ?? '—',
            'Mensagem' => $d['mensagem'] ?: '—', 'Origem' => $d['origem'],
        ];
        foreach ($d['utm'] as $k => $v) $rows[$k] = $v;

        $text = "Novo contato pelo site\n\n";
        $html = '<div style="font-family:Arial,sans-serif;color:#111"><h2 style="margin:0 0 12px">Novo contato pelo site</h2><table cellpadding="8" style="border-collapse:collapse;border:1px solid #ddd">';
        foreach ($rows as $k => $v) {
            $text .= "{$k}: {$v}\n";
            $html .= '<tr><td style="border:1px solid #ddd;background:#f6f3ec"><b>' . e($k) . '</b></td><td style="border:1px solid #ddd">' . nl2br(e((string)$v)) . '</td></tr>';
        }
        $html .= '</table><p style="color:#666;font-size:12px">Consentimento LGPD registrado em ' . e(date('d/m/Y H:i')) . '.</p>'
              . '<p><a href="https://wa.me/55' . e($tel) . '">Responder pelo WhatsApp</a></p></div>';

        try {
            $mail = new PHPMailer(true);
            $mail->CharSet = 'UTF-8';
            if ($m['host'] !== '') {
                $mail->isSMTP();
                $mail->Host = $m['host'];
                $mail->Port = $m['port'];
                $mail->SMTPAuth = $m['user'] !== '';
                $mail->Username = $m['user'];
                $mail->Password = $m['pass'];
                $mail->SMTPSecure = $m['secure'] === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->isMail();
            }
            $mail->setFrom($m['from'], 'Site Augusto & Costa');
            $mail->addAddress($m['to']);
            if ($d['email'] !== '') $mail->addReplyTo($d['email'], $d['nome']);
            $mail->Subject = 'Novo contato · ' . $area . ' · ' . $d['nome'];
            $mail->isHTML(true);
            $mail->Body = $html;
            $mail->AltBody = $text;
            $mail->send();
            return true;
        } catch (MailException|\Throwable $ex) {
            log_line('mail', 'Falha no envio: ' . $ex->getMessage());
            return false; // o lead continua salvo em storage/data
        }
    }
}
