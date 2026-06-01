/* Primeg Titan Group client-side UX */
(function(){
  const root = document.documentElement;

  // Loading overlay
  window.addEventListener('load', () => {
    const el = document.getElementById('bbLoading');
    if (el) el.style.display = 'none';
  });

  // Dark mode toggle
  const darkToggle = document.getElementById('darkToggle');
  const saved = (document.cookie.match(/(?:^|; )bb_dark=([^;]*)/) || [])[1];
  function setTheme(isDark){
    root.setAttribute('data-theme', isDark ? 'dark' : 'light');
    document.cookie = 'bb_dark=' + (isDark ? '1':'0') + '; path=/; max-age=' + (60*60*24*365);
    if (darkToggle) darkToggle.innerHTML = isDark ? '<i class="fa-solid fa-sun"></i>' : '<i class="fa-solid fa-moon"></i>';
  }
  const initialDark = root.getAttribute('data-theme') === 'dark' || saved === '1';
  setTheme(!!initialDark);
  if (darkToggle){
    darkToggle.addEventListener('click', () => {
      const isDark = root.getAttribute('data-theme') !== 'dark';
      setTheme(isDark);
    });
  }

  // Scroll animations
  const animEls = Array.from(document.querySelectorAll('[data-animate]'));
  if (animEls.length){
    const io = new IntersectionObserver((entries)=>{
      entries.forEach(en => {
        if (en.isIntersecting){
          const el = en.target;
          const delay = el.getAttribute('data-delay');
          const ms = delay ? parseInt(delay,10) : 0;
          setTimeout(()=>el.classList.add('in-view'), ms);
          io.unobserve(el);
        }
      });
    }, {threshold: 0.15});
    animEls.forEach(el => io.observe(el));
  }

  // Counter
  const counters = Array.from(document.querySelectorAll('[data-count]'));
  function animateCounter(el){
    const target = parseFloat(el.getAttribute('data-count') || '0');
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 1200;
    const start = performance.now();
    function tick(now){
      const p = Math.min(1, (now - start)/duration);
      const val = target * (p);
      const display = (target % 1 !== 0) ? val.toFixed(1) : Math.round(val);
      el.textContent = display + suffix;
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }
  const ioCount = new IntersectionObserver((entries)=>{
    entries.forEach(en => {
      if (en.isIntersecting){
        animateCounter(en.target);
        ioCount.unobserve(en.target);
      }
    });
  }, {threshold: 0.25});
  counters.forEach(el => ioCount.observe(el));

  // Testimonials slider
  const track = document.getElementById('testimonialTrack');
  const prev = document.getElementById('testPrev');
  const next = document.getElementById('testNext');
  if (track && prev && next){
    let idx = 0;
    const items = Array.from(track.children);
    const showCardWidth = items[0]?.getBoundingClientRect().width || 340;
    function move(){
      track.scrollTo({left: idx * (showCardWidth + 16), behavior:'smooth'});
    }
    // Use overflow hidden container; simulate by translate
    // Convert to scrollable if needed
    track.style.overflowX = 'auto';
    track.style.scrollBehavior = 'smooth';
    prev.addEventListener('click', ()=>{ idx = Math.max(0, idx-1); move(); });
    next.addEventListener('click', ()=>{ idx = Math.min(items.length-1, idx+1); move(); });
  }

  // Scroll to top
  const scrollTopBtn = document.getElementById('scrollTop');
  if (scrollTopBtn){
    window.addEventListener('scroll', () => {
      scrollTopBtn.style.display = window.scrollY > 600 ? 'flex' : 'none';
    });
    scrollTopBtn.addEventListener('click', () => window.scrollTo({top:0, behavior:'smooth'}));
  }

  // Newsletter (client-only confirmation)
  const newsletterForm = document.getElementById('newsletterForm');
  const newsletterMsg = document.getElementById('newsletterMsg');
  if (newsletterForm){
    newsletterForm.addEventListener('submit', (e)=>{
      e.preventDefault();
      const email = newsletterForm.querySelector('input[name=email]').value.trim();
      if (newsletterMsg) newsletterMsg.textContent = 'Subscribed! (Demo: no server storage yet.)';
      newsletterForm.reset();
    });
  }

  // Quick lead helper placeholder
  window.bbQuickLead = function(){ /* intentionally empty */ };
})();

