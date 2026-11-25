<?php
// Run from terminal: php scripts/create_admin.php
require_once __DIR__ . '/../app/includes/db.php';
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("CLI only.\n"); }
echo "Create administrator account\n";
echo "Username: ";
$username = trim((string)fgets(STDIN));
echo "Password (minimum 12 characters): ";
$password = trim((string)fgets(STDIN));
if (!preg_match('/^[a-zA-Z0-9_.-]{3,80}$/', $username)) { fwrite(STDERR, "Invalid username format.\n"); exit(1); }
if (strlen($password) < 12) { fwrite(STDERR, "Password must be at least 12 characters.\n"); exit(1); }
$stmt = db()->prepare('INSERT INTO admin_users(username,password_hash) VALUES(?,?)');
try { $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]); echo "Admin created successfully. You can now sign in.\n"; }
catch (PDOException $e) { fwrite(STDERR, "Could not create admin. Username may already exist, or database connection failed.\n"); exit(1); }
