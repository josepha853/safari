<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../config/db.php';

$errors = [];
$username = '';
// If already logged in
if (!empty($_SESSION['user'])) {
    if (($_SESSION['user']['role'] ?? 'student') === 'admin') {
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
        exit;
    }
}
// Check if there is any admin in the system
$adminsCount = (int)db()->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $errors['form'] = 'No empty field are allowed.';
    } else {
        // Check if user exists in database
        $user = find_user_by_username($username);
        
        // If user exists, verify password
        if ($user && password_verify($password, $user['password_hash'])) {
            // Update role to admin if not already admin
            if (($user['role'] ?? 'student') !== 'admin') {
                $stmt = db()->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
                $stmt->execute([$user['id']]);
                $user['role'] = 'admin';
            }
            unset($user['password_hash']);
            $_SESSION['user'] = $user;
            $_SESSION['locked'] = false;
            header('Location: ' . BASE_URL . '/admin/dashboard.php');
            exit;
        } 
        // If user doesn't exist, create new admin user
        elseif (!$user) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare("INSERT INTO users (username, password_hash, role, firstname, lastname, email, created_at) VALUES (?, ?, 'admin', 'Admin', 'User', ?, NOW())");
            if ($stmt->execute([$username, $hashedPassword, $username . '@admin.com'])) {
                $newUser = find_user_by_username($username);
                unset($newUser['password_hash']);
                $_SESSION['user'] = $newUser;
                $_SESSION['locked'] = false;
                header('Location: ' . BASE_URL . '/admin/dashboard.php');
                exit;
            } else {
                $errors['form'] = 'Failed to create admin account.';
            }
        } 
        else {
            $errors['form'] = 'Wrong password for existing user.';
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card">
      <div class="card-header">Admin Login</div>
      <div class="card-body">
        <?php if (!empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? 'student') !== 'admin')): ?>
          <div class="alert alert-warning">
            You are currently logged in as <strong>@<?php echo htmlspecialchars($_SESSION['user']['username'] ?? ''); ?></strong> (student).
            Please logout first to login with an admin account.
          </div>
          <a class="btn btn-secondary mb-3" href="<?php echo BASE_URL; ?>/auth/logout.php" onclick="return confirm('Logout current user to proceed?');">Logout current user</a>
        <?php endif; ?>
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
          <button class="btn btn-dark w-100" type="submit">Login as Admin</button>
        </form>
        <?php if ($adminsCount === 0): ?>
          <hr>
          <div class="alert alert-info mb-2">No admin exists yet. Create the first admin account.</div>
          <?php if (!empty($_SESSION['user'])): ?>
            <div class="alert alert-warning mb-2">You are logged in as a student. You'll need to logout after creating the admin account.</div>
          <?php endif; ?>
          <a class="btn btn-outline-dark w-100" href="<?php echo BASE_URL; ?>/auth/admin_setup.php">Setup First Admin</a>
        <?php endif; ?>
        <div class="mt-3 d-flex justify-content-between">
          <a href="<?php echo BASE_URL; ?>/auth/login.php">User Login</a>
          <a href="<?php echo BASE_URL; ?>/auth/reset_password.php">Forgot password?</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
