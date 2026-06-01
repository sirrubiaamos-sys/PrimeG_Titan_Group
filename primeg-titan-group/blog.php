<?php
require_once __DIR__ . '/assets/database/config.php';
require_once __DIR__ . '/assets/includes/auth.php';

$meta = [
  'title' => 'Blog | Primeg Titan Group',
  'description' => 'Read articles on digital marketing, design, and website development.'
];

$pdo = db();
$category = trim((string)($_GET['category'] ?? ''));
$q = trim((string)($_GET['q'] ?? ''));

$where = ['is_published=1'];
$params = [];

if ($category !== '') {
  $where[] = 'category = ?';
  $params[] = $category;
}

if ($q !== '') {
  $where[] = '(title LIKE ? OR content LIKE ? OR excerpt LIKE ?)';
  $like = '%' . $q . '%';
  $params[] = $like; $params[] = $like; $params[] = $like;
}

$sql = 'SELECT id,title,slug,category,excerpt,featured_image,created_at FROM blog_posts WHERE '.implode(' AND ', $where).' ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

// categories list
$stmt = $pdo->query('SELECT DISTINCT category FROM blog_posts WHERE is_published=1 ORDER BY category ASC');
$cats = $stmt->fetchAll();

include __DIR__ . '/assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
      <div>
        <span class="badge text-bg-primary-soft">Blog</span>
        <h1 class="mt-3 fw-bold">Latest articles</h1>
        <p class="text-muted mb-0">Search and filter by category.</p>
      </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 mb-4">
      <div class="card-body p-4">
        <form class="row g-2" method="get" action="blog.php">
          <div class="col-md-5">
            <input type="text" class="form-control" name="q" value="<?= bb_e($q) ?>" placeholder="Search posts...">
          </div>
          <div class="col-md-4">
            <select class="form-select" name="category">
              <option value="">All categories</option>
              <?php foreach ($cats as $c): ?>
                <?php $val = $c['category'] ?? ''; ?>
                <option value="<?= bb_e($val) ?>" <?= $category === $val ? 'selected':'' ?>><?= bb_e($val) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3 d-grid">
            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass me-2"></i> Search</button>
          </div>
        </form>
      </div>
    </div>

    <div class="row g-4">
      <?php if (!$posts): ?>
        <div class="col-12">
          <div class="alert alert-warning">No posts found.</div>
        </div>
      <?php endif; ?>

      <?php foreach ($posts as $p): ?>
        <div class="col-md-6 col-lg-4" data-animate="fade-up">
          <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <?php if (!empty($p['featured_image'])): ?>
              <img src="assets/uploads/blog/<?= bb_e($p['featured_image']) ?>" class="card-img-top" alt="<?= bb_e($p['title']) ?>">
            <?php else: ?>
              <div style="height:170px; background: linear-gradient(135deg, rgba(13,110,253,0.10), rgba(255,193,7,0.10));" class="d-flex align-items-center justify-content-center">
                <i class="fa-solid fa-newspaper text-primary" style="font-size:44px"></i>
              </div>
            <?php endif; ?>
            <div class="card-body p-4">
              <div class="d-flex gap-2 align-items-center mb-2">
                <span class="badge text-bg-warning-soft"><?= bb_e($p['category']) ?></span>
                <span class="text-muted small">• <?= bb_e(date('M j, Y', strtotime($p['created_at']))) ?></span>
              </div>
              <h2 class="h5 fw-bold mb-2"><a class="text-decoration-none text-dark" href="blog.php?post=<?= bb_e($p['slug']) ?>"><?= bb_e($p['title']) ?></a></h2>
              <p class="text-muted small mb-0"><?= bb_e($p['excerpt'] ?? '') ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php
      $postSlug = trim((string)($_GET['post'] ?? ''));
      if ($postSlug !== ''):
        $stmt = $pdo->prepare('SELECT * FROM blog_posts WHERE slug=? AND is_published=1 LIMIT 1');
        $stmt->execute([$postSlug]);
        $post = $stmt->fetch();
        if ($post):
    ?>
      <div class="mt-5" data-animate="fade-up">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
          <?php if (!empty($post['featured_video_url'])): ?>
            <div class="ratio ratio-16x9">
              <iframe src="<?= bb_e($post['featured_video_url']) ?>" title="<?= bb_e($post['title']) ?>" allowfullscreen></iframe>
            </div>
          <?php elseif (!empty($post['featured_image'])): ?>
            <img src="assets/uploads/blog/<?= bb_e($post['featured_image']) ?>" alt="<?= bb_e($post['title']) ?>" style="max-height:320px; object-fit:cover;">
          <?php endif; ?>
          <div class="card-body p-4">
            <div class="d-flex gap-2 align-items-center mb-2">
              <span class="badge text-bg-primary-soft"><?= bb_e($post['category']) ?></span>
              <span class="text-muted small">• <?= bb_e(date('M j, Y', strtotime($post['created_at']))) ?></span>
            </div>
            <h1 class="h3 fw-bold"><?= bb_e($post['title']) ?></h1>
            <p class="text-muted"><?= bb_e($post['excerpt'] ?? '') ?></p>
            <div class="mt-3" style="white-space: pre-wrap;"><?= $post['content'] ?></div>
          </div>
        </div>
      </div>
    <?php endif; endif; ?>

  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

