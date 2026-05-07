<?php
// index.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accessible Infrastructure - PWD Support</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar" role="navigation" aria-label="Main navigation">
        <div class="container">
            <div class="nav-brand">
                <h1>♿ Accessible India</h1>
            </div>
            <div class="nav-menu">
                <a href="#home">Home</a>
                <a href="#problems">Common Problems</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard/user_dashboard.php" class="btn-primary">Dashboard</a>
                    <a href="logout.php" class="btn-secondary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-primary">Login</a>
                    <a href="signup.php" class="btn-secondary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <section id="home" class="hero">
            <div class="container">
                <h2>Report Infrastructure Problems</h2>
                <p>Help us make our cities more accessible for Persons with Disabilities</p>
                <div class="accessibility-controls">
                    <button id="increase-font" aria-label="Increase font size">A+</button>
                    <button id="decrease-font" aria-label="Decrease font size">A-</button>
                    <button id="high-contrast" aria-label="Toggle high contrast">High Contrast</button>
                </div>
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <a href="signup.php" class="cta-button">Get Started</a>
                <?php else: ?>
                    <a href="dashboard/user_dashboard.php" class="cta-button">Go to Dashboard</a>
                <?php endif; ?>
            </div>
        </section>

        <section id="problems" class="problems-section">
            <div class="container">
                <h2>Common Infrastructure Problems</h2>
                <div class="problems-grid">
                    <div class="problem-card">
                        <h3>🚫 Broken Ramps</h3>
                        <p>Damaged or missing wheelchair ramps at public buildings</p>
                    </div>
                    <div class="problem-card">
                        <h3>⚠️ No Tactile Paving</h3>
                        <p>Missing tactile indicators for visually impaired</p>
                    </div>
                    <div class="problem-card">
                        <h3>🚽 Inaccessible Washrooms</h3>
                        <p>Lack of accessible toilet facilities</p>
                    </div>
                    <div class="problem-card">
                        <h3>🔊 Non-functional Elevators</h3>
                        <p>Broken elevators with no voice announcements</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 Accessible Infrastructure Initiative. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>