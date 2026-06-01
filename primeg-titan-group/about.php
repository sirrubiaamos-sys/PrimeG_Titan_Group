<?php
require_once __DIR__ . '/assets/database/config.php';
require_once __DIR__ . '/assets/includes/auth.php';

$meta = [
  'title' => 'About Us | Primeg Titan Group',
  'description' => 'Primeg Titan Group — digital marketing, graphic design, website development and more.'
];

include __DIR__ . '/assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6" data-animate="fade-up">
        <span class="badge text-bg-primary-soft">About Primeg</span>
        <h1 class="mt-3 fw-bold">We design, build, and grow your brand</h1>
        <p class="text-muted mt-3">
          Primeg Titan Group is a multi-disciplinary company helping businesses increase visibility, communicate value through strong design,
          and convert visitors with modern website development.
        </p>
        <div class="row g-3 mt-2">
          <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100">
              <i class="fa-solid fa-bullhorn text-primary fs-4"></i>
              <h3 class="h5 mt-2 fw-bold">Digital Marketing</h3>
              <p class="text-muted small mb-0">Campaigns, content strategy and growth systems.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100">
              <i class="fa-solid fa-pen-nib text-primary fs-4"></i>
              <h3 class="h5 mt-2 fw-bold">Graphic Design</h3>
              <p class="text-muted small mb-0">Brand identity and creative visuals.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6" data-animate="zoom-in">
        <div class="card shadow-sm border-0 rounded-4 p-4">
          <h2 class="h4 fw-bold mb-3">What makes us different</h2>
          <ul class="list-unstyled mb-0">
            <li class="d-flex gap-2 mb-3"><i class="fa-solid fa-check-circle text-success mt-1"></i> Clear communication & fast turnaround</li>
            <li class="d-flex gap-2 mb-3"><i class="fa-solid fa-check-circle text-success mt-1"></i> Performance-first development</li>
            <li class="d-flex gap-2 mb-3"><i class="fa-solid fa-check-circle text-success mt-1"></i> Professional UX and modern UI</li>
            <li class="d-flex gap-2"><i class="fa-solid fa-check-circle text-success mt-1"></i> Measurable results through analytics</li>
          </ul>
          <div class="mt-4 d-grid gap-2 d-sm-flex">
            <a href="services.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-layer-group me-2"></i> Explore Services</a>
            <a href="contact.php" class="btn btn-outline-primary btn-lg">Get a Quote</a>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-4">
      <div class="col-lg-4" data-animate="fade-up">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
          <h3 class="h5 fw-bold">Mission</h3>
          <p class="text-muted small mb-0">Deliver modern digital solutions that help businesses scale.</p>
        </div>
      </div>
      <div class="col-lg-4" data-animate="fade-up" data-delay="80">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
          <h3 class="h5 fw-bold">Vision</h3>
          <p class="text-muted small mb-0">Become the most trusted multi-service partner for growth.</p>
        </div>
      </div>
      <div class="col-lg-4" data-animate="fade-up" data-delay="160">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
          <h3 class="h5 fw-bold">Values</h3>
          <p class="text-muted small mb-0">Integrity, quality, and continuous improvement.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

