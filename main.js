// Register GSAP ScrollTrigger
gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
  initNavigation();
  
  // Detect current page elements and initialize corresponding logic
  if (document.getElementById('hero')) {
    initHeroAnimations();
    initHowItWorksAnimations();
    initImpactAnimations();
  }
  
  if (document.getElementById('billing-toggle')) {
    initPricingPage();
  }
  
  if (document.getElementById('search-simulator-mock')) {
    initBrandsPage();
  }
  
  if (document.getElementById('mediakit-simulator-mock')) {
    initCreatorsPage();
  }
  
  if (document.getElementById('resources-grid')) {
    initResourcesPage();
  }
});

/* ==========================================================================
   Navigation Logic
   ========================================================================== */
function initNavigation() {
  const header = document.getElementById('header');
  const burgerMenu = document.getElementById('burger-menu');
  const mobileNav = document.getElementById('mobile-nav');
  const mobileLinks = mobileNav.querySelectorAll('.nav-link');

  // Sticky Header Class
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      header.classList.add('scrolled');
    } else {
      // Keep scrolled style on subpages where there's no dark hero background
      if (document.getElementById('hero')) {
        header.classList.remove('scrolled');
      }
    }
  });

  // Mobile Hamburger Toggle
  const toggleMobileNav = () => {
    const isActive = burgerMenu.classList.toggle('active');
    mobileNav.classList.toggle('open');
    document.body.style.overflow = isActive ? 'hidden' : '';
  };

  burgerMenu.addEventListener('click', toggleMobileNav);

  // Close Mobile Menu on Link Click
  mobileLinks.forEach(link => {
    link.addEventListener('click', () => {
      burgerMenu.classList.remove('active');
      mobileNav.classList.remove('open');
      document.body.style.overflow = '';
    });
  });
}

/* ==========================================================================
   Hero Animations (Home Page)
   ========================================================================== */
function initHeroAnimations() {
  const isMobile = window.innerWidth < 768;

  // Entry Timeline
  const heroTL = gsap.timeline({
    defaults: { ease: 'power3.out', duration: 1 }
  });

  // 1. Header slides down
  heroTL.from('#header', {
    y: -80,
    opacity: 0,
    duration: 1.2
  });

  // 2. Left column elements slide in
  heroTL.from('.hero-left .badge', {
    x: -30,
    opacity: 0,
    duration: 0.8
  }, '-=0.8');

  heroTL.from('.hero-left h1', {
    x: -50,
    opacity: 0,
    duration: 1
  }, '-=0.7');

  heroTL.from('.hero-left .lead', {
    x: -40,
    opacity: 0,
    duration: 1
  }, '-=0.8');

  heroTL.from('.hero-left .hero-ctas .cta-card', {
    y: 30,
    opacity: 0,
    stagger: 0.15,
    duration: 0.8
  }, '-=0.8');

  heroTL.from('.hero-left .trust-indicators .trust-item', {
    y: 15,
    opacity: 0,
    stagger: 0.1,
    duration: 0.6
  }, '-=0.6');

  // 3. Instagram card scales and fades in from center
  heroTL.from('#instagram-card', {
    scale: 0.8,
    opacity: 0,
    duration: 1.2,
    ease: 'back.out(1.5)'
  }, '-=1.4');

  // 4. Surrounding floating metric cards drift/rotate in
  if (!isMobile) {
    heroTL.from('#float-earnings', {
      x: 60,
      y: -30,
      rotation: 12,
      opacity: 0,
      duration: 1.2,
      ease: 'power2.out'
    }, '-=1.0');

    heroTL.from('#float-campaigns', {
      x: 80,
      y: 30,
      rotation: -10,
      opacity: 0,
      duration: 1.2,
      ease: 'power2.out'
    }, '-=1.0');

    heroTL.from('#float-success', {
      x: -60,
      y: 40,
      rotation: -15,
      opacity: 0,
      duration: 1.2,
      ease: 'power2.out'
    }, '-=1.0');
  } else {
    // Basic fade-in for mobile float cards
    heroTL.from('.floating-card', {
      y: 20,
      opacity: 0,
      stagger: 0.15,
      duration: 0.8
    }, '-=1.0');
  }

  // Continuous Gradient text shift animation on H1
  gsap.to('.hero-left h1 span.gradient-text', {
    backgroundPosition: '200% center',
    duration: 4,
    ease: 'none',
    repeat: -1
  });

  // Mouse Parallax effect on Hero Visual components (Desktop only)
  if (!isMobile) {
    const heroSection = document.getElementById('hero');
    const igCard = document.getElementById('instagram-card');
    const earningsCard = document.getElementById('float-earnings');
    const campaignsCard = document.getElementById('float-campaigns');
    const successCard = document.getElementById('float-success');
    
    // QuickTo functions for performance optimization
    const igX = gsap.quickTo(igCard, 'x', { duration: 0.8, ease: 'power2.out' });
    const igY = gsap.quickTo(igCard, 'y', { duration: 0.8, ease: 'power2.out' });
    
    const earningsX = gsap.quickTo(earningsCard, 'x', { duration: 0.7, ease: 'power2.out' });
    const earningsY = gsap.quickTo(earningsCard, 'y', { duration: 0.7, ease: 'power2.out' });
    
    const campaignsX = gsap.quickTo(campaignsCard, 'x', { duration: 0.9, ease: 'power2.out' });
    const campaignsY = gsap.quickTo(campaignsCard, 'y', { duration: 0.9, ease: 'power2.out' });
    
    const successX = gsap.quickTo(successCard, 'x', { duration: 0.6, ease: 'power2.out' });
    const successY = gsap.quickTo(successCard, 'y', { duration: 0.6, ease: 'power2.out' });

    heroSection.addEventListener('mousemove', (e) => {
      const { width, height, left, top } = heroSection.getBoundingClientRect();
      // Normalize values between -1 and 1
      const x = ((e.clientX - left) / width) * 2 - 1;
      const y = ((e.clientY - top) / height) * 2 - 1;

      igX(x * 12);
      igY(y * 12);
      
      earningsX(x * 24);
      earningsY(y * 24);
      
      campaignsX(x * -20);
      campaignsY(y * -20);
      
      successX(x * 18);
      successY(y * -18);
    });

    // Reset positions when mouse leaves the hero section
    heroSection.addEventListener('mouseleave', () => {
      igX(0);
      igY(0);
      earningsX(0);
      earningsY(0);
      campaignsX(0);
      campaignsY(0);
      successX(0);
      successY(0);
    });
  }
}

/* ==========================================================================
   "How It Works" Section Animations (Home Page)
   ========================================================================== */
function initHowItWorksAnimations() {
  const isMobile = window.innerWidth < 768;
  const isTablet = window.innerWidth < 992;
  
  const stepsTimeline = gsap.timeline({
    scrollTrigger: {
      trigger: '#how-it-works',
      start: 'top 75%',
      toggleActions: 'play none none none'
    }
  });

  // Stagger steps entry
  stepsTimeline.from('.step-card', {
    y: 50,
    opacity: 0,
    stagger: 0.2,
    duration: 0.8,
    ease: 'power3.out'
  });

  // Animate connection lines on desktop only
  if (!isTablet && !isMobile) {
    const connections = ['#conn-1', '#conn-2', '#conn-3'];
    
    connections.forEach((connId, index) => {
      const line = document.querySelector(`${connId} line`);
      if (line) {
        // Find total length of the line
        const length = line.getTotalLength();
        
        // Set initial state
        gsap.set(line, {
          strokeDasharray: length,
          strokeDashoffset: length,
          stroke: 'rgba(138, 43, 226, 0.2)'
        });
        
        // Add to timeline
        stepsTimeline.to(line, {
          strokeDashoffset: 0,
          stroke: '#FF1493',
          duration: 0.6,
          ease: 'power1.inOut'
        }, `-=${0.8 - (index * 0.2)}`); // Sync line animation with step steps cascading
      }
    });
  }
}

/* ==========================================================================
   Impact / Stats Counting Animations (Home Page)
   ========================================================================== */
function initImpactAnimations() {
  // Fade-in impact section elements
  const impactTL = gsap.timeline({
    scrollTrigger: {
      trigger: '#impact',
      start: 'top 75%',
      toggleActions: 'play none none none'
    }
  });

  impactTL.from('.impact-left h2', {
    y: 30,
    opacity: 0,
    duration: 0.8
  });

  impactTL.from('.impact-left p', {
    y: 20,
    opacity: 0,
    duration: 0.8
  }, '-=0.6');

  impactTL.from('#btn-impact-cta', {
    scale: 0.9,
    opacity: 0,
    duration: 0.6,
    ease: 'back.out(2)'
  }, '-=0.5');

  impactTL.from('.stats-grid .stat-card', {
    y: 40,
    opacity: 0,
    stagger: 0.15,
    duration: 0.8,
    ease: 'power3.out'
  }, '-=0.8');

  // Trigger stat counter animations
  const statNumbers = document.querySelectorAll('.stat-number');
  
  statNumbers.forEach(stat => {
    const target = parseInt(stat.getAttribute('data-target'), 10);
    const id = stat.getAttribute('id');
    
    gsap.to(stat, {
      scrollTrigger: {
        trigger: '#impact',
        start: 'top 70%'
      },
      duration: 2.2,
      ease: 'power2.out',
      onStart: () => {
        let countObj = { val: 0 };
        gsap.to(countObj, {
          val: target,
          duration: 2.2,
          ease: 'power2.out',
          onUpdate: () => {
            stat.innerText = formatStatValue(id, countObj.val);
          }
        });
      }
    });
  });
}

function formatStatValue(id, value) {
  if (id === 'stat-creators' || id === 'stat-campaigns' || id === 'stat-brands') {
    const kValue = Math.floor(value / 1000);
    return `${kValue}K+`;
  }
  
  if (id === 'stat-earned') {
    const mValue = Math.floor(value / 1000000);
    return `$${mValue}M+`;
  }
  
  return Math.floor(value).toString();
}

/* ==========================================================================
   Pricing Page Animations & Pricing Toggle
   ========================================================================== */
function initPricingPage() {
  const toggle = document.getElementById('billing-toggle');
  const priceStarter = document.getElementById('price-starter');
  const priceGrowth = document.getElementById('price-growth');
  const priceAgency = document.getElementById('price-agency');

  // Cards Entrance
  gsap.from('.pricing-card', {
    y: 40,
    opacity: 0,
    stagger: 0.15,
    duration: 0.8,
    ease: 'power3.out'
  });

  // Toggle Action Listener
  toggle.addEventListener('change', () => {
    const isAnnual = toggle.checked;

    const plans = [
      { el: priceStarter, monthly: 49, annual: 39 },
      { el: priceGrowth, monthly: 149, annual: 119 },
      { el: priceAgency, monthly: 299, annual: 239 }
    ];

    plans.forEach(plan => {
      const targetVal = isAnnual ? plan.annual : plan.monthly;
      
      // Scale-pop transition animation while switching numbers
      gsap.to(plan.el, {
        scale: 0.9,
        opacity: 0.3,
        duration: 0.15,
        onComplete: () => {
          plan.el.innerHTML = `$${targetVal}<span class="period">/mo</span>`;
          gsap.to(plan.el, {
            scale: 1,
            opacity: 1,
            duration: 0.25,
            ease: 'back.out(1.5)'
          });
        }
      });
    });
  });
}

/* ==========================================================================
   Brands Page Mockup Animations
   ========================================================================== */
function initBrandsPage() {
  // Search row staggers inside search mockup
  gsap.to('.creator-item-row', {
    scrollTrigger: {
      trigger: '#search-simulator-mock',
      start: 'top 75%'
    },
    y: 0,
    opacity: 1,
    stagger: 0.2,
    duration: 0.8,
    ease: 'power3.out'
  });

  // Brief card fade in
  gsap.from('#brief-simulator-mock', {
    scrollTrigger: {
      trigger: '#brief-simulator-mock',
      start: 'top 80%'
    },
    x: -40,
    opacity: 0,
    duration: 0.8,
    ease: 'power2.out'
  });
}

/* ==========================================================================
   Creators Page Mockup Animations
   ========================================================================== */
function initCreatorsPage() {
  // Stats counter on Media Kit mockup
  const reach = document.getElementById('med-reach');
  const eng = document.getElementById('med-eng');
  const posts = document.getElementById('med-posts');

  gsap.timeline({
    scrollTrigger: {
      trigger: '#mediakit-simulator-mock',
      start: 'top 75%'
    }
  })
  .from('#mediakit-simulator-mock', {
    x: -30,
    opacity: 0,
    duration: 0.8
  })
  .from('.mediakit-stat', {
    scale: 0.9,
    opacity: 0,
    stagger: 0.1,
    duration: 0.6,
    onStart: () => {
      // Quick numeric counts on media kit numbers
      animateCount(reach, 125, 'K');
      animateCount(eng, 4.9, '%', 1);
      animateCount(posts, 1.2, 'K', 1);
    }
  }, '-=0.4');

  // Stagger brief invites
  gsap.to('#brief-feed-mock .brief-row', {
    scrollTrigger: {
      trigger: '#brief-feed-mock',
      start: 'top 75%'
    },
    y: 0,
    opacity: 1,
    stagger: 0.15,
    duration: 0.8,
    ease: 'power3.out'
  });

  // Stagger payments escrow rows
  gsap.from('#payouts-simulator-mock .payout-row', {
    scrollTrigger: {
      trigger: '#payouts-simulator-mock',
      start: 'top 80%'
    },
    y: 15,
    opacity: 0,
    stagger: 0.15,
    duration: 0.6,
    ease: 'power2.out'
  });
}

function animateCount(el, target, suffix = '', decimals = 0) {
  let obj = { val: 0 };
  gsap.to(obj, {
    val: target,
    duration: 1.5,
    ease: 'power2.out',
    onUpdate: () => {
      el.innerText = obj.val.toFixed(decimals) + suffix;
    }
  });
}

/* ==========================================================================
   Resources Page Article Filtering
   ========================================================================== */
function initResourcesPage() {
  const filterBtns = document.querySelectorAll('.filter-btn');
  const articles = document.querySelectorAll('.article-card');

  // Staggered entrance for articles on load
  gsap.from('.article-card', {
    y: 30,
    opacity: 0,
    stagger: 0.1,
    duration: 0.8,
    ease: 'power3.out'
  });

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      // Toggle active states
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filterVal = btn.getAttribute('data-filter');

      // Filter articles using GSAP stagger transitions
      const toHide = [];
      const toShow = [];

      articles.forEach(article => {
        const category = article.getAttribute('data-category');
        if (filterVal === 'all' || category === filterVal) {
          toShow.push(article);
        } else {
          toHide.push(article);
        }
      });

      // Hide animation
      if (toHide.length > 0) {
        gsap.to(toHide, {
          scale: 0.85,
          opacity: 0,
          duration: 0.25,
          stagger: 0.05,
          onComplete: () => {
            toHide.forEach(el => el.style.display = 'none');
          }
        });
      }

      // Show animation
      gsap.killTweensOf(toShow);
      toShow.forEach(el => {
        if (el.style.display === 'none') {
          el.style.display = 'flex';
          gsap.set(el, { scale: 0.85, opacity: 0 });
        }
      });

      gsap.to(toShow, {
        scale: 1,
        opacity: 1,
        duration: 0.4,
        stagger: 0.08,
        ease: 'power2.out',
        delay: toHide.length > 0 ? 0.25 : 0
      });
    });
  });
}
