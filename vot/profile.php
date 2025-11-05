<?php
require_once __DIR__ . '/includes/session.php';
require_login();
$user = $_SESSION['user'];
include __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">My Profile</div>
      <div class="card-body">
        <div class="d-flex align-items-center mb-3">
          <img src="<?php echo htmlspecialchars($user['photo_path'] ?? 'https://via.placeholder.com/80?text=U'); ?>" class="rounded-circle me-3" width="80" height="80" alt="avatar">
          <div>
            <div class="h5 m-0"><?php echo htmlspecialchars(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? '')); ?></div>
            <div class="text-muted">@<?php echo htmlspecialchars($user['username'] ?? ''); ?></div>
          </div>
        </div>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled></div>
          <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" disabled></div>
          <div class="col-md-6"><label class="form-label">Date of Birth</label><input class="form-control" value="<?php echo htmlspecialchars($user['dob'] ?? ''); ?>" disabled></div>
          <div class="col-md-6"><label class="form-label">Role</label><input class="form-control" value="<?php echo htmlspecialchars($user['role'] ?? ''); ?>" disabled></div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
