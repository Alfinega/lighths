<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

echo json_encode([
    'ok'              => true,
    'school'          => lhs_config()['school_name'],
    'smtp_configured' => smtp_is_configured(),
    'php_version'     => PHP_VERSION,
]);
