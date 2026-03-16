<?php
$name = (string)($_SESSION['user_name'] ?? $_SESSION['user_login'] ?? '');
$role = (int)($_SESSION['user_role'] ?? 1);
$cartCount = 0;
$cart = $_SESSION['cart'] ?? [];
if (is_array($cart)) {
    foreach ($cart as $qty) {
        $cartCount += (int)$qty;
    }
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<nav class="navbar">
    <div class="navbar-brand">
        <i class="fa-solid fa-staff-snake"></i>
        <span>MediCl</span>
    </div>

    <button class="hamburger" id="hamburger" aria-label="Menú">
        <span></span><span></span><span></span>
    </button>

    <ul class="nav-menu" id="nav-menu">
        <li>
            <a href="index.php?route=<?= $role === 2 ? 'admin' : 'paciente' ?>">
                <i class="fa-solid fa-house"></i> Inicio
            </a>
        </li>
        <li>
            <a href="index.php?route=productos">
                <i class="fa-solid fa-bag-shopping"></i> Productos
            </a>
        </li>
        <li>
            <a href="index.php?route=carrito">
                <i class="fa-solid fa-cart-shopping"></i> Carrito
                <?php if ($cartCount > 0): ?>
                    <span class="nav-badge"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
        </li>
        <?php if ($role === 2): ?>
        <li>
            <a href="index.php?route=admin">
                <i class="fa-solid fa-sliders"></i> Admin
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-user">
            <i class="fa-solid fa-circle-user"></i>
            <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>
        </li>
        <li>
            <a href="index.php?route=logout" class="nav-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Salir
            </a>
        </li>
    </ul>
</nav>

<style>
/* ===== NAVBAR ===== */
.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
    height: 62px;
    background: linear-gradient(90deg, #060d1a 0%, #0d1f3c 50%, #0a1628 100%);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* Logo */
.navbar-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #fff;
    font-size: 1.3rem;
    font-weight: 700;
    letter-spacing: 1px;
}

.navbar-brand i {
    font-size: 1.5rem;
    color: rgba(234, 243, 255, 0.92);
}

/* Lista de links */
.nav-menu {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    align-items: center;
    gap: 6px;
}

.nav-menu li a {
    display: flex;
    align-items: center;
    gap: 7px;
    color: rgba(234, 243, 255, 0.92);
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.95rem;
    transition: background 0.2s;
}

.nav-menu li a:hover {
    background: rgba(255, 255, 255, 0.12);
}

.nav-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 18px;
    height: 18px;
    padding: 0 6px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.22);
    border: 1px solid rgba(255, 255, 255, 0.28);
    font-size: 0.75rem;
    font-weight: 800;
    line-height: 1;
}

/* Nombre del usuario */
.nav-user {
    display: flex;
    align-items: center;
    gap: 7px;
    color: rgba(234, 243, 255, 0.86);
    font-size: 0.9rem;
    padding: 0 12px;
}

/* Botón cerrar sesión */
.nav-logout {
    background: rgba(255, 80, 80, 0.2) !important;
    border: 1px solid rgba(255, 120, 120, 0.4);
}

.nav-logout:hover {
    background: rgba(255, 80, 80, 0.4) !important;
}

/* ===== HAMBURGUESA (oculta en desktop) ===== */
.hamburger {
    display: none;
    flex-direction: column;
    gap: 5px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
}

.hamburger span {
    display: block;
    width: 26px;
    height: 3px;
    background: #fff;
    border-radius: 3px;
    transition: 0.3s;
}

.hamburger.open span:nth-child(1) { transform: translateY(8px) rotate(45deg); }
.hamburger.open span:nth-child(2) { opacity: 0; }
.hamburger.open span:nth-child(3) { transform: translateY(-8px) rotate(-45deg); }

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .hamburger { display: flex; }

    .nav-menu {
        display: none;
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
        position: absolute;
        top: 62px;
        left: 0;
        width: 100%;
        background: linear-gradient(180deg, rgba(7,18,37,0.96), rgba(11,27,53,0.96));
        padding: 8px 0;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
    }

    .nav-menu.open { display: flex; }

    .nav-menu li { width: 100%; }

    .nav-menu li a,
    .nav-user {
        padding: 14px 24px;
        border-radius: 0;
        font-size: 1rem;
    }

    .nav-menu li a:hover { background: rgba(255, 255, 255, 0.12); }
}
</style>

<script>
(function () {
    const btn  = document.getElementById('hamburger');
    const menu = document.getElementById('nav-menu');
    btn.addEventListener('click', () => {
        btn.classList.toggle('open');
        menu.classList.toggle('open');
    });
    document.addEventListener('click', (e) => {
        if (!btn.contains(e.target) && !menu.contains(e.target)) {
            btn.classList.remove('open');
            menu.classList.remove('open');
        }
    });
})();
</script>
