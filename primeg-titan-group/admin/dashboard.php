<?php
require_once __DIR__ . '/../assets/includes/auth.php';
require_once __DIR__ . '/../assets/includes/security.php';

bb_require_admin();
$pdo = db();

$meta = [
  'title' => 'Admin Dashboard | Primeg Titan Group',
  'description' => 'Admin analytics and management dashboard.'
];

// Analytics counts
$usersTotal = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$contactsTotal = (int)$pdo->query('SELECT COUNT(*) FROM contact')->fetchColumn();
$blogTotal = (int)$pdo->query('SELECT COUNT(*) FROM blog_posts')->fetchColumn();

$blogByCategory = $pdo->query('SELECT category, COUNT(*) AS cnt FROM blog_posts WHERE is_published=1 GROUP BY category ORDER BY cnt DESC LIMIT 10')->fetchAll();

// Recent items
$recentContacts = $pdo->query('SELECT id,name,email,subject,is_read,created_at FROM contact ORDER BY created_at DESC LIMIT 8')->fetchAll();
$recentUsers = $pdo->query('SELECT id,full_name,email,last_login_at,created_at FROM users ORDER BY created_at DESC LIMIT 6')->fetchAll();

include __DIR__ . '/../assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">Admin Dashboard</h1>
        <p class="text-muted mb-0">Analytics, content management and user control.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-outline-primary" href="users.php"><i class="fa-solid fa-users me-2"></i> Users</a>
        <a class="btn btn-outline-primary" href="services.php"><i class="fa-solid fa-list-check me-2"></i> Services</a>
        <a class="btn btn-outline-primary" href="blog.php"><i class="fa-solid fa-newspaper me-2"></i> Blog</a>
        <a class="btn btn-outline-secondary" href="contacts.php"><i class="fa-solid fa-inbox me-2"></i> Contacts</a>
        <a class="btn btn-danger" href="../logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-body p-4">
            <div class="text-muted small">Total users</div>
            <div class="display-6 fw-bold text-primary" data-count="<?= $usersTotal ?>" data-suffix="">0</div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-body p-4">
            <div class="text-muted small">Contact submissions</div>
            <div class="display-6 fw-bold text-primary" data-count="<?= $contactsTotal ?>" data-suffix="">0</div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-body p-4">
            <div class="text-muted small">Blog posts</div>
            <div class="display-6 fw-bold text-primary" data-count="<?= $blogTotal ?>" data-suffix="">0</div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-1">
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Blog posts by category</h2>
            <div class="ratio" style="max-height:360px;">
              <canvas id="categoryChart"></canvas>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Recent contacts</h2>
            <?php if (!$recentContacts): ?>
              <div class="text-muted">No contacts yet.</div>
            <?php else: ?>
              <div class="list-group">
                <?php foreach ($recentContacts as $c): ?>
                  <a href="contacts.php?read=<?= (int)$c['id'] ?>" class="list-group-item list-group-item-action">
                    <div class="fw-semibold"><?= htmlspecialchars($c['name']) ?></div>
                    <div class="text-muted small"><?= htmlspecialchars($c['subject'] ?? '') ?></div>
                    <div class="text-muted small"><?= htmlspecialchars(date('M j, Y H:i', strtotime($c['created_at']))) ?></div>
                    <div class="mt-1"><span class="badge <?= (int)$c['is_read'] ? 'text-bg-success' : 'text-bg-warning' ?>"><?= (int)$c['is_read'] ? 'Read' : 'New' ?></span></div>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-1">
      <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Recent users</h2>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Last login</th>
                    <th>Created</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recentUsers as $u): ?>
                    <tr>
                      <td><?= (int)$u['id'] ?></td>
                      <td class="fw-semibold"><?= htmlspecialchars($u['full_name']) ?></td>
                      <td><?= htmlspecialchars($u['email']) ?></td>
                      <td class="text-muted small"><?= htmlspecialchars($u['last_login_at'] ? date('M j, Y H:i', strtotime($u['last_login_at'])) : '-') ?></td>
                      <td class="text-muted small"><?= htmlspecialchars(date('M j, Y', strtotime($u['created_at']))) ?></td>
                    </tr>
                  <?php endforeach; ?>
                  <?php if (!$recentUsers): ?>
                    <tr><td colspan="5" class="text-muted">No users.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  (function(){
    const labels = <?php echo json_encode(array_map(fn($r)=>$r['category'], $blogByCategory)); ?>;
    const values = <?php echo json_encode(array_map(fn($r)=> (int)$r['cnt'], $blogByCategory)); ?>;
    const ctx = document.getElementById('categoryChart');
    if (!ctx) return;
    new Chart(ctx, {
      type: 'bar',
      data: { labels, datasets: [{ label: 'Posts', data: values, backgroundColor: 'rgba(13,110,253,0.35)', borderColor: 'rgba(13,110,253,0.9)', borderWidth: 1 }] },
      options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });
  })();
</script>

<?php include __DIR__ . '/../assets/includes/footer.php'; ?>

