<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../lib/pagination.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }

// Handle inline operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add' && isset($_POST['student_id'], $_POST['user_id'])) {
            $stmt = db()->prepare("INSERT INTO voters (student_id, user_id, has_voted) VALUES (?, ?, 0)");
            $stmt->execute([$_POST['student_id'], $_POST['user_id']]);
            header('Location: index.php');
            exit;
        } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
            $stmt = db()->prepare("DELETE FROM voters WHERE id = ?");
            $stmt->execute([$_POST['id']]);
            header('Location: index.php');
            exit;
        } elseif ($_POST['action'] === 'bulk_delete' && isset($_POST['ids'])) {
            $placeholders = implode(',', array_fill(0, count($_POST['ids']), '?'));
            $stmt = db()->prepare("DELETE FROM voters WHERE id IN ($placeholders)");
            $stmt->execute($_POST['ids']);
            header('Location: index.php');
            exit;
        }
    }
}

$total = (int)db()->query("SELECT COUNT(*) FROM voters")->fetchColumn();
$pg = paginate($total, 5);
$stmt = db()->prepare("SELECT v.*, u.username, u.firstname, u.lastname FROM voters v LEFT JOIN users u ON u.id=v.user_id ORDER BY v.id DESC LIMIT :lim OFFSET :off");
$stmt->bindValue(':lim', $pg['perPage'], PDO::PARAM_INT);
$stmt->bindValue(':off', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Voters</h4>
  <div>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addVoterModal"><i class="fa fa-plus me-1"></i>Add Voter</button>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead><tr><th>ID</th><th>Student ID</th><th>User</th><th>Has Voted</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="6" class="text-center">No records</td></tr>
      <?php else: foreach ($rows as $r): ?>
        <tr>
          <td><input type="checkbox" name="ids[]" value="<?php echo (int)$r['id']; ?>" class="form-check-input row-select"></td>
          <td><?php echo (int)$r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['student_id']); ?></td>
          <td><?php echo htmlspecialchars(trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? '')) ?: ($r['username'] ?? '')); ?></td>
          <td><?php echo ((int)$r['has_voted'] === 1) ? 'Yes' : 'No'; ?></td>
          <td>
            <button class="btn btn-sm btn-outline-secondary" onclick="alert('Voter ID: <?php echo (int)$r['id']; ?>\nStudent ID: <?php echo htmlspecialchars($r['student_id']); ?>\nUser: <?php echo htmlspecialchars(trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? '')) ?: ($r['username'] ?? '')); ?>\nHas Voted: <?php echo ((int)$r['has_voted'] === 1) ? 'Yes' : 'No'; ?>');">Details</button>
            <button class="btn btn-sm btn-primary" onclick="alert('Edit functionality - Create edit.php file to enable this feature');">Edit</button>
            <button class="btn btn-sm btn-danger" onclick="if(confirm('Delete this voter record?')) alert('Delete functionality - Create delete.php file to enable this feature');">Delete</button>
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
