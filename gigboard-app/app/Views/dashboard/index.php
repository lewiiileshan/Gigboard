<div class="hero-card">
  <div class="hello">Welcome back</div>
  <h2><?= e($user['name']) ?></h2>
  <?php if ($counts !== null): ?>
    <div class="big-lbl">Manage your work, review applicants and keep projects moving.</div>
    <a class="btn light" href="<?= url('/gigs/create') ?>"><?= icon('plus') ?>Post a gig</a>
  <?php else: ?>
    <div class="big"><?= (int) $open ?></div>
    <div class="big-lbl">open <?= $open === 1 ? 'gig' : 'gigs' ?> to explore and apply for</div>
    <a class="btn light" href="<?= url('/gigs') ?>"><?= icon('search') ?>Browse gigs</a>
  <?php endif; ?>
</div>

<?php if ($counts !== null): ?>
  <div class="stats">
    <div class="card stat"><div class="num"><?= (int) $counts['open'] ?></div><div class="lbl">Open</div></div>
    <div class="card stat"><div class="num"><?= (int) $counts['in_progress'] ?></div><div class="lbl">In progress</div></div>
    <div class="card stat"><div class="num"><?= (int) $counts['completed'] ?></div><div class="lbl">Completed</div></div>
    <div class="card stat"><div class="num"><?= (int) $counts['cancelled'] ?></div><div class="lbl">Cancelled</div></div>
  </div>
  <div class="dashboard-actions">
    <a href="<?= url('/my-gigs') ?>"><span class="action-icon"><?= icon('briefcase') ?></span><span>Review my gigs</span></a>
    <a href="<?= url('/gigs/create') ?>"><span class="action-icon"><?= icon('plus') ?></span><span>Post another gig</span></a>
    <a href="<?= url('/account') ?>"><span class="action-icon"><?= icon('user') ?></span><span>Manage account</span></a>
  </div>
<?php else: ?>
  <div class="dashboard-actions">
    <a href="<?= url('/gigs') ?>"><span class="action-icon"><?= icon('search') ?></span><span>Browse open gigs</span></a>
    <a href="<?= url('/my-applications') ?>"><span class="action-icon"><?= icon('briefcase') ?></span><span>Check applications</span></a>
    <a href="<?= url('/account') ?>"><span class="action-icon"><?= icon('user') ?></span><span>Manage account</span></a>
  </div>
<?php endif; ?>
