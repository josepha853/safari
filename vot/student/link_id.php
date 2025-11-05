<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_login();
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'student') { header('Location: ' . BASE_URL . '/index.php'); exit; }

$u = $_SESSION['user'];
// If already has voter record, go to ballot
$vs = db()->prepare('SELECT * FROM voters WHERE user_id=?');
$vs->execute([$u['id']]);
if ($vs->fetch()) { header('Location: ' . BASE_URL . '/student/ballot.php'); exit; }

$errors = [];
$student_id = trim($_POST['student_id'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($student_id === '') {
        $errors['student_id'] = 'Student ID is required.';
    } else {
        $chk = db()->prepare('SELECT id FROM voters WHERE student_id = ?');
        $chk->execute([$student_id]);
        if ($chk->fetch()) {
            $errors['student_id'] = 'This Student ID is already registered.';
        }
    }
    if (empty($errors)) {
        $ins = db()->prepare('INSERT INTO voters (student_id, user_id, has_voted) VALUES (?,?,0)');
        $ins->execute([$student_id, $u['id']]);
        $_SESSION['flash_success'] = 'Student ID linked successfully. You can now vote.';
        header('Location: ' . BASE_URL . '/student/ballot.php');
        exit;
    }
}
include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Link Your Student ID</div>
      <div class="card-body">
        <p>To proceed to the ballot, please provide your Student ID.</p>
        <?php if (!empty($_SESSION['flash_error'])): ?><div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div><?php endif; ?>
        <?php if (!empty($_SESSION['flash_success'])): ?><div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div><?php endif; ?>
        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Student ID</label>
            <input type="text" class="form-control" name="student_id" value="<?php echo htmlspecialchars($student_id); ?>">
            <?php if (!empty($errors['student_id'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['student_id']); ?></div><?php endif; ?>
          </div>
          <button class="btn btn-primary" type="submit">Link ID</button>
          <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/student/dashboard.php">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
