<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kape at Pahinga | Sign Up</title>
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
                <h1>Create Account</h1>
                <p>Join Kape at Pahinga today.</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <form action="actions/register_process.php" method="POST">
                <div class="input-group">
                    <label for="username">Username</label>
                    <div class="input-box">
                        <input type="text" id="username" name="username" placeholder="Choose a username" required minlength="3">
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="input-box">
                        <input type="password" id="password" name="password" placeholder="Min. 6 characters" required minlength="6">
                        <button type="button" id="togglePassword" class="eye-btn">Show</button>
                    </div>
                </div>

                <div class="input-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="input-box">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required minlength="6">
                    </div>
                </div>

                <button type="submit" class="btn-signin" style="margin-top: 0.5rem;">Sign Up</button>
            </form>

            <p class="signup-prompt">
                Already have an account? <a href="index.php">Sign in</a>
            </p>
        </div>
    </main>

    <footer class="bottom-footer">&copy; 2026 Kape at Pahinga</footer>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        toggleBtn.addEventListener('click', () => {
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            confirmInput.type = isHidden ? 'text' : 'password';
            toggleBtn.textContent = isHidden ? 'Hide' : 'Show';
        });
    </script>
</body>
</html>
