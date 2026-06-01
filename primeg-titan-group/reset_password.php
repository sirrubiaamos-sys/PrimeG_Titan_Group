<?php
require_once __DIR__ . '/assets/includes/auth.php';
require_once __DIR__ . '/assets/includes/security.php';

$meta = [
  'title' => 'Reset Password | Primeg Titan Group',
  'description' => 'Set a new password.'
];

$flash = bb_get_flash();

$selector = trim((string)($_GET['selector'] ?? ''));
$validator = trim((string)($_GET['validator'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();

  $selector = trim((string)($_POST['selector'] ?? ''));
  $validator = (string)($_POST['validator'] ?? '');
  $newPassword = (string)($_POST['password'] ?? '');
  $confirm = (string)($_POST['confirm_password'] ?? '');

  if ($newPassword === '' || mb_strlen($newPassword) < 8) {
    bb_set_flash('danger','Password must be at least 8 characters.');
    header('Location: reset_password.php?selector=' . urlencode($selector) . '&validator=' . urlencode($validator));
    exit;
  }
  if ($newPassword !== $confirm) {
    bb_set_flash('danger','Passwords do not match.');
    header('Location: reset_password.php?selector=' . urlencode($selector) . '&validator=' . urlencode($validator));
    exit;
  }

  if ($selector && $validator) {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM password_resets WHERE selector=? AND used_at IS NULL LIMIT 1');
    $stmt->execute([$selector]);
    $row = $stmt->fetch();

    if ($row && strtotime($row['expires_at']) >= time()) {
      $validatorHash = hash('sha256', $validator);
      if (hash_equals($row['validator_hash'], $validatorHash)) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $updUser = $pdo->prepare('UPDATE users SET password_hash=?, updated_at=NOW() WHERE id=?');
        $updUser->execute([$hash,(int)$row['user_id']]);

        $updToken = $pdo->prepare('UPDATE password_resets SET used_at=NOW() WHERE id=?');
        $updToken->execute([(int)$row['id']]);

        bb_set_flash('success','Password updated successfully. Please login.');
        header('Location: login.php');
        exit;
      }
    }
  }

  bb_set_flash('danger','Invalid or expired reset link.');
  header('Location: login.php');
  exit;
}

include __DIR__ . '/assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card shadow-sm border-0 rounded-4 p-4">
          <h1 class="h4 fw-bold">Reset Password</h1>
          <p class="text-muted">Enter your new password.</p>

          <?php if ($flash): ?>
            <div class="alert alert-<?= bb_e($flash['type']) ?>"><?= bb_e($flash['message']) ?></div>
          <?php endif; ?>

          <form method="post" action="reset_password.php" class="mt-3">
            <?= bb_csrf_input() ?>
            <input type="hidden" name="selector" value="<?= bb_e($selector) ?>">
            <input type="hidden" name="validator" value="<?= bb_e($validator) ?>">

            <div class="mb-3">
              <label class="form-label small">New Password</label>
              <input type="password" name="password" class="form-control" required minlength="8">
            </div>
            <div class="mb-3">
              <label class="form-label small">Confirm Password</label>
              <input type="password" name="confirm_password" class="form-control" required minlength="8">
            </div>

            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-rotate me-2"></i> Update Password</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

