<?php

$projectRoot = dirname(__DIR__, 2);
require_once $projectRoot . '/config/connection.php';
require_once $projectRoot . '/controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

$dbErrorMsg = (string)($dbError ?? '');
if (!($conn instanceof mysqli)) {
    header('Location: ../index.php?db_error=1');
    exit;
}

$auth = new AuthController($conn);

if ($auth->login($username, $password)) {
    $role = (int)($_SESSION['user_role'] ?? 1);
    if ($role === 2) {
        header('Location: ../admin.php');
        exit;
    }

    header('Location: ../paciente.php');
    exit;
}

header('Location: ../index.php?error=1');
exit;
