<div class="marketplace-heading">
  <div>
    <p class="eyebrow">Find your next opportunity</p>
    <h1>Browse projects</h1>
    <p class="muted">Explore local work, compare the details and find a good fit.</p>
  </div>
  <div class="result-count"><span><?= (int) $total ?> open <?= $total === 1 ? 'gig' : 'gigs' ?> found</span></div>
</div>

<div class="marketplace-layout">
  <form class="card filters-card" method="get" action="<?= url('/gigs') ?>">
    <p class="filter-heading">Refine your search</p>
    <div class="filters">
      <div>
        <label for="q">Keywords</label>
        <input id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Skill or project">
      </div>
      <div>
        <label for="category">Category</label>
        <select id="category" name="category">
          <option value="0">All categories</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= $filters['category'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="location">Location</label>
        <input id="location" name="location" value="<?= e($filters['location']) ?>" placeholder="Nairobi, Remote">
      </div>
      <div class="budget-fields">
        <div>
          <label for="min">Min budget</label>
          <input id="min" name="min" inputmode="numeric" value="<?= e($filters['min']) ?>" placeholder="KES 0">
        </div>
        <div>
          <label for="max">Max budget</label>
          <input id="max" name="max" inputmode="numeric" value="<?= e($filters['max']) ?>" placeholder="Any">
        </div>
      </div>
      <div>
        <label for="sort">Sort by</label>
        <select id="sort" name="sort">
          <?php foreach ($sorts as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $filters['sort'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="filter-actions">
      <button class="btn" type="submit"><?= icon('search') ?>Search projects</button>
      <a class="btn ghost" href="<?= url('/gigs') ?>">Clear filters</a>
    </div>
  </form>

  <section class="marketplace-results" aria-label="Open gig listings">
    <?php if (!$gigs): ?>
      <div class="empty"><span class="ico"><?= icon('search') ?></span><strong>No gigs match your search</strong><span>Try a different keyword or remove a filter.</span></div>
    <?php else: ?>
      <div class="results-label"><h2>Open projects</h2><span class="muted">Sorted <?= e($sorts[$filters['sort']] ?? 'by newest') ?></span></div>
      <div class="gig-results">
        <?php foreach ($gigs as $g) { include __DIR__ . '/_card.php'; } ?>
      </div>

      <?php if ($pages > 1):
        $query = array_filter($filters, fn($v) => $v !== '' && $v !== 0 && $v !== 'newest');
        $link  = fn(int $n) => url('/gigs') . '?' . http_build_query($query + ['page' => $n]); ?>
        <div class="pager">
          <?php if ($page > 1): ?><a class="btn sm ghost" href="<?= e($link($page - 1)) ?>">← Previous</a><?php endif; ?>
          <span class="muted small">Page <?= (int) $page ?> of <?= (int) $pages ?></span>
          <?php if ($page < $pages): ?><a class="btn sm ghost" href="<?= e($link($page + 1)) ?>">Next →</a><?php endif; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</div>
