<?php
require_once __DIR__ . '/assets/database/config.php';
require_once __DIR__ . '/assets/includes/auth.php';

$pageTitle = 'Primeg Titan Group | Digital Marketing, Graphic Design & More';
$pageDescription = 'Primeg Titan Group provides digital marketing, graphic design, website development, pest control referrals, tech & electronic sales, social media management, business promotion and training & consultancy.';

// SEO + OG
$meta = [
  'title' => $pageTitle,
  'description' => $pageDescription,
];

$pdo = db();
// Latest posts for homepage
$stmt = $pdo->prepare('SELECT id, title, slug, category, featured_image, created_at FROM blog_posts ORDER BY created_at DESC LIMIT 3');
$stmt->execute();
$latestPosts = $stmt->fetchAll();

$stats = [
  ['label' => 'Projects Delivered', 'value' => 128, 'suffix' => '+'],
  ['label' => 'Satisfied Clients', 'value' => 340, 'suffix' => '+'],
  ['label' => 'Average Rating', 'value' => 4.8, 'suffix' => '/5'],
  ['label' => 'Growth Boost', 'value' => 72, 'suffix' => '%'],
];

$testimonials = [];
$stmt = $pdo->prepare('SELECT name, role, rating, quote FROM testimonials ORDER BY created_at DESC LIMIT 6');
$stmt->execute();
$testimonials = $stmt->fetchAll();

include __DIR__ . '/assets/includes/header.php';
?>

<!-- Hero -->
<section class="hero position-relative overflow-hidden" id="top">
  <div class="container position-relative py-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <div class="hero-badge d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill bg-white/10 border border-white/20">
          <i class="fa-solid fa-bolt text-warning"></i>
          <span class="text-white small">Modern solutions for growing businesses</span>
        </div>
        <h1 class="display-5 fw-bold mt-3 hero-title" data-animate="fade-up">Primeg Titan Group</h1>
        <p class="lead text-white-50 mt-3" data-animate="fade-up" data-delay="80">
          Digital Marketing • Graphic Design • Website Development • Pest Control Referral • Tech & Electronic Sales • Social Media Management • Business Promotion • Training & Consultancy
        </p>
        <div class="d-flex flex-wrap gap-3 mt-4" data-animate="fade-up" data-delay="120">
          <a href="services.php" class="btn btn-primary btn-lg px-4 shadow-sm">Explore Services</a>
          <a href="contact.php" class="btn btn-outline-light btn-lg px-4">Get a Free Quote</a>
        </div>
        <div class="d-flex gap-3 mt-4" data-animate="fade-up" data-delay="160">
          <div class="d-flex align-items-center gap-2 text-white-50">
            <i class="fa-solid fa-shield-halved text-accent"></i>
            <span class="small">Secure. Reliable. Professional.</span>
          </div>
        </div>
      </div>
      <div class="col-lg-5" data-animate="zoom-in" data-delay="80">
        <div class="hero-card bg-white rounded-4 shadow-lg p-4">
          <div class="d-flex align-items-start justify-content-between gap-3">
            <div>
              <h3 class="h5 mb-1 fw-bold">Talk to an expert</h3>
              <p class="text-muted small mb-0">We respond quickly—tell us your needs.</p>
            </div>
            <div class="hero-icon">
              <i class="fa-solid fa-headset"></i>
            </div>
          </div>
          <form class="mt-3" method="post" action="contact.php" onsubmit="window.bbQuickLead && bbQuickLead(event)">
            <input type="hidden" name="quick_lead" value="1" />
            <div class="row g-2">
              <div class="col-12">
                <label class="form-label small">Full Name</label>
                <input required name="name" class="form-control" placeholder="Your name" />
              </div>
              <div class="col-12">
                <label class="form-label small">Email</label>
                <input required type="email" name="email" class="form-control" placeholder="you@example.com" />
              </div>
              <div class="col-12">
                <label class="form-label small">Phone</label>
                <input required name="phone" class="form-control" placeholder="e.g. 0800 123 456" />
              </div>
              <div class="col-12">
                <label class="form-label small">Service</label>
                <select name="subject" class="form-select">
                  <option value="Digital Marketing">Digital Marketing</option>
                  <option value="Graphic Design">Graphic Design</option>
                  <option value="Website Development">Website Development</option>
                  <option value="Social Media Management">Social Media Management</option>
                  <option value="Training and Consultancy">Training and Consultancy</option>
                  <option value="Business Promotion">Business Promotion</option>
                  <option value="Tech&Electronic Sales">Tech&Electronic Sales</option>
                  <option value="Pest Control Agency Referral">Pest Control Agency Referral</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label small">Message</label>
                <textarea required name="message" rows="3" class="form-control" placeholder="Briefly describe what you need..."></textarea>
              </div>
              <div class="col-12 d-grid mt-1">
                <button class="btn btn-primary" type="submit">
                  <i class="fa-solid fa-paper-plane me-2"></i> Send Request
                </button>
              </div>
              <p class="text-muted small mt-2 mb-0">By submitting, you agree to our contact policy.</p>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Statistics -->
<section class="py-5" style="background: var(--bs-body-bg);">
  <div class="container">
    <div class="row g-4 text-center" >
      <?php foreach ($stats as $i => $s): ?>
        <div class="col-6 col-lg-3" data-animate="fade-up" data-delay="<?= 80 + ($i*40) ?>">
          <div class="stat-card bg-white rounded-4 shadow-sm p-4 border">
            <div class="stat-value display-6 fw-bold text-primary" data-count="<?= htmlspecialchars((string)$s['value']) ?>" data-suffix="<?= htmlspecialchars($s['suffix']) ?>">0</div>
            <div class="stat-label text-muted mt-2 small fw-medium"><?= htmlspecialchars($s['label']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Services showcase -->
<section class="py-5" id="services">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
      <div>
        <span class="badge text-bg-primary-soft">Our Services</span>
        <h2 class="mt-2 fw-bold">What we do best</h2>
        <p class="text-muted mb-0">Choose a service and we’ll tailor a solution for your goals.</p>
      </div>
      <a class="btn btn-outline-primary" href="services.php">View all services <i class="fa-solid fa-arrow-right ms-2"></i></a>
    </div>

    <?php
      $stmt = $pdo->prepare('SELECT title, description, icon_class FROM services ORDER BY sort_order ASC LIMIT 6');
      $stmt->execute();
      $services = $stmt->fetchAll();
    ?>

    <div class="row g-4">
      <?php foreach ($services as $s): ?>
        <div class="col-md-6 col-lg-4" data-animate="fade-up">
          <div class="service-card card h-100 border-0 shadow-sm">
            <div class="card-body">
              <div class="service-icon mb-3">
                <i class="<?= htmlspecialchars($s['icon_class'] ?? 'fa-solid fa-wand-magic-sparkles') ?>"></i>
              </div>
              <h3 class="h5 fw-bold"><?= htmlspecialchars($s['title']) ?></h3>
              <p class="text-muted small"><?= htmlspecialchars($s['description']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Testimonials slider -->
<section class="py-5" style="background: linear-gradient(180deg, rgba(13,110,253,0.06), transparent);">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
      <div>
        <span class="badge text-bg-primary-soft">Testimonials</span>
        <h2 class="mt-2 fw-bold">Clients trust Primeg Titan Group</h2>
      </div>
    </div>

    <div class="testimonial-slider" data-animate="fade-up">
      <div class="testimonial-track" id="testimonialTrack">
        <?php if (!$testimonials): ?>
          <div class="testimonial-item">
            <p class="lead mb-3">No testimonials yet. Be the first!</p>
          </div>
        <?php else: ?>
          <?php foreach ($testimonials as $t): ?>
            <div class="testimonial-item card border-0 shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between gap-3">
                  <div class="d-flex align-items-center gap-2">
                    <div class="avatar"><?= htmlspecialchars(mb_substr($t['name'] ?? 'C',0,1)) ?></div>
                    <div>
                      <h4 class="h6 mb-0 fw-bold"><?= htmlspecialchars($t['name']) ?></h4>
                      <div class="text-muted small"><?= htmlspecialchars($t['role']) ?></div>
                    </div>
                  </div>
                  <div class="rating text-warning">
                    <?php for ($i=0;$i<5;$i++): ?>
                      <i class="fa-solid fa-star <?= ($i < (int)floor((float)($t['rating'] ?? 5))) ? '' : 'opacity-25' ?>"></i>
                    <?php endfor; ?>
                  </div>
                </div>
                <p class="mt-3 mb-0 text-muted">“<?= htmlspecialchars($t['quote']) ?>”</p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <div class="slider-controls">
        <button class="btn btn-sm btn-light border" type="button" id="testPrev"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="btn btn-sm btn-light border" type="button" id="testNext"><i class="fa-solid fa-chevron-right"></i></button>
      </div>
    </div>

  </div>
</section>

<!-- Latest blog posts -->
<section class="py-5" id="blog">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
      <div>
        <span class="badge text-bg-primary-soft">Blog</span>
        <h2 class="mt-2 fw-bold">Latest insights</h2>
        <p class="text-muted mb-0">Tips, trends, and strategies from our experts.</p>
      </div>
      <a class="btn btn-outline-primary" href="blog.php">Visit blog <i class="fa-solid fa-arrow-right ms-2"></i></a>
    </div>

    <div class="row g-4">
      <?php foreach ($latestPosts as $p): ?>
        <div class="col-md-6 col-lg-4" data-animate="fade-up">
          <div class="blog-card card h-100 border-0 shadow-sm overflow-hidden">
            <?php if (!empty($p['featured_image'])): ?>
              <img src="assets/uploads/blog/<?= htmlspecialchars($p['featured_image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['title']) ?>">
            <?php endif; ?>
            <div class="card-body">
              <div class="d-flex gap-2 align-items-center mb-2">
                <span class="badge text-bg-warning-soft"><?= htmlspecialchars($p['category'] ?? 'General') ?></span>
                <span class="text-muted small">• <?= htmlspecialchars(date('M j, Y', strtotime($p['created_at']))) ?></span>
              </div>
              <h3 class="h5 fw-bold"><a class="text-decoration-none text-dark" href="blog.php?post=<?= htmlspecialchars($p['slug']) ?>"><?= htmlspecialchars($p['title']) ?></a></h3>
              <p class="text-muted small mt-2">Read more from Primeg Titan Group.</p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Contact CTA -->
<section class="py-5" style="background: linear-gradient(90deg, rgba(13,110,253,0.10), rgba(25,135,84,0.06));">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <h2 class="fw-bold mb-2" data-animate="fade-up">Ready to elevate your business?</h2>
        <p class="text-muted mb-0" data-animate="fade-up" data-delay="80">From strategy to design to development—Primeg Titan Group delivers results.</p>
      </div>
      <div class="col-lg-4 d-grid" data-animate="fade-up" data-delay="140">
        <a href="contact.php" class="btn btn-primary btn-lg shadow-sm">
          <i class="fa-solid fa-rocket me-2"></i> Contact Us
        </a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

