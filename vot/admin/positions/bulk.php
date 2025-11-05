<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }

$action = $_POST['action'] ?? '';
$ids = array_map('intval', $_POST['ids'] ?? []);
if (!$ids) { header('Location: ' . BASE_URL . '/admin/positions/index.php'); exit; }

if ($action === 'delete') {
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("DELETE FROM positions WHERE id IN ($in)");
    $stmt->execute($ids);
} elseif ($action === 'set_max') {
    $max = max(1, (int)($_POST['max_selection'] ?? 1));
    $in = implode(',', array_fill(0, count($ids), '?'));
    $params = $ids;
    $stmt = db()->prepare("UPDATE positions SET max_selection = $max WHERE id IN ($in)");
    $stmt->execute($params);
}

header('Location: ' . BASE_URL . '/admin/positions/index.php');
exit;
