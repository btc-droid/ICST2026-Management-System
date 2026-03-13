@extends('layouts.app')

@section('content')
  <!-- NAVIGATION -->
  <nav>
    <div class="nav-logo-container" style="display: flex; align-items: center; gap: 15px;">
        <img src="{{ asset('images/logo.png') }}" alt="logo" style="height: 60px; border-radius: 5px;">
        <div class="nav-logo-text">
          International Conference
          <small>on Sustainable Tourism</small>
        </div>
    </div>

    <ul class="nav-links">
      <li><a href="#">About</a></li>
      <li><a href="#">Speakers</a></li>
      <li><a href="#">Programs</a></li>
      <li><a href="#">Venue</a></li>
      <li><a href="javascript:void(0)" onclick="showRegistrationForm()" class="nav-cta">Register Now</a></li>
    </ul>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-bg-circle-1"></div>
    <div class="hero-bg-circle-2"></div>
    <div class="hero-bg-line"></div>

    <!-- SVG leaf motif -->
    <svg class="leaf-motif" viewBox="0 0 300 400" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M150 380 C150 380 20 280 20 150 C20 50 100 20 150 20 C200 20 280 50 280 150 C280 280 150 380 150 380Z"
        fill="var(--purple)" stroke="none"></path>
      <path d="M150 380 L150 20" stroke="var(--blue)" stroke-width="2" stroke-dasharray="6 4"></path>
      <path d="M150 200 C120 170 80 165 60 150" stroke="var(--blue)" stroke-width="1.5" stroke-dasharray="4 3"
        opacity="0.6"></path>
      <path d="M150 250 C180 220 220 215 240 200" stroke="var(--blue)" stroke-width="1.5" stroke-dasharray="4 3"
        opacity="0.6"></path>
      <path d="M150 140 C125 115 95 112 78 100" stroke="var(--blue)" stroke-width="1.5" stroke-dasharray="4 3"
        opacity="0.4"></path>
    </svg>

    <div class="hero-eyebrow">ICST 2026 · International Conference</div>

    <h1 class="hero-title">
      International<br>
      Conference on<br>
      <div class="hero-title-line2">
        <em>Sustainable<br>
          Tourism
        </em>
      </div>
    </h1>

    <p class="hero-subtitle">
      This conference serves as a collaborative platform connecting researchers, tourism leaders, and young changemakers
      to explore sustainable tourism development through youth engagement, responsible hospitality, local economic
      empowerment, and innovative smart tourism solutions.
    </p>

    <div class="hero-actions">
      <button onclick="showRegistrationForm()" class="btn-primary">Register Now</button>
      <button class="btn-outline">Submit Abstract</button>
    </div>
    <div style="height:100px;"></div>

    <!-- Stats bar -->
    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-number">Countdown</div>
        <div class="event-info">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="3" y="4" width="18" height="18" rx="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
          </svg>
          <span> 23 April 2026<br>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
              <circle cx="12" cy="10" r="3"></circle>
            </svg>
            <span> Makassar Tourism Polytechnic, South Sulawesi, Indonesia<span>
              </span></span></span>
        </div>
      </div>

      <div class="countdown-header">
        <div class="countdown-container">
          <div class="box">
            <div id="days" class="number">42</div>
            <div class="label">Days</div>
          </div>
          <div class="box">
            <div id="hours" class="number">16</div>
            <div class="label">Hours</div>
          </div>
          <div class="box">
            <div id="minutes" class="number">19</div>
            <div class="label">Minutes</div>
          </div>
          <div class="box">
            <div id="seconds" class="number">7</div>
            <div class="label">Seconds</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- DATE STRIP -->
  <div class="date-strip">
    <div class="date-strip-info">
      <div class="date-strip-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 24 24">
          <path d="M7.75 2C4.57 2 2 4.57 2 7.75v8.5C2 19.43 4.57 22 7.75 22h8.5C19.43 22 22 19.43 22 16.25v-8.5C22 4.57 19.43 2 16.25 2h-8.5zm0 2h8.5C18.32 4 20 5.68 20 7.75v8.5c0 2.07-1.68 3.75-3.75 3.75h-8.5C5.68 20 4 18.32 4 16.25v-8.5C4 5.68 5.68 4 7.75 4zm9.25 1.5a1.25 1.25 0 100 2.5 1.25 1.25 0 000-2.5zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"></path>
        </svg>
        <span><strong>@icst.2026</strong></span>
      </div>
    </div>
  </div>

  <!-- CONFERENCE THEMES -->
  <section class="section">
    <div class="section-header reveal">
      <div>
        <div class="section-eyebrow">Conference Focus</div>
        <h2 class="section-title">Core <em>Themes</em> &amp;<br>Research Tracks</h2>
      </div>
      <a href="#" class="view-all-link" style="font-size: 13px; color: var(--navy); opacity: 0.6; text-decoration: none; align-self: flex-end;">View all tracks →</a>
    </div>
    <div class="main-theme">
      <div class="theme-card-large">
        <div class="theme-card reveal">
          <div class="theme-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M12 22V2M2 12h20M4.93 4.93l14.14 14.14M19.07 4.93L4.93 19.07"></path>
              <circle cx="12" cy="12" r="3"></circle>
            </svg>
          </div>
          <div class="theme-number">MAIN THEME</div>
          <div class="theme-name">Sustainable Tourism Development</div>
          <div class="theme-desc">Keynote speaker will share insights on strategic issues in sustainable tourism, highlighting innovative approaches, best practices, and the future of responsible tourism development. The session emphasizes balancing environmental, social, and economic sustainability for the tourism sector.</div>
        </div>
      </div>
    </div>

    <!-- TRACKS GRID -->
    <div class="themes-grid">
      <div class="theme-card reveal">
        <div class="theme-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
          </svg>
        </div>
        <div class="theme-number">TRACK 01</div>
        <div class="theme-name">Youth Engagement in Tourism</div>
        <div class="theme-desc">Empowering young people to actively participate in all aspects of tourism—from planning and development to management and promotion of destinations.</div>
      </div>

      <div class="theme-card reveal">
        <div class="theme-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
          </svg>
        </div>
        <div class="theme-number">TRACK 02</div>
        <div class="theme-name">Hospitality and Sustainable Service</div>
        <div class="theme-desc">Delivering high-quality guest experiences while prioritizing environmental, social, and economic sustainability for long-term benefits.</div>
      </div>

      <div class="theme-card reveal">
        <div class="theme-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M3 3h18v18H3zM3 9h18M9 21V9"></path>
          </svg>
        </div>
        <div class="theme-number">TRACK 03</div>
        <div class="theme-name">Tourism Economy and Local Development</div>
        <div class="theme-desc">Exploring how tourism generates jobs, business opportunities, and income for local communities. Visitors support hotels, transportation, food services, and local products, helping the local economy thrive.</div>
      </div>

      <div class="theme-card reveal">
        <div class="theme-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M12 2v20M2 12h20M4.93 4.93l14.14 14.14M19.07 4.93L4.93 19.07"></path>
          </svg>
        </div>
        <div class="theme-number">TRACK 04</div>
        <div class="theme-name">Innovation and Smart Tourism</div>
        <div class="theme-desc">Leveraging innovation and digital technology to improve services, optimize destination management, and create smarter, more seamless travel experiences.</div>
      </div>
    </div>
  </section>

  <!-- REGISTRATION CTA -->
  <section id="registration" class="cta-section">
    <div class="cta-eyebrow">Join the Movement</div>
    <h2 class="cta-title">Be Part of a<br><em>Global Conversation</em></h2>
    <p class="cta-sub">Registration closes 15 April 2026 · Limited seats available</p>
    
    <div id="cta-buttons-container" class="cta-buttons">
      <button onclick="showRegistrationForm()" class="btn-white">Register Now</button>
      <button class="btn-ghost">Submit Abstract</button>
    </div>

    <!-- EMBEDDED FORM (Hidden by default) -->
    <div id="registration-form-container" style="display: none; width: 100%; max-width: 600px; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); margin: 40px auto 0; text-align: left;">
        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; color: var(--navy);">Full Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(17,19,52,0.1); font-family: inherit; font-size: 14px;" placeholder="Enter your full name">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; color: var(--navy);">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(17,19,52,0.1); font-family: inherit; font-size: 14px;" placeholder="name@example.com">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; color: var(--navy);">Phone Number</label>
                <input type="text" name="phone" required style="width: 100%; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(17,19,52,0.1); font-family: inherit; font-size: 14px;" placeholder="e.g., +62 812 3456 7890">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; color: var(--navy);">Institution / Organization</label>
                <input type="text" name="institution" required style="width: 100%; padding: 12px 20px; border-radius: 10px; border: 1px solid rgba(17,19,52,0.1); font-family: inherit; font-size: 14px;" placeholder="Your university or company">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 16px;">Complete Registration</button>
            <button type="button" onclick="hideRegistrationForm()" style="width: 100%; background: transparent; border: none; color: var(--navy); opacity: 0.5; margin-top: 15px; cursor: pointer; font-size: 13px;">← Cancel</button>
        </form>
    </div>
  </section>

  @push('scripts')
  <script>
    function showRegistrationForm() {
        document.getElementById('cta-buttons-container').style.display = 'none';
        document.getElementById('registration-form-container').style.display = 'block';
        // Scroll a bit more to center the form
        document.getElementById('registration').scrollIntoView({ behavior: 'smooth' });
    }

    function hideRegistrationForm() {
        document.getElementById('cta-buttons-container').style.display = 'flex';
        document.getElementById('registration-form-container').style.display = 'none';
    }
  </script>
  @endpush
@endsection
