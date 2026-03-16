<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $userModel;

    public function __construct(mysqli $conn)
    {
        $this->userModel = new User($conn);
    }

    public function login(string $username, string $password): bool
    {
        $this->ensureSession();

        $user = $this->userModel->findByCredentials($username, $password);
        if (!$user) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_name'] = $user['name'] ?? '';
        $_SESSION['user_role'] = (int)($user['tipo_usuario_id'] ?? 1);

        return true;
    }

    public function register(array $data): array
    {
        $this->ensureSession();

        $login = trim((string)($data['login'] ?? ''));
        $password = (string)($data['password'] ?? '');
        $name = trim((string)($data['name'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));

        if ($login === '' || $password === '') {
            return ['ok' => false, 'message' => 'Usuario y contraseña son obligatorios.'];
        }

        if ($this->userModel->findByLogin($login)) {
            return ['ok' => false, 'message' => 'El usuario ya existe.'];
        }

        $created = $this->userModel->create([
            'login' => $login,
            'password' => $password,
            'name' => $name,
            'email' => $email,
            'tipo_usuario_id' => 1,
            'active' => 'Y',
        ]);

        if (!$created) {
            return ['ok' => false, 'message' => 'No se pudo crear el usuario.'];
        }

        return ['ok' => true, 'message' => 'Usuario creado correctamente.'];
    }

    public function logout(string $redirectTo = '../index.php'): void
    {
        $this->ensureSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
        header('Location: ' . $redirectTo);
        exit;
    }

    public function getRedirectPathForRole(int $role): string
    {
        if ($role === 2) {
            return '../views/admin_index.php';
        }

        return '../views/paciente_index.php';
    }

    private function ensureSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $sessionDir = rtrim(sys_get_temp_dir(), '\\/') . DIRECTORY_SEPARATOR . 'medical_sessions';
            if (!is_dir($sessionDir)) {
                @mkdir($sessionDir, 0777, true);
            }
            session_save_path($sessionDir);
            session_start();
        }
    }
}
