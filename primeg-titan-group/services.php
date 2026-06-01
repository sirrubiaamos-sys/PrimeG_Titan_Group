<?php
require_once __DIR__ . '/assets/database/config.php';
require_once __DIR__ . '/assets/includes/auth.php';

$meta = [
  'title' => 'Services | Primeg Titan Group',
  'description' => 'Discover our services: Digital Marketing, Graphic Design, Website Development and more.'
];

$pdo = db();
$stmt = $pdo->prepare('SELECT id, title, description, icon_class, sort_order FROM services ORDER BY sort_order ASC');
$stmt->execute();
$services = $stmt->fetchAll();

include __DIR__ . '/assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
      <div>
        <span class="badge text-bg-primary-soft">Services</span>
        <h1 class="mt-3 fw-bold">Everything your business needs to grow</h1>
        <p class="text-muted mb-0">Pick a service—our team will tailor a strategy for your goals.</p>
      </div>
      <a href="contact.php" class="btn btn-primary"><i class="fa-solid fa-paper-plane me-2"></i> Request a Quote</a>
    </div>

    <div class="row g-4">
      <?php foreach ($services as $s): ?>
        <div class="col-md-6 col-lg-4" data-animate="fade-up">
          <div class="card border-0 shadow-sm h-100 rounded-4">
            <div class="card-body p-4">
              <div class="service-icon mb-3"><i class="<?= bb_e($s['icon_class'] ?? 'fa-solid fa-wand-magic-sparkles') ?>"></i></div>
              <h2 class="h5 fw-bold mb-2"><?= bb_e($s['title']) ?></h2>
              <p class="text-muted small mb-0"><?= bb_e($s['description']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

