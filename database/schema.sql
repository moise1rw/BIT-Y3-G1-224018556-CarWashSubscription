
USE car_wash_subscription;

-- 1. USERS TABLE
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- 2. VEHICLES TABLE
CREATE TABLE vehicles (
    vehicle_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plate_no VARCHAR(30) NOT NULL UNIQUE,
    model VARCHAR(100) NOT NULL,

    CONSTRAINT fk_vehicle_user
    FOREIGN KEY (user_id)
    REFERENCES users(user_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;


-- 3. PLANS TABLE
CREATE TABLE plans (
    plan_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    washes_per_month INT NOT NULL,

    CHECK (price >= 0),
    CHECK (washes_per_month > 0)
) ENGINE=InnoDB;


-- 4. SUBSCRIPTIONS TABLE
CREATE TABLE subscriptions (
    subscription_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plan_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('active', 'expired', 'cancelled', 'pending')
        DEFAULT 'pending',

    CONSTRAINT fk_subscription_user
    FOREIGN KEY (user_id)
    REFERENCES users(user_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    CONSTRAINT fk_subscription_plan
    FOREIGN KEY (plan_id)
    REFERENCES plans(plan_id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    CHECK (end_date >= start_date)
) ENGINE=InnoDB;
