<?php
require_once __DIR__ . '/../assets/includes/auth.php';
require_once __DIR__ . '/../assets/includes/security.php';

bb_require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();
  $title = trim((string)($_POST['title'] ?? ''));
  $description = trim((string)($_POST['description'] ?? ''));
  $icon_class = trim((string)($_POST['icon_class'] ?? ''));

  $errors = [];
  if (mb_strlen($title) < 2) $errors[] = 'Title is required.';
  if (mb_strlen($description) < 5) $errors[] = 'Description is required.';
  if (mb_strlen($icon_class) < 2) $icon_class = 'fa-solid fa-wand-magic-sparkles';

  if (!$errors) {
    $stmt = $pdo->prepare('INSERT INTO services (title, description, icon_class, sort_order) VALUES (?,?,?,0)');
    $stmt->execute([$title,$description,$icon_class]);
    bb_set_flash('success','Service added.');
    header('Location: services.php');
    exit;
  }
  bb_set_flash('danger', implode(' ', $errors));
  header('Location: services.php');
  exit;
}

$services = $pdo->query('SELECT id,title,description,icon_class,sort_order,created_at FROM services ORDER BY sort_order ASC')->fetchAll();
$flash = bb_get_flash();

$meta = ['title'=>'Manage Services | Admin | Primeg Titan Group','description'=>'Create and manage services.'];
include __DIR__ . '/../assets/includes/header.php';
?>
<section class="py-5">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">Services</h1>
        <p class="text-muted mb-0">Add service items.</p>
      </div>
      <a class="btn btn-outline-secondary" href="dashboard.php"><i class="fa-solid fa-arrow-left me-2"></i> Back</a>
    </div>

    <?php if ($flash): ?>
      <div class="alert alert-<?= bb_e($flash['type']) ?>"><?= bb_e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="row g-4">
      <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Add new service</h2>
            <form method="post" action="services.php">
              <?= bb_csrf_input() ?>
              <div class="mb-3">
                <label class="form-label small">Title</label>
                <input name="title" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label small">Description</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label small">Icon class (FontAwesome)</label>
                <input name="icon_class" class="form-control" placeholder="fa-solid fa-bullhorn">
              </div>
              <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-plus me-2"></i>Add Service</button>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Existing services</h2>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead><tr><th>Icon</th><th>Title</th><th>Sort</th></tr></thead>
                <tbody>
                  <?php foreach ($services as $s): ?>
                    <tr>
                      <td><i class="<?= htmlspecialchars($s['icon_class'] ?: 'fa-solid fa-wand-magic-sparkles') ?> text-primary"></i></td>
                      <td class="fw-semibold"><?= htmlspecialchars($s['title']) ?></td>
                      <td class="text-muted small"><?= (int)$s['sort_order'] ?></td>
                    </tr>
                  <?php endforeach; ?>
                  <?php if (!$services): ?><tr><td colspan="3" class="text-muted">No services.</td></tr><?php endif; ?>
                </tbody>
              </table>
            </div>
            <div class="text-muted small">Edit/delete not implemented yet; next iteration will add full CRUD.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../assets/includes/footer.php'; ?>

