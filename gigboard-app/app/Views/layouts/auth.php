<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#ffffff">
  <title><?= e($title ?? 'GigBoard KE') ?> · GigBoard KE</title>
  <script src="<?= url('js/theme.js') ?>"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('css/app.css') ?>">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to content</a>
  <button class="theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark mode" aria-pressed="false">
    <span class="theme-toggle-mark" aria-hidden="true"></span><span class="theme-toggle-label" data-theme-label>Dark mode</span>
  </button>
  <main class="auth-wrap" id="main-content" tabindex="-1">
    <div class="auth-card">
      <a class="auth-brand" href="<?= url('/') ?>"><?= logo_tile() ?>GigBoard KE</a>
      <?= $content ?>
    </div>
  </main>
</body>
</html>
