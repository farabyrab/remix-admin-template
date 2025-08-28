<?php
session_start();

function isAuthenticated(): bool {
    return isset($_SESSION['user']);
}

function requireAuth(): void {
    if (!isAuthenticated()) {
        header('Location: /public/login.php');
        exit;
    }
}

function login(string $username, string $password): bool {
    // Simple demo auth; replace with DB in production
    $validUser = 'admin';
    $validPass = 'admin123';
    if ($username === $validUser && $password === $validPass) {
        $_SESSION['user'] = [
            'username' => $username,
            'name' => 'Admin',
            'email' => 'admin@example.com'
        ];
        return true;
    }
    return false;
}

function logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
    header('Location: /public/login.php');
    exit;
}

?>

