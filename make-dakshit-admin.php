<?php
// Temporary script to make a specific user an admin.
// Run once in the browser, confirm the message, then DELETE this file for security.

require_once __DIR__ . '/config/database.php';

$pdo = getConnection();

$email = 'dakshitkamboj13@gmail.com';
$newPlainPassword = '123456789';
$newHash = password_hash($newPlainPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT id, email FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    // Create the user as admin if not found
    $insert = $pdo->prepare("INSERT INTO users (name, email, password, is_admin, is_active, email_verified) VALUES (?, ?, ?, TRUE, TRUE, TRUE)");
    $insert->execute(['Admin Dakshit', $email, $newHash]);
    echo "User created and set as admin: {$email} with password {$newPlainPassword}.";
} else {
    // Update existing user to be admin
    $update = $pdo->prepare("UPDATE users SET password = ?, is_admin = TRUE, is_active = TRUE, email_verified = TRUE WHERE id = ?");
    $update->execute([$newHash, $user['id']]);
    echo "User updated and set as admin: {$email} with password {$newPlainPassword}.";
}

echo "\n\nIMPORTANT: Delete make-dakshit-admin.php after it shows success.";
