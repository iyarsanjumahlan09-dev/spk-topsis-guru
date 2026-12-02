<?php
require_once 'Database.php';
class User {
    public function login(string $username, string $password): bool {
        $s = Database::conn()->prepare('SELECT * FROM user WHERE username=?');
        $s->execute([$username]);
        $u = $s->fetch();
        if ($u && password_verify($password, $u['password'])) {
            $_SESSION['user'] = $u;
            return true;
        }
        return false;
    }
    public function logout(): void { session_destroy(); }
}
