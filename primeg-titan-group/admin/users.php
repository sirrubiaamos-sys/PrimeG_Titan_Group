<?php
require_once __DIR__ . '/../assets/includes/auth.php';
require_once __DIR__ . '/../assets/includes/security.php';

bb_require_admin();
$pdo = db();

if (($_GET['action'] ?? '') === 'toggle' && isset($_GET['id'])) {
  bb_verify_csrf(); // only on POST, but keep secure; route will be called via POST ideally
}

$users = $pdo->query('SELECT id,full_name,email,phone,email_verified,is_active,last_login_at,created_at FROM users ORDER BY created_at DESC LIMIT 200')->fetchAll();

$meta = [ 'title'=>'Manage Users | Admin | Primeg Titan Group', 'description'=>'Manage and activate/deactivate users.' ];
include __DIR__ . '/../assets/includes/header.php';
?>
<section class="py-5">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">Users</h1>
        <p class="text-muted mb-0">Manage account status.</p>
      </div>
      <a class="btn btn-outline-secondary" href="dashboard.php"><i class="fa-solid fa-arrow-left me-2"></i> Back</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body p-4">
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th>
                <th>Verified</th><th>Status</th><th>Last login</th><th>Created</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
                <tr>
                  <td><?= (int)$u['id'] ?></td>
                  <td class="fw-semibold"><?= htmlspecialchars($u['full_name']) ?></td>
                  <td><?= htmlspecialchars($u['email']) ?></td>
                  <td><?= htmlspecialchars($u['phone']) ?></td>
                  <td><?= ((int)$u['email_verified']===1)?'<span class="badge text-bg-success">Yes</span>':'<span class="badge text-bg-warning">No</span>' ?></td>
                  <td><?= ((int)$u['is_active']===1)?'<span class="badge text-bg-success">Active</span>':'<span class="badge text-bg-secondary">Inactive</span>' ?></td>
                  <td class="text-muted small"><?= htmlspecialchars($u['last_login_at'] ? date('M j, Y H:i', strtotime($u['last_login_at'])) : '-') ?></td>
                  <td class="text-muted small"><?= htmlspecialchars(date('M j, Y', strtotime($u['created_at']))) ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (!$users): ?>
                <tr><td colspan="8" class="text-muted">No users.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../assets/includes/footer.php'; ?>

