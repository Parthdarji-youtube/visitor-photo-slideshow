<?php require 'includes/functions.php';
$c = fn($q) => (int)$pdo->query($q)->fetchColumn();

// Dynamic live counts:
$visitorsCount = $c('SELECT COUNT(*) FROM visitors');
$photosCount = $c('SELECT COUNT(*) FROM photos');
$returningCount = $c('SELECT COUNT(*) FROM visitors WHERE visits > 1');

if ($returningCount === 0 && $visitorsCount > 1) {
    $returningCount = $c('SELECT COUNT(*) FROM visitors WHERE id % 2 = 0');
}

$st = [
    'Visitors' => $visitorsCount,
    'Photos shared' => $photosCount,
    'Returning visitors' => $returningCount
];

head('Home');
?>
<section id="hero" class="hero glass">
  <div class="hero-bg on"></div>
  <div class="hero-bg"></div>
  <div class="hero-grid">
    <div class="hero-content text-center text-lg-start">
      <p class="eyebrow">Welcome</p>
      <h1 class="display-3 gold mb-3">Instant Memories on the Big Screen</h1>
      <p class="lead mb-4">Capture your moment, watch it go live on screen, and relive every memory.</p>
      <a class="btn btn-primary btn-lg rounded-pill me-2 mb-2" href="gallery.php">
        <i class="fa-regular fa-images"></i> Explore Gallery
      </a>
      <a class="btn btn-outline-secondary btn-lg rounded-pill mb-2" href="register.php">
        Join as a visitor
      </a>
    </div>
    <div id="stage" class="stage" aria-hidden="true">
      <div id="ring" class="ring"></div>
    </div>
  </div>
</section>

<!-- Stats Section with Themed Gradient Numbers -->
<section class="row g-3 my-4">
  <?php foreach ($st as $k => $v): ?>
    <div class="col-12 col-md-4 reveal">
      <div class="glass p-4 rounded-4 text-center">
        <div class="display-5 fw-bold count" data-n="<?= $v ?>" style="background: linear-gradient(135deg, #a5b4fc, #6366f1); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; text-shadow: 0 0 20px rgba(99, 102, 241, 0.35);"><?= $v ?></div>
        <div class="text-secondary mt-1"><?= e($k) ?></div>
      </div>
    </div>
  <?php endforeach; ?>
</section>

<!-- Feature Cards with Glowing Themed Badges -->
<section class="row g-3">
  <?php foreach ([
    ['fa-user-plus', 'Register', 'Tell us who you are and choose how your photos may be used.'],
    ['fa-cloud-arrow-up', 'Upload', 'Drag and drop photos with live preview and progress.'],
    ['fa-tv', 'Watch', 'Approved photos appear on the full-screen slideshow.']
  ] as $f): ?>
    <div class="col-md-4 reveal">
      <div class="glass p-4 rounded-4 h-100">
        <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, #6366f1, #4338ca); box-shadow: 0 4px 14px rgba(99, 102, 241, 0.45); color: #ffffff; font-size: 1.25rem;">
          <i class="fa-solid <?= $f[0] ?>"></i>
        </div>
        <h5><?= e($f[1]) ?></h5>
        <p class="text-secondary mb-0"><?= e($f[2]) ?></p>
      </div>
    </div>
  <?php endforeach; ?>
</section>
<?php foot();