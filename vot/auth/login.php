<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../lib/auth.php';

$errors = [];
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $errors['form'] = 'No empty field are allowed.';
    } else {
        $user = find_user_by_username($username);
        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash']);
            $_SESSION['user'] = $user;
            $_SESSION['locked'] = false;
            header('Location: ' . BASE_URL . '/' . (($user['role'] ?? 'student') === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php'));
            exit;
        } else {
            $errors['form'] = 'Wrong username or Password';
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card">
      <div class="card-header">Login</div>
      <div class="card-body">
        <?php if (!empty($errors['form'])): ?><div class="form-error mb-2"><?php echo htmlspecialchars($errors['form']); ?></div><?php endif; ?>
        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>
        <div class="mt-3 d-flex justify-content-between">
          <a href="<?php echo BASE_URL; ?>/auth/register.php">Create an account</a>
          <a href="<?php echo BASE_URL; ?>/auth/reset_password.php">Forgot password?</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
