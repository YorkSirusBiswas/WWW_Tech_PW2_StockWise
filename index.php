
<?php

require_once __DIR__ . '/includes/auth.php';

require_login();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StockWise Dashboard</title>
</head>
<body>

<h1>Welcome to StockWise</h1>

<p>Hello, <?= e($_SESSION['full_name']) ?>!</p>

<p>Your role: <?= e($_SESSION['role']) ?></p>

<?php if ($_SESSION['role'] === 'admin'): ?>

    <h2>Administrator Dashboard</h2>
    <p>You can manage StockWise products and categories.</p>

<?php else: ?>

    <h2>Customer Dashboard</h2>
    <p>You can browse products and place orders.</p>

<?php endif; ?>

<form method="POST" action="logout.php">

    <input type="hidden" name="csrf_token"
           value="<?= e(csrf_token()) ?>">

    <button type="submit">Logout</button>

</form>

</body>
</html>
