<div class="page-head">
  <div>
    <p class="eyebrow">Freelancer profile</p>
    <h2><?= e($profile['name']) ?></h2>
  </div>
  <?php if ($isOwner): ?>
    <a class="btn ghost sm" href="<?= url('/account/edit') ?>">Edit profile</a>
  <?php endif; ?>
</div>

<div class="profile-layout">
  <section class="card profile-summary">
    <div class="avatar lg"><?= e(mb_strtoupper(mb_substr($profile['name'], 0, 1))) ?></div>
    <h3><?= e($profile['name']) ?></h3>
    <span class="tag">Freelancer</span>
    <?php if ($profile['hourly_rate'] !== null): ?>
      <p class="profile-rate"><?= e(kes($profile['hourly_rate'])) ?><span class="muted"> / hour</span></p>
    <?php endif; ?>
    <?php if ($portfolioUrl !== ''): ?>
      <a class="btn block" href="<?= e($portfolioUrl) ?>" target="_blank" rel="noopener noreferrer">View portfolio <?= icon('chevron') ?></a>
    <?php endif; ?>
    <p class="field-help">Contact details remain private to the account owner.</p>
  </section>

  <div class="profile-details">
    <section class="card">
      <h3>About</h3>
      <?php if (!empty($profile['bio'])): ?>
        <p class="desc profile-bio"><?= e($profile['bio']) ?></p>
      <?php else: ?>
        <p class="muted">This freelancer has not added an introduction yet.</p>
      <?php endif; ?>
    </section>

    <section class="card">
      <h3>Skills</h3>
      <?php if ($skills): ?>
        <div class="chips profile-skills">
          <?php foreach ($skills as $skill): ?><span class="chip"><?= e($skill) ?></span><?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="muted">No skills added yet.</p>
      <?php endif; ?>
    </section>
  </div>
</div>
