<?php
/**
 * Seeder utility to provision an administrator account.
 *
 * Usage (once the database is imported):
 *   php create_admin.php
 *
 * Update the $email and $password variables below before running if you need custom credentials.
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$email = 'admin@rae.local';
$password = 'Admin@123!';
$name = 'Platform Administrator';

$pdo = getPDO();

$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$stmt->execute(['email' => $email]);
$existing = $stmt->fetch();

if ($existing) {
    $update = $pdo->prepare('UPDATE users SET name = :name, password_hash = :hash, role = :role WHERE id = :id');
    $update->execute([
        'name' => $name,
        'hash' => $hash,
        'role' => 'admin',
        'id' => $existing['id'],
    ]);
    echo "Updated existing admin account for {$email}.\n";
} else {
    $insert = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, :role)');
    $insert->execute([
        'name' => $name,
        'email' => $email,
        'hash' => $hash,
        'role' => 'admin',
    ]);
    echo "Created admin account for {$email}.\n";
}

echo "Remember to remove or secure this script after seeding the administrator.\n";
