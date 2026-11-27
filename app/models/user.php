
<?php

class User {

    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Register a new user
    public function register($username, $email, $password, $role = 'customer') {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO " . $this->table .
               " (username, email, password_hash, role)
               VALUES (:username, :email, :password_hash, :role)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $password_hash,
            ':role' => $role
        ]);
    }

    // Find user by email
    public function findByEmail($email) {

        $sql = "SELECT * FROM " . $this->table .
               " WHERE email = :email LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get user by ID
    public function findById($user_id) {

        $sql = "SELECT user_id, username, email, role
                FROM users
                WHERE user_id = :user_id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':user_id' => $user_id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}
?>
