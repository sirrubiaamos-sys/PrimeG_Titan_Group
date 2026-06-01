<?php
require_once __DIR__ . '/assets/database/config.php';
require_once __DIR__ . '/assets/includes/auth.php';
require_once __DIR__ . '/assets/includes/security.php';

$meta = [
  'title' => 'Contact Us | Primeg Titan Group',
  'description' => 'Send us a message. Primeg Titan Group will respond quickly.'
];

$flash = bb_get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  bb_verify_csrf();

  $name = trim((string)($_POST['name'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));
  $phone = trim((string)($_POST['phone'] ?? ''));
  $subject = trim((string)($_POST['subject'] ?? ''));
  $message = trim((string)($_POST['message'] ?? ''));

  $errors = [];
  if (mb_strlen($name) < 2) $errors[] = 'Please enter your name.';
  if (!bb_validate_email($email)) $errors[] = 'Please enter a valid email.';
  if (!bb_validate_phone($phone)) $errors[] = 'Please enter a valid phone number.';
  if (mb_strlen($message) < 10) $errors[] = 'Message should be at least 10 characters.';

  if (!$errors) {
    $pdo = db();
    $stmt = $pdo->prepare('INSERT INTO contact (name,email,phone,subject,message) VALUES (?,?,?,?,?)');
    $stmt->execute([$name,$email,$phone,$subject ?: null,$message]);

    bb_set_flash('success','Message sent successfully. We will contact you soon.');
    header('Location: contact.php');
    exit;
  } else {
    bb_set_flash('danger', implode(' ', $errors));
    header('Location: contact.php');
    exit;
  }
}

include __DIR__ . '/assets/includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5" data-animate="fade-up">
        <span class="badge text-bg-primary-soft">Contact</span>
        <h1 class="mt-3 fw-bold">Let’s talk about your project</h1>
        <p class="text-muted">Tell us what you need. We’ll respond quickly with next steps.</p>

        <div class="card shadow-sm border-0 rounded-4 p-4 mt-3">
          <div class="d-flex gap-3">
            <i class="fa-solid fa-location-dot text-primary fs-4"></i>
            <div>
              <h3 class="h6 fw-bold mb-1">Service Coverage</h3>
              <p class="text-muted small mb-0">Remote & local partnerships.</p>
            </div>
          </div>
          <hr class="my-3">
          <div class="d-flex gap-3">
            <i class="fa-solid fa-clock text-primary fs-4"></i>
            <div>
              <h3 class="h6 fw-bold mb-1">Response Time</h3>
              <p class="text-muted small mb-0">Within 24-48 hours (business days).</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7" data-animate="zoom-in">
        <?php if ($flash): ?>
          <div class="alert alert-<?= bb_e($flash['type']) ?>"><?= bb_e($flash['message']) ?></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4">
          <div class="card-body p-4">
            <form method="post" action="contact.php" autocomplete="off">
              <?= bb_csrf_input() ?>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small">Name</label>
                  <input type="text" name="name" required class="form-control" placeholder="Your name" value="<?= isset($_POST['name']) ? bb_e($_POST['name']) : '' ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label small">Email</label>
                  <input type="email" name="email" required class="form-control" placeholder="you@example.com" value="<?= isset($_POST['email']) ? bb_e($_POST['email']) : '' ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label small">Phone</label>
                  <input type="text" name="phone" required class="form-control" placeholder="e.g. 0800 123 456" value="<?= isset($_POST['phone']) ? bb_e($_POST['phone']) : '' ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label small">Subject</label>
                  <input type="text" name="subject" class="form-control" placeholder="Digital Marketing / Website Development ..." value="<?= isset($_POST['subject']) ? bb_e($_POST['subject']) : '' ?>">
                </div>
                <div class="col-12">
                  <label class="form-label small">Message</label>
                  <textarea name="message" required rows="6" class="form-control" placeholder="Describe your project..."></textarea>
                </div>
                <div class="col-12 d-grid">
                  <button class="btn btn-primary btn-lg" type="submit"><i class="fa-solid fa-paper-plane me-2"></i> Send Message</button>
                </div>
                <div class="col-12">
                  <p class="text-muted small mb-0">By submitting, you agree to our privacy and contact policy.</p>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . '/assets/includes/footer.php'; ?>

