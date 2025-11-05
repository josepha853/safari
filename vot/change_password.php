<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/lib/validation.php';
require_once __DIR__ . '/lib/auth.php';
require_login();
$user = $_SESSION['user'];
$errors = [];
$ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current'] ?? '';
    $new = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $fresh = find_user_by_username($user['username']);
    if (!$fresh || !password_verify($current, $fresh['password_hash'])) {
        $errors['current'] = 'Current password is incorrect.';
    }
    $forbidden = [$fresh['firstname'] ?? '', $fresh['lastname'] ?? '', $fresh['email'] ?? '', $fresh['phone'] ?? '', $fresh['dob'] ?? ''];
    if (!validate_password($new, $forbidden)) {
        $errors['new'] = 'Password must be 8+ chars with upper, lower, digit, special and not contain your names, email, phone, or DOB.';
    }
    if ($new !== $confirm) {
        $errors['confirm'] = 'Passwords do not match.';
    }
    if (empty($errors)) {
        update_user_password((int)$fresh['id'], $new);
        $ok = 'Password changed successfully.';
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Change Password</div>
      <div class="card-body">
        <?php if ($ok): ?><div class="alert alert-success"><?php echo htmlspecialchars($ok); ?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Current Password</label>
            <input type="password" name="current" class="form-control" required>
            <?php if (!empty($errors['current'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['current']); ?></div><?php endif; ?>
          </div>
          <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="new" class="form-control" required>
            <?php if (!empty($errors['new'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['new']); ?></div><?php endif; ?>
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm" class="form-control" required>
            <?php if (!empty($errors['confirm'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['confirm']); ?></div><?php endif; ?>
          </div>
          <button class="btn btn-primary" type="submit">Update</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
