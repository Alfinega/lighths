<?php
/** Command line only: php admin.php migrate | php admin.php user EMAIL (password on standard input). */
declare(strict_types=1);
PHP_SAPI !== 'fpm-fcgi' && !isset($_SERVER['REQUEST_METHOD']) || exit;
require_once dirname(__DIR__) . '/lib/bootstrap.php';
$argv = $_SERVER['argv'];
try {
    if (($argv[1] ?? '') === 'migrate') {
        db()->exec(file_get_contents(dirname(__DIR__) . '/db/schema.sql'));
        echo "Tables are ready.\n";
    } elseif (($argv[1] ?? '') === 'user' && valid_email($argv[2] ?? '')) {
        $password = rtrim((string) stream_get_contents(fopen('php://stdin', 'r')), "\r\n");
        if (strlen($password) < 10) {
            echo "Use at least 10 characters.\n";
            exit(1);
        }
        q('INSERT INTO admins (email, password_hash) VALUES (?, ?) ON CONFLICT (email) DO UPDATE SET password_hash = excluded.password_hash',
            [mb_strtolower($argv[2]), password_hash($password, PASSWORD_DEFAULT)]);
        echo "Dashboard login saved for {$argv[2]}.\n";
    } else {
        echo "Usage: admin.php migrate | user EMAIL\n";
        exit(1);
    }
} catch (Throwable $e) {
    echo 'Failed: ' . $e->getMessage() . "\n";
    exit(1);
}
