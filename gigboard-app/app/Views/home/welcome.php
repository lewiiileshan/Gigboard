<div class="landing">
  <header class="landing-nav">
    <a class="brand" href="<?= url('/') ?>"><?= logo_tile('sm') ?>GigBoard <span>KE</span></a>
    <nav aria-label="Main navigation">
      <a href="#how-it-works">How it works</a>
      <a href="<?= url('/login') ?>">Log in</a>
      <a class="btn sm" href="<?= url('/register') ?>">Get started</a>
      <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark mode" aria-pressed="false">
        <span class="theme-toggle-mark" aria-hidden="true"></span><span class="theme-toggle-label" data-theme-label>Dark mode</span>
      </button>
    </nav>
  </header>

  <section class="landing-hero">
    <div class="landing-copy">
      <p class="eyebrow"><span class="eyebrow-dot"></span> Local talent. Better work.</p>
      <h1>Good work starts with the <span>right connection.</span></h1>
      <p class="landing-lead">A better way to find local talent or your next opportunity. Agree on the details, keep the work moving, and make every project count.</p>
      <div class="hero-actions">
        <a class="btn" href="<?= url('/register') ?>?role=client">Hire for a project</a>
        <a class="btn ghost" href="<?= url('/register') ?>?role=freelancer">Find work</a>
      </div>
      <p class="landing-note"><?= icon('check') ?> Clear budgets and expectations, from the start</p>
    </div>

    <div class="project-preview" aria-label="Example project overview">
      <div class="preview-top">
        <span class="preview-mark"><?= logo_tile('sm') ?></span>
        <span class="tag ok">Open for proposals</span>
      </div>
      <p class="preview-label">PROJECT SNAPSHOT</p>
      <h2>Bring your next idea to life</h2>
      <p class="preview-copy">Find the right person, agree on the scope, and keep everything in one place.</p>
      <div class="preview-details">
        <div><span>Project budget</span><strong>KES <b>25,000</b></strong></div>
        <div><span>Work arrangement</span><strong><span class="preview-pin"></span> Local or remote</strong></div>
      </div>
      <div class="preview-footer">
        <div class="preview-avatars" aria-hidden="true"><i>J</i><i>A</i><i>M</i></div>
        <span>People ready to do great work</span>
      </div>
      <span class="preview-decoration" aria-hidden="true"></span>
    </div>
  </section>

  <section class="landing-benefits" aria-label="Marketplace benefits">
    <div><span class="benefit-icon"><?= icon('briefcase') ?></span><p><strong>Work that fits</strong><span>Find projects by skill, budget and location.</span></p></div>
    <div><span class="benefit-icon"><?= icon('check') ?></span><p><strong>Know what to expect</strong><span>Keep scope, proposals and delivery together.</span></p></div>
    <div><span class="benefit-icon"><?= icon('payment') ?></span><p><strong>Stay on top of progress</strong><span>See the next step from application to delivery.</span></p></div>
  </section>

  <section class="section landing-process" id="how-it-works">
    <div class="section-heading">
      <p class="eyebrow">A simpler way to work together</p>
      <h2>From first hello to finished work.</h2>
      <p class="sub">A clear process helps both sides do their best work.</p>
    </div>
    <div class="grid3">
      <article class="card process-card"><div class="step-n">01</div><h3>Post or find a project</h3><p>Share what you need, or discover opportunities that suit your skills.</p></article>
      <article class="card process-card"><div class="step-n">02</div><h3>Agree on the details</h3><p>Compare proposals, set expectations and choose the right fit.</p></article>
      <article class="card process-card"><div class="step-n">03</div><h3>Deliver with confidence</h3><p>Share work privately, request changes or approve delivery in one place.</p></article>
    </div>
  </section>

  <?php if ($categories): ?>
    <section class="landing-categories">
      <div>
        <p class="eyebrow">Explore what's possible</p>
        <h2>Skills for every kind of project.</h2>
      </div>
      <div class="chips">
        <?php foreach ($categories as $c): ?><span class="chip"><?= e($c['name']) ?></span><?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="landing-cta">
    <div>
      <p class="eyebrow">Your next project starts here</p>
      <h2>Make good work happen.</h2>
      <p>Join GigBoard KE to find opportunities or bring your next project to life.</p>
    </div>
    <div class="hero-actions">
      <a class="btn light" href="<?= url('/register') ?>">Create your account</a>
      <a class="btn outline-light" href="<?= url('/login') ?>">I already have an account</a>
    </div>
  </section>

  <footer class="landing-footer">
    <a class="brand" href="<?= url('/') ?>"><?= logo_tile('sm') ?>GigBoard <span>KE</span></a>
    <span>© <?= date('Y') ?> GigBoard KE · Made for local work in Kenya</span>
  </footer>
</div>
