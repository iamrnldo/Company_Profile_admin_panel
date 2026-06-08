<?php
// seed.php - Run once to reset/add admin user
require_once 'config/database.php';

$conn = getConnection();

// New credentials - CHANGE THESE!
$name     = 'Administrator';
$email    = 'admin@company.com';
$password = 'admin123'; // your new password
$status   = 'aktif';

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Check if email already exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param('s', $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // Update existing user
    $stmt = $conn->prepare("UPDATE users SET password = ?, status = ? WHERE email = ?");
    $stmt->bind_param('sss', $hashedPassword, $status, $email);
    $stmt->execute();
    echo "✅ Password updated for: $email <br>";
    echo "📧 Email: $email <br>";
    echo "🔑 Password: $password <br>";
} else {
    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $name, $email, $hashedPassword, $status);
    $stmt->execute();
    echo "✅ New user created! <br>";
    echo "📧 Email: $email <br>";
    echo "🔑 Password: $password <br>";
}

$conn->close();
echo "<br>⚠️ <strong>DELETE seed.php after use!</strong>";
?>