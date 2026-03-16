<?php

$projectRoot = dirname(__DIR__);
$sessionDir = rtrim(sys_get_temp_dir(), '\\/') . DIRECTORY_SEPARATOR . 'medical_sessions';
if (!is_dir($sessionDir)) {
    @mkdir($sessionDir, 0777, true);
}
session_save_path($sessionDir);

require_once $projectRoot . '/config/connection.php';
require_once $projectRoot . '/controllers/AuthController.php';
require_once $projectRoot . '/router/Router.php';

$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

$router = new Router();

$catalog = [
    1 => ['id' => 1, 'name' => 'Kit de Primeros Auxilios', 'price' => 12500, 'img' => 'img/imagen1.png'],
    2 => ['id' => 2, 'name' => 'Tensiómetro Digital', 'price' => 38900, 'img' => 'img/imagen2.png'],
    3 => ['id' => 3, 'name' => 'Termómetro Infrarrojo', 'price' => 21900, 'img' => 'img/imagen3.png'],
];

$getHandler = function () use ($base, $catalog, $dbError) {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();

    $route = (string)($_GET['route'] ?? '');

    if ($route === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . $base . '/index.php');
        exit;
    }

    if ($route === 'paciente') {
        if (!isset($_SESSION['user_login'])) { header('Location: ' . $base . '/index.php'); exit; }
        $baseUrl = $base;
        require __DIR__ . '/../views/paciente_index.php';
        return;
    }

    if ($route === 'admin') {
        if (!isset($_SESSION['user_login'])) { header('Location: ' . $base . '/index.php'); exit; }
        if ((int)($_SESSION['user_role'] ?? 1) !== 2) { header('Location: ' . $base . '/index.php?route=paciente'); exit; }
        $baseUrl = $base;
        require __DIR__ . '/../views/admin_index.php';
        return;
    }

    if ($route === 'productos') {
        if (!isset($_SESSION['user_login'])) { header('Location: ' . $base . '/index.php'); exit; }
        $baseUrl = $base;
        $products = array_values($catalog);
        require __DIR__ . '/../views/productos.php';
        return;
    }

    if ($route === 'carrito') {
        if (!isset($_SESSION['user_login'])) { header('Location: ' . $base . '/index.php'); exit; }
        $cart = $_SESSION['cart'] ?? [];
        $items = [];
        $total = 0;
        foreach ($cart as $productId => $qty) {
            $productId = (int)$productId;
            $qty = (int)$qty;
            if ($qty < 1 || !isset($catalog[$productId])) {
                continue;
            }
            $product = $catalog[$productId];
            $lineTotal = $product['price'] * $qty;
            $total += $lineTotal;
            $items[] = [
                'id' => $productId,
                'name' => $product['name'],
                'price' => $product['price'],
                'qty' => $qty,
                'line_total' => $lineTotal,
                'img' => $product['img'],
            ];
        }
        $baseUrl = $base;
        require __DIR__ . '/../views/carrito.php';
        return;
    }

    if (isset($_SESSION['user_login'])) {
        $role = (int)($_SESSION['user_role'] ?? 1);
        $dest = $role === 2 ? 'admin' : 'paciente';
        header('Location: ' . $base . '/index.php?route=' . $dest);
        exit;
    }

    $errorLogin    = isset($_GET['error']);
    $registered    = isset($_GET['registered']);
    $registerError = (string)($_GET['register_error'] ?? '');
    $dbErrorMsg    = (string)($dbError ?? '');
    $baseUrl       = $base;

    require __DIR__ . '/../views/login_view.php';
};

$router->get('/', $getHandler);
$router->get('/index.php', $getHandler);

$router->post('/index.php', function () use ($conn, $base, $catalog, $dbError) {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();

    $route = $_GET['route'] ?? '';

    if ($route === 'login') {
        if (!($conn instanceof mysqli)) {
            header('Location: ' . $base . '/index.php?db_error=1');
            exit;
        }
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $auth = new AuthController($conn);
        if ($auth->login($username, $password)) {
            $role = (int)($_SESSION['user_role'] ?? 1);
            $dest = $role === 2 ? 'admin' : 'paciente';
            header('Location: ' . $base . '/index.php?route=' . $dest);
            exit;
        }
        header('Location: ' . $base . '/index.php?error=1');
        exit;
    }

    if ($route === 'register') {
        if (!($conn instanceof mysqli)) {
            header('Location: ' . $base . '/index.php?db_error=1');
            exit;
        }
        $auth   = new AuthController($conn);
        $result = $auth->register($_POST);

        if ($result['ok']) {
            header('Location: ' . $base . '/index.php?registered=1');
            exit;
        }
        header('Location: ' . $base . '/index.php?register_error=' . urlencode($result['message']));
        exit;
    }

    if ($route === 'cart_add') {
        if (!isset($_SESSION['user_login'])) { header('Location: ' . $base . '/index.php'); exit; }
        $productId = (int)($_POST['product_id'] ?? 0);
        if ($productId > 0 && isset($catalog[$productId])) {
            if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            $_SESSION['cart'][$productId] = (int)($_SESSION['cart'][$productId] ?? 0) + 1;
        }
        header('Location: ' . $base . '/index.php?route=productos');
        exit;
    }

    if ($route === 'cart_remove') {
        if (!isset($_SESSION['user_login'])) { header('Location: ' . $base . '/index.php'); exit; }
        $productId = (int)($_POST['product_id'] ?? 0);
        if ($productId > 0 && isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
        }
        header('Location: ' . $base . '/index.php?route=carrito');
        exit;
    }

    if ($route === 'cart_clear') {
        if (!isset($_SESSION['user_login'])) { header('Location: ' . $base . '/index.php'); exit; }
        $_SESSION['cart'] = [];
        header('Location: ' . $base . '/index.php?route=carrito');
        exit;
    }

    header('Location: ' . $base . '/index.php');
    exit;
});

$router->dispatch();
