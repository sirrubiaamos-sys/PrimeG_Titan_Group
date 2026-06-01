<?php
require_once __DIR__ . '/assets/includes/auth.php';
require_once __DIR__ . '/assets/includes/security.php';

$meta = [
  'title' => 'Verify Email | Primeg Titan Group',
  'description' => 'Verify your email address.'
];

$token = trim((string)($_GET['token'] ?? ''));
$flash = bb_get_flash();

if ($token !== '') {
  $pdo = db();
  $stmt = $pdo->prepare('SELECT id,email_verification_expires_at FROM users WHERE email_verification_token=? AND email_verified=0 LIMIT 1');
  $stmt->execute([$token]);
  $u = $stmt->fetch();

  if ($u) {
    if (!empty($u['email_verification_expires_at']) && strtotime($u['email_verification_expires_at']) < time()) {
      bb_set_flash('danger','Verification link expired. Please register again.');
    } else {
      $upd = $pdo->prepare('UPDATE users SET email_verified=1, email_verification_token=NULL, email_verification_expires_at=NULL WHERE id=?');
      $upd->execute([(int)$u['id']]);
      bb_set_flash('success','Email verified successfully. You can now login.');
    }
  } else {
    bb_set_flash('danger','Invalid verification token.');
  }

  header('Location: verify.php');
  exit;
}

include __DIR__ . '/assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card shadow-sm border-0 rounded-4 p-4">
          <h1 class="h4 fw-bold">Email verification</h1>
          <p class="text-muted">For demo purposes, use the token shown below or open your verification link.</p>

          <?php if ($flash): ?>
            <div class="alert alert-<?= bb_e($flash['type']) ?> mt-3"><?= bb_e($flash['message']) ?></div>
          <?php endif; ?>

          <div class="mt-3">
            <div class="text-muted small mb-1">Demo token (from last registration):</div>
            <div class="p-3 rounded-3 bg-light border font-monospace small">
              <?= bb_e($_SESSION['bb_last_verification_token'] ?? ''); ?>
            </div>
            <a class="btn btn-primary mt-3" href="verify.php?token=<?= bb_e($_SESSION['bb_last_verification_token'] ?? '') ?>">
              Verify now
            </a>
          </div>

          <p class="text-muted small mt-4 mb-0">In production, this page would be used via email links sent to your inbox.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

