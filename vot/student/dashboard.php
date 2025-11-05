<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_login();
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') { header('Location: ' . BASE_URL . '/index.php'); exit; }
include __DIR__ . '/../includes/header.php';
$user = $_SESSION['user'];
// voter status
$voterStmt = db()->prepare('SELECT * FROM voters WHERE user_id = ?');
$voterStmt->execute([$user['id']]);
$voter = $voterStmt->fetch();
$hasVoted = (bool)($voter['has_voted'] ?? 0);
?>
<div class="row g-3">
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-header">Welcome</div>
      <div class="card-body">
        <div class="d-flex align-items-center">
          <img src="<?php echo htmlspecialchars($user['photo_path'] ?? 'https://via.placeholder.com/64?text=U'); ?>" class="rounded-circle me-3" width="64" height="64" alt="avatar">
          <div>
            <div class="h5 m-0"><?php echo htmlspecialchars(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? '')); ?></div>
            <div class="text-muted">Username: <?php echo htmlspecialchars($user['username'] ?? ''); ?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">My Voting</div>
      <div class="card-body">
        <?php if ($hasVoted): ?>
          <div class="alert alert-success">You have already submitted your vote. Thank you.</div>
          <a class="btn btn-secondary disabled" href="#" tabindex="-1" aria-disabled="true">Ballot Closed</a>
        <?php else: ?>
          <p>You can review positions, select candidates, and submit your ballot once.</p>
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/student/ballot.php">Open Ballot</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card"><div class="card-header">Announcements</div><div class="card-body">No new announcements.</div></div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
