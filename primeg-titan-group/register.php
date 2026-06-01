<?php
require_once __DIR__ . '/assets/includes/auth.php';
require_once __DIR__ . '/assets/includes/security.php';

$meta = [
  'title' => 'Register | Primeg Titan Group',
  'description' => 'Create your Primeg Titan Group account.'
];

$flash = bb_get_flash();

if (!empty($_SESSION['user'])) {
  header('Location: user/dashboard.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();

  $full_name = trim((string)($_POST['full_name'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));
  $phone = trim((string)($_POST['phone'] ?? ''));
  $password = (string)($_POST['password'] ?? '');
  $confirm = (string)($_POST['confirm_password'] ?? '');

  $errors = [];
  if (mb_strlen($full_name) < 2) $errors[] = 'Full name is required.';
  if (!bb_validate_email($email)) $errors[] = 'Valid email is required.';
  if (!bb_validate_phone($phone)) $errors[] = 'Valid phone number is required.';
  if (mb_strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
  if ($password !== $confirm) $errors[] = 'Passwords do not match.';

  if (!$errors) {
    $pdo = db();

    // uniqueness
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email=? OR phone=? LIMIT 1');
    $stmt->execute([$email,$phone]);
    if ($stmt->fetch()) {
      bb_set_flash('danger','Email/phone already exists. Please login.');
      header('Location: register.php');
      exit;
    }

    $token = bin2hex(random_bytes(24));
    $expires = date('Y-m-d H:i:s', time() + 60*60*24);
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('INSERT INTO users (full_name,email,phone,password_hash,email_verified,email_verification_token,email_verification_expires_at) VALUES (?,?,?,?,0,?,?)');
    $stmt->execute([$full_name,$email,$phone,$hash,$token,$expires]);

    // In production: send email with token link.
    // Here: create verification link structure.
    bb_set_flash('success','Account created. Verification email would be sent. For demo, use verify.php?token=YOUR_TOKEN');
    // Save token in session for quick copy
    $_SESSION['bb_last_verification_token'] = $token;
    header('Location: verify.php');
    exit;
  }

  bb_set_flash('danger', implode(' ', $errors));
  header('Location: register.php');
  exit;
}

include __DIR__ . '/assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
          <div class="card-body p-4">
            <h1 class="h3 fw-bold mb-1">Register</h1>
            <p class="text-muted mb-4">Create your account to manage services and posts.</p>

            <?php if ($flash): ?>
              <div class="alert alert-<?= bb_e($flash['type']) ?>"><?= bb_e($flash['message']) ?></div>
            <?php endif; ?>

            <form method="post" action="register.php" autocomplete="off">
              <?= bb_csrf_input() ?>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small">Full name</label>
                  <input type="text" name="full_name" class="form-control" required placeholder="Your full name">
                </div>
                <div class="col-md-6">
                  <label class="form-label small">Email</label>
                  <input type="email" name="email" class="form-control" required placeholder="you@example.com">
                </div>
                <div class="col-md-6">
                  <label class="form-label small">Phone number</label>
                  <input type="text" name="phone" class="form-control" required placeholder="e.g. 0800 123 456">
                </div>
                <div class="col-md-6">
                  <label class="form-label small">Password</label>
                  <input type="password" name="password" class="form-control" required minlength="8" placeholder="Create password">
                </div>
                <div class="col-md-6">
                  <label class="form-label small">Confirm password</label>
                  <input type="password" name="confirm_password" class="form-control" required minlength="8" placeholder="Confirm password">
                </div>
              </div>

              <button class="btn btn-primary w-100 btn-lg mt-4" type="submit">
                <i class="fa-solid fa-user-plus me-2"></i> Create Account
              </button>

              <div class="mt-3 text-center">
                <span class="text-muted small">Already have an account?</span>
                <a href="login.php" class="text-decoration-none"> Login</a>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

