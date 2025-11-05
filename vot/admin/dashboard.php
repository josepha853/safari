<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }

// Basic stats placeholders
$totalUsers = (int)db()->query("SELECT COUNT(*) FROM users")->fetchColumn();
$students = (int)db()->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$admins = (int)db()->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();

include __DIR__ . '/../includes/header.php';
?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card text-bg-primary"><div class="card-body">
      <div class="h5">Total Users</div>
      <div class="display-6"><?php echo $totalUsers; ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card text-bg-success"><div class="card-body">
      <div class="h5">Students</div>
      <div class="display-6"><?php echo $students; ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card text-bg-dark"><div class="card-body">
      <div class="h5">Admins</div>
      <div class="display-6"><?php echo $admins; ?></div>
    </div></div>
  </div>
</div>
<div class="mt-4">
  <div class="card">
    <div class="card-header">Admin Shortcuts</div>
    <div class="card-body d-flex flex-wrap gap-2">
      <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/positions/index.php">Manage Position List</a>
      <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/candidates/index.php">Manage Candidates List</a>
      <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/parties/index.php">Manage Parties</a>
      <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/courses/index.php">Manage Course</a>
      <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/voters/index.php">Manage Voters</a>
      <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/students/index.php">Manage Student Information</a>
      <a class="btn btn-outline-success" href="<?php echo BASE_URL; ?>/admin/voters/index.php"><i class="fa fa-chart-bar me-1"></i>View Results & Winners (Temporarily Voters)</a>
      <a class="btn btn-outline-dark" href="<?php echo BASE_URL; ?>/admin/admins/index.php">Manage Admin Accounts</a>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
