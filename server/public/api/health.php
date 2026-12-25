<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/lib/bootstrap.php';

try {
    q('SELECT 1 FROM applications LIMIT 1');
    $database = true;
} catch (Throwable $e) {
    $database = false;
}
json_response([
    'ok'       => $database,
    'database' => $database,
    'whatsapp' => whatsapp_ready(),
], $database ? 200 : 503);
