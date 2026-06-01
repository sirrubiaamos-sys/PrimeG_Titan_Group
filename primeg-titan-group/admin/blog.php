<?php
require_once __DIR__ . '/../assets/includes/auth.php';
require_once __DIR__ . '/../assets/includes/security.php';

bb_require_admin();
$pdo = db();

$flash = bb_get_flash();

// Create blog post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();

  $title = trim((string)($_POST['title'] ?? ''));
  $category = trim((string)($_POST['category'] ?? 'General'));
  $excerpt = trim((string)($_POST['excerpt'] ?? ''));
  $content = trim((string)($_POST['content'] ?? ''));

  $slug = trim((string)($_POST['slug'] ?? ''));
  if ($slug === '') {
    $slug = bb_slugify($title);
  }

  $featured_image = null;
  $featured_video_url = trim((string)($_POST['featured_video_url'] ?? ''));

  if (!empty($_FILES['featured_image']['name'])) {
    $dir = __DIR__ . '/../assets/uploads/blog/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = basename($_FILES['featured_image']['name']);
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp','gif'];
    if (in_array($ext, $allowed, true)) {
      $newName = 'blog_' . bin2hex(random_bytes(8)) . '.' . $ext;
      move_uploaded_file($_FILES['featured_image']['tmp_name'], $dir . $newName);
      $featured_image = $newName;
    }
  }

  $errors = [];
  if (mb_strlen($title) < 2) $errors[] = 'Title is required.';
  if ($content === '' || mb_strlen($content) < 20) $errors[] = 'Content is required.';
  if ($slug === '') $errors[] = 'Slug required.';

  if (!$errors) {
    $stmt = $pdo->prepare('INSERT INTO blog_posts (title,slug,category,excerpt,content,featured_image,featured_video_url,is_published,created_by) VALUES (?,?,?,?,?,?,?,?,?)');
    $stmt->execute([
      $title,
      $slug,
      $category,
      $excerpt ?: null,
      $content,
      $featured_image,
      $featured_video_url ?: null,
      1,
      (int)($_SESSION['admin_user']['id'] ?? 1)
    ]);
    bb_set_flash('success','Blog post created.');
    header('Location: blog.php');
    exit;
  }

  bb_set_flash('danger', implode(' ', $errors));
  header('Location: blog.php');
  exit;
}

$posts = $pdo->query('SELECT id,title,slug,category,is_published,created_at FROM blog_posts ORDER BY created_at DESC LIMIT 100')->fetchAll();

$meta = ['title'=>'Manage Blog | Admin | Primeg Titan Group','description'=>'Create and manage blog posts.'];
include __DIR__ . '/../assets/includes/header.php';
?>
<section class="py-5">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">Blog Management</h1>
        <p class="text-muted mb-0">Create posts with featured image or video link.</p>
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
            <h2 class="h5 fw-bold mb-3">Create new post</h2>
            <form method="post" action="blog.php" enctype="multipart/form-data">
              <?= bb_csrf_input() ?>
              <div class="mb-3">
                <label class="form-label small">Title</label>
                <input name="title" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label small">Slug (optional)</label>
                <input name="slug" class="form-control" placeholder="auto-generated">
              </div>
              <div class="mb-3">
                <label class="form-label small">Category</label>
                <input name="category" class="form-control" value="General">
              </div>
              <div class="mb-3">
                <label class="form-label small">Excerpt</label>
                <textarea name="excerpt" class="form-control" rows="2"></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label small">Content</label>
                <textarea name="content" class="form-control" rows="7" required></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label small">Featured image</label>
                <input type="file" name="featured_image" class="form-control" accept="image/*">
              </div>
              <div class="mb-3">
                <label class="form-label small">Featured video URL (optional)</label>
                <input name="featured_video_url" class="form-control" placeholder="YouTube embed URL">
              </div>
              <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-plus me-2"></i>Create Post</button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Existing posts</h2>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Created</th></tr></thead>
                <tbody>
                  <?php foreach ($posts as $p): ?>
                    <tr>
                      <td class="fw-semibold"><?= htmlspecialchars($p['title']) ?></td>
                      <td><?= htmlspecialchars($p['category']) ?></td>
                      <td><?php echo ((int)$p['is_published']===1)?'<span class="badge text-bg-success">Published</span>':'<span class="badge text-bg-secondary">Draft</span>'; ?></td>
                      <td class="text-muted small"><?= htmlspecialchars(date('M j, Y', strtotime($p['created_at']))) ?></td>
                    </tr>
                  <?php endforeach; ?>
                  <?php if (!$posts): ?><tr><td colspan="4" class="text-muted">No posts.</td></tr><?php endif; ?>
                </tbody>
              </table>
            </div>
            <div class="text-muted small">Edit/delete not implemented in this chunk; next step will add full CRUD, featured media management, and filtering for admin.</div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
<?php include __DIR__ . '/../assets/includes/footer.php'; ?>

