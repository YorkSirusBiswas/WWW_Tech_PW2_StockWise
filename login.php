
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        set_flash('Invalid request. Please try again.');
        header('Location: login.php');
        exit;
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT user_id, full_name, email, password_hash, role
         FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        header('Location: index.php');
        exit;

    } else {
        set_flash('Incorrect email or password.');
        header('Location: login.php');
        exit;
    }
}

$message = get_flash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | StockWise</title>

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
            <a href="register.php">Register</a>
        </nav>
    </div>
</header>

<main class="login-container">
    <div class="login-card">

        <div class="login-heading">
            <h1>Welcome Back</h1>
            <p>Login to your StockWise account.</p>
        </div>

        <?php if ($message): ?>
            <p role="alert"><?= e($message) ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email"
                       id="email"
                       name="email"
                       placeholder="Enter your email"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter your password"
                       required>
            </div>

            <button type="submit" class="login-button">
                Login
            </button>

        </form>

        <p class="login-footer">
            Don't have an account?
            <a href="register.php">Create an account</a>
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
