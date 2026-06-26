<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Fleet Management System</title>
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
            <h2>Create Account</h2>
        </header>

        <form action="register.php" method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required autocomplete="username">
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required autocomplete="new-password">
            </div>
            <button class="btn" type="submit" style="width: 100%; margin-top: 8px;">Sign Up</button>
        </form>
        <p style="text-align: center; margin-top: 24px; color: var(--text-muted); font-size: 0.9rem;">
            Already have an account? <a href="login.php" style="color: #38bdf8; text-decoration: none; font-weight: 600;">Login</a>
        </p>
    </div>
</div>
</body>
</html>