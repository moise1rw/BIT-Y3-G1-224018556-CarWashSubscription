
<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/security.php';

class AuthController {

    private $user;

    public function __construct() {

        $database = new Database();
        $db = $database->connect();

        $this->user = new User($db);
    }

    // USER REGISTRATION
    public function register() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
            die("Invalid security token.");
        }

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Enter a valid username and email.";
        }

        if (strlen($password) < 8) {
            return "Password must contain at least 8 characters.";
        }

        if ($password !== $confirm_password) {
            return "Passwords do not match.";
        }

        if ($this->user->findByEmail($email)) {
            return "Email already exists.";
        }

        if ($this->user->register($username, $email, $password)) {
            return "Registration successful. You can now log in.";
        }

        return "Registration failed.";
    }


    // USER LOGIN
    public function login() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
            die("Invalid security token.");
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            return "Invalid email or password.";
        }

        $user = $this->user->findByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
if ($user['role'] === 'admin') {
    header("Location: /CarWashSubscription/public/admin.php");
} else {
    header("Location: /CarWashSubscription/public/dashboard.php");
}
exit;
            exit;
        }

        return "Invalid email or password.";
    }

}

?>
