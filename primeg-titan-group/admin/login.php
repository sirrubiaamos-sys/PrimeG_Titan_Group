<?php
require_once __DIR__ . '/../assets/includes/auth.php';
require_once __DIR__ . '/../assets/includes/security.php';

$meta = [
  'title' => 'Admin Login | Primeg Titan Group',
  'description' => 'Admin authentication.'
];

if (!empty($_SESSION['admin_user'])) {
  header('Location: dashboard.php');
  exit;
}

$flash = bb_get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();
  $email = trim((string)($_POST['email'] ?? ''));
  $password = (string)($_POST['password'] ?? '');

  $errors = [];
  if (!$email) $errors[] = 'Email required.';
  if ($password === '') $errors[] = 'Password required.';

  if (!$errors) {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE email=? AND is_active=1 LIMIT 1');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
      bb_login_admin($admin);
      bb_set_flash('success','Welcome, admin.');
      header('Location: dashboard.php');
      exit;
    }

    bb_set_flash('danger','Invalid admin credentials.');
    header('Location: login.php');
    exit;
  }

  bb_set_flash('danger', implode(' ', $errors));
  header('Location: login.php');
  exit;
}

include __DIR__ . '/../assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-4">
          <div class="card-body p-4">
            <h1 class="h3 fw-bold mb-1">Admin Login</h1>
            <p class="text-muted mb-4">Sign in to manage Primeg Titan Group.</p>

            <?php if ($flash): ?>
              <div class="alert alert-<?= bb_e($flash['type']) ?>"> <?= bb_e($flash['message']) ?> </div>
            <?php endif; ?>

            <form method="post" action="login.php" autocomplete="off">
              <?= bb_csrf_input() ?>
              <div class="mb-3">
                <label class="form-label small">Email</label>
                <input type="email" name="email" class="form-control" required placeholder="admin@example.com">
              </div>
              <div class="mb-3">
                <label class="form-label small">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Your password">
              </div>
              <button class="btn btn-primary w-100 btn-lg" type="submit">
                <i class="fa-solid fa-lock me-2"></i> Login
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../assets/includes/footer.php'; ?>

