<?php

$dbError = '';
$conn = null;

$envFile = dirname(__DIR__) . '/.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

$env = function (string $key, string $default = ''): string {
    $value = '';
    if (function_exists('getenv')) {
        $fromGetenv = getenv($key);
        if ($fromGetenv !== false) {
            $value = (string)$fromGetenv;
        }
    }
    if ($value === '' && isset($_ENV[$key])) {
        $value = (string)$_ENV[$key];
    }
    if ($value === '' && isset($_SERVER[$key])) {
        $value = (string)$_SERVER[$key];
    }

    return $value !== '' ? $value : $default;
};

$host = $env('DB_HOST', 'localhost');
$user = $env('DB_USER', 'root');
$pass = $env('DB_PASS', '');
$dbname = $env('DB_NAME', 'maxipela_turnos');
$port = (int)$env('DB_PORT', '3306');

mysqli_report(MYSQLI_REPORT_OFF);

$connect = function (string $host, string $user, string $pass, int $port): ?mysqli {
    $c = @new mysqli($host, $user, $pass, '', $port);
    if ($c->connect_error) {
        return null;
    }
    return $c;
};

$conn = $connect($host, $user, $pass, $port);

if ($conn === null) {
    $fallbacks = [
        ['root', ''],
        ['root', 'root'],
    ];

    foreach ($fallbacks as [$fu, $fp]) {
        if ($fu === $user && $fp === $pass) {
            continue;
        }
        $try = $connect($host, $fu, $fp, $port);
        if ($try !== null) {
            $conn = $try;
            $dbname = 'maxipela_turnos';
            break;
        }
    }
}

if ($conn === null) {
    $dbError = 'No se pudo conectar a la base de datos.';
    return;
}

$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET latin1 COLLATE latin1_swedish_ci");
$conn->select_db($dbname);

$tableQuery = "CREATE TABLE IF NOT EXISTS `sec_users` (
  `login` varchar(255) NOT NULL,
  `pswd` varchar(32) NOT NULL,
  `name` varchar(64) DEFAULT NULL,
  `email` varchar(64) DEFAULT NULL,
  `tipo_usuario_id` int(11) DEFAULT 1,
  `active` varchar(1) DEFAULT 'Y',
  PRIMARY KEY (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;";

$conn->query($tableQuery);
