
<?php

class Plan {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // READ ALL PLANS
    public function getAll() {
        $sql = "SELECT * FROM plans ORDER BY price ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ ONE PLAN
    public function getById($plan_id) {
        $sql = "SELECT * FROM plans WHERE plan_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $plan_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE PLAN
    public function create($name, $price, $washes_per_month) {
        $sql = "INSERT INTO plans (name, price, washes_per_month)
                VALUES (:name, :price, :washes)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':price' => $price,
            ':washes' => $washes_per_month
        ]);
    }

    // UPDATE PLAN
    public function update($id, $name, $price, $washes) {
        $sql = "UPDATE plans
                SET name = :name,
                    price = :price,
                    washes_per_month = :washes
                WHERE plan_id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':price' => $price,
            ':washes' => $washes,
            ':id' => $id
        ]);
    }

    // DELETE PLAN
    public function delete($id) {
        $sql = "DELETE FROM plans WHERE plan_id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}

?>
