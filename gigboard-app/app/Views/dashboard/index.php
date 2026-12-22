<section class="workspace-hero">
  <div class="workspace-intro">
    <p class="workspace-eyebrow">Welcome back</p>
    <h1><?= e($user['name']) ?></h1>
    <?php if ($counts !== null): ?>
      <p>Keep your projects moving, review proposals and find the right people to work with.</p>
      <div class="actions">
        <a class="btn light" href="<?= url('/gigs/create') ?>"><?= icon('plus') ?>Post a project</a>
        <a class="btn outline-light" href="<?= url('/my-gigs') ?>">View my projects</a>
      </div>
    <?php else: ?>
      <p>Find work that fits your skills, make a strong proposal and keep every project on track.</p>
      <div class="actions">
        <a class="btn light" href="<?= url('/gigs') ?>"><?= icon('search') ?>Explore projects</a>
        <a class="btn outline-light" href="<?= url('/my-applications') ?>">Track applications</a>
      </div>
    <?php endif; ?>
  </div>

  <aside class="workspace-spotlight">
    <?php if ($counts !== null): ?>
      <p class="spotlight-label">Your project overview</p>
      <div class="spotlight-number"><?= (int) $counts['open'] ?></div>
      <p class="spotlight-caption">open <?= $counts['open'] === 1 ? 'project' : 'projects' ?> ready for your attention</p>
      <a href="<?= url('/my-gigs') ?>">Go to my projects <?= icon('chevron') ?></a>
    <?php else: ?>
      <p class="spotlight-label">Opportunities waiting</p>
      <div class="spotlight-number"><?= (int) $open ?></div>
      <p class="spotlight-caption">open <?= $open === 1 ? 'project' : 'projects' ?> to explore and apply for</p>
      <a href="<?= url('/gigs') ?>">Find your next project <?= icon('chevron') ?></a>
    <?php endif; ?>
  </aside>
</section>

<?php if ($counts !== null): ?>
  <section class="dashboard-block" aria-labelledby="project-status-title">
    <div class="dashboard-section-head">
      <div>
        <p class="eyebrow">At a glance</p>
        <h2 id="project-status-title">Project status</h2>
      </div>
      <a class="text-link" href="<?= url('/my-gigs') ?>">See all projects <?= icon('chevron') ?></a>
    </div>
    <div class="stats">
      <div class="card stat stat-open"><div class="num"><?= (int) $counts['open'] ?></div><div class="lbl">Open</div></div>
      <div class="card stat stat-progress"><div class="num"><?= (int) $counts['in_progress'] ?></div><div class="lbl">In progress</div></div>
      <div class="card stat stat-complete"><div class="num"><?= (int) $counts['completed'] ?></div><div class="lbl">Completed</div></div>
      <div class="card stat stat-cancelled"><div class="num"><?= (int) $counts['cancelled'] ?></div><div class="lbl">Cancelled</div></div>
    </div>
  </section>
<?php endif; ?>

<section class="dashboard-block" aria-labelledby="quick-links-title">
  <div class="dashboard-section-head">
    <div>
      <p class="eyebrow">Your workspace</p>
      <h2 id="quick-links-title">Quick links</h2>
    </div>
  </div>
  <?php if ($counts !== null): ?>
    <div class="dashboard-actions">
      <a href="<?= url('/my-gigs') ?>">
        <span class="action-icon"><?= icon('briefcase') ?></span>
        <span class="action-copy"><strong>Manage projects</strong><small>Review your gigs and proposals</small></span>
        <?= icon('chevron') ?>
      </a>
      <a href="<?= url('/gigs/create') ?>">
        <span class="action-icon"><?= icon('plus') ?></span>
        <span class="action-copy"><strong>Post a project</strong><small>Find the right person for the work</small></span>
        <?= icon('chevron') ?>
      </a>
      <a href="<?= url('/account') ?>">
        <span class="action-icon"><?= icon('user') ?></span>
        <span class="action-copy"><strong>Account settings</strong><small>Keep your details up to date</small></span>
        <?= icon('chevron') ?>
      </a>
    </div>
  <?php else: ?>
    <div class="dashboard-actions">
      <a href="<?= url('/gigs') ?>">
        <span class="action-icon"><?= icon('search') ?></span>
        <span class="action-copy"><strong>Explore open projects</strong><small>Search by skill, budget and location</small></span>
        <?= icon('chevron') ?>
      </a>
      <a href="<?= url('/my-applications') ?>">
        <span class="action-icon"><?= icon('briefcase') ?></span>
        <span class="action-copy"><strong>Track applications</strong><small>See where your proposals stand</small></span>
        <?= icon('chevron') ?>
      </a>
      <a href="<?= url('/account') ?>">
        <span class="action-icon"><?= icon('user') ?></span>
        <span class="action-copy"><strong>Polish your profile</strong><small>Show clients what you do best</small></span>
        <?= icon('chevron') ?>
      </a>
    </div>
  <?php endif; ?>
</section>
