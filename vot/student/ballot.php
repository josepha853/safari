<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../lib/vote.php';
require_login();
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') { header('Location: ' . BASE_URL . '/index.php'); exit; }

// Check if already voted
$u = $_SESSION['user'];
$vs = db()->prepare('SELECT * FROM voters WHERE user_id=?');
$vs->execute([$u['id']]);
$voter = $vs->fetch();
if (!$voter) { header('Location: ' . BASE_URL . '/student/link_id.php'); exit; }
if ((int)$voter['has_voted'] === 1) { header('Location: ' . BASE_URL . '/student/dashboard.php'); exit; }

$groups = get_positions_with_candidates();
include __DIR__ . '/../includes/header.php';
?>
<h4 class="mb-3">Ballot</h4>
<?php if (!empty($_SESSION['ballot_errors'])): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($_SESSION['ballot_errors'] as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; unset($_SESSION['ballot_errors']); ?>
    </ul>
  </div>
<?php endif; ?>
<form method="post" action="<?php echo BASE_URL; ?>/student/review.php">
  <?php if (!$groups): ?>
    <div class="alert alert-info">No positions are available yet.</div>
  <?php else: foreach ($groups as $g): $p=$g['position']; $cands=$g['candidates']; ?>
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><?php echo htmlspecialchars($p['name']); ?></span>
        <small class="text-muted">Select up to <?php echo (int)$p['max_selection']; ?></small>
      </div>
      <div class="card-body">
        <?php if (!$cands): ?>
          <div class="text-muted">No candidates yet.</div>
        <?php else: ?>
          <div class="row g-2">
            <?php foreach ($cands as $c): ?>
              <div class="col-md-6">
                <div class="form-check">
                  <input class="form-check-input sel sel-<?php echo (int)$p['id']; ?>" type="checkbox" name="selections[<?php echo (int)$p['id']; ?>][]" value="<?php echo (int)$c['id']; ?>" id="c_<?php echo (int)$p['id']; ?>_<?php echo (int)$c['id']; ?>" data-max="<?php echo (int)$p['max_selection']; ?>">
                  <label class="form-check-label" for="c_<?php echo (int)$p['id']; ?>_<?php echo (int)$c['id']; ?>">
                    <?php echo htmlspecialchars($c['firstname'] . ' ' . $c['lastname']); ?>
                  </label>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; endif; ?>
  <div class="d-flex justify-content-between">
    <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/student/dashboard.php">Cancel</a>
    <button class="btn btn-primary" type="submit">Review Ballot</button>
  </div>
</form>
<script>
// Enforce max selection per position on the client side
(function(){
  document.querySelectorAll('.form-check-input.sel').forEach(function(chk){
    chk.addEventListener('change', function(){
      var cls = '.sel-' + this.name.match(/selections\[(\d+)\]/)[1];
      var max = parseInt(this.getAttribute('data-max')) || 1;
      var boxes = document.querySelectorAll(cls);
      var selected = Array.from(boxes).filter(b=>b.checked);
      if (selected.length > max) {
        this.checked = false;
        alert('You can select up to ' + max + ' candidate(s) for this position.');
      }
    });
  });
})();
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
