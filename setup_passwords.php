<?php
/**
 * Password Hash Generator
 * Run this file once to generate proper password hashes
 * Then update the init.sql file or run SQL UPDATE statements
 */

// Generate hashes for default passwords
$admin_password = 'admin123';
$user_password = 'admin123';

$admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);
$user_hash = password_hash($user_password, PASSWORD_DEFAULT);

echo "<h2>Password Hashes</h2>";
echo "<p><strong>Admin password hash:</strong></p>";
echo "<code>" . $admin_hash . "</code>";
echo "<br><br>";
echo "<p><strong>User password hash:</strong></p>";
echo "<code>" . $user_hash . "</code>";
echo "<br><br>";

echo "<h3>SQL Update Statements:</h3>";
echo "<pre>";
echo "UPDATE users SET password_hash = '" . $admin_hash . "' WHERE username = 'admin';\n";
echo "UPDATE users SET password_hash = '" . $user_hash . "' WHERE username = 'user';";
echo "</pre>";

echo "<p>Copy and run these SQL statements in phpMyAdmin or MySQL command line.</p>";
?>

