<?php
require_once __DIR__ . '/assets/includes/auth.php';
require_once __DIR__ . '/assets/includes/security.php';

$meta = [
  'title' => 'Forgot Password | Primeg Titan Group',
  'description' => 'Reset your password.'
];

$flash = bb_get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();

  $identifier = trim((string)($_POST['identifier'] ?? ''));
  $pdo = db();

  $user = null;
  if (bb_validate_email($identifier)) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email=? AND is_active=1 LIMIT 1');
    $stmt->execute([$identifier]);
    $user = $stmt->fetch();
  } elseif (bb_validate_phone($identifier)) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE phone=? AND is_active=1 LIMIT 1');
    $stmt->execute([$identifier]);
    $user = $stmt->fetch();
  }

  if ($user) {
    $selector = bin2hex(random_bytes(12));
    $validator = bin2hex(random_bytes(24));
    $validatorHash = hash('sha256', $validator);

    $requested = date('Y-m-d H:i:s');
    $expires = date('Y-m-d H:i:s', time() + 60*30);

    $stmt = $pdo->prepare('INSERT INTO password_resets (user_id, selector, validator_hash, requested_at, expires_at) VALUES (?,?,?,?,?)');
    $stmt->execute([(int)$user['id'],$selector,$validatorHash,$requested,$expires]);

    // Demo: store token and show reset link on result page
    $_SESSION['bb_last_reset_link'] = '/primeg-titan-group/reset_password.php?selector=' . urlencode($selector) . '&validator=' . urlencode($validator);
    bb_set_flash('success','Reset link generated (demo). Check the page for the link.');
    header('Location: forgot_password.php');
    exit;
  }

  bb_set_flash('danger','If an account exists, a reset email would be sent.');
  header('Location: forgot_password.php');
  exit;
}

include __DIR__ . '/assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card shadow-sm border-0 rounded-4 p-4">
          <h1 class="h4 fw-bold">Forgot Password</h1>
          <p class="text-muted">Enter your email or phone number.</p>

          <?php if ($flash): ?>
            <div class="alert alert-<?= bb_e($flash['type']) ?>"><?= bb_e($flash['message']) ?></div>
          <?php endif; ?>

          <form method="post" action="forgot_password.php" class="mt-3">
            <?= bb_csrf_input() ?>
            <div class="mb-3">
              <label class="form-label small">Email or Phone</label>
              <input type="text" name="identifier" class="form-control" placeholder="you@example.com or 0800..." required>
            </div>
            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-paper-plane me-2"></i> Generate Reset Link</button>
          </form>

          <?php if (!empty($_SESSION['bb_last_reset_link'])): ?>
            <div class="mt-4">
              <div class="text-muted small mb-1">Demo reset link:</div>
              <a href="<?= bb_e($_SESSION['bb_last_reset_link']) ?>" target="_blank" rel="noopener" class="d-inline-block">Open reset page</a>
            </div>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

