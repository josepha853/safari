<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_login();
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') { header('Location: ' . BASE_URL . '/index.php'); exit; }

$u = $_SESSION['user'];
$vs = db()->prepare('SELECT * FROM voters WHERE user_id=?');
$vs->execute([$u['id']]);
$voter = $vs->fetch();
if (!$voter || (int)$voter['has_voted'] === 1) { header('Location: ' . BASE_URL . '/student/dashboard.php'); exit; }

$errors = [];
$selections = $_POST['selections'] ?? [];
if (!$selections || !is_array($selections)) { $errors[] = 'No selections were made.'; }

// Load positions and enforce max_selection
$posMap = [];
$positions = db()->query('SELECT * FROM positions')->fetchAll();
foreach ($positions as $p) { $posMap[$p['id']] = $p; }

$flatIds = [];
foreach ($selections as $posId => $candIds) {
    $posId = (int)$posId;
    if (!isset($posMap[$posId])) { $errors[] = 'Invalid position provided.'; continue; }
    if (!is_array($candIds)) { $errors[] = 'Invalid selections.'; continue; }
    $candIds = array_values(array_unique(array_map('intval', $candIds)));
    if (count($candIds) > (int)$posMap[$posId]['max_selection']) {
        $errors[] = 'Too many selections for ' . $posMap[$posId]['name'] . '. Max ' . (int)$posMap[$posId]['max_selection'] . '.';
    }
    foreach ($candIds as $cid) { $flatIds[$posId][] = $cid; }
}

// Fetch candidate info to show
$review = [];
if (!$errors && $flatIds) {
    foreach ($flatIds as $pid => $cids) {
        if (!$cids) continue;
        $in = implode(',', array_fill(0, count($cids), '?'));
        $stmt = db()->prepare("SELECT c.id, c.position_id, u.firstname, u.lastname FROM candidates c JOIN users u ON u.id=c.user_id WHERE c.id IN ($in) AND c.position_id = ?");
        $params = $cids; $params[] = $pid;
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        $review[$pid] = $rows;
        // verify count still within limits
        if (count($rows) > (int)$posMap[$pid]['max_selection']) {
            $errors[] = 'Too many selections for ' . $posMap[$pid]['name'] . '.';
        }
    }
}

if ($errors) {
    $_SESSION['ballot_errors'] = $errors;
    header('Location: ' . BASE_URL . '/student/ballot.php');
    exit;
}

// Save ballot in session for submission
$_SESSION['ballot'] = [
    'voter_id' => (int)$voter['id'],
    'selections' => array_map(function($rows){ return array_column($rows, 'id'); }, $review),
];

include __DIR__ . '/../includes/header.php';
?>
<h4 class="mb-3">Review Ballot</h4>
<?php if (!empty($_SESSION['ballot_errors'])): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($_SESSION['ballot_errors'] as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; unset($_SESSION['ballot_errors']); ?>
    </ul>
  </div>
<?php endif; ?>
<?php foreach ($review as $pid => $rows): ?>
  <div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span><?php echo htmlspecialchars($posMap[$pid]['name']); ?></span>
      <small class="text-muted">Selected: <?php echo count($rows); ?> / <?php echo (int)$posMap[$pid]['max_selection']; ?></small>
    </div>
    <div class="card-body">
      <ul class="mb-0">
        <?php foreach ($rows as $r): ?>
          <li><?php echo htmlspecialchars($r['firstname'] . ' ' . $r['lastname']); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
<?php endforeach; ?>
<form method="post" action="<?php echo BASE_URL; ?>/student/submit.php">
  <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/student/ballot.php">Go Back</a>
  <button class="btn btn-success" type="submit" onclick="return confirm('Submit your ballot? This cannot be changed.');">Submit Vote</button>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
