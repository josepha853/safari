<?php
require_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo APP_NAME; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<header class="bg-primary text-white py-2">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="h5 m-0">IPRC Karongi | Students Union</div>
    <div class="small">Automated Voting System</div>
  </div>
</header>
<?php include __DIR__ . '/navbar.php'; ?>
<section class="announcement py-2 bg-light border-bottom">
  <div class="container">
    <div class="d-flex align-items-center">
      <i class="fa fa-bullhorn me-2 text-primary"></i>
      <div class="flex-grow-1">
        <marquee behavior="scroll" direction="left">Welcome to the Automated Voting System. Election opens soon. Stay tuned for announcements.</marquee>
      </div>
    </div>
  </div>
</section>
<main class="py-4">
  <div class="container">
