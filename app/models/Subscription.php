
<?php

class Subscription {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE: Add a new subscription
    public function create($user_id, $vehicle_id, $plan_id, $start_date, $end_date) {

        $sql = "INSERT INTO subscriptions
                (user_id, vehicle_id, plan_id, start_date, end_date, status)
                VALUES
                (:user_id, :vehicle_id, :plan_id, :start_date, :end_date, 'pending')";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':user_id' => $user_id,
            ':vehicle_id' => $vehicle_id,
            ':plan_id' => $plan_id,
            ':start_date' => $start_date,
            ':end_date' => $end_date
        ]);
    }

    // READ: Get subscriptions belonging to one customer
    public function getByUser($user_id) {

        $sql = "SELECT
                    subscriptions.*,
                    plans.name AS plan_name,
                    plans.price,
                    vehicles.plate_no,
                    vehicles.model
                FROM subscriptions
                INNER JOIN plans
                    ON subscriptions.plan_id = plans.plan_id
                INNER JOIN vehicles
                    ON subscriptions.vehicle_id = vehicles.vehicle_id
                WHERE subscriptions.user_id = :user_id
                ORDER BY subscriptions.subscription_id DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':user_id' => $user_id
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ: Get one subscription
    public function getById($subscription_id) {

        $sql = "SELECT * FROM subscriptions
                WHERE subscription_id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':id' => $subscription_id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE: Change subscription status
    public function updateStatus($subscription_id, $status) {

        $allowedStatuses = [
            'pending',
            'active',
            'expired',
            'cancelled'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $sql = "UPDATE subscriptions
                SET status = :status
                WHERE subscription_id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':id' => $subscription_id
        ]);
    }

    // DELETE: Remove a subscription
    public function delete($subscription_id) {

        $sql = "DELETE FROM subscriptions
                WHERE subscription_id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $subscription_id
        ]);
    }

}

?>
