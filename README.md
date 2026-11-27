# ShineWash – Online Car Wash Subscription System

## 1. Project Description

ShineWash is a web-based Online Car Wash Subscription System developed to simplify the management of car wash services through an online platform.

The system allows customers to register accounts, manage their vehicles, view available subscription plans, and subscribe to car wash services.

Administrators can manage customers, subscription plans, and customer subscriptions.

## 2. Project Objectives

- Provide an online platform for car wash subscriptions.
- Allow customers to manage their registered vehicles.
- Simplify subscription plan selection.
- Help administrators manage customers and subscriptions.
- Improve service accessibility and management.
- Protect customer information through secure authentication.

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive design |
| JavaScript | Client-side interaction |
| Fetch API / AJAX | Live search and asynchronous requests |
| PHP | Server-side programming |
| MySQL | Database management |
| PDO | Secure database connections |
| XAMPP | Local development environment |

## 4. Main System Features

### Customer Features
- Customer registration and login.
- Secure password hashing.
- Customer dashboard.
- Vehicle registration.
- View registered vehicles.
- Edit and delete vehicles.
- View available subscription plans.
- Search subscription plans.
- Subscribe to a selected plan.
- View personal subscriptions.

### Administrator Features
- Administrator login.
- Administrator dashboard.
- Manage customers.
- Manage subscription plans.
- View customer subscriptions.
- Manage subscription statuses.

### Security Features
- PHP session authentication.
- Role-based access control.
- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- Prepared SQL statements.
- CSRF token validation.
- Server-side input validation.
- Output escaping using `htmlspecialchars()`.

## 5. Project Folder Structure

```text
CarWashSubscription/
│
├── app/
│   ├── controllers/
│   ├── models/
│   │   ├── Vehicle.php
│   │   └── Plan.php
│   │
│   └── views/
│       ├── partials/
│       │   └── header.php
│       ├── login.php
│       ├── register.php
│       ├── vehicles.php
│       ├── plans.php
│       ├── my_subscriptions.php
│       ├── manage_plans.php
│       ├── manage_users.php
│       ├── forgot_password.php
│       └── reset_password.php
│
├── config/
│   ├── database.php
│   └── security.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── public/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── plans.js
│   ├── index.php
│   ├── dashboard.php
│   ├── admin.php
│   └── admin_subscriptions.php
│
├── api/
│   └── search.php
│
├── tests/
│   └── test-plan.md
│
└── README.md
```

*Note: The structure above describes the intended project organization. Ensure every listed file exists before treating the structure as final.*

## 6. Database Design

Database name:

`car_wash_subscription`

Main database entities:

### Users
Stores customer and administrator account information.

- user_id (Primary Key)
- username
- email
- password_hash
- role
- created_at

### Vehicles
Stores vehicles registered by customers.

- vehicle_id (Primary Key)
- user_id (Foreign Key)
- plate_no
- model

### Plans
Stores available car wash subscription plans.

- plan_id (Primary Key)
- name
- price
- washes_per_month

### Subscriptions
Stores customer subscription information.

- subscription_id (Primary Key)
- user_id (Foreign Key)
- plan_id (Foreign Key)
- start_date
- end_date
- status

The database uses primary keys and foreign keys to maintain relationships between entities.

## 7. Installation and Setup

### Requirements

- Windows, Linux or macOS.
- XAMPP.
- PHP.
- MySQL.
- Web browser.
- Code editor such as Visual Studio Code.

### Step 1: Install XAMPP

Download and install XAMPP.

Start:
- Apache
- MySQL

### Step 2: Copy the Project

Copy the project folder into:

`C:\xampp\htdocs\`

The project path should be:

`C:\xampp\htdocs\CarWashSubscription`

### Step 3: Create the Database

1. Open `http://localhost/phpmyadmin`.
2. Create a database named `car_wash_subscription`.
3. Select the database.
4. Import `database/schema.sql`.
5. Import `database/seed.sql`.

### Step 4: Configure Database Connection

Open:

`config/database.php`

Configure the database host, database name, username and password to match your local MySQL configuration.

For a typical local XAMPP installation, the host is `localhost` and the username is `root`. Check your own MySQL password settings.

### Step 5: Run the Application

Open your browser and visit:

`http://localhost/CarWashSubscription/public/`

The ShineWash homepage should appear.

## 8. Important Application Routes

| Page | URL |
|---|---|
| Homepage | `/public/index.php` |
| Customer Login | `/app/views/login.php` |
| Customer Registration | `/app/views/register.php` |
| Customer Dashboard | `/public/dashboard.php` |
| Vehicle Management | `/app/views/vehicles.php` |
| Subscription Plans | `/app/views/plans.php` |
| My Subscriptions | `/app/views/my_subscriptions.php` |
| Admin Dashboard | `/public/admin.php` |
| Admin Subscriptions | `/public/admin_subscriptions.php` |
| Manage Plans | `/app/views/manage_plans.php` |
| Manage Customers | `/app/views/manage_users.php` |

## 9. Live Search API

The system uses a JSON API endpoint to support live subscription plan searching.

Example endpoint:

`/api/search.php?q=basic`

The endpoint accepts a search query and returns matching results in JSON format.

JavaScript Fetch API is used to retrieve search results without reloading the page.

## 10. User Roles

### Customer
Customers can:
- Register and log in.
- Manage their vehicles.
- View subscription plans.
- Subscribe to plans.
- View their subscriptions.

### Administrator
Administrators can:
- Manage customer accounts.
- Manage subscription plans.
- View customer subscriptions.
- Manage subscription statuses.

Access to administrator functions must be restricted to authorized administrator accounts.

## 11. Testing

The system should be tested using both successful and unsuccessful test cases.

Examples:

1. Register a new customer.
2. Register using an existing email.
3. Log in with correct credentials.
4. Log in with incorrect credentials.
5. Register a vehicle.
6. Register a duplicate vehicle plate number.
7. Edit vehicle information.
8. Delete a registered vehicle.
9. View available subscription plans.
10. Search for a subscription plan.
11. Subscribe to a plan.
12. Attempt to access an administrator page as a customer.

See `tests/test-plan.md` for the detailed test cases and expected results.

## 12. Deployment and Hosting

To publish ShineWash online:

1. Choose a PHP and MySQL hosting provider.
2. Upload the project files.
3. Create an online MySQL database.
4. Import the database schema and seed data.
5. Update the database connection settings.
6. Configure the correct website URL.
7. Enable HTTPS.
8. Test registration, login, vehicle management and subscriptions.

Never publish real database passwords or administrator credentials in a public repository.

## 13. Future Improvements

- Online payment integration.
- Email notifications.
- Subscription renewal reminders.
- Customer booking and appointment scheduling.
- Car wash service history.
- More advanced reporting for administrators.

## 14. Project Conclusion

ShineWash provides a digital solution for managing car wash subscriptions. It brings customers and administrators together through a centralized platform, making vehicle and subscription management easier and more organized.

**Project:** Online Car Wash Subscription System  
**Project Name:** ShineWash  
**Developer:** Niyogisubizo Moise  
**Course:** Business Information Technology  
**Development Environment:** XAMPP, PHP and MySQL
