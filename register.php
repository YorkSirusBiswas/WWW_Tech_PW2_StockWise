
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        set_flash('Invalid request. Please try again.');
        header('Location: register.php');
        exit;
    }

    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Validate registration details.
    if (
        $name === '' ||
        strlen($name) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150 ||
        strlen($password) < 8 ||
        strlen($password) > 72 ||
        $password !== $confirm
    ) {
        set_flash(
            'Please check your details. Password must be at least 8 characters and match.'
        );

        header('Location: register.php');
        exit;
    }

    // Check whether email already exists.
    $stmt = $pdo->prepare(
        "SELECT user_id FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    if ($stmt->fetch()) {

        set_flash('Email is already registered.');

    } else {

        // Create customer account with hashed password.
        $stmt = $pdo->prepare(
            "INSERT INTO users
             (full_name, email, password_hash, role)
             VALUES (?, ?, ?, 'customer')"
        );

        $stmt->execute([
            $name,
            $email,
            password_hash($password, PASSWORD_DEFAULT)
        ]);

        set_flash('Registration successful. Please log in.');

        header('Location: login.php');
        exit;
    }

    header('Location: register.php');
    exit;
}

$message = get_flash();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | StockWise</title>

    <link rel="stylesheet" href="frontend/style.css">
    <link rel="stylesheet" href="frontend/login.css">
</head>

<body class="login-page">

<header class="site-header">

    <div class="header-container">

        <a href="frontend/index.html" class="logo">StockWise</a>

        <nav class="main-nav">
            <a href="frontend/index.html">Home</a>
            <a href="frontend/products.php">Products</a>
            <a href="login.php">Login</a>
        </nav>

    </div>

</header>

<main class="login-container">

    <div class="login-card">

        <div class="login-heading">
            <h1>Create Account</h1>
            <p>Register for your StockWise customer account.</p>
        </div>

        <?php if ($message): ?>
            <p role="alert"><?= e($message) ?></p>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <div class="form-group">

                <label for="full_name">Full Name</label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    maxlength="100"
                    placeholder="Enter your full name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="150"
                    placeholder="Enter your email"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    maxlength="72"
                    placeholder="Minimum 8 characters"
                    required
                >

            </div>

            <div class="form-group">

                <label for="confirm_password">Confirm Password</label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    minlength="8"
                    maxlength="72"
                    placeholder="Confirm your password"
                    required
                >

            </div>

            <button type="submit" class="login-button">
                Create Account
            </button>

        </form>

        <p class="login-footer">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

</main>

<footer class="site-footer">

    <div class="footer-content">
        <p><strong>StockWise</strong> — Inventory Management System</p>
        <p>Developed by Team ByteStock</p>
        <p>© 2026 StockWise. All rights reserved.</p>
    </div>

</footer>

</body>
</html>
