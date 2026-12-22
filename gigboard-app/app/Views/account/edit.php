<?php $flashShown = true; // show validation feedback beside the form, not twice ?>
<div class="page-head">
  <div>
    <h2>Edit profile</h2>
    <p class="muted">Keep your account and work details current.</p>
  </div>
  <a class="btn ghost sm" href="<?= url('/account') ?>">Cancel</a>
</div>

<form class="card profile-form" method="post" action="<?= url('/account/edit') ?>" novalidate>
  <?= csrf_field() ?>
  <h3>Account details</h3>
  <label for="name">Full name</label>
  <input id="name" name="name" autocomplete="name" maxlength="100" value="<?= e(old('name', $user['name'])) ?>" aria-describedby="name-help">
  <p class="field-help" id="name-help">Shown on your account and marketplace activity.</p>

  <label for="email">Email address</label>
  <input id="email" type="email" value="<?= e($user['email']) ?>" readonly>
  <p class="field-help">Your sign-in email cannot be changed here.</p>

  <label for="phone">Phone (optional)</label>
  <input id="phone" name="phone" type="tel" autocomplete="tel" maxlength="20" value="<?= e(old('phone', $user['phone'] ?? '')) ?>" placeholder="07XX XXX XXX">
  <p class="field-help">Your phone is shown only in your own account, not on your public freelancer profile.</p>

  <?php if ($user['role'] === 'freelancer'): ?>
    <hr>
    <h3>Freelancer profile</h3>
    <label for="bio">Introduction</label>
    <textarea id="bio" name="bio" rows="5" maxlength="2000" placeholder="Tell clients what you do and how you work."><?= e(old('bio', $profile['bio'] ?? '')) ?></textarea>
    <p class="field-help">Up to 2,000 characters. Keep it specific and professional.</p>

    <label for="skills">Skills</label>
    <input id="skills" name="skills" maxlength="255" value="<?= e(old('skills', $profile['skills'] ?? '')) ?>" placeholder="e.g. Logo design, Illustrator, brand identity">
    <p class="field-help">Separate skills with commas; they appear as profile tags.</p>

    <div class="form-row">
      <div>
        <label for="hourly_rate">Hourly rate (KES, optional)</label>
        <input id="hourly_rate" name="hourly_rate" inputmode="decimal" value="<?= e(old('hourly_rate', isset($profile['hourly_rate']) && $profile['hourly_rate'] !== null ? (string) $profile['hourly_rate'] : '')) ?>" placeholder="e.g. 1500">
      </div>
      <div>
        <label for="portfolio_url">Portfolio URL (optional)</label>
        <input id="portfolio_url" name="portfolio_url" type="url" maxlength="255" value="<?= e(old('portfolio_url', $profile['portfolio_url'] ?? '')) ?>" placeholder="https://example.com">
      </div>
    </div>
  <?php endif; ?>

  <div class="error" role="alert"><?= $flash && $flash['type'] === 'error' ? e($flash['message']) : '' ?></div>
  <button class="btn" type="submit">Save profile</button>
</form>
