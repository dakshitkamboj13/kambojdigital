<?php
require_once 'config/database.php';

try {
    $pdo = getConnection();
    
    // Default admin credentials
    $email = 'admin@kambojdigital.com';
    $password = 'admin123';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Update existing admin password
        $stmt = $pdo->prepare("UPDATE users SET password = ?, is_admin = 1, is_active = 1 WHERE email = ?");
        $stmt->execute([$hashedPassword, $email]);
        echo "<h1>Success!</h1>";
        echo "<p>Password for <strong>$email</strong> has been reset to: <strong>$password</strong></p>";
    } else {
        // Create new admin user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, is_admin, is_active, email_verified) VALUES (?, ?, ?, 1, 1, 1)");
        $stmt->execute(['Admin', $email, $hashedPassword]);
        echo "<h1>Success!</h1>";
        echo "<p>New admin user created.</p>";
        echo "<p>Email: <strong>$email</strong></p>";
        echo "<p>Password: <strong>$password</strong></p>";
    }
    
    echo "<p><a href='auth/login.php'>Go to Login Page</a></p>";
    echo "<p style='color: red; margin-top: 20px;'><strong>IMPORTANT:</strong> Please delete this file (reset_admin.php) after use for security reasons.</p>";
    
} catch (PDOException $e) {
    echo "<h1>Error</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
