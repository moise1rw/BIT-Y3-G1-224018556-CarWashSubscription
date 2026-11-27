
<?php
require_once __DIR__ . '/../config/security.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShineWash | Premium Car Wash Subscription</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../app/views/partials/header.php'; ?>
<!-- HERO SECTION -->   
<section class="hero">
    <div class="hero-overlay">
        <div class="hero-content">
            <span class="hero-tag">PREMIUM CAR CARE</span>

            <h1>
                Your Car Deserves<br>
                <span>To Shine Every Day.</span>
            </h1>

            <p>
                Enjoy convenient and affordable car washing
                with our flexible monthly subscription plans.
                Keep your vehicle clean without the stress.
            </p>

            <div class="hero-buttons">
  <a href="../app/views/register.php" class="btn-primary">
    Get Started
</a>
                <a href="#services" class="btn-outline">
                    Explore Services
                </a>
            </div>

            <div class="hero-stats">
                <div>
                    <h3>24/7</h3>
                    <p>Online Access</p>
                </div>

                <div>
                    <h3>Easy</h3>
                    <p>Subscriptions</p>
                </div>

                <div>
                    <h3>100%</h3>
                    <p>Convenience</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section class="services" id="services">
    <div class="section-heading">
        <span>WHAT WE OFFER</span>
        <h2>Professional Car Care Services</h2>
        <p>Everything your vehicle needs to stay clean and fresh.</p>
    </div>

    <div class="service-grid">

        <div class="service-card">
            <div class="service-icon">🚘</div>
            <h3>Exterior Washing</h3>
            <p>Keep your vehicle's exterior clean and shining.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">✨</div>
            <h3>Interior Cleaning</h3>
            <p>Enjoy a fresh and comfortable vehicle interior.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">💧</div>
            <h3>Premium Cleaning</h3>
            <p>Give your vehicle extra attention and care.</p>
        </div>

    </div>
</section>

<!-- SUBSCRIPTION -->
<section class="subscription">
    <div class="subscription-content">
        <span>SMART CAR CARE</span>
        <h2>One Subscription.<br>More Convenience.</h2>
        <p>
            Choose a monthly plan that suits your needs.
            Manage your subscription and vehicle information
            from your personal account.
        </p>

        <a href="../app/views/register.php" class="btn-primary">
    Choose Your Plan
</a>
    </div>

    <div class="subscription-image"></div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-us">
    <div class="section-heading">
        <span>WHY SHINEWASH?</span>
        <h2>Car Washing Made Simple</h2>
    </div>

    <div class="why-grid">
        <div>
            <h3>01. Easy Registration</h3>
            <p>Create your account and register your vehicle easily.</p>
        </div>

        <div>
            <h3>02. Flexible Plans</h3>
            <p>Select a subscription that matches your needs.</p>
        </div>

        <div>
            <h3>03. Account Management</h3>
            <p>Manage your vehicles and monitor your subscription.</p>
        </div>
    </div>
</section>

<!-- CALL TO ACTION -->
<section class="final-cta">
    <h2>Ready to Make Your Car Shine?</h2>
    <p>Join ShineWash today and experience convenient car care.</p>
   <a href="../app/views/register.php" class="btn-primary">
    Create Your Account
</a>
</section>

<!-- FOOTER -->
<footer class="footer">
    
    <h2>SHINE<span>WASH.</span></h2>
    <p>Premium Car Wash Subscription Management System.</p>
    <p>&copy; <?php echo date('Y'); ?> ShineWash. All rights reserved.</p>

<div class="footer-contact">
    <h3>Contact Us</h3>
    <p>
        <strong>Email:</strong>
        <a href="mailto:niyogisubizomoise@gmail.com">
            niyogisubizomoise@gmail.com
        </a>
    </p>

    <p>
        <strong>Tel:</strong>
        <a href="tel:0792600929">0792600929</a>
    </p>

    <p>
        <strong>Location:</strong> Huye District, Rwanda
    </p>
</div>

</footer>

</body>
</html>
