<section class="hero">
  <div class="site-nav">
    <a class="brand" href="<?= url('/') ?>"><?= logo_tile('sm') ?>GigBoard KE</a>
    <a class="link" href="<?= url('/login') ?>">Log in</a>
  </div>
  <div class="hero-inner">
    <p class="spaced">A better way to get work done</p>
    <h1>Good work starts with a clear agreement.</h1>
    <p class="lead">Find local freelance work or hire skilled people for your next project. Set expectations, review applications and track delivery in one place. Budgets are in Kenyan shillings.</p>
    <div class="hero-actions">
      <a class="btn light" href="<?= url('/register') ?>?role=freelancer">Find work</a>
      <a class="btn outline-light" href="<?= url('/register') ?>?role=client">Post a gig</a>
    </div>
  </div>
</section>

<section class="section">
  <h2>Work, agreed and delivered</h2>
  <p class="sub">A straightforward process for clients and freelancers.</p>
  <div class="grid3">
    <div class="card"><div class="step-n">01</div><h3>Post or find a gig</h3><p>Set a budget and location, or search open opportunities that match your skills.</p></div>
    <div class="card"><div class="step-n">02</div><h3>Agree on the work</h3><p>Freelancers share a proposal and price. Clients review applications and choose who to hire.</p></div>
    <div class="card"><div class="step-n">03</div><h3>Deliver with confidence</h3><p>Share work privately, request changes or approve delivery, and keep the agreed amount visible.</p></div>
  </div>
</section>

<section class="section">
  <h2>Built for both sides of the work</h2>
  <p class="sub">Useful details up front make better working relationships.</p>
  <div class="grid3">
    <div class="card"><h3>For clients</h3>
      <ul class="checklist"><li>Describe the job, deadline and budget</li><li>Compare proposals and qualification files</li><li>Review submitted work before approving it</li></ul></div>
    <div class="card"><h3>For freelancers</h3>
      <ul class="checklist"><li>Search by category, budget and location</li><li>Explain your approach and proposed price</li><li>Share work through private file delivery</li></ul></div>
    <div class="card"><h3>Clear expectations</h3>
      <ul class="checklist"><li>Budgets and proposed prices shown in KES</li><li>Application, gig and delivery statuses in view</li><li>Payment records are tracking only; no funds move through GigBoard</li></ul></div>
  </div>
</section>

<?php if ($categories): ?>
<section class="section">
  <h2>Popular categories</h2>
  <p class="sub">From design to deliveries.</p>
  <div class="chips">
    <?php foreach ($categories as $c): ?><span class="chip"><?= e($c['name']) ?></span><?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="cta">
  <div class="card">
    <h2>Make your next project a good one.</h2>
    <p>Create an account to post work or apply for a gig.</p>
    <div class="actions" style="justify-content:center">
      <a class="btn" href="<?= url('/register') ?>">Create your account</a>
    </div>
  </div>
</section>

<footer class="site-footer">© <?= date('Y') ?> GigBoard KE · Made for local work in Kenya</footer>
