<?php

$name = (string)($_SESSION['user_name'] ?? $_SESSION['user_login'] ?? '');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paciente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars((string)($baseUrl ?? ''), ENT_QUOTES, 'UTF-8') ?>/style/app.css">
</head>
<body class="app-body">
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <main class="app-main">
        <div class="container">
            <div class="glass-card">
                <h2 class="page-title" style="margin:0 0 10px">Dashboard Paciente</h2>
                <p style="margin:0">Bienvenido, <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>.</p>
            </div>
        </div>
    </main>
</body>
</html>
