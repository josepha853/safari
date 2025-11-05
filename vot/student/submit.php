<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_login();
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') { header('Location: ' . BASE_URL . '/index.php'); exit; }

$u = $_SESSION['user'];
// Reload voter and enforce not voted
$vs = db()->prepare('SELECT * FROM voters WHERE user_id=?');
$vs->execute([$u['id']]);
$voter = $vs->fetch();
if (!$voter || (int)$voter['has_voted'] === 1) { header('Location: ' . BASE_URL . '/student/dashboard.php'); exit; }

$ballot = $_SESSION['ballot'] ?? null;
if (!$ballot || (int)$ballot['voter_id'] !== (int)$voter['id']) {
    $_SESSION['ballot_errors'] = ['Your ballot session is invalid or expired.'];
    header('Location: ' . BASE_URL . '/student/ballot.php');
    exit;
}

// Re-validate selections: ensure candidates exist and belong to position and not exceeding max
$positions = db()->query('SELECT * FROM positions')->fetchAll();
$posMap = [];
foreach ($positions as $p) { $posMap[$p['id']] = $p; }

$errors = [];
$selections = $ballot['selections']; // [position_id => [candidate_ids]]
$validChoices = [];
foreach ($selections as $pid => $candIds) {
    $pid = (int)$pid;
    if (!isset($posMap[$pid])) { $errors[] = 'Invalid position in ballot.'; continue; }
    $candIds = array_values(array_unique(array_map('intval', (array)$candIds)));
    if (count($candIds) > (int)$posMap[$pid]['max_selection']) {
        $errors[] = 'Too many selections for ' . $posMap[$pid]['name'] . '.';
        continue;
    }
    if ($candIds) {
        $in = implode(',', array_fill(0, count($candIds), '?'));
        $stmt = db()->prepare("SELECT id FROM candidates WHERE id IN ($in) AND position_id = ?");
        $params = $candIds; $params[] = $pid;
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        $foundIds = array_column($rows, 'id');
        if (count($foundIds) !== count($candIds)) {
            $errors[] = 'Invalid candidate selection detected.';
            continue;
        }
        $validChoices[$pid] = $foundIds;
    }
}

if ($errors) {
    $_SESSION['ballot_errors'] = $errors;
    header('Location: ' . BASE_URL . '/student/ballot.php');
    exit;
}

// Persist votes in a transaction
try {
    db()->beginTransaction();
    foreach ($validChoices as $pid => $cids) {
        foreach ($cids as $cid) {
            $ins = db()->prepare('INSERT INTO votes (voter_id, position_id, candidate_id, created_at) VALUES (?,?,?,NOW())');
            $ins->execute([(int)$voter['id'], (int)$pid, (int)$cid]);
        }
    }
    $upd = db()->prepare('UPDATE voters SET has_voted = 1 WHERE id = ?');
    $upd->execute([(int)$voter['id']]);
    db()->commit();
    unset($_SESSION['ballot']);
} catch (Exception $e) {
    db()->rollBack();
    $_SESSION['ballot_errors'] = ['Failed to submit ballot. Please try again.'];
    header('Location: ' . BASE_URL . '/student/ballot.php');
    exit;
}

include __DIR__ . '/../includes/header.php';
?>
<div class="alert alert-success">
  Your vote has been submitted successfully. Thank you for participating!
</div>
<a class="btn btn-primary" href="<?php echo BASE_URL; ?>/student/dashboard.php">Back to Dashboard</a>
<?php include __DIR__ . '/../includes/footer.php'; ?>
