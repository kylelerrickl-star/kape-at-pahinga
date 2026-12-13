<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
$remembered_user = $_COOKIE['remember_username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kape at Pahinga | Sign In</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
     <nav class="top-nav">
        <a href="index.php">Sign In</a>
        <a href="locations.php">Locations</a>
        <a href="about.php">About Us</a>
    </nav>

    <main class="center-wrapper">
        <div class="glass-card">
            <div class="brand-header">
                <div class="cup-icon">☕</div>
                <h1>Kape at Pahinga</h1>
                <p>Welcome back! Please sign in to your account.</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success">Account created! You can now sign in.</div>
            <?php endif; ?>

            <form id="loginForm" action="actions/login_process.php" method="POST">

                <div class="input-group">
                    <label for="username">Username</label>
                    <div class="input-box">
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($remembered_user) ?>" placeholder="Enter your username" required>
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="input-box">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <button type="button" id="togglePassword" class="eye-btn">Show</button>
                    </div>
                </div>

                <div class="options-row">
                    <label class="remember-check">
                        <input type="checkbox" name="remember" <?= $remembered_user ? 'checked' : '' ?>>
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="forgot-link" onclick="alert('Contact the Cafe Admin to reset your password.'); return false;">Forgot password?</a>
                </div>

              <p id="hintText" class="hint-text">Please Fill Up First!</p>
<div class="btn-area" id="btnArea">
    <!-- Cute Pink Bear SVG -->
    <div class="pink-bear" id="pinkBear">
        <svg width="70" height="45" viewBox="0 0 100 65" fill="none" xmlns="http://w3.org">
            <!-- Ears -->
            <circle cx="28" cy="20" r="11" fill="#F48FB1"/>     
            <circle cx="28" cy="20" r="6" fill="#FCE4EC"/>
            <circle cx="72" cy="20" r="11" fill="#F48FB1"/>
            <circle cx="72" cy="20" r="6" fill="#FCE4EC"/>
            <!-- Head -->
            <ellipse cx="50" cy="36" rx="28" ry="22" fill="#F8BBD0"/>
            <!-- Eyes -->
            <circle cx="40" cy="33" r="3.5" fill="#3E2723"/>
            <circle cx="60" cy="33" r="3.5" fill="#3E2723"/>
            <!-- Blush -->
            <ellipse cx="32" cy="39" rx="4" ry="2.5" fill="#F06292" opacity="0.6"/>
            <ellipse cx="68" cy="39" rx="4" ry="2.5" fill="#F06292" opacity="0.6"/>
            <!-- Snout & Nose -->
            <ellipse cx="50" cy="41" rx="8" ry="6" fill="#FCE4EC"/>
            <ellipse cx="50" cy="39" rx="3.5" ry="2.5" fill="#5D4037"/>
        </svg>
    </div>

    <button type="submit" id="signinBtn" class="btn-signin locked">Sign In</button>

    <!-- Pink Bear Paws na nakahawak sa ibabaw ng button -->
    <div class="bear-paws" id="bearPaws">
        <span class="paw left-paw"></span>
        <span class="paw right-paw"></span>
    </div>
</div>


            </form>

            <p class="signup-prompt">
                Don't have an account? <a href="register.php">Sign up</a>
            </p>
        </div>
    </main>

    <footer class="bottom-footer">&copy; 2026 Kape at Pahinga</footer>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passInput = document.getElementById('password');
        toggleBtn.addEventListener('click', () => {
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            toggleBtn.textContent = isHidden ? 'Hide' : 'Show';
        });
    </script>
    <script src="assets/js/login.js"></script>
</body>
</html>
