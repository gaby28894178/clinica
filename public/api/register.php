<?php

$projectRoot = dirname(__DIR__, 2);
require_once $projectRoot . '/config/connection.php';
require_once $projectRoot . '/controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$dbErrorMsg = (string)($dbError ?? '');
if (!($conn instanceof mysqli)) {
    header('Location: ../index.php?db_error=1');
    exit;
}

$auth = new AuthController($conn);
$result = $auth->register($_POST);

if ($result['ok']) {
    header('Location: ../index.php?registered=1');
    exit;
}

header('Location: ../index.php?register_error=' . urlencode($result['message']));
exit;
