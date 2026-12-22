<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#1d5f9e">
  <title><?= e($title ?? 'GigBoard KE') ?> · GigBoard KE</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('css/app.css') ?>">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to content</a>
  <main class="auth-wrap" id="main-content" tabindex="-1">
    <div class="auth-card">
      <a class="auth-brand" href="<?= url('/') ?>"><?= logo_tile() ?>GigBoard KE</a>
      <?= $content ?>
    </div>
  </main>
</body>
</html>
