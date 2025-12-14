<?php
/**
 * Temporary password reset script
 */
include 'config/db_config.php';

$password = 'admin123';
$hashed = password_hash($password, PASSWORD_BCRYPT);

echo "Hashed password: " . $hashed . "\n";

// Update in database
$sql = "UPDATE admin_users SET password = ? WHERE username = 'admin'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $hashed);

if ($stmt->execute()) {
    echo "Password updated successfully!\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
} else {
    echo "Error: " . $stmt->error . "\n";
}

$stmt->close();
$conn->close();
?>
