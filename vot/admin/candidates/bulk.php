<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }
$action = $_POST['action'] ?? '';
$ids = array_map('intval', $_POST['ids'] ?? []);
if (!$ids) { header('Location: ' . BASE_URL . '/admin/candidates/index.php'); exit; }
if ($action === 'delete') {
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("DELETE FROM candidates WHERE id IN ($in)");
    $stmt->execute($ids);
}
header('Location: ' . BASE_URL . '/admin/candidates/index.php');
exit;
