<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = db()->prepare('DELETE FROM candidates WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: ' . BASE_URL . '/admin/candidates/index.php');
exit;
