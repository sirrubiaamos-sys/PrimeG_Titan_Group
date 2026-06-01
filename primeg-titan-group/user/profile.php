<?php
require_once __DIR__ . '/../assets/includes/auth.php';
require_once __DIR__ . '/../assets/includes/security.php';

bb_require_login();
$pdo = db();
$userId = (int)current_user()['id'];

$meta = [
  'title' => 'Profile | User Dashboard | Primeg Titan Group',
  'description' => 'Update your profile information.'
];

$flash = bb_get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();

  $full_name = trim((string)($_POST['full_name'] ?? ''));
  $phone = trim((string)($_POST['phone'] ?? ''));

  $errors = [];
  if (mb_strlen($full_name) < 2) $errors[] = 'Full name is required.';
  if (!bb_validate_phone($phone)) $errors[] = 'Valid phone number is required.';

  if (!$errors) {
    $stmt = $pdo->prepare('UPDATE users SET full_name=?, phone=?, updated_at=NOW() WHERE id=?');
    $stmt->execute([$full_name,$phone,$userId]);

    // update session
    $_SESSION['user']['full_name'] = $full_name;
    $_SESSION['user']['phone'] = $phone;

    $act = $pdo->prepare('INSERT INTO user_activities (user_id, action, meta) VALUES (?,?,?)');
    $act->execute([$userId,'profile_updated', json_encode(['full_name'=>$full_name])]);

    bb_set_flash('success','Profile updated successfully.');
    header('Location: profile.php');
    exit;
  }

  bb_set_flash('danger', implode(' ', $errors));
  header('Location: profile.php');
  exit;
}

include __DIR__ . '/../assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4">
          <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
              <div>
                <h1 class="h3 fw-bold mb-1">Profile</h1>
                <p class="text-muted mb-0">Update your personal information.</p>
              </div>
              <div class="d-flex gap-2">
                <a href="dashboard.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-2"></i> Dashboard</a>
              </div>
            </div>

            <?php if ($flash): ?>
              <div class="alert alert-<?= bb_e($flash['type']) ?> mt-3"><?= bb_e($flash['message']) ?></div>
            <?php endif; ?>

            <form method="post" class="mt-3">
              <?= bb_csrf_input() ?>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small">Full name</label>
                  <input type="text" name="full_name" class="form-control" required value="<?= bb_e(current_user()['full_name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label small">Phone</label>
                  <input type="text" name="phone" class="form-control" required value="<?= bb_e(current_user()['phone'] ?? '') ?>">
                </div>
              </div>
              <button class="btn btn-primary w-100 btn-lg mt-4" type="submit"><i class="fa-solid fa-save me-2"></i> Save Changes</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../assets/includes/footer.php'; ?>

