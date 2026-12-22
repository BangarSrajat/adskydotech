<?php 
$pageTitle = "Web Development and Digital Marketing Agency | AdSkydoTech";
$pageDescription = "AdSkydoTech is a web development and digital marketing agency offering SEO, Google Ads, Meta Ads, website design, and growth solutions for businesses.";
include 'includes/header.php';
?>
<!-- Google tag (gtag.js) --> <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18374546989"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date());   gtag('config', 'AW-18374546989'); </script>
  <!-- ============================================================

       HERO
       ============================================================ -->

        <style>
   
    /* Popup Overlay */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.6);
      backdrop-filter: blur(4px);
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 1000;
    }
    .modal-overlay.active { display: flex; }

    /* Popup Card */
    .modal-card {
      background: #ffffff;
      width: 100%;
      max-width: 490px;
      border-radius: 14px;
      padding: 34px 32px;
      position: relative;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
      animation: popIn 0.25s ease-out;
    }
    @keyframes popIn {
      from { opacity: 0; transform: scale(0.94); }
      to { opacity: 1; transform: scale(1); }
    }

    .close-btn {
      position: absolute;
      top: 14px;
      right: 16px;
      background: #ed111b;
      border: none;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      font-size: 18px;
      color: #ffffff;
      cursor: pointer;
    }
    .close-btn:hover { background: #e2e8f0; }

    .modal-header h2 { font-size: 22px; color: #0f172a; margin-bottom: 6px; }
    .modal-header p { font-size: 14px; color: #64748b; margin-bottom: 22px; }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-bottom: 18px;
    }
    .input-group label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      color: #0099ff;
      margin-bottom: 5px;
    }
    .input-group input,
    .input-group select {
      width: 100%;
      padding: 12px 14px;
      border: 1.5px solid #cbd5e1;
      border-radius: 8px;
      font-size: 14px;
      color: #1e293b;
      background: #fff;
      outline: none;
    }
    .input-group input:focus,
    .input-group select:focus { border-color: #0099ff; }

    .consent-text {
      font-size: 12px;
      color: #64748b;
      line-height: 1.5;
      margin-bottom: 20px;
    }
    .consent-text a { color: #0099ff; text-decoration: none; }

    .submit-btn {
      width: 100%;
      margin-top: 8px;
      background: #10b981;
      color: #fff;
      border: none;
      padding: 13px;
      font-size: 15px;
      font-weight: 600;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.2s;
    }
    .submit-btn:hover { background: #ed111b; }

    .trust-badge {
      text-align: center;
      margin-top: 14px;
      font-size: 13px;
      color: #64748b;
    }
    .trust-badge strong { color: #0099ff; }

    .status-msg {
      margin-top: 12px;
      font-size: 13px;
      text-align: center;
      display: none;
    }
    .status-msg.success { color: #16a34a; display: block; }
    .status-msg.error { color: #dc2626; display: block; }

    @media (max-width: 520px) {
      header { padding: 14px 20px; }
      .nav-links a { display: none; }
      .form-grid { grid-template-columns: 1fr; }
    }
  </style>
  
  <!-- Popup Form -->
  <div class="modal-overlay" id="loanModal" onclick="if(event.target === this) closeModal()">
    <div class="modal-card">
      <button class="close-btn" onclick="closeModal()">&times;</button>

      <div class="modal-header">
        <h2>Request Your Personal Loan</h2>
        <p>Enter your details below and select an amount between $100 - $500,000.</p>
      </div>

      <form id="indexLoanForm">
        <input type="hidden" name="form_source" value="index_popup_form" />
        <div class="form-grid">
          <div class="input-group">
            <label for="first_name">First name</label>
            <input type="text" id="first_name" name="first_name" placeholder="First name" required />
          </div>
          <div class="input-group">
            <label for="last_name">Last name</label>
            <input type="text" id="last_name" name="last_name" placeholder="Last name" required />
          </div>
          <div class="input-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" placeholder="Email address" required />
          </div>
          <div class="input-group">
            <label for="loan_amount">Loan amount</label>
              <input type="text" id="loan_amount" name="loan_amount" placeholder="Loan amount" required />
          </div>
        </div>

        <p class="consent-text">
          By clicking 'Request Now', you agree to our <a href="#">Privacy Policy</a>, <a href="#">Terms</a>, <a href="#">E-Consent</a>, and <a href="#">Rate &amp; Fees</a>.
        </p>

        <button type="submit" class="submit-btn">Request Now &rarr;</button>
        <div id="statusMsg" class="status-msg"></div>
      </form>

      <div class="trust-badge">Trusted by over <strong>1 Million+</strong> People</div>
    </div>
  </div>

  <script>
    function openModal() { document.getElementById('loanModal').classList.add('active'); }
    function closeModal() { document.getElementById('loanModal').classList.remove('active'); }

    // Index page load hote hi popup front me open hoga
   window.addEventListener('DOMContentLoaded', function () {
  // Sirf tabhi open hoga jab user ne is session me pehle nahi dekha ho
  if (!sessionStorage.getItem('loanPopupShown')) {
    openModal();
    sessionStorage.setItem('loanPopupShown', 'true');
  }
});

    document.getElementById('indexLoanForm').addEventListener('submit', async function (e) {
      e.preventDefault();
      const statusEl = document.getElementById('statusMsg');
      const formData = new FormData(this);

      try {
      const res = await fetch('submit_lead', { method: 'POST', body: formData });
        const data = await res.json();
        statusEl.textContent = data.message;
        statusEl.className = 'status-msg ' + (data.success ? 'success' : 'error');
        if (data.success) this.reset();
      } catch (err) {
        statusEl.textContent = 'Could not connect to server.';
        statusEl.className = 'status-msg error';
      }
    });
  </script>
  <section class="home2-hero hero-dark-trigger" id="home">
    <div class="home2-hero__bg"></div>
    <div class="home2-hero__overlay"></div>
    <div class="container">
      <div class="home2-hero__row">
        <!-- LEFT COLUMN - Text Content -->
        <div class="home2-hero__inner" data-aos="fade-up" data-aos-duration="800">
          <span class="home2-hero__tag"><span class="dot"></span> Trusted IT partner since 2023</span>
          <h1 class="home2-hero__title">
            Web Development & <span class="text-gradient"> Digital Marketing</span> for Growing Businesses
          </h1>
          <p class="home2-hero__desc">
            We help startups and businesses build high-performing websites and grow online with SEO, 
            Google Ads, Meta Ads, and result-driven digital marketing solutions designed for real-world growth.
          </p>
          <div class="home2-hero__actions">
            <a href="contact" class="btn-primary-custom btn-lg-custom">Get a Free Consultation <i
                class="fa-solid fa-arrow-right"></i></a>
            <a href="#" class="hero-play-btn glightbox">
              <div class="play-icon"><i class="fa-solid fa-play"></i></div>
            </a>
          </div>
          <div class="home2-hero__trust">
            <div class="home2-hero__trust-item">
              <span class="home2-hero__trust-num">3+</span>
              <span class="home2-hero__trust-label">Years of expertise</span>
            </div>
            <div class="home2-hero__trust-item">
              <span class="home2-hero__trust-num">100+</span>
              <span class="home2-hero__trust-label">Projects delivered</span>
            </div>
            <div class="home2-hero__trust-item">
              <span class="home2-hero__trust-num">98%</span>
              <span class="home2-hero__trust-label">Client retention</span>
            </div>
          </div>
        </div>

        <!-- RIGHT COLUMN - Image -->
        <div class="home2-hero__image" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
          <div class="about-image-main">
          <img src="assets/img/about/About-11.png" alt="" class="img-fluid">
</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============================================================
       ABOUT PREVIEW
       ============================================================ -->
  <section class="section-py" id="about">
    <div class="container">
      <div class="row align-items-center g-5">

      
        <!-- Content -->
        <div class="col-lg-6 ps-lg-5" data-aos="fade-left" data-aos-delay="150">
          <div class="section-tag">About AdSkydoTech</div>
          <h2 class="section-title">We Turn Ideas Into <span class="text-gradient">Digital Growth</span></h2>
          <p class="section-subtitle mb-4">
            At AdSkydoTech, we help startups, businesses, and growing brands build a strong digital presence through professional 
            web development and result-driven digital marketing. From high-performing websites to SEO, Google Ads, and Meta Ads, 
            we create digital solutions designed to attract, engage, and convert customers.
          </p>

          <div class="about-checkpoints">
            <div class="about-checkpoint">
              <div class="checkpoint-icon"><i class="fa-solid fa-check-double"></i></div>
              <p class="checkpoint-text"><strong>Web Development</strong> 1Modern, responsive, SEO-friendly websites built to deliver a 
               seamless user experience and support business growth.</p>
            </div>
            <div class="about-checkpoint">
              <div class="checkpoint-icon"><i class="fa-solid fa-check-double"></i></div>
              <p class="checkpoint-text"><strong>Digital Marketing</strong> Data-driven SEO, Google Ads, Meta Ads, and performance marketing 
               strategies designed to increase visibility, traffic, and conversions.</p>
            </div>
            <div class="about-checkpoint">
              <div class="checkpoint-icon"><i class="fa-solid fa-check-double"></i></div>
              <p class="checkpoint-text"><strong>Growth-Focused Approach</strong> We combine creative thinking, technology, and marketing 
               expertise to create practical digital strategies that turn online presence into measurable business growth.</p>
            </div>
          </div>

          <div class="d-flex gap-3 flex-wrap mt-4">
            <a href="about" class="btn-primary-custom">Explore Our Story <i
                class="fa-solid fa-arrow-right"></i></a>
            <!-- <a href="team" class="btn-outline-custom">Meet the Team</a> -->
          </div>
        </div>
 <!-- Image -->
        <div class="col-lg-6" data-aos="fade-right">
          <div class="about-image-wrap">
            <div class="about-exp-badge">
              <div class="about-exp-number">3+</div>
              <div class="about-exp-text">Years of<br>Excellence</div>
            </div>
            <div class="about-image-main-about">
              <img src="assets/img/about/About-33.png" alt="" loading="lazy" />
            </div>
            
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============================================================
       SERVICES
       ============================================================ -->
  <section class="section-py bg-light-custom" id="services">
    <div class="container">

      <div class="row justify-content-between align-items-end mb-5">
        <div class="col-lg-8" data-aos="fade-right">
          <div class="section-tag">What We Do</div>
          <h2 class="section-title">Services Built for <span class="text-gradient">Modern Business</span></h2>
        </div>
        
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="0">
          <div class="service-card">
            <div class="service-icon">
              <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="3" width="20" height="14" rx="2" />
                <path d="M2 7h20" />
                <circle cx="5" cy="5" r=".75" fill="currentColor" stroke="none" />
                <circle cx="7.5" cy="5" r=".75" fill="currentColor" stroke="none" />
                <path d="M9 11 7 13l2 2M15 11l2 2-2 2" />
                <path d="M8 21h8M12 17v4" />
              </svg>
            </div>
            <h3 class="service-title">Web Development</h3>
            <p class="service-text">Scalable and responsive websites built for speed, performance, and seamless user experiences across devices, browsers, and platforms.</p>
            <a href="service-single." class="service-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
            <div class="service-features">
              <span class="service-feature-tag">WordPress</span>
              <span class="service-feature-tag">PHP</span>
              <span class="service-feature-tag">Shopify</span>
              <span class="service-feature-tag">React</span>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="service-card">
            <div class="service-icon accent-bg">
              <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="7" y="2" width="10" height="20" rx="2.5" />
                <path d="M7 6h10M7 18h10" />
                <circle cx="12" cy="20.5" r=".8" fill="currentColor" stroke="none" />
                <path d="M10 10h4M10 13h3" />
              </svg>
            </div>
            <h3 class="service-title">Digital Marketing</h3>
            <p class="service-text">Data-driven digital marketing strategies to grow your brand, reach the right audience, and drive meaningful engagement across digital channels.</p>
            <a href="service-single." class="service-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
            <div class="service-features">
              <span class="service-feature-tag">SEO</span>
              <span class="service-feature-tag">Social Media Marketing</span>
              <span class="service-feature-tag">Online Reputation Management</span>
              <span class="service-feature-tag">Branding</span>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
          <div class="service-card">
            <div class="service-icon highlight-bg">
              <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="3" />
                <circle cx="4" cy="7" r="2" />
                <circle cx="4" cy="17" r="2" />
                <circle cx="20" cy="7" r="2" />
                <circle cx="20" cy="17" r="2" />
                <path d="M6 8 9.2 10.3M6 16 9.2 13.7M18 8 14.8 10.3M18 16 14.8 13.7" />
              </svg>
            </div>
            <h3 class="service-title">Graphic Designing</h3>
            <p class="service-text">Creative and impactful visual designs that strengthen your brand identity, communicate your message, and capture attention across platforms.</p>
            <a href="service-single." class="service-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
            <div class="service-features">
              <span class="service-feature-tag">Logo & Brand Identity</span>
              <span class="service-feature-tag">Marketing Creatives</span>
              <span class="service-feature-tag">Social Media Designs</span>
              <span class="service-feature-tag">Infographics</span>
              <span class="service-feature-tag">Presentation Design</span>
              <span class="service-feature-tag">Event & Promotional Design</span>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="0">
          <div class="service-card">
            <div class="service-icon service-icon--blue">
              <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 18a4 4 0 0 0 0-8h-.6A7 7 0 1 0 5 18" />
                <path d="M9 16l3-3 3 3M12 13v8" />
              </svg>
            </div>
            <h3 class="service-title">Performace Marketing</h3>
            <p class="service-text">Result-focused campaigns designed to maximize conversions, optimize ad spend, and deliver measurable growth through data-driven strategies.</p>
            <a href="service-single." class="service-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
            <div class="service-features">
              <span class="service-feature-tag">Google Ads</span>
              <span class="service-feature-tag">Meta Ads</span>
              <span class="service-feature-tag">TikTok Ads</span>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="service-card">
            <div class="service-icon service-icon--orange">
              <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 7.5 12 2l10 5.5-10 5.5L2 7.5Z" />
                <path d="M2 12l10 5.5 10-5.5" />
                <path d="M2 16.5l10 5.5 10-5.5" />
              </svg>
            </div>
            <h3 class="service-title">UI/UX Design</h3>
            <p class="service-text">Intuitive and visually engaging digital experiences crafted with thoughtful interfaces, smooth interactions, and user-centered design principles.</p>
            <a href="service-single." class="service-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
            <div class="service-features">
              <span class="service-feature-tag">Figma</span>
              <span class="service-feature-tag">UX Research</span>
              <span class="service-feature-tag">Design Systems</span>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
          <div class="service-card">
            <div class="service-icon service-icon--purple">
              <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3v18h18" />
                <rect x="6.5" y="12" width="3" height="9" rx=".5" />
                <rect x="11.5" y="8" width="3" height="13" rx=".5" />
                <rect x="16.5" y="5" width="3" height="16" rx=".5" />
              </svg>
            </div>
            <h3 class="service-title">Email Marketing</h3>
            <p class="service-text">Personalized campaigns, newsletters, and automated workflows designed to nurture leads, engage customers, improve retention, and drive conversions.</p>
            <a href="service-single." class="service-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
            <div class="service-features">
              <span class="service-feature-tag">Email Campaigns</span>
              <span class="service-feature-tag">Newsletter Design</span>
              <span class="service-feature-tag">Email Automation</span>
              <span class="service-feature-tag">Lead Nurturing</span>
              <span class="service-feature-tag">Abandoned Cart Emails</span>
              <span class="service-feature-tag">Customer Retention</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

<!-- ============================================================
       COUNTER
       ============================================================ -->
  <div class="section-py counter-section" id="stats">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
          <div class="counter-item">
            <div class="counter-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                <rect x="9" y="3" width="6" height="4" rx="1" />
                <path d="m9 12 2 2 4-4" />
              </svg></div>
            <div class="counter-value">
              <span class="counter-number" data-count="100" data-suffix="+">100+</span>
            </div>
            <div class="counter-label">Projects Completed</div>
          </div>
        </div>
        <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
          <div class="counter-item">
            <div class="counter-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
              </svg></div>
            <div class="counter-value">
              <span class="counter-number" data-count="200" data-suffix="+">200+</span>
            </div>
            <div class="counter-label">Happy Clients</div>
          </div>
        </div>
        <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
          <div class="counter-item">
            <div class="counter-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <line x1="8" y1="21" x2="16" y2="21" />
                <line x1="12" y1="17" x2="12" y2="21" />
                <path d="M7 4h10l-1 7a5 5 0 0 1-10 0z" />
                <path d="M17 4h3v3a3 3 0 0 1-3 3" />
                <path d="M7 4H4v3a3 3 0 0 0 3 3" />
              </svg></div>
            <div class="counter-value">
              <span class="counter-number" data-count="20" data-suffix="+">20+</span>
            </div>
            <div class="counter-label">Industry Awards</div>
          </div>
        </div>
        <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
          <div class="counter-item">
            <div class="counter-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="2" y1="12" x2="22" y2="12" />
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
              </svg></div>
            <div class="counter-value">
              <span class="counter-number" data-count="32" data-suffix="+">32+</span>
            </div>
            <div class="counter-label">Countries Served</div>
          </div>
        </div>
      </div>
    </div>
  </div>



  <!-- ============================================================
       HOW IT WORKS
       ============================================================ -->
  <section class="section-py process-section">
    <div class="container">

      <div class="text-center mb-5" data-aos="fade-up">
        <div class="section-tag mx-auto">OUR APPROACH</div>
        <h2 class="section-title">From Ideas to <span class="text-gradient"> Digital Growth</span></h2>
        <p class="section-subtitle mx-auto text-center">A proven 4-step process refined over 3 years and 100+ projects.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
          <div class="process-step">
            <div class="process-step-number">01</div>
            <div class="process-step-connector"></div>
            <h2 class="process-step-title h4">Understand & Plan</h2>
            <p class="process-step-text">We analyze your business, audience, competitors, and objectives to create a clear digital strategy. 
              Every project starts with research, defined goals, and a roadmap built around measurable business outcomes.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
          <div class="process-step">
            <div class="process-step-number">02</div>
            <div class="process-step-connector"></div>
            <h2 class="process-step-title h4">Create & Design</h2>
            <p class="process-step-text">Our designers and strategists transform ideas into engaging digital experiences. 
              From brand identity and UI/UX design to content and creative concepts, we create solutions that connect with your target audience.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
          <div class="process-step">
            <div class="process-step-number">03</div>
            <div class="process-step-connector"></div>
            <h2 class="process-step-title h4">Develop & Optimize</h2>
            <p class="process-step-text">We turn approved concepts into fast, responsive, and scalable digital solutions. Every website, application, 
              and marketing campaign is tested, optimized, and refined for performance, usability, and search visibility.</p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
          <div class="process-step">
            <div class="process-step-number">04</div>
            <h2 class="process-step-title h4">Launch & Grow</h2>
            <p class="process-step-text">We launch your digital solution with a focus on visibility, conversions, and long-term growth. Continuous optimization, 
              performance tracking, SEO, and marketing support help your business to grow online.</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  

  <!-- ============================================================
       PORTFOLIO
       ============================================================ -->
  <section class="section-py" id="portfolio">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <div class="section-tag">Our Work</div>
        <h2 class="section-title">Selected <span class="text-gradient">Case Studies</span></h2>
        <p class="section-subtitle mx-auto">A curated selection of our most impactful projects across industries.</p>
      </div>

      <!-- Filters -->
      <!-- <div class="portfolio-filters" data-aos="fade-up" data-aos-delay="100">
        <button class="portfolio-filter-btn active" data-filter="*">All Projects</button>
        <button class="portfolio-filter-btn" data-filter=".cat-web">Web Apps</button>
        <button class="portfolio-filter-btn" data-filter=".cat-mobile">Mobile</button>
        <button class="portfolio-filter-btn" data-filter=".cat-ai">AI / ML</button>
        <button class="portfolio-filter-btn" data-filter=".cat-design">Design</button>
      </div> -->

      <!-- Grid -->
      <div class="portfolio-grid" id="portfolio-grid">
        <!-- Item 1 -->
        <div class="col-md-6 col-lg-4 portfolio-item cat-web cat-ai" data-aos="fade-up">
          <a href="https://www.cashbackcoupon.in/" class="portfolio-card d-block">
            <img src="assets/img/portfolio/cashbackcoupon.png" alt="FinTrack Dashboard" class="portfolio-card-img"
              loading="lazy" />
            <div class="portfolio-card-overlay">
              <div class="portfolio-card-info">
                <div class="portfolio-card-cat">E-Commerce Website Development</div>
                <div class="portfolio-card-title">Cashback Coupon</div>
                <div class="portfolio-card-actions">
                  <span class="portfolio-card-btn">Visit Website <i class="fa-solid fa-arrow-right"></i></span>
                </div>
              </div>
            </div>
          </a>
        </div>

        <!-- Item 2 -->
        <div class="col-md-6 col-lg-4 portfolio-item cat-mobile" data-aos="fade-up" data-aos-delay="100">
          <a href="https://dataparadise.net/" class="portfolio-card d-block">
            <img src="assets/img/portfolio/datapara.png" alt="Pulse Health App" class="portfolio-card-img"
              loading="lazy" />
            <div class="portfolio-card-overlay">
              <div class="portfolio-card-info">
                <div class="portfolio-card-cat">DataParaDise</div>
                <div class="portfolio-card-title">Web Development</div>
                <div class="portfolio-card-actions">
                  <span class="portfolio-card-btn">Visit Website <i class="fa-solid fa-arrow-right"></i></span>
                </div>
              </div>
            </div>
          </a>
        </div>
        <!-- Item 3 -->
        <div class="col-md-6 col-lg-4 portfolio-item cat-cloud cat-web" data-aos="fade-up" data-aos-delay="200">
          <a href="https://getinsurence.com/" class="portfolio-card d-block">
            <img src="assets/img/portfolio/getinsurence.png" alt="AuroraMart" class="portfolio-card-img" loading="lazy" />
            <div class="portfolio-card-overlay">
              <div class="portfolio-card-info">
                <div class="portfolio-card-cat">Insurance Website</div>
                <div class="portfolio-card-title">Get Insurence</div>
                <div class="portfolio-card-actions">
                  <span class="portfolio-card-btn">Visit Website <i class="fa-solid fa-arrow-right"></i></span>
                </div>
              </div>
            </div>
          </a>
        </div>
        <!-- Item 4 -->
        <div class="col-md-6 col-lg-4 portfolio-item cat-ai" data-aos="fade-up">
          <a href="https://frozenvillafoods.com/" class="portfolio-card d-block">
            <img src="assets/img/portfolio/frozenvilla.png" alt="VisionSort AI" class="portfolio-card-img"
              loading="lazy" />
            <div class="portfolio-card-overlay">
              <div class="portfolio-card-info">
                <div class="portfolio-card-cat">Frozen Villa</div>
                <div class="portfolio-card-title">E-Commerece Website</div>
                <div class="portfolio-card-actions">
                  <span class="portfolio-card-btn">Visit Website <i class="fa-solid fa-arrow-right"></i></span>
                </div>
              </div>
            </div>
          </a>
        </div>
        <!-- Item 5 -->
        <div class="col-md-6 col-lg-4 portfolio-item cat-design cat-web" data-aos="fade-up" data-aos-delay="100">
          <a href="https://servesdigital.com" class="portfolio-card d-block">
            <img src="assets/img/portfolio/servesdigital.png" alt="Zena SaaS" class="portfolio-card-img" loading="lazy" />
            <div class="portfolio-card-overlay">
              <div class="portfolio-card-info">
                <div class="portfolio-card-cat">Serves Digital</div>
                <div class="portfolio-card-title">Website Development</div>
                <div class="portfolio-card-actions">
                  <span class="portfolio-card-btn">Visit Website <i class="fa-solid fa-arrow-right"></i></span>
                </div>
              </div>
            </div>
          </a>
        </div>
        <!-- Item 6 -->
        <div class="col-md-6 col-lg-4 portfolio-item cat-cloud" data-aos="fade-up" data-aos-delay="200">
          <a href="https://bestonlinecasinoapp.com/" class="portfolio-card d-block">
            <img src="assets/img/portfolio/bestonlinecasino.png" alt="CloudNest" class="portfolio-card-img" loading="lazy" />
            <div class="portfolio-card-overlay">
              <div class="portfolio-card-info">
                <div class="portfolio-card-cat">Best Online Casino App</div>
                <div class="portfolio-card-title">Online Gaming Website</div>
                <div class="portfolio-card-actions">
                  <span class="portfolio-card-btn">Visit Website <i class="fa-solid fa-arrow-right"></i></span>
                </div>
              </div>
            </div>
          </a>
        </div>

      <div class="text-center mt-5" data-aos="fade-up">
        <a href="https://adskydotech.com/portfolio" class="btn-outline-custom">View Full Portfolio <i
            class="fa-solid fa-arrow-right"></i></a>
      </div>

    </div>
  </section>

  <!-- ============================================================
       TESTIMONIALS
       ============================================================ -->
  <section class="section-py testimonials-section">
    <div class="container">

      <div class="text-center mb-5" data-aos="fade-up">
        <div class="section-tag">Client Reviews</div>
        <h2 class="section-title">What Our Clients <span class="text-gradient">Say About Us</span></h2>
      </div>

      <div class="swiper testimonials-swiper" data-aos="fade-up" data-aos-delay="100">
        <div class="swiper-wrapper">

          <div class="swiper-slide">
            <div class="testimonial-card">
              <span class="testimonial-quote">"</span>
              <div class="testimonial-rating">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                  class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              </div>
              <p class="testimonial-text">Their digital marketing strategy transformed our online presence. We saw stronger search visibility, 
                better-quality leads, and consistent growth within just a few months.</p>
              <div class="testimonial-author">
                <img src="assets/img/avatars/user-1.jpg" alt="" class="testimonial-avatar"
                  loading="lazy" />
                <div>
                  <div class="testimonial-name">Aman Singh Thakur</div>
                  <div class="testimonial-role">Marketing Director</div>
                </div>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="testimonial-card">
              <span class="testimonial-quote">"</span>
              <div class="testimonial-rating">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                  class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              </div>
              <p class="testimonial-text">The website development process was smooth from start to finish. Their UI/UX design, 
                technical expertise, and attention to detail helped us deliver a much better digital experience.</p>
              <div class="testimonial-author">
                <img src="assets/img/avatars/user-2.jpg" alt=""
                  class="testimonial-avatar" loading="lazy" />
                <div>
                  <div class="testimonial-name">Runjhun Sharma</div>
                  <div class="testimonial-role">Marketing & Sales Head</div>
                </div>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="testimonial-card">
              <span class="testimonial-quote">"</span>
              <div class="testimonial-rating">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                  class="fa-solid fa-star"></i><i class="fa-solid fa-star-half"></i>
              </div>
              <p class="testimonial-text">Our new brand identity and creative designs gave the business a completely fresh direction. 
                The team understood our vision and turned it into a strong, consistent visual presence.</p>
              <div class="testimonial-author">
                <img src="assets/img/avatars/user-3.jpg" alt="" class="testimonial-avatar"
                  loading="lazy" />
                <div>
                  <div class="testimonial-name">Rick Jonny</div>
                  <div class="testimonial-role">CEO</div>
                </div>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="testimonial-card">
              <span class="testimonial-quote">"</span>
              <div class="testimonial-rating">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                  class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              </div>
              <p class="testimonial-text">From performance marketing to website optimization, the team delivered exactly what our business needed. 
                Their data-driven approach helped us improve conversions while making every marketing investment count.</p>
              <div class="testimonial-author">
                <img src="assets/img/avatars/user-4.jpg" alt="" class="testimonial-avatar"
                  loading="lazy" />
                <div>
                  <div class="testimonial-name">Michael Anderson</div>
                  <div class="testimonial-role">CEO</div>
                </div>
              </div>
            </div>
          </div>

        </div>
        <div class="swiper-pagination swiper-pagination-custom mt-4"></div>
      </div>

    </div>
  </section>

  

  <!-- ============================================================
       PRICING PREVIEW
       ============================================================ -->
   <!-- Pricing Section -->
  <section class="section-py" id="pricing">
    <div class="container">

      <div class="text-center mb-2" data-aos="fade-up">
        <div class="section-tag mx-auto">Transparent Pricing</div>
        <h2 class="section-title">Simple Plans, <span class="text-gradient">Powerful Results</span></h2>
        <p class="section-subtitle mx-auto mb-4">No hidden fees. Cancel anytime. Upgrade as you grow.</p>
      </div>

      <div class="pricing-toggle-wrap" data-aos="fade-up" data-aos-delay="100">
        <span class="pricing-toggle-label">Monthly</span>
        <label class="pricing-toggle">
          <input type="checkbox" class="pricing-toggle-input" aria-label="Toggle annual billing" />
          <span class="pricing-toggle-slider"></span>
        </label>
        <span class="pricing-toggle-label">Annual <span class="pricing-save-badge ms-2">Save 20%</span></span>
      </div>

      <div class="row g-4 justify-content-center">

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
          <div class="pricing-card">
            <div class="pricing-plan-name">Starter</div>
            <div class="pricing-plan-desc">Perfect for early-stage startups and small projects.</div>
            <div class="pricing-price-wrap">
              <span class="pricing-currency">$</span>
              <span class="pricing-amount"><span class="price-monthly">199</span><span class="price-annual">149</span></span>
              <span class="pricing-period"> / month</span>
            </div>
            <hr class="pricing-divider" />
            <ul class="pricing-features">
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Up To 5 Pages</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free Logo</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free Domain (For 1st Year)</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free Hosting (For 1st year)</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free SSL (For 1st Year)</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Dynamic Website</li>
              <!-- <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Gallery Section</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Wishlist</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Coupons Redeem</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Whatsapp Intrrigation</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Social Profile Link</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Mobile/Web Responsive</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> PopUp Contact Form</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Slider</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Booking System</li> -->
            </ul>
            <a href="contact" class="btn-outline-custom w-100 justify-content-center">Get Started Free</a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="pricing-card featured">
            <div class="pricing-popular-badge"> Most Popular</div>
            <div class="pricing-plan-name">Growth</div>
            <div class="pricing-plan-desc">Ideal for growing teams with advanced needs.</div>
            <div class="pricing-price-wrap">
              <span class="pricing-currency">$</span>
              <span class="pricing-amount"><span class="price-monthly">299</span><span class="price-annual">249</span></span>
              <span class="pricing-period"> / month</span>
            </div>
            <hr class="pricing-divider" />
            <ul class="pricing-features">
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Up To 10 Pages</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free Logo</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free Domain (For 1st Year)</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free Hosting (For 1st year)</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free SSL (For 1st Year)</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Dynamic Website</li>
              <!-- <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Gallery Section</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Payment Gateway</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Wishlist</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Coupons Redeem</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Whatsapp Intrrigation</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Online Chat Support</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Social Profile Link</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Mobile/Web Responsive</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free one time SEO Optimization</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Testimonials</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> PopUp Contact Form</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> SEO Optimized Content</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Slider</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Booking System</li> -->
            </ul>
            <a href="contact" class="btn-primary-custom w-100 justify-content-center">Start Free Trial</a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="pricing-card">
            <div class="pricing-plan-name">Enterprise</div>
            <div class="pricing-plan-desc">For large organizations requiring custom solutions.</div>
            <div class="pricing-price-wrap">
              <span class="pricing-amount pricing-amount--custom">Custom</span>
            </div>
            <hr class="pricing-divider" />
            <ul class="pricing-features">
             <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Custom Pages</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free Logo</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free Domain (For 1st Year)</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free Hosting (For 1st year)</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Free SSL (For 1st Year)</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Dynamic Website</li>
              <!-- <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Gallery Section</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Wishlist</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Coupons Redeem</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Whatsapp Intrrigation</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Social Profile Link</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Mobile/Web Responsive</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> PopUp Contact Form</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Slider</li>
              <li class="pricing-feature"><i class="fa-solid fa-circle-check"></i> Booking System</li>
            </ul> -->
            <a href="contact" class="btn-outline-custom w-100 justify-content-center">Contact Sales</a>
          </div>
        </div>

      </div>

    </div>
  </section>


 <!-- ============================================================
       CTA
       ============================================================ -->
  <section class="section-py cta-section">
    <div class="cta-blob cta-blob-1"></div>
    <div class="cta-blob cta-blob-2"></div>
    <div class="container">
      <div class="cta-content" data-aos="fade-up">
        <div class="section-tag accent mx-auto mb-4 section-tag--inline-flex">Ready to Build Something Great?</div>
        <h2 class="cta-title">Let's Transform Your <br class="d-none d-md-block" />Business Together</h2>
        <p class="cta-text">Whether you're a startup with a big idea or an enterprise ready to modernize Adskydo.tech has the
          team and technology to make it happen.</p>
        <div class="cta-actions">
          <a href="contact" class="btn-white-custom btn-lg-custom">Schedule a Free Consultation <i
              class="fa-solid fa-arrow-right"></i></a>
          <a href="portfolio" class="btn-ghost-white btn-lg-custom">View Our Work</a>
        </div>
      </div>
    </div>
  </section>


  <!-- ============================================================
       BLOG
       ============================================================ -->
  <!-- <section class="section-py" id="blog">
    <div class="container">

      <div class="row justify-content-between align-items-end mb-5">
        <div class="col-lg-6" data-aos="fade-right">
          <div class="section-tag">Insights & News</div>
          <h2 class="section-title">From Our <span class="text-gradient">Tech Blog</span></h2>
        </div>
        <div class="col-lg-4 text-lg-end" data-aos="fade-left">
          <a href="blog" class="btn-outline-custom">View All Articles <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="0">
          <div class="blog-card">
            <div class="blog-card-img-wrap">
              <img src="assets/img/blog/blog-1.jpg" alt="" class="blog-card-img"
                loading="lazy" />
            </div>
            <div class="blog-card-body">
              <div class="blog-post-category"> Artificial Intelligence</div>
              <a href="blog-single.">
                <h2 class="blog-card-title h4">10 AI Trends Reshaping the Tech Industry in 2026</h2>
              </a>
              <p class="blog-card-excerpt">From multimodal models to agentic frameworks, these are the developments
                every technology leader needs to understand this year.</p>
              <div class="blog-card-meta">
                <div class="blog-meta-author">
                  <img src="assets/img/avatars/user-1.jpg" alt="" class="blog-meta-avatar"
                    loading="lazy" />
                  <a href="#"><span class="blog-meta-name">Tom Harris</span></a>
                </div>
                <span class="blog-meta-read"><i class="fa-regular fa-calendar"></i> Dec 14, 2024</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="blog-card">
            <div class="blog-card-img-wrap">
              <img src="assets/img/blog/blog-2.jpg" alt="" class="blog-card-img"
                loading="lazy" />
            </div>
            <div class="blog-card-body">
              <div class="blog-post-category"> Cloud & DevOps</div>
              <a href="blog-single.">
                <h2 class="blog-card-title h4">Kubernetes vs Docker Swarm: Which Should You Choose in 2025?</h2>
              </a>
              <p class="blog-card-excerpt">A practical comparison of container orchestration platforms with real
                benchmark data and migration guides for engineering teams.</p>
              <div class="blog-card-meta">
                <div class="blog-meta-author">
                  <img src="assets/img/avatars/user-2.jpg" alt="" class="blog-meta-avatar"
                    loading="lazy" />
                  <a href="#"><span class="blog-meta-name">Rachel Kim</span></a>
                </div>
                <span class="blog-meta-read"><i class="fa-regular fa-calendar"></i> Dec 8, 2024</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
          <div class="blog-card">
            <div class="blog-card-img-wrap">
              <img src="assets/img/blog/blog-3.jpg" alt="" class="blog-card-img" loading="lazy" />
            </div>
            <div class="blog-card-body">
              <div class="blog-post-category"> Design</div>
              <a href="blog-single.">
                <h2 class="blog-card-title h4">The Psychology of Color in SaaS Product Design</h2>
              </a>
              <p class="blog-card-excerpt">How the world's most successful SaaS companies use color theory to guide
                users, reduce churn, and build trust backed by data.</p>
              <div class="blog-card-meta">
                <div class="blog-meta-author">
                  <img src="assets/img/avatars/user-3.jpg" alt=""
                    class="blog-meta-avatar" loading="lazy" />
                  <a href="#"><span class="blog-meta-name">Sophie Laurent</span></a>
                </div>
                <span class="blog-meta-read"><i class="fa-regular fa-calendar"></i> Nov 30, 2024</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section> -->
    <?php include 'includes/footer.php';?>
