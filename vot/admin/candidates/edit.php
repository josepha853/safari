<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../lib/validation.php';
require_login();
if (!is_admin()) { header('Location: ' . BASE_URL . '/index.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM candidates WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) { header('Location: ' . BASE_URL . '/admin/candidates/index.php'); exit; }

// Load dropdown data
$users = db()->query("SELECT id, firstname, lastname, username FROM users WHERE role='student' ORDER BY lastname, firstname")->fetchAll();
$positions = db()->query("SELECT id, name FROM positions ORDER BY name")->fetchAll();
$parties = db()->query("SELECT id, name FROM parties ORDER BY name")->fetchAll();

$errors = [];
$old = [
  'user_id' => (int)$row['user_id'],
  'position_id' => (int)$row['position_id'],
  'party_id' => $row['party_id'] ? (int)$row['party_id'] : '',
  'manifesto' => $row['manifesto'] ?? '',
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['user_id'] = (int)($_POST['user_id'] ?? 0);
    $old['position_id'] = (int)($_POST['position_id'] ?? 0);
    $old['party_id'] = (int)($_POST['party_id'] ?? 0) ?: null;
    $old['manifesto'] = trim($_POST['manifesto'] ?? '');

    if ($old['user_id'] <= 0) $errors['user_id'] = 'Select a student.';
    if ($old['position_id'] <= 0) $errors['position_id'] = 'Select a position.';

    $photoPath = $row['photo_path'];
    if (!empty($_FILES['photo']['tmp_name'])) {
        $uploadError = null;
        if (!validate_jpg_upload($_FILES['photo'], 51200, $uploadError)) {
            $errors['photo'] = $uploadError;
        } else {
            $ext = '.jpg';
            $name = 'cand_' . time() . '_' . rand(1000,9999) . $ext;
            $dir = __DIR__ . '/../../uploads';
            if (!is_dir($dir)) { mkdir($dir, 0777, true); }
            $dest = $dir . '/' . $name;
            move_uploaded_file($_FILES['photo']['tmp_name'], $dest);
            $photoPath = BASE_URL . '/uploads/' . $name;
        }
    }

    if (empty($errors)) {
        $up = db()->prepare('UPDATE candidates SET user_id=?, position_id=?, party_id=?, photo_path=?, manifesto=? WHERE id=?');
        $up->execute([$old['user_id'], $old['position_id'], $old['party_id'], $photoPath, $old['manifesto'] ?: null, $id]);
        header('Location: ' . BASE_URL . '/admin/candidates/index.php');
        exit;
    }
}
include __DIR__ . '/../../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">Edit Candidate</div>
      <div class="card-body">
        <form method="post" enctype="multipart/form-data" novalidate>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Student</label>
              <select name="user_id" class="form-select">
                <option value="">Select student</option>
                <?php foreach ($users as $u): ?>
                  <option value="<?php echo (int)$u['id']; ?>" <?php echo ($old['user_id']==$u['id']?'selected':''); ?>><?php echo htmlspecialchars(trim(($u['lastname'].' '.$u['firstname']).' (@'.$u['username'].')')); ?></option>
                <?php endforeach; ?>
              </select>
              <?php if (!empty($errors['user_id'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['user_id']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Position</label>
              <select name="position_id" class="form-select">
                <option value="">Select position</option>
                <?php foreach ($positions as $p): ?>
                  <option value="<?php echo (int)$p['id']; ?>" <?php echo ($old['position_id']==$p['id']?'selected':''); ?>><?php echo htmlspecialchars($p['name']); ?></option>
                <?php endforeach; ?>
              </select>
              <?php if (!empty($errors['position_id'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['position_id']); ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">Party (optional)</label>
              <select name="party_id" class="form-select">
                <option value="">No party</option>
                <?php foreach ($parties as $pa): ?>
                  <option value="<?php echo (int)$pa['id']; ?>" <?php echo ($old['party_id']==$pa['id']?'selected':''); ?>><?php echo htmlspecialchars($pa['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Photo (JPG, max 50KB)</label>
              <input type="file" name="photo" accept="image/jpeg" class="form-control">
              <?php if (!empty($errors['photo'])): ?><div class="form-error"><?php echo htmlspecialchars($errors['photo']); ?></div><?php endif; ?>
            </div>
            <div class="col-12">
              <label class="form-label">Manifesto</label>
              <textarea name="manifesto" class="form-control" rows="4"><?php echo htmlspecialchars($old['manifesto']); ?></textarea>
            </div>
          </div>
          <div class="mt-3">
            <button class="btn btn-primary" type="submit">Update</button>
            <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/admin/candidates/index.php">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
