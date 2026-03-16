<?php

class User
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function findByCredentials(string $login, string $password): ?array
    {
        $passwordMd5 = md5($password);
        $stmt = $this->db->prepare("SELECT login, pswd, name, email, tipo_usuario_id, active FROM sec_users WHERE login = ? AND pswd = ? AND active = 'Y' LIMIT 1");
        $stmt->bind_param('ss', $login, $passwordMd5);
        $stmt->execute();
        return $this->fetchOne($stmt);
    }

    public function findByLogin(string $login): ?array
    {
        $stmt = $this->db->prepare('SELECT login, pswd, name, email, tipo_usuario_id, active FROM sec_users WHERE login = ? LIMIT 1');
        $stmt->bind_param('s', $login);
        $stmt->execute();
        return $this->fetchOne($stmt);
    }

    public function create(array $data): bool
    {
        $login = (string)($data['login'] ?? '');
        $password = (string)($data['password'] ?? '');
        $name = (string)($data['name'] ?? '');
        $email = (string)($data['email'] ?? '');
        $tipoUsuarioId = (int)($data['tipo_usuario_id'] ?? 1);
        $active = (string)($data['active'] ?? 'Y');

        if ($login === '' || $password === '') {
            return false;
        }

        $passwordMd5 = md5($password);

        $stmt = $this->db->prepare('INSERT INTO sec_users (login, pswd, name, email, tipo_usuario_id, active) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssis', $login, $passwordMd5, $name, $email, $tipoUsuarioId, $active);

        return $stmt->execute();
    }

    private function fetchOne(mysqli_stmt $stmt): ?array
    {
        $stmt->store_result();
        if ($stmt->num_rows < 1) {
            return null;
        }

        $login = null;
        $pswd = null;
        $name = null;
        $email = null;
        $tipoUsuarioId = null;
        $active = null;

        $stmt->bind_result($login, $pswd, $name, $email, $tipoUsuarioId, $active);
        $stmt->fetch();

        return [
            'login' => $login,
            'pswd' => $pswd,
            'name' => $name,
            'email' => $email,
            'tipo_usuario_id' => $tipoUsuarioId,
            'active' => $active,
        ];
    }
}
