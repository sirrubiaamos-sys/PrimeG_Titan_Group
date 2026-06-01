<?php
require_once __DIR__ . '/assets/includes/auth.php';

$meta = [
  'title' => 'Portfolio | Primeg Titan Group',
  'description' => 'Explore selected projects by Primeg Titan Group.'
];

include __DIR__ . '/assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
      <div>
        <span class="badge text-bg-primary-soft">Portfolio</span>
        <h1 class="mt-3 fw-bold">Selected work</h1>
        <p class="text-muted mb-0">A snapshot of design, development and marketing deliverables.</p>
      </div>
    </div>

    <div class="row g-4">
      <?php
        $projects = [
          ['title'=>'Brand Identity Kit','tag'=>'Graphic Design','img'=>'portfolio1.jpg'],
          ['title'=>'Landing Page Build','tag'=>'Website Development','img'=>'portfolio2.jpg'],
          ['title'=>'Social Content Package','tag'=>'Social Media Management','img'=>'portfolio3.jpg'],
          ['title'=>'Marketing Campaign','tag'=>'Digital Marketing','img'=>'portfolio4.jpg'],
          ['title'=>'Training Session Material','tag'=>'Training & Consultancy','img'=>'portfolio5.jpg'],
          ['title'=>'Promotion Flyers','tag'=>'Business Promotion','img'=>'portfolio6.jpg'],
        ];
      ?>
      <?php foreach ($projects as $p): ?>
        <div class="col-sm-6 col-lg-4" data-animate="fade-up">
          <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="bg-light" style="height:190px; background: linear-gradient(135deg, rgba(13,110,253,0.10), rgba(255,193,7,0.10));"></div>
            <div class="card-body p-4">
              <span class="badge text-bg-warning-soft"><?= bb_e($p['tag']) ?></span>
              <h3 class="h5 fw-bold mt-2 mb-0"><?= bb_e($p['title']) ?></h3>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

