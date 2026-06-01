<?php
require_once __DIR__ . '/../assets/includes/auth.php';
require_once __DIR__ . '/../assets/includes/security.php';

bb_require_login();
$meta = [
  'title' => 'User Dashboard | Primeg Titan Group',
  'description' => 'Manage your account and profile.'
];

$pdo = db();
$userId = (int)current_user()['id'];

$stmt = $pdo->prepare('SELECT action, meta, created_at FROM user_activities WHERE user_id=? ORDER BY created_at DESC LIMIT 10');
$stmt->execute([$userId]);
$activities = $stmt->fetchAll();

include __DIR__ . '/../assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">Welcome, <?= bb_e(current_user()['full_name'] ?? '') ?></h1>
        <p class="text-muted mb-0">Your dashboard and activity.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a href="profile.php" class="btn btn-outline-primary"><i class="fa-solid fa-user me-2"></i> Profile</a>
        <a href="change_password.php" class="btn btn-outline-secondary"><i class="fa-solid fa-lock me-2"></i> Change Password</a>
        <a href="../logout.php" class="btn btn-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card shadow-sm border-0 rounded-4">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Recent activity</h2>
            <?php if (!$activities): ?>
              <div class="alert alert-light">No activity yet.</div>
            <?php endif; ?>
            <div class="list-group">
              <?php foreach ($activities as $a): ?>
                <div class="list-group-item">
                  <div class="fw-semibold"><?= bb_e($a['action']) ?></div>
                  <div class="text-muted small"><?= bb_e(date('M j, Y H:i', strtotime($a['created_at']))) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card shadow-sm border-0 rounded-4">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Account details</h2>
            <div class="mb-2"><span class="text-muted small">Email</span><div class="fw-semibold"><?= bb_e(current_user()['email'] ?? '') ?></div></div>
            <div class="mb-2"><span class="text-muted small">Phone</span><div class="fw-semibold"><?= bb_e(current_user()['phone'] ?? '') ?></div></div>
            <div class="mb-2"><span class="text-muted small">Email verified</span>
              <div class="fw-semibold"><?= ((int)(current_user()['email_verified'] ?? 0) === 1) ? 'Yes' : 'No' ?></div>
            </div>
            <div class="mt-3">
              <a href="profile.php" class="btn btn-primary w-100"><i class="fa-solid fa-pen me-2"></i> Update Profile</a>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . '/../assets/includes/footer.php'; ?>

