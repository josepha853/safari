<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../lib/pagination.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }

// Count
$total = (int)db()->query("SELECT COUNT(*) FROM positions")->fetchColumn();
$pg = paginate($total, 5);

$stmt = db()->prepare("SELECT * FROM positions ORDER BY id DESC LIMIT :lim OFFSET :off");
$stmt->bindValue(':lim', $pg['perPage'], PDO::PARAM_INT);
$stmt->bindValue(':off', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Positions</h4>
  <div>
    <a class="btn btn-success" href="<?php echo BASE_URL; ?>/admin/positions/new.php"><i class="fa fa-plus me-1"></i>Add Position</a>
  </div>
</div>
<form method="post" action="<?php echo BASE_URL; ?>/admin/positions/bulk.php" onsubmit="return confirm('Are you sure to apply this action to selected records?');">
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th style="width:32px"><input type="checkbox" id="chkAll" onclick="document.querySelectorAll('.chk').forEach(c=>c.checked=this.checked);"></th>
          <th>ID</th>
          <th>Name</th>
          <th>Max Selection</th>
          <th>Created</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="6" class="text-center">No records</td></tr>
      <?php else: foreach ($rows as $r): ?>
        <tr>
          <td><input type="checkbox" class="chk" name="ids[]" value="<?php echo (int)$r['id']; ?>"></td>
          <td><?php echo (int)$r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['name']); ?></td>
          <td><?php echo (int)$r['max_selection']; ?></td>
          <td><?php echo htmlspecialchars($r['created_at']); ?></td>
          <td class="table-actions">
            <a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL; ?>/admin/positions/show.php?id=<?php echo (int)$r['id']; ?>">Details</a>
            <a class="btn btn-sm btn-primary" href="<?php echo BASE_URL; ?>/admin/positions/edit.php?id=<?php echo (int)$r['id']; ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="<?php echo BASE_URL; ?>/admin/positions/delete.php?id=<?php echo (int)$r['id']; ?>" onclick="return confirm('Delete this record?');">Delete</a>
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
        <option value="set_max">Set Max Selection</option>
      </select>
      <input type="number" name="max_selection" class="form-control d-inline-block w-auto me-2" min="1" placeholder="Max" />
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
