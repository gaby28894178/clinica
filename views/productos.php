<?php
$baseUrl = (string)($baseUrl ?? '');
$products = (array)($products ?? []);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/style/app.css">
</head>
<body class="app-body">
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <main class="app-main">
        <div class="container">
            <div class="page-header">
                <h2 class="page-title">Productos</h2>
                <a class="btn-link" href="index.php?route=carrito">Ver carrito</a>
            </div>

            <div class="products-grid">
                <?php foreach ($products as $p): ?>
                    <?php
                        $id = (int)($p['id'] ?? 0);
                        $name = (string)($p['name'] ?? '');
                        $price = (int)($p['price'] ?? 0);
                        $img = (string)($p['img'] ?? '');
                    ?>
                    <div class="product-card">
                        <div class="product-media">
                            <?php if ($img !== ''): ?>
                                <img src="<?= htmlspecialchars($baseUrl . '/' . ltrim($img, '/'), ENT_QUOTES, 'UTF-8') ?>" alt="">
                            <?php endif; ?>
                        </div>
                        <div class="product-body">
                            <div class="product-name"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="product-price">$<?= number_format($price, 0, ',', '.') ?></div>
                            <form method="POST" action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=cart_add">
                                <input type="hidden" name="product_id" value="<?= $id ?>">
                                <button class="btn-submit" type="submit">Agregar al carrito</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</body>
</html>
