<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../lib/validation.php';
require_once __DIR__ . '/../../lib/auth.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }

$errors = [];
$old = [
  'firstname' => '', 'lastname' => '', 'username' => '', 'email' => '', 'phone' => '', 'dob' => '',
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) { $old[$k] = trim($_POST[$k] ?? ''); }
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!validate_name($old['firstname'])) $errors['firstname'] = 'Invalid first name.';
    if (!validate_name($old['lastname'])) $errors['lastname'] = 'Invalid last name.';
    if ($old['username'] === '') $errors['username'] = 'Username is required.';
    if (!validate_email($old['email'])) $errors['email'] = 'Invalid email.';
    if (!validate_phone($old['phone'])) $errors['phone'] = 'Phone must start with 078 or 073 and be 10 digits.';
    if ($password !== $confirm) $errors['confirm'] = 'Passwords do not match.';
    $forbidden = [$old['firstname'], $old['lastname'], $old['email'], $old['phone'], $old['dob']];
    if (!validate_password($password, $forbidden)) $errors['password'] = 'Password must be strong and not contain your personal info.';

    if (empty($errors)) {
        if (find_user_by_username($old['username'])) {
            $errors['username'] = 'Username Taken';
        } else {
            $uid = create_user([
                'username' => $old['username'],
                'password' => $password,
                'role' => 'admin',
                'firstname' => $old['firstname'],
                'lastname' => $old['lastname'],
                'email' => $old['email'],
                'phone' => $old['phone'],
                'dob' => $old['dob'],
                'photo_path' => null,
            ]);
            header('Location: ' . BASE_URL . '/admin/admins/index.php');
            exit;
        }
    }
}
include __DIR__ . '/../../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">Create Admin</div>
      <div class="card-body">
        <form method="post" novalidate>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Firstname</label>
              <input type="text" name="firstname" class="form-control" value="<?php echo htmlspecialchars($old['firstname']); ?>">
              <?php if (!empty($errors['firstname'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['firstname']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Lastname</label>
              <input type="text" name="lastname" class="form-control" value="<?php echo htmlspecialchars($old['lastname']); ?>">
              <?php if (!empty($errors['lastname'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['lastname']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($old['username']); ?>">
              <?php if (!empty($errors['username'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['username']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($old['email']); ?>">
              <?php if (!empty($errors['email'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['email']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" maxlength="10" value="<?php echo htmlspecialchars($old['phone']); ?>">
              <?php if (!empty($errors['phone'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['phone']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Date of Birth</label>
              <input type="date" name="dob" class="form-control" value="<?php echo htmlspecialchars($old['dob']); ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control">
              <?php if (!empty($errors['password'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['password']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Confirm Password</label>
              <input type="password" name="confirm" class="form-control">
              <?php if (!empty($errors['confirm'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['confirm']); ?></div><?php endif; ?>
            </div>
          </div>
          <div class="mt-3">
            <button class="btn btn-success" type="submit">Create</button>
            <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/admin/admins/index.php">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
