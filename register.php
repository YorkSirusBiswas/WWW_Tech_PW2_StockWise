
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
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || strlen($name) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150 ||
        strlen($password) < 8 || strlen($password) > 72 ||
        $password !== $confirm) {

        set_flash('Please check your registration details.');

    } else {

        $check = $pdo->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );
        $check->execute([$email]);

        if ($check->fetch()) {
            set_flash('Email is already registered.');
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users
                (full_name, email, password_hash, role)
                VALUES (?, ?, ?, 'customer')"
            );

            $stmt->execute([$name, $email, $hash]);

            set_flash('Registration successful. Please log in.');
            header('Location: login.php');
            exit;
        }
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
    <title>StockWise Registration</title>
</head>
<body>

<h1>Create Customer Account</h1>

<p><?= e($message) ?></p>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?= e(csrf_token()) ?>">

    <label>Full Name</label>
    <input type="text" name="full_name" maxlength="100" required>

    <label>Email</label>
    <input type="email" name="email" maxlength="150" required>

    <label>Password</label>
    <input type="password" name="password"
           minlength="8" maxlength="72" required>

    <label>Confirm Password</label>
    <input type="password" name="confirm_password"
           minlength="8" maxlength="72" required>

    <button type="submit">Register</button>

</form>

<p><a href="login.php">Already have an account? Login</a></p>

</body>
</html>
