<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM courses WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) { header('Location: ' . BASE_URL . '/admin/courses/index.php'); exit; }
$errors = [];
$old = ['name' => $row['name']];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = trim($_POST['name'] ?? '');
    if ($old['name'] === '') $errors['name'] = 'Name is required.';
    if (empty($errors)) {
        $up = db()->prepare('UPDATE courses SET name = ? WHERE id = ?');
        $up->execute([$old['name'], $id]);
        header('Location: ' . BASE_URL . '/admin/courses/index.php');
        exit;
    }
}
include __DIR__ . '/../../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Edit Course</div>
      <div class="card-body">
        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($old['name']); ?>">
            <?php if (!empty($errors['name'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['name']); ?></div><?php endif; ?>
          </div>
          <button class="btn btn-primary" type="submit">Update</button>
          <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/admin/courses/index.php">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
