<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../lib/pagination.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }

$total = (int)db()->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$pg = paginate($total, 5);
$stmt = db()->prepare("SELECT * FROM users WHERE role='student' ORDER BY id DESC LIMIT :lim OFFSET :off");
$stmt->bindValue(':lim', $pg['perPage'], PDO::PARAM_INT);
$stmt->bindValue(':off', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Students</h4>
  <div>
    <a class="btn btn-success disabled" href="#" tabindex="-1" aria-disabled="true"><i class="fa fa-plus me-1"></i>Add Student (Coming Soon)</a>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead><tr><th>ID</th><th>Firstname</th><th>Lastname</th><th>Username</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="7" class="text-center">No records</td></tr>
      <?php else: foreach ($rows as $r): ?>
        <tr>
          <td><?php echo (int)$r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['firstname']); ?></td>
          <td><?php echo htmlspecialchars($r['lastname']); ?></td>
          <td><?php echo htmlspecialchars($r['username']); ?></td>
          <td><?php echo htmlspecialchars($r['email']); ?></td>
          <td><?php echo htmlspecialchars($r['phone']); ?></td>
          <td>
            <a class="btn btn-sm btn-outline-secondary disabled" href="#" tabindex="-1">Details</a>
            <a class="btn btn-sm btn-primary disabled" href="#" tabindex="-1">Edit</a>
            <a class="btn btn-sm btn-danger disabled" href="#" tabindex="-1">Delete</a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<div class="d-flex justify-content-between align-items-center">
  <div class="text-muted">Total Records: <?php echo $total; ?></div>
  <nav aria-label="Pagination">
    <ul class="pagination">
      <?php $prev = max(1, $pg['page'] - 1); $next = min($pg['pages'], $pg['page'] + 1); ?>
      <li class="page-item <?php echo $pg['page']==1?'disabled':''; ?>"><a class="page-link" href="?page=<?php echo $prev; ?>">Previous</a></li>
      <li class="page-item disabled"><span class="page-link"><?php echo $pg['page']; ?> of <?php echo $pg['pages']; ?> Pages</span></li>
      <li class="page-item <?php echo $pg['page']==$pg['pages']?'disabled':''; ?>"><a class="page-link" href="?page=<?php echo $next; ?>">Next</a></li>
    </ul>
  </nav>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
