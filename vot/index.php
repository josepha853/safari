<?php
require_once __DIR__ . '/includes/session.php';
include __DIR__ . '/includes/header.php';
?>
<div class="row">
  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header">Welcome</div>
      <div class="card-body">
        <p>This platform allows IPRC Karongi Students to register, login, and vote securely. Results are computed automatically.</p>
        <a class="btn btn-primary me-2" href="<?php echo BASE_URL; ?>/auth/register.php">Register</a>
        <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/auth/login.php">Login</a>
      </div>
    </div>
    <div class="card">
      <div class="card-header">Administrator Access</div>
      <div class="card-body">
        <p>If you are an administrator, use the button below to access the admin area.</p>
        <a class="btn btn-dark" href="<?php echo BASE_URL; ?>/auth/admin_login.php">Admin Login</a>
        <?php if (isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin'): ?>
          <a class="btn btn-outline-dark ms-2" href="<?php echo BASE_URL; ?>/admin/dashboard.php">Go to Admin Dashboard</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card mb-3"><div class="card-header">Announcements</div><div class="card-body"><ul class="mb-0"><li>Election opens soon.</li><li>Remember your Student ID.</li></ul></div></div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
