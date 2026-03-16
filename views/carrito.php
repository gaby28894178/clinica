<?php
$baseUrl = (string)($baseUrl ?? '');
$items = (array)($items ?? []);
$total = (int)($total ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/style/style.css">
</head>
<body class="app-body">
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <main class="app-main">
        <div class="container">
            <div class="page-header">
                <h2 class="page-title">Carrito</h2>
                <a class="btn-link" href="index.php?route=productos">Seguir comprando</a>
            </div>

            <?php if (count($items) < 1): ?>
                <div class="glass-card">
                    <p style="margin:0">Tu carrito está vacío.</p>
                </div>
            <?php else: ?>
                <div class="glass-card">
                    <div class="cart-list">
                        <?php foreach ($items as $it): ?>
                            <?php
                                $id = (int)($it['id'] ?? 0);
                                $name = (string)($it['name'] ?? '');
                                $price = (int)($it['price'] ?? 0);
                                $qty = (int)($it['qty'] ?? 0);
                                $lineTotal = (int)($it['line_total'] ?? 0);
                                $img = (string)($it['img'] ?? '');
                            ?>
                            <div class="cart-row">
                                <div class="cart-media">
                                    <?php if ($img !== ''): ?>
                                        <img src="<?= htmlspecialchars($baseUrl . '/' . ltrim($img, '/'), ENT_QUOTES, 'UTF-8') ?>" alt="">
                                    <?php endif; ?>
                                </div>
                                <div class="cart-info">
                                    <div class="cart-name"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="cart-meta">
                                        <span>Cant: <?= $qty ?></span>
                                        <span>$<?= number_format($price, 0, ',', '.') ?> c/u</span>
                                        <span class="cart-total">$<?= number_format($lineTotal, 0, ',', '.') ?></span>
                                    </div>
                                </div>
                                <div class="cart-actions">
                                    <form method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=cart_remove">
                                        <input type="hidden" name="product_id" value="<?= $id ?>">
                                        <button class="btn-ghost" type="submit">Quitar</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="cart-footer">
                        <div class="cart-grand-total">
                            Total: $<?= number_format($total, 0, ',', '.') ?>
                        </div>
                        <form method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=cart_clear">
                            <button class="btn-ghost" type="submit">Vaciar carrito</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
