<?php
require_once __DIR__ . '/../assets/includes/auth.php';
require_once __DIR__ . '/../assets/includes/security.php';

bb_require_admin();
$pdo = db();

// Mark read
if (($_GET['read'] ?? '') !== '' && ctype_digit((string)$_GET['read'])) {
  $id = (int)$_GET['read'];
  $stmt = $pdo->prepare('UPDATE contact SET is_read=1 WHERE id=?');
  $stmt->execute([$id]);
  header('Location: contacts.php');
  exit;
}

$contacts = $pdo->query('SELECT * FROM contact ORDER BY created_at DESC LIMIT 200')->fetchAll();

$meta = ['title'=>'Manage Contacts | Admin | Primeg Titan Group','description'=>'View contact submissions.'];
include __DIR__ . '/../assets/includes/header.php';
?>
<section class="py-5">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">Contact Submissions</h1>
        <p class="text-muted mb-0">Admin view of user messages.</p>
      </div>
      <a class="btn btn-outline-secondary" href="dashboard.php"><i class="fa-solid fa-arrow-left me-2"></i> Back</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body p-4">
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr><th>From</th><th>Subject</th><th>Status</th><th>Message</th><th>Date</th></tr>
            </thead>
            <tbody>
              <?php foreach ($contacts as $c): ?>
                <tr>
                  <td class="fw-semibold"><?= htmlspecialchars($c['name']) ?><div class="text-muted small"><?= htmlspecialchars($c['email']) ?></div></td>
                  <td><?= htmlspecialchars($c['subject'] ?? '') ?></td>
                  <td>
                    <?php if ((int)$c['is_read']===1): ?>
                      <span class="badge text-bg-success">Read</span>
                    <?php else: ?>
                      <a class="badge text-bg-warning text-decoration-none" href="contacts.php?read=<?= (int)$c['id'] ?>">New</a>
                    <?php endif; ?>
                  </td>
                  <td class="text-muted small" style="max-width:360px;"><?= htmlspecialchars(mb_strimwidth($c['message'],0,200,'...')) ?></td>
                  <td class="text-muted small"><?= htmlspecialchars(date('M j, Y H:i', strtotime($c['created_at']))) ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (!$contacts): ?>
                <tr><td colspan="5" class="text-muted">No contact submissions.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../assets/includes/footer.php'; ?>

