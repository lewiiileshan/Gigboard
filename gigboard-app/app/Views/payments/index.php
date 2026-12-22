<?php
$statusLabels = [
    'pending' => 'Not paid',
    'awaiting_confirmation' => 'Paid · awaiting confirmation',
    'confirmed' => 'Confirmed',
    'disputed' => 'Disputed',
];
$statusClasses = ['pending' => 'warn', 'awaiting_confirmation' => 'warn', 'confirmed' => 'ok', 'disputed' => 'danger'];
?>
<div class="page-head">
  <div>
    <h2>Payments</h2>
    <p class="muted">Payment records for gigs you are part of.</p>
  </div>
</div>

<aside class="payment-guidance" role="note">
  <h3><?= icon('shield') ?> Tracking only — no money moves through GigBoard</h3>
  <p>Arrange and make payment directly with the other party. Clients can record that they have paid; freelancers can confirm receipt or flag a disagreement. GigBoard does not collect, hold, verify or transfer funds.</p>
</aside>

<section class="payment-totals" aria-label="Payment totals by status">
  <?php foreach (['pending' => 'Not paid', 'awaiting_confirmation' => 'Awaiting confirmation', 'confirmed' => 'Confirmed', 'disputed' => 'Disputed'] as $status => $label): ?>
    <div class="card payment-total">
      <span class="muted"><?= e($label) ?></span>
      <strong><?= e(kes($totals[$status])) ?></strong>
    </div>
  <?php endforeach; ?>
</section>

<?php if (!$payments): ?>
  <div class="empty">
    <span class="ico"><?= icon('payment') ?></span>
    <strong>No payment records yet</strong>
    <span>A record appears here after a client hires a freelancer.</span>
    <a class="btn sm" href="<?= url($user['role'] === 'client' ? '/my-gigs' : '/gigs') ?>"><?= $user['role'] === 'client' ? 'View my gigs' : 'Browse gigs' ?></a>
  </div>
<?php else: ?>
  <div class="payment-list">
    <?php foreach ($payments as $payment): ?>
      <?php $isClient = (int) $payment['client_id'] === (int) $user['id']; ?>
      <article class="card payment-card">
        <div class="payment-card-head">
          <div>
            <p class="eyebrow"><?= $isClient ? 'You hired' : 'Client' ?> · <?= e($isClient ? $payment['freelancer_name'] : $payment['client_name']) ?></p>
            <h3><a href="<?= url('/gigs/' . (int) $payment['gig_id']) ?>"><?= e($payment['title']) ?></a></h3>
          </div>
          <span class="tag <?= e($statusClasses[$payment['status']] ?? '') ?>"><?= e($statusLabels[$payment['status']] ?? ucfirst($payment['status'])) ?></span>
        </div>
        <div class="payment-meta">
          <div><span class="muted small">Agreed amount</span><strong class="price"><?= e(kes($payment['amount'])) ?></strong></div>
          <div><span class="muted small">Last updated</span><strong><?= e(date('d M Y', strtotime($payment['updated_at']))) ?></strong></div>
          <?php if ($payment['reference']): ?>
            <div><span class="muted small">Reference supplied by client</span><strong><?= e($payment['reference']) ?></strong></div>
          <?php endif; ?>
        </div>

        <?php if ($payment['status'] === 'pending' && $isClient): ?>
          <form class="payment-action" method="post" action="<?= url('/payments/' . (int) $payment['id'] . '/report') ?>" novalidate
                data-confirm="<?= e('Record the payment for “' . $payment['title'] . '” as paid? No funds move through GigBoard.') ?>"
                onsubmit="return confirm(this.dataset.confirm)">
            <?= csrf_field() ?>
            <label for="ref<?= (int) $payment['id'] ?>">Payment reference (optional)</label>
            <input id="ref<?= (int) $payment['id'] ?>" name="reference" maxlength="50" value="<?= e(old('reference_' . (int) $payment['id'])) ?>" placeholder="e.g. M-Pesa transaction code">
            <p class="field-help">Only report this after arranging payment outside GigBoard.</p>
            <button class="btn sm" type="submit">Mark as paid</button>
          </form>
        <?php elseif ($payment['status'] === 'pending'): ?>
          <p class="muted small payment-note">The client has not marked this record as paid yet.</p>
        <?php elseif ($payment['status'] === 'awaiting_confirmation' && !$isClient): ?>
          <div class="payment-actions">
            <form method="post" action="<?= url('/payments/' . (int) $payment['id'] . '/confirm') ?>"
                  data-confirm="<?= e('Confirm that you received the payment for “' . $payment['title'] . '”?') ?>"
                  onsubmit="return confirm(this.dataset.confirm)">
              <?= csrf_field() ?>
              <button class="btn sm" type="submit">Confirm receipt</button>
            </form>
            <form method="post" action="<?= url('/payments/' . (int) $payment['id'] . '/dispute') ?>"
                  data-confirm="<?= e('Flag the payment for “' . $payment['title'] . '” as disputed? Contact the client to resolve it directly.') ?>"
                  onsubmit="return confirm(this.dataset.confirm)">
              <?= csrf_field() ?>
              <button class="btn danger sm" type="submit">Dispute payment</button>
            </form>
          </div>
        <?php elseif ($payment['status'] === 'awaiting_confirmation'): ?>
          <p class="muted small payment-note">Waiting for the freelancer to confirm receipt.</p>
        <?php elseif ($payment['status'] === 'disputed'): ?>
          <p class="payment-note disputed-note">Contact the other party to resolve this directly. GigBoard does not mediate or hold funds.</p>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
