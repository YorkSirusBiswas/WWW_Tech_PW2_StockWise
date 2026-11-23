
<?php

require_once __DIR__ . '/../config/session.php';

// Generate a CSRF token.
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Verify a submitted CSRF token.
function verify_csrf() {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

// Escape output to help prevent XSS.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Check whether a user is logged in.
function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: /StockWise/login.php');
        exit;
    }
}

// Check the user's role.
function require_role($role) {
    require_login();

    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        exit('Access denied.');
    }
}

// Save a temporary message.
function set_flash($message) {
    $_SESSION['flash'] = $message;
}

// Display and remove a temporary message.
function get_flash() {
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);

    return $message;
}
