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

$errors = [];
$old = ['name' => $pos['name'], 'max_selection' => (int)$pos['max_selection']];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = trim($_POST['name'] ?? '');
    $old['max_selection'] = (int)($_POST['max_selection'] ?? 1);
    if ($old['name'] === '') $errors['name'] = 'Name is required.';
    if ($old['max_selection'] < 1) $errors['max_selection'] = 'Max selection must be at least 1.';
    if (empty($errors)) {
        $up = db()->prepare('UPDATE positions SET name = ?, max_selection = ? WHERE id = ?');
        $up->execute([$old['name'], $old['max_selection'], $id]);
        header('Location: ' . BASE_URL . '/admin/positions/index.php');
        exit;
    }
}
include __DIR__ . '/../../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Edit Position</div>
      <div class="card-body">
        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($old['name']); ?>">
            <?php if (!empty($errors['name'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['name']); ?></div><?php endif; ?>
          </div>
          <div class="mb-3">
            <label class="form-label">Max Selection</label>
            <input type="number" min="1" name="max_selection" class="form-control" value="<?php echo (int)$old['max_selection']; ?>">
            <?php if (!empty($errors['max_selection'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['max_selection']); ?></div><?php endif; ?>
          </div>
          <button class="btn btn-primary" type="submit">Update</button>
          <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/admin/positions/index.php">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
