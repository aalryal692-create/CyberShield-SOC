<?php

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function current_user() {
    global $pdo;

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $q = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $q->execute([$_SESSION['user_id']]);

    return $q->fetch(PDO::FETCH_ASSOC);
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function is_admin() {
    return isset($_SESSION['user_role'])
        && $_SESSION['user_role'] === 'admin';
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf() {
    if (
        !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('طلب غير صالح.');
    }
}
