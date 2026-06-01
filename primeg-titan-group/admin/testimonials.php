<?php
require_once __DIR__ . '/../assets/includes/auth.php';
require_once __DIR__ . '/../assets/includes/security.php';

bb_require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();
  $name = trim((string)($_POST['name'] ?? ''));
  $role = trim((string)($_POST['role'] ?? ''));
  $rating = (float)($_POST['rating'] ?? 5);
  $quote = trim((string)($_POST['quote'] ?? ''));

  $errors = [];
  if (mb_strlen($name) < 2) $errors[] = 'Name is required.';
  if (mb_strlen($quote) < 10) $errors[] = 'Quote is too short.';
  if ($rating < 0 || $rating > 5) $errors[] = 'Rating must be between 0 and 5.';

  if (!$errors) {
    $stmt = $pdo->prepare('INSERT INTO testimonials (name,role,rating,quote) VALUES (?,?,?,?)');
    $stmt->execute([$name,$role ?: null,$rating,$quote]);
    bb_set_flash('success','Testimonial added.');
    header('Location: testimonials.php');
    exit;
  }
  bb_set_flash('danger', implode(' ', $errors));
  header('Location: testimonials.php');
  exit;
}

$testimonials = $pdo->query('SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 200')->fetchAll();
$flash = bb_get_flash();

$meta = ['title'=>'Manage Testimonials | Admin | Primeg Titan Group','description'=>'Manage customer testimonials.'];
include __DIR__ . '/../assets/includes/header.php';
?>
<section class="py-5">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">Testimonials</h1>
        <p class="text-muted mb-0">Add and review testimonials.</p>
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
            <h2 class="h5 fw-bold mb-3">Add testimonial</h2>
            <form method="post" action="testimonials.php">
              <?= bb_csrf_input() ?>
              <div class="mb-3">
                <label class="form-label small">Name</label>
                <input name="name" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label small">Role</label>
                <input name="role" class="form-control" placeholder="Business Owner">
              </div>
              <div class="mb-3">
                <label class="form-label small">Rating (0-5)</label>
                <input name="rating" type="number" step="0.1" min="0" max="5" class="form-control" value="5" required>
              </div>
              <div class="mb-3">
                <label class="form-label small">Quote</label>
                <textarea name="quote" class="form-control" rows="4" required></textarea>
              </div>
              <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-plus me-2"></i>Add</button>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Existing testimonials</h2>
            <div class="list-group">
              <?php foreach ($testimonials as $t): ?>
                <div class="list-group-item">
                  <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                      <div class="fw-semibold"><?= htmlspecialchars($t['name']) ?></div>
                      <div class="text-muted small"><?= htmlspecialchars($t['role'] ?? '') ?></div>
                    </div>
                    <div class="text-warning">
                      <?php for ($i=0;$i<5;$i++): ?>
                        <i class="fa-solid fa-star <?= ($i < (int)floor((float)$t['rating'])) ? '' : 'opacity-25' ?>"></i>
                      <?php endfor; ?>
                    </div>
                  </div>
                  <div class="text-muted small mt-2">“<?= htmlspecialchars($t['quote']) ?>”</div>
                  <div class="text-muted small mt-2"><?= htmlspecialchars(date('M j, Y', strtotime($t['created_at']))) ?></div>
                </div>
              <?php endforeach; ?>
              <?php if (!$testimonials): ?><div class="text-muted p-3">No testimonials.</div><?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
<?php include __DIR__ . '/../assets/includes/footer.php'; ?>

