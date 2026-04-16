<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const SPORTZONE_ADMIN_EMAIL = 'admin@gmail.com';
const SPORTZONE_ADMIN_PASSWORD = '1234';

function auth_ensure_users_table(PDO $pdo): void
{
    static $initialized = false;
    if ($initialized) {
        return;
    }

    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(120) NOT NULL,
        email VARCHAR(190) NOT NULL UNIQUE,
        phone VARCHAR(20) NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        role ENUM('user','admin') NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $pdo->exec($sql);

    // Backward-compatible migration for existing installations.
    $columns = $pdo->query("SHOW COLUMNS FROM users LIKE 'password_hash'")->fetchAll();
    if (count($columns) === 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL AFTER phone");

        $defaultHash = password_hash('temp1234', PASSWORD_DEFAULT);
        $fillStmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE password_hash IS NULL');
        $fillStmt->execute([$defaultHash]);

        $pdo->exec("ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL");
    }

    auth_seed_admin_account($pdo);
    $initialized = true;
}

function auth_seed_admin_account(PDO $pdo): void
{
    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([SPORTZONE_ADMIN_EMAIL]);
    $existing = $stmt->fetch();

    $adminHash = password_hash(SPORTZONE_ADMIN_PASSWORD, PASSWORD_DEFAULT);

    if (!$existing) {
        $insert = $pdo->prepare('INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, "admin")');
        $insert->execute(['Administrator', SPORTZONE_ADMIN_EMAIL, '0000000000', $adminHash]);
        return;
    }

    $update = $pdo->prepare('UPDATE users SET role = "admin", password_hash = ? WHERE id = ?');
    $update->execute([$adminHash, (int)$existing['id']]);
}

function auth_is_logged_in(): bool
{
    return isset($_SESSION['auth_user']) && is_array($_SESSION['auth_user']);
}

function auth_user(): ?array
{
    if (!auth_is_logged_in()) {
        return null;
    }

    return $_SESSION['auth_user'];
}

function auth_role(): string
{
    return auth_user()['role'] ?? 'guest';
}

function auth_is_admin(): bool
{
    return auth_role() === 'admin';
}

function auth_login(array $user): void
{
    $_SESSION['auth_user'] = [
        'id' => $user['id'] ?? null,
        'name' => $user['name'] ?? 'User',
        'email' => $user['email'] ?? '',
        'role' => $user['role'] ?? 'user',
    ];
}

function auth_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function auth_get_return_path(string $default = '/sportzone/upcoming_matches.php'): string
{
    $return = $_GET['return'] ?? $_POST['return'] ?? '';
    if (!is_string($return) || $return === '') {
        return $default;
    }

    if (!str_starts_with($return, '/sportzone/')) {
        return $default;
    }

    return $return;
}

function auth_require_login(string $returnPath): void
{
    if (auth_is_logged_in()) {
        return;
    }

    header('Location: /sportzone/login.php?return=' . urlencode($returnPath));
    exit;
}

function auth_require_admin(string $returnPath): void
{
    if (auth_is_admin()) {
        return;
    }

    header('Location: /sportzone/login.php?return=' . urlencode($returnPath));
    exit;
}

function auth_register_user(PDO $pdo, string $fullName, string $email, string $phone, string $password): array
{
    auth_ensure_users_table($pdo);

    $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([$email]);
    if ($check->fetch()) {
        return ['ok' => false, 'message' => 'Email is already registered.'];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $insert = $pdo->prepare('INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, "user")');
    $insert->execute([$fullName, $email, $phone, $hash]);

    return ['ok' => true, 'message' => 'Registration successful. Please login.'];
}

function auth_login_with_password(PDO $pdo, string $email, string $password): bool
{
    auth_ensure_users_table($pdo);

    $stmt = $pdo->prepare('SELECT id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        return false;
    }

    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }

    auth_login([
        'id' => (int)$user['id'],
        'name' => $user['full_name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ]);

    return true;
}
