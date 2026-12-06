<?php
declare(strict_types=1);

namespace AEC;

mb_internal_encoding('UTF-8');
date_default_timezone_set('America/Sao_Paulo');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/Schema.php';
require_once __DIR__ . '/lib/LeadHandler.php';

if (site()['env'] === 'production') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', dirname(__DIR__) . '/storage/logs/php-error.log');
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}
