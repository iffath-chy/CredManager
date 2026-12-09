<?php
class Repayment
{
    public static function record(int $debtId, int $uid, float $amount, string $date, string $method, string $notes = ''): array
    {
        $fail = fn(string $msg) => ['ok' => false, 'message' => $msg, 'outstanding' => 0.0];

        $cents = (int)round($amount * 100);
        if ($cents <= 0) return $fail('Amount must be more than 0.');
        if (!valid_date($date)) return $fail('Pick a valid date.');
        if ($date > date('Y-m-d')) return $fail("Repayment date can't be in the future.");
        if (!in_array($method, ['Cash', 'bKash', 'Nagad', 'Bank', 'Other'], true)) return $fail('Choose a payment method.');

        $db = Database::get();
        try {
            $db->beginTransaction();

            $s = $db->prepare("SELECT amount FROM debts WHERE debt_id = ? AND user_id = ? FOR UPDATE");
            $s->execute([$debtId, $uid]);
            $debt = $s->fetch();
            if (!$debt) {
                $db->rollBack();
                return $fail('Debt not found.');
            }

            $p = $db->prepare("SELECT COALESCE(SUM(amount), 0) FROM repayments WHERE debt_id = ? AND status = 'valid'");
            $p->execute([$debtId]);
            $outCents = (int)round((float)$debt['amount'] * 100) - (int)round((float)$p->fetchColumn() * 100);

            if ($outCents <= 0) {
                $db->rollBack();
                return $fail('This debt is already fully paid.');
            }
            if ($cents > $outCents) {
                $db->rollBack();
                return ['ok' => false, 'message' => 'That is more than the outstanding balance of ' . money($outCents / 100) . '.', 'outstanding' => $outCents / 100];
            }

            $db->prepare("INSERT INTO repayments (debt_id, amount, repayment_date, payment_method, notes) VALUES (?,?,?,?,?)")
               ->execute([$debtId, number_format($cents / 100, 2, '.', ''), $date, $method, $notes !== '' ? $notes : null]);

            Debt::refreshStatus($debtId);

            $db->commit();
            $left = ($outCents - $cents) / 100;
            return ['ok' => true, 'message' => $left <= 0 ? 'Repayment recorded. Debt fully paid!' : 'Repayment recorded.', 'outstanding' => $left];
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log($e->getMessage());
            return $fail('Something went wrong, try again.');
        }
    }

    // Repayments are never deleted. A mistake is reversed, which keeps the history honest.
    public static function reverse(int $repaymentId, int $uid): array
    {
        $db = Database::get();
        try {
            $db->beginTransaction();
            $s = $db->prepare("SELECT r.repayment_id, r.debt_id, r.status FROM repayments r
                               JOIN debts d ON d.debt_id = r.debt_id
                               WHERE r.repayment_id = ? AND d.user_id = ? FOR UPDATE");
            $s->execute([$repaymentId, $uid]);
            $row = $s->fetch();
            if (!$row || $row['status'] !== 'valid') {
                $db->rollBack();
                return ['ok' => false, 'message' => 'Repayment not found or already reversed.'];
            }
            $db->prepare("UPDATE repayments SET status='reversed', reversed_at=NOW() WHERE repayment_id=?")->execute([$repaymentId]);
            Debt::refreshStatus((int)$row['debt_id']);
            $db->commit();
            return ['ok' => true, 'message' => 'Repayment reversed.'];
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log($e->getMessage());
            return ['ok' => false, 'message' => 'Something went wrong, try again.'];
        }
    }
}