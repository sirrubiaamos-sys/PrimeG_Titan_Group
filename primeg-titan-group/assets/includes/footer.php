</main>

  <!-- WhatsApp Floating Button -->
  <a class="whatsapp-float" href="https://wa.me/0000000000" target="_blank" rel="noopener" aria-label="WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

  <!-- Newsletter -->
  <section class="newsletter border-top" style="background: var(--bs-body-bg);">
    <div class="container py-5">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h2 class="fw-bold mb-2">Get updates from Primeg Titan Group</h2>
          <p class="text-muted mb-0">Subscribe for marketing tips, design trends, and new posts.</p>
        </div>
        <div class="col-lg-5">
          <form id="newsletterForm" class="d-flex gap-2" autocomplete="off">
            <input type="email" class="form-control" name="email" placeholder="Your email" required />
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane me-2"></i> Subscribe</button>
          </form>
          <div class="small text-muted mt-2" id="newsletterMsg" aria-live="polite"></div>
        </div>
      </div>
    </div>
  </section>

  <footer class="footer mt-0">
    <div class="container py-4">
      <div class="row g-3">
        <div class="col-md-4">
          <div class="fw-bold"><span class="text-primary">Primeg</span> Titan Group</div>
          <p class="text-muted small mb-0">Digital Marketing • Design • Development • More.</p>
        </div>
        <div class="col-md-4">
          <div class="fw-semibold mb-2">Quick links</div>
          <ul class="list-unstyled small mb-0">
            <li><a class="text-decoration-none" href="services.php">Services</a></li>
            <li><a class="text-decoration-none" href="portfolio.php">Portfolio</a></li>
            <li><a class="text-decoration-none" href="blog.php">Blog</a></li>
            <li><a class="text-decoration-none" href="contact.php">Contact</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <div class="fw-semibold mb-2">Support</div>
          <div class="text-muted small">Email: support@primegtitandemo.com</div>
          <div class="text-muted small">Phone: +0000000000</div>
        </div>
      </div>
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
        <div class="small text-muted">© <?= date('Y') ?> Primeg Titan Group. All rights reserved.</div>
        <div class="small">
          <a class="text-decoration-none" href="login.php">Login</a>
          <span class="mx-2 text-muted">•</span>
          <a class="text-decoration-none" href="register.php">Register</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scroll to top -->
  <button class="scroll-top" id="scrollTop" type="button" aria-label="Scroll to top">
    <i class="fa-solid fa-arrow-up"></i>
  </button>

  <!-- Loading overlay -->
  <div id="bbLoading" class="bb-loading" aria-hidden="true">
    <div class="spinner-border text-primary" role="status"></div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>

