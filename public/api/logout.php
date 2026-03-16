<?php

$projectRoot = dirname(__DIR__, 2);
require_once $projectRoot . '/config/connection.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    $sessionDir = rtrim(sys_get_temp_dir(), '\\/') . DIRECTORY_SEPARATOR . 'medical_sessions';
    if (!is_dir($sessionDir)) {
        @mkdir($sessionDir, 0777, true);
    }
    session_save_path($sessionDir);
    session_start();
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
header('Location: ../index.php');
exit;
