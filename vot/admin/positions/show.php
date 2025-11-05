<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM positions WHERE id = ?');
$stmt->execute([$id]);
$pos = $stmt->fetch();
if (!$pos) { header('Location: ' . BASE_URL . '/admin/positions/index.php'); exit; }
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <div class="card-header">Position Details</div>
  <div class="card-body">
    <dl class="row">
      <dt class="col-sm-3">ID</dt><dd class="col-sm-9"><?php echo (int)$pos['id']; ?></dd>
      <dt class="col-sm-3">Name</dt><dd class="col-sm-9"><?php echo htmlspecialchars($pos['name']); ?></dd>
      <dt class="col-sm-3">Max Selection</dt><dd class="col-sm-9"><?php echo (int)$pos['max_selection']; ?></dd>
      <dt class="col-sm-3">Created At</dt><dd class="col-sm-9"><?php echo htmlspecialchars($pos['created_at']); ?></dd>
    </dl>
    <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/admin/positions/edit.php?id=<?php echo (int)$pos['id']; ?>">Edit</a>
    <a class="btn btn-danger" href="<?php echo BASE_URL; ?>/admin/positions/delete.php?id=<?php echo (int)$pos['id']; ?>" onclick="return confirm('Delete this record?');">Delete</a>
    <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/admin/positions/index.php">Back</a>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
