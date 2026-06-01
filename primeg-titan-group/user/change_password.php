<?php
require_once __DIR__ . '/../assets/includes/auth.php';
require_once __DIR__ . '/../assets/includes/security.php';

bb_require_login();
$pdo = db();
$userId = (int)current_user()['id'];

$meta = [
  'title' => 'Change Password | Primeg Titan Group',
  'description' => 'Change your password.'
];

$flash = bb_get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();

  $current = (string)($_POST['current_password'] ?? '');
  $new = (string)($_POST['new_password'] ?? '');
  $confirm = (string)($_POST['confirm_password'] ?? '');

  $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id=? LIMIT 1');
  $stmt->execute([$userId]);
  $row = $stmt->fetch();

  $errors = [];
  if (!$row || !password_verify($current, $row['password_hash'])) {
    $errors[] = 'Current password is incorrect.';
  }
  if (mb_strlen($new) < 8) $errors[] = 'New password must be at least 8 characters.';
  if ($new !== $confirm) $errors[] = 'New passwords do not match.';

  if (!$errors) {
    $hash = password_hash($new, PASSWORD_DEFAULT);
    $upd = $pdo->prepare('UPDATE users SET password_hash=?, updated_at=NOW() WHERE id=?');
    $upd->execute([$hash,$userId]);

    $act = $pdo->prepare('INSERT INTO user_activities (user_id, action, meta) VALUES (?,?,?)');
    $act->execute([$userId,'password_changed', json_encode(['at'=>date('c')])]);

    bb_set_flash('success','Password changed successfully.');
    header('Location: change_password.php');
    exit;
  }

  bb_set_flash('danger', implode(' ', $errors));
  header('Location: change_password.php');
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
            <h1 class="h3 fw-bold mb-1">Change Password</h1>
            <p class="text-muted mb-4">Update your password for better account security.</p>

            <?php if ($flash): ?>
              <div class="alert alert-<?= bb_e($flash['type']) ?>"><?= bb_e($flash['message']) ?></div>
            <?php endif; ?>

            <form method="post" action="change_password.php" autocomplete="off">
              <?= bb_csrf_input() ?>
              <div class="mb-3">
                <label class="form-label small">Current password</label>
                <input type="password" name="current_password" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label small">New password</label>
                <input type="password" name="new_password" class="form-control" required minlength="8">
              </div>
              <div class="mb-3">
                <label class="form-label small">Confirm new password</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="8">
              </div>
              <button class="btn btn-primary w-100 btn-lg" type="submit"><i class="fa-solid fa-key me-2"></i> Change Password</button>
            </form>

            <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-3"><i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../assets/includes/footer.php'; ?>

