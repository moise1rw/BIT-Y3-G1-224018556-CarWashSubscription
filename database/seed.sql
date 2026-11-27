
USE car_wash_subscription;


INSERT INTO users (username, email, password_hash, role)
VALUES
('admin', 'admin@carwash.com', 'TEMP_HASH_ADMIN', 'admin'),
('moise', 'moise@gmail.com', 'TEMP_HASH_MOISE', 'customer'),
('john', 'john@gmail.com', 'TEMP_HASH_JOHN', 'customer');


-- 2. INSERT VEHICLES

INSERT INTO vehicles (user_id, plate_no, model)
VALUES
(2, 'RAA123A', 'Toyota Corolla'),
(2, 'RAB456B', 'Toyota RAV4'),
(3, 'RAC789C', 'Honda Civic');


-- 3. INSERT PLANS

INSERT INTO plans (name, price, washes_per_month)
VALUES
('Basic Plan', 10000.00, 2),
('Standard Plan', 20000.00, 4),
('Premium Plan', 35000.00, 8);


-- 4. INSERT SUBSCRIPTIONS

INSERT INTO subscriptions
(user_id, plan_id, start_date, end_date, status)
VALUES
(2, 1, '2026-11-01', '2026-11-30', 'active'),
(3, 2, '2026-11-01', '2026-11-30', 'active');
