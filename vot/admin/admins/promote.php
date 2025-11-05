<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }

// Fetch non-admin users to promote
$users = db()->query("SELECT id, username, firstname, lastname, role FROM users WHERE role <> 'admin' ORDER BY lastname, firstname")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = (int)($_POST['user_id'] ?? 0);
    if ($uid > 0) {
        $up = db()->prepare("UPDATE users SET role='admin' WHERE id = ?");
        $up->execute([$uid]);
        header('Location: ' . BASE_URL . '/admin/admins/index.php');
        exit;
    }
}
include __DIR__ . '/../../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Promote User to Admin</div>
      <div class="card-body">
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Select User</label>
            <select class="form-select" name="user_id" required>
              <option value="">Choose a user</option>
              <?php foreach ($users as $u): ?>
                <option value="<?php echo (int)$u['id']; ?>"><?php echo htmlspecialchars(($u['lastname'] . ' ' . $u['firstname']) . ' (@' . $u['username'] . ')'); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button class="btn btn-primary" type="submit">Promote</button>
          <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/admin/admins/index.php">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
