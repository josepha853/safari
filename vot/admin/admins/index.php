<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../lib/pagination.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }

$total = (int)db()->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
$pg = paginate($total, 5);
$stmt = db()->prepare("SELECT * FROM users WHERE role='admin' ORDER BY id DESC LIMIT :lim OFFSET :off");
$stmt->bindValue(':lim', $pg['perPage'], PDO::PARAM_INT);
$stmt->bindValue(':off', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Admin Accounts</h4>
  <div>
    <a class="btn btn-success" href="<?php echo BASE_URL; ?>/admin/admins/new.php"><i class="fa fa-user-plus me-1"></i>Create Admin</a>
    <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/admins/promote.php"><i class="fa fa-arrow-up me-1"></i>Promote User</a>
  </div>
</div>
<form method="post" action="<?php echo BASE_URL; ?>/admin/admins/bulk.php" onsubmit="return confirm('Apply action to selected admins?');">
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead><tr>
        <th style="width:32px"><input type="checkbox" id="chkAll" onclick="document.querySelectorAll('.chk').forEach(c=>c.checked=this.checked);"></th>
        <th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Phone</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="7" class="text-center">No records</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <tr>
            <td><input type="checkbox" class="chk" name="ids[]" value="<?php echo (int)$r['id']; ?>"></td>
            <td><?php echo (int)$r['id']; ?></td>
            <td><?php echo htmlspecialchars($r['firstname'].' '.$r['lastname']); ?></td>
            <td><?php echo htmlspecialchars($r['username']); ?></td>
            <td><?php echo htmlspecialchars($r['email']); ?></td>
            <td><?php echo htmlspecialchars($r['phone']); ?></td>
            <td>
              <a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL; ?>/admin/admins/show.php?id=<?php echo (int)$r['id']; ?>">Details</a>
              <a class="btn btn-sm btn-primary" href="<?php echo BASE_URL; ?>/admin/admins/edit.php?id=<?php echo (int)$r['id']; ?>">Edit</a>
              <a class="btn btn-sm btn-danger" href="<?php echo BASE_URL; ?>/admin/admins/delete.php?id=<?php echo (int)$r['id']; ?>" onclick="return confirm('Delete this admin?');">Delete</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
  <div class="d-flex justify-content-between align-items-center">
    <div>
      <select name="action" class="form-select d-inline-block w-auto me-2" required>
        <option value="">Bulk Actions</option>
        <option value="delete">Delete Selected</option>
      </select>
      <button class="btn btn-outline-secondary" type="submit">Apply</button>
    </div>
    <div class="text-muted">Total Records: <?php echo $total; ?></div>
  </div>
</form>
<nav class="mt-3" aria-label="Pagination">
  <ul class="pagination">
    <?php $prev = max(1, $pg['page'] - 1); $next = min($pg['pages'], $pg['page'] + 1); ?>
    <li class="page-item <?php echo $pg['page']==1?'disabled':''; ?>"><a class="page-link" href="?page=<?php echo $prev; ?>">Previous</a></li>
    <li class="page-item disabled"><span class="page-link"><?php echo $pg['page']; ?> of <?php echo $pg['pages']; ?> Pages</span></li>
    <li class="page-item <?php echo $pg['page']==$pg['pages']?'disabled':''; ?>"><a class="page-link" href="?page=<?php echo $next; ?>">Next</a></li>
  </ul>
</nav>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
