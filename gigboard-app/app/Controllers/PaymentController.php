<?php
namespace App\Controllers;

use App\Core\{Auth, Session, Url, View};
use App\Models\Payment;

/** Tracks payment updates agreed by the two parties; never processes money. */
class PaymentController
{
    public function index(): void
    {
        $user = Auth::requireLogin();
        $payments = Payment::forUser((int) $user['id']);
        $totals = ['pending' => 0.0, 'awaiting_confirmation' => 0.0, 'confirmed' => 0.0, 'disputed' => 0.0];
        foreach ($payments as $payment) {
            $totals[$payment['status']] += (float) $payment['amount'];
        }

        View::render('payments/index', [
            'title' => 'Payments',
            'nav' => 'payments',
            'user' => $user,
            'payments' => $payments,
            'totals' => $totals,
        ]);
    }

    public function reportPaid(int $id): void
    {
        $user = Auth::requireRole('client');
        $payment = $this->participantPayment($id, $user);
        Session::checkCsrf();

        if ((int) $payment['client_id'] !== (int) $user['id']) {
            abort(404, 'Payment not found');
        }
        if ($payment['status'] !== 'pending') {
            abort(403, 'This payment can no longer be marked paid.');
        }

        $reference = $this->text($_POST, 'reference');
        if (mb_strlen($reference) > 50) {
            Session::keepOld(['reference_' . $id => $reference]);
            Session::flash('error', 'The payment reference must be 50 characters or fewer.');
            Url::redirect('/payments');
        }

        $this->applyTransition($payment, 'pending', 'awaiting_confirmation', $reference ?: null);
        Session::clearOld();
        Session::flash('success', 'Payment marked as paid and sent to the freelancer for confirmation.');
        Url::redirect('/payments');
    }

    public function confirmReceived(int $id): void
    {
        $user = Auth::requireRole('freelancer');
        $payment = $this->participantPayment($id, $user);
        Session::checkCsrf();

        if ((int) $payment['freelancer_id'] !== (int) $user['id']) {
            abort(404, 'Payment not found');
        }
        if ($payment['status'] !== 'awaiting_confirmation') {
            abort(403, 'This payment is not awaiting confirmation.');
        }

        $this->applyTransition($payment, 'awaiting_confirmation', 'confirmed');
        Session::flash('success', 'Payment receipt confirmed.');
        Url::redirect('/payments');
    }

    public function dispute(int $id): void
    {
        $user = Auth::requireRole('freelancer');
        $payment = $this->participantPayment($id, $user);
        Session::checkCsrf();

        if ((int) $payment['freelancer_id'] !== (int) $user['id']) {
            abort(404, 'Payment not found');
        }
        if ($payment['status'] !== 'awaiting_confirmation') {
            abort(403, 'Only a payment awaiting confirmation can be disputed.');
        }

        $this->applyTransition($payment, 'awaiting_confirmation', 'disputed');
        Session::flash('success', 'Payment marked as disputed. Contact the client to resolve it directly.');
        Url::redirect('/payments');
    }

    private function participantPayment(int $id, array $user): array
    {
        $payment = Payment::find($id) ?? abort(404, 'Payment not found');
        if ((int) $payment['client_id'] !== (int) $user['id']
            && (int) $payment['freelancer_id'] !== (int) $user['id']) {
            abort(404, 'Payment not found');
        }
        return $payment;
    }

    private function applyTransition(array $payment, string $from, string $to, ?string $reference = null): void
    {
        if (!Payment::transition((int) $payment['id'], $from, $to, $reference)) {
            Session::flash('error', 'This payment was updated in another request. Refresh and check its current status.');
            Url::redirect('/payments');
        }
    }

    private function text(array $source, string $key): string
    {
        $value = $source[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    }
}
