-- Apply to existing MySQL installations before deploying the payment status flow.
ALTER TABLE payments
  MODIFY status ENUM('pending','paid','awaiting_confirmation','confirmed','disputed') NULL DEFAULT 'pending';

UPDATE payments SET status = 'pending' WHERE status IS NULL;
UPDATE payments SET status = 'awaiting_confirmation' WHERE status = 'paid';

ALTER TABLE payments
  MODIFY status ENUM('pending','awaiting_confirmation','confirmed','disputed') NOT NULL DEFAULT 'pending';
