<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../lib/auth.php';

if (empty($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $user = find_user_by_username($_SESSION['user']['username']);
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['locked'] = false;
        $_SESSION['last_activity'] = time();
        header('Location: ' . BASE_URL . '/' . (($user['role'] ?? 'student') === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php'));
        exit;
    } else {
        $error = 'Wrong password.';
    }
}
include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card">
      <div class="card-header">Session Locked</div>
      <div class="card-body">
        <p>Your session was idle for 10 minutes and is locked. Enter your password to continue.</p>
        <?php if ($error): ?><div class="form-error mb-2"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100" type="submit">Unlock</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
