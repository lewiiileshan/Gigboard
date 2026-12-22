<?php
$user = \App\Core\Auth::user();
$nav  = $nav ?? '';
$isClient = $user && $user['role'] === 'client';

// Tabs shown at the bottom of the phone screen and, as text links, at the top on a laptop.
$tabs = [['dashboard', 'Home', '/dashboard', 'home'], ['gigs', 'Gigs', '/gigs', 'search']];
if ($isClient) $tabs[] = ['mine', 'My gigs', '/my-gigs', 'briefcase'];
if (!$isClient) $tabs[] = ['applied', 'Applied', '/my-applications', 'briefcase'];
$tabs[] = ['payments', 'Payments', '/payments', 'payment'];
$tabs[] = ['account', 'Account', '/account', 'user'];
$activeTab = $nav === 'post' ? 'mine' : $nav;      // the "post a gig" page belongs under My gigs
?>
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
  <header class="topbar">
    <a class="brand" href="<?= url('/dashboard') ?>"><?= logo_tile('sm') ?>GigBoard KE</a>
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark mode" aria-pressed="false">
      <span class="theme-toggle-mark" aria-hidden="true"></span><span class="theme-toggle-label" data-theme-label>Dark mode</span>
    </button>
    <?php if ($user): ?>
      <nav class="topnav" aria-label="Main navigation">
        <?php foreach ($tabs as [$key, $label, $href, $ico]): ?>
          <a href="<?= url($href) ?>" class="<?= $activeTab === $key ? 'active' : '' ?>" <?= $activeTab === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
      </nav>
      <div class="header-actions">
        <form method="post" action="<?= url('/logout') ?>">
          <?= csrf_field() ?>
          <button type="submit">Log out</button>
        </form>
        <a class="avatar" href="<?= url('/account') ?>" aria-label="Account"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></a>
      </div>
    <?php endif; ?>
  </header>

  <main class="view" id="main-content" tabindex="-1">
    <?php if ($flash && empty($flashShown)): ?>
      <div class="flash <?= $flash['type'] === 'error' ? 'error' : '' ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>">
        <?= e($flash['message']) ?>
      </div>
    <?php endif; ?>
    <?= $content ?>
  </main>

  <?php if ($user): ?>
    <nav class="bottom-nav" aria-label="Main navigation">
      <?php foreach ($tabs as [$key, $label, $href, $ico]): ?>
        <a href="<?= url($href) ?>" class="<?= $activeTab === $key ? 'active' : '' ?>" <?= $activeTab === $key ? 'aria-current="page"' : '' ?>>
          <span class="pill"><?= icon($ico) ?></span><?= e($label) ?>
        </a>
      <?php endforeach; ?>
    </nav>
  <?php endif; ?>
  <footer class="site-footer">© <?= date('Y') ?> GigBoard KE · Local work, clear expectations</footer>
  <script>
    document.addEventListener('submit', function (event) {
      const form = event.target;
      if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() !== 'post') return;
      if (form.dataset.submitting === 'true') {
        event.preventDefault();
        return;
      }
      form.dataset.submitting = 'true';
      form.setAttribute('aria-busy', 'true');
      form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (button) {
        button.disabled = true;
      });
    });
  </script>
</body>
</html>
