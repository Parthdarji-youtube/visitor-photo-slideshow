<?php require 'includes/functions.php'; head('About'); ?>
<div class="mb-4">
  <p class="eyebrow">Overview</p>
  <h1 class="display-4 gold mb-2">About the Project</h1>
  <p class="text-secondary lead">Interactive visitor engagement platform with live multimedia streaming and privacy compliance.</p>
</div>

<div class="row g-3">
  <!-- Introduction Card -->
  <div class="col-md-6 reveal">
    <div class="glass p-4 rounded-4 h-100">
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #6366f1, #4338ca); color: #fff; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);">
          <i class="fa-solid fa-circle-info"></i>
        </div>
        <h4 class="mb-0">Introduction</h4>
      </div>
      <p class="text-secondary mb-0">
        <strong>Live Photo Wall</strong> is an automated visitor showcase platform engineered for events and campus exhibitions. Visitors register via mobile, submit captured moments, and instantly stream their approved memories onto full-screen ambient displays.
      </p>
    </div>
  </div>

  <!-- Key Highlights Card -->
  <div class="col-md-6 reveal">
    <div class="glass p-4 rounded-4 h-100">
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #6366f1, #4338ca); color: #fff; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);">
          <i class="fa-solid fa-bullseye"></i>
        </div>
        <h4 class="mb-0">Key Highlights</h4>
      </div>
      <p class="text-secondary mb-0">
        Designed to demonstrate robust full-stack architecture: CSRF validation, parameterized SQL queries via PDO, dynamic consent management, administrative queue moderation, and zero-latency client slideshow rendering.
      </p>
    </div>
  </div>

  <!-- Technology Stack Card -->
  <div class="col-12 reveal">
    <div class="glass p-4 rounded-4">
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #6366f1, #4338ca); color: #fff; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);">
          <i class="fa-solid fa-microchip"></i>
        </div>
        <h4 class="mb-0">Technology Stack</h4>
      </div>
      <div class="d-flex flex-wrap gap-2 mt-2">
        <?php foreach([
          'PHP 8.2 (Backend Engine)',
          'MySQL / MariaDB',
          'PDO Prepared Statements',
          'HTML5 / Semantic UI',
          'CSS3 Modern Glassmorphism',
          'Vanilla JavaScript (ES6+)',
          'Bootstrap 5 Grid',
          'Font Awesome 6 Pro',
          'Apache Web Server (XAMPP)'
        ] as $t): ?>
          <span class="badge" style="background: rgba(99, 102, 241, 0.14); color: #c7d2fe; border: 1px solid rgba(99, 102, 241, 0.35); padding: 0.55rem 0.95rem; border-radius: 50px; font-weight: 500; font-size: 0.88rem; backdrop-filter: blur(8px);">
            <i class="fa-solid fa-check text-info me-1" style="font-size: 0.75rem;"></i> <?= e($t) ?>
          </span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?php foot();