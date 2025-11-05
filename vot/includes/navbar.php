<?php
require_once __DIR__ . '/../config/config.php';
$user = $_SESSION['user'] ?? null;
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="<?php echo BASE_URL; ?>/index.php">AVS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
        <?php if ($user && ($user['role'] ?? '') === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/admin/dashboard.php">Admin</a></li>
        <?php endif; ?>
        <?php if ($user && ($user['role'] ?? '') === 'student'): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/student/dashboard.php">My Dashboard</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if (!$user): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/auth/admin_login.php">Admin Login</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/auth/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/auth/register.php">Register</a></li>
        <?php else: ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="<?php echo htmlspecialchars($user['photo_path'] ?? 'https://via.placeholder.com/32?text=U'); ?>" alt="avatar" class="rounded-circle me-2" width="32" height="32">
              <span><?php echo htmlspecialchars(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? '')); ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/profile.php">Profile</a></li>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/change_password.php">Change Password</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/auth/logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a></li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
