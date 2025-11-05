<?php
require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Idle timeout lock
if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
        // lock
        $_SESSION['locked'] = true;
    }
}
$_SESSION['last_activity'] = time();

function require_login(): void {
    if (empty($_SESSION['user'])) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
    if (!empty($_SESSION['locked'])) {
        header('Location: ' . BASE_URL . '/auth/lock.php');
        exit;
    }
}

function is_admin(): bool {
    return !empty($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin';
}
