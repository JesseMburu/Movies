<?php
require_once __DIR__ . '/db.php';

function ensure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_COOKIE_NAME);
        session_start();
    }
}

define('PASSWORD_COST', 12);

function current_user(): ?array
{
    ensure_session();
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function login_user(array $user): void
{
    ensure_session();
    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'profile_image' => $user['profile_image'] ?? null,
    ];
}

function logout_user(): void
{
    ensure_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function attempt_login(string $email, string $password): ?array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        return $user;
    }
    return null;
}

function register_user(string $name, string $email, string $password): array
{
    $pdo = getPDO();

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
    $stmt->execute(['email' => $email]);
    if ($stmt->fetch()) {
        throw new RuntimeException('Email already registered');
    }

    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)');
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'hash' => $hash,
    ]);

    $id = (int) $pdo->lastInsertId();
    return [
        'id' => $id,
        'name' => $name,
        'email' => $email,
        'role' => 'creator',
        'profile_image' => null,
    ];
}
