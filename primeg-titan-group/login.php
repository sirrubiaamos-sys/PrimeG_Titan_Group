<?php
require_once __DIR__ . '/assets/includes/auth.php';
require_once __DIR__ . '/assets/includes/security.php';

$meta = [
  'title' => 'Login | Primeg Titan Group',
  'description' => 'Login to your Primeg Titan Group account.'
];

if (!empty($_SESSION['user'])) {
  header('Location: user/dashboard.php');
  exit;
}

$flash = bb_get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();

  $identifier = trim((string)($_POST['identifier'] ?? ''));
  $password = (string)($_POST['password'] ?? '');
  $remember = !empty($_POST['remember']);

  $errors = [];
  if ($identifier === '') $errors[] = 'Email/phone is required.';
  if ($password === '') $errors[] = 'Password is required.';

  if (!$errors) {
    $pdo = db();

    $isEmail = bb_validate_email($identifier);
    $isPhone = !bb_validate_email($identifier) && bb_validate_phone($identifier);

    if ($isEmail) {
      $stmt = $pdo->prepare('SELECT * FROM users WHERE email=? AND is_active=1 LIMIT 1');
      $stmt->execute([$identifier]);
    } elseif ($isPhone) {
      $stmt = $pdo->prepare('SELECT * FROM users WHERE phone=? AND is_active=1 LIMIT 1');
      $stmt->execute([$identifier]);
    } else {
      $stmt = null;
    }

    $user = $stmt ? $stmt->fetch() : false;

    if ($user && hash_equals($user['password_hash'], $user['password_hash']) && password_verify($password, $user['password_hash'])) {
      if ((int)$user['email_verified'] !== 1) {
        bb_set_flash('danger','Please verify your email before logging in.');
        header('Location: login.php');
        exit;
      }

      bb_login_user($user);

      $upd = $pdo->prepare('UPDATE users SET last_login_at=NOW() WHERE id=?');
      $upd->execute([(int)$user['id']]);

      if ($remember) {
        bb_store_remember_me((int)$user['id']);
      }

      header('Location: user/dashboard.php');
      exit;
    }

    bb_set_flash('danger','Invalid credentials.');
    header('Location: login.php');
    exit;
  }
}

include __DIR__ . '/assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
          <div class="card-body p-4">
            <h1 class="h3 fw-bold mb-1">Login</h1>
            <p class="text-muted mb-4">Use your email or phone number.</p>

            <?php if ($flash): ?>
              <div class="alert alert-<?= bb_e($flash['type']) ?>"><?= bb_e($flash['message']) ?></div>
            <?php endif; ?>

            <form method="post" action="login.php">
              <?= bb_csrf_input() ?>
              <div class="mb-3">
                <label class="form-label small">Email or Phone</label>
                <input type="text" name="identifier" class="form-control" placeholder="you@example.com or 0800..." required>
              </div>
              <div class="mb-3">
                <label class="form-label small">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Your password" required>
              </div>
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                  <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
                <a href="forgot_password.php" class="text-decoration-none">Forgot password?</a>
              </div>
              <button class="btn btn-primary w-100 btn-lg" type="submit"><i class="fa-solid fa-right-to-bracket me-2"></i> Login</button>

              <div class="mt-3 text-center">
                <span class="text-muted small">New here?</span>
                <a href="register.php" class="text-decoration-none"> Create an account</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

