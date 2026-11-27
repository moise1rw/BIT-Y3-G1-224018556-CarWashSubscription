
<?php
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->connect();

$username = 'admin';
$email = 'admin@carwash.com';

// Temporary password: change this to your own private password.
$password = 'Admin@12345';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $db->prepare(
    "UPDATE users
     SET password_hash = :hash
     WHERE email = :email AND role = 'admin'"
);

$stmt->execute([
    ':hash' => $hash,
    ':email' => $email
]);

echo "Admin password updated successfully!";
?>
