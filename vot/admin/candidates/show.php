<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT c.*, p.name AS position_name, pa.name AS party_name, u.firstname, u.lastname, u.username FROM candidates c JOIN positions p ON p.id=c.position_id LEFT JOIN parties pa ON pa.id=c.party_id JOIN users u ON u.id=c.user_id WHERE c.id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) { header('Location: ' . BASE_URL . '/admin/candidates/index.php'); exit; }
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <div class="card-header">Candidate Details</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-3">
        <img src="<?php echo htmlspecialchars($row['photo_path'] ?: 'https://via.placeholder.com/200x200?text=Photo'); ?>" class="img-fluid rounded border" alt="photo">
      </div>
      <div class="col-md-9">
        <dl class="row">
          <dt class="col-sm-3">ID</dt><dd class="col-sm-9"><?php echo (int)$row['id']; ?></dd>
          <dt class="col-sm-3">Name</dt><dd class="col-sm-9"><?php echo htmlspecialchars($row['firstname'].' '.$row['lastname']); ?> (@<?php echo htmlspecialchars($row['username']); ?>)</dd>
          <dt class="col-sm-3">Position</dt><dd class="col-sm-9"><?php echo htmlspecialchars($row['position_name']); ?></dd>
          <dt class="col-sm-3">Party</dt><dd class="col-sm-9"><?php echo htmlspecialchars($row['party_name'] ?: '—'); ?></dd>
          <dt class="col-sm-3">Manifesto</dt><dd class="col-sm-9"><?php echo nl2br(htmlspecialchars($row['manifesto'] ?: '—')); ?></dd>
        </dl>
        <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/admin/candidates/edit.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
        <a class="btn btn-danger" href="<?php echo BASE_URL; ?>/admin/candidates/delete.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this record?');">Delete</a>
        <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/admin/candidates/index.php">Back</a>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
