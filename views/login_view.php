<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCl - Acceso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>/style/style.css">
</head>
<body>
<div class="wrapper">

    <div class="left-side d-flex align-items-center justify-content-center p-4">
        <div class="login-card w-100">

            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle mb-3" style="width:70px;height:70px;">
                    <i class="fa-solid fa-staff-snake fs-2 text-primary"></i>
                </div>
                <h1 class="h3 fw-bold mb-1">MediCall</h1>
                <p class="text-muted small">Sistema de gestión médica inteligente</p>
            </div>

            <ul class="nav nav-pills nav-fill mb-4 login-tabs rounded-pill border">
                <li class="nav-item">
                    <button class="nav-link active rounded-pill fw-semibold tab-btn" data-tab="login">Ingresar</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill fw-semibold tab-btn" data-tab="register">Registrarse</button>
                </li>
            </ul>

            <form id="form-login" action="<?= $baseUrl ?>/index.php?route=login" method="POST">
                <div class="form-floating mb-3">
                    <i class="fa-solid fa-user input-icon"></i>
                    <input type="text" name="username" id="f-user" class="form-control rounded-pill" placeholder="Usuario" required>
                    <label for="f-user">Usuario</label>
                </div>

                <div class="form-floating mb-3 position-relative">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input type="password" name="password" id="login-pass" class="form-control rounded-pill" placeholder="Contraseña" required>
                    <label for="login-pass">Contraseña</label>
                    <button type="button" class="toggle-pass btn btn-link position-absolute top-50 end-0 translate-middle-y me-2 text-secondary" data-target="login-pass">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold py-3 shadow-sm">INGRESAR</button>
                </div>

                <?php if ($errorLogin): ?>
                    <div class="alert alert-danger mt-3 rounded-pill text-center py-2 small">Credenciales incorrectas</div>
                <?php endif; ?>
            </form>

            <form id="form-register" class="hidden" action="<?= $baseUrl ?>/index.php?route=register" method="POST">
                <div class="form-floating mb-3">
                    <i class="fa-solid fa-user-plus input-icon"></i>
                    <input type="text" name="login" id="r-user" class="form-control rounded-pill" placeholder="Usuario" required>
                    <label for="r-user">Nuevo Usuario</label>
                </div>
                <div class="form-floating mb-3">
                    <i class="fa-solid fa-envelope input-icon"></i>
                    <input type="email" name="email" id="r-email" class="form-control rounded-pill" placeholder="Email" required>
                    <label for="r-email">Email</label>
                </div>
                <div class="form-floating mb-3">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input type="password" name="password" id="reg-pass" class="form-control rounded-pill" placeholder="Contraseña" required>
                    <label for="reg-pass">Contraseña</label>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg rounded-pill fw-bold py-3 shadow-sm">CREAR CUENTA</button>
                </div>
            </form>

        </div>
    </div>

    <div class="right-side d-none d-md-flex align-items-end p-5">
        <div class="text-white">
            <h2 class="display-4 fw-bold">Medical SaaS</h2>
            <p class="fs-5 opacity-75">Tu gestión médica, simplificada y en la nube.</p>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const tabs = document.querySelectorAll('.tab-btn');
    const formLogin = document.getElementById('form-login');
    const formReg = document.getElementById('form-register');

    tabs.forEach(btn => {
        btn.addEventListener('click', () => {
            tabs.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const target = btn.dataset.tab;
            formLogin.classList.toggle('hidden', target !== 'login');
            formReg.classList.toggle('hidden', target !== 'register');
        });
    });

    document.querySelectorAll('.toggle-pass').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            const icon = btn.querySelector('i');
            const isPass = input.type === 'password';
            input.type = isPass ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !isPass);
            icon.classList.toggle('fa-eye-slash', isPass);
        });
    });
</script>
</body>
</html>