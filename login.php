<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Fleet Management System</title>
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper-auth">
    <div class="container-auth">
        <header class="auth-header">
            <h1>Fleet System</h1>
            <h2>Welcome Back</h2>
        </header>

        <?php if (isset($_GET['error'])): ?>
            <div style="background: rgba(244, 63, 94, 0.15); border: 1px solid rgba(244, 63, 94, 0.3); color: #fb7185; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem; text-align: center; font-weight: 600;">
                Invalid Login. Please try again.
            </div>
        <?php endif; ?>

        <form action="check_login.php" method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required autocomplete="username">
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
            </div>
            <button class="btn" type="submit" style="width: 100%; margin-top: 8px;">Login</button>
        </form>
        <p style="text-align: center; margin-top: 24px; color: var(--text-muted); font-size: 0.9rem;">
            Don't have an account? <a href="signup.php" style="color: #38bdf8; text-decoration: none; font-weight: 600;">Sign Up</a>
        </p>
    </div>
</div>
</body>
</html>
