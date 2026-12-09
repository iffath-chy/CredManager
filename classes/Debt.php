<?php
class Debt
{
    // Sub-query: total of VALID (non-reversed) repayments per debt.
    private const OUT = "(SELECT debt_id, SUM(amount) paid FROM repayments WHERE status='valid' GROUP BY debt_id)";
    private const FROM = "FROM debts d JOIN contacts c ON c.contact_id = d.contact_id
                          LEFT JOIN (SELECT debt_id, SUM(amount) paid FROM repayments WHERE status='valid' GROUP BY debt_id) r
                          ON r.debt_id = d.debt_id";

    // Search + filter + pagination for the main list.
    public static function paginate(int $uid, array $f, int $page, int $per = PER_PAGE): array
    {
        [$sc, $sp] = scope('d');
        $w = ["d.user_id = ?", $sc]; $p = [$uid, ...$sp];
        if (($f['q'] ?? '') !== '') { $w[] = "(c.name LIKE ? OR d.description LIKE ?)"; $p[] = "%{$f['q']}%"; $p[] = "%{$f['q']}%"; }
        if (in_array($f['type'] ?? '', ['lent', 'borrowed'], true)) { $w[] = "d.debt_type = ?"; $p[] = $f['type']; }
        $st = $f['status'] ?? '';
        if ($st === 'active') $w[] = "d.status = 'active'";
        if ($st === 'completed') $w[] = "d.status = 'completed'";
        if ($st === 'overdue') $w[] = "d.status = 'active' AND d.due_date < CURDATE()";
        if (valid_date($f['from'] ?? null)) { $w[] = "d.loan_date >= ?"; $p[] = $f['from']; }
        if (valid_date($f['to'] ?? null)) { $w[] = "d.loan_date <= ?"; $p[] = $f['to']; }
        $where = implode(' AND ', $w);

        $db = Database::get();
        $c = $db->prepare("SELECT COUNT(*) " . self::FROM . " WHERE $where"); $c->execute($p);
        $total = (int)$c->fetchColumn();
        $off = ($page - 1) * $per;
        $s = $db->prepare("SELECT d.*, c.name AS contact_name, COALESCE(r.paid,0) AS paid,
                  d.amount - COALESCE(r.paid,0) AS outstanding " . self::FROM .
                  " WHERE $where ORDER BY d.created_at DESC LIMIT " . (int)$per . " OFFSET " . (int)$off);
        $s->execute($p);
        return [$s->fetchAll(), $total];
    }

    // Ownership check built in: user_id must match.
    public static function find(int $id, int $uid): ?array
    {
        $s = Database::get()->prepare("SELECT d.*, c.name AS contact_name, c.phone AS contact_phone,
              COALESCE(r.paid,0) AS paid, d.amount - COALESCE(r.paid,0) AS outstanding " . self::FROM .
              " WHERE d.debt_id = ? AND d.user_id = ?");
        $s->execute([$id, $uid]);
        return $s->fetch() ?: null;
    }

    public static function findByToken(string $token): ?array
    {
        $s = Database::get()->prepare("SELECT d.*, c.name AS contact_name, u.full_name AS owner_name,
              COALESCE(r.paid,0) AS paid, d.amount - COALESCE(r.paid,0) AS outstanding " . self::FROM .
              " JOIN users u ON u.user_id = d.user_id WHERE d.share_token = ?");
        $s->execute([$token]);
        return $s->fetch() ?: null;
    }

    public static function repayments(int $debtId): array
    {
        $s = Database::get()->prepare("SELECT * FROM repayments WHERE debt_id=? ORDER BY repayment_date DESC, repayment_id DESC");
        $s->execute([$debtId]);
        return $s->fetchAll();
    }

    public static function save(int $uid, ?int $id, array $d): int
    {
        $db = Database::get();
        if ($id) {
            $db->prepare("UPDATE debts SET contact_id=?, debt_type=?, amount=?, description=?, reference_no=?, loan_date=?, due_date=? WHERE debt_id=? AND user_id=?")
               ->execute([$d['contact_id'], $d['debt_type'], $d['amount'], $d['description'], $d['reference_no'] ?: null, $d['loan_date'], $d['due_date'] ?: null, $id, $uid]);
            self::refreshStatus($id);
            return $id;
        }
        $db->prepare("INSERT INTO debts (user_id, business_id, contact_id, debt_type, amount, description, reference_no, loan_date, due_date) VALUES (?,?,?,?,?,?,?,?,?)")
           ->execute([$uid, $_SESSION['business_id'] ?? null, $d['contact_id'], $d['debt_type'], $d['amount'], $d['description'], $d['reference_no'] ?: null, $d['loan_date'], $d['due_date'] ?: null]);
        return (int)$db->lastInsertId();
    }

    public static function delete(int $id, int $uid): bool
    {
        $s = Database::get()->prepare("DELETE FROM debts WHERE debt_id=? AND user_id=?");
        $s->execute([$id, $uid]);
        return $s->rowCount() > 0;
    }

    // Sets status from the real numbers: completed when outstanding <= 0.
    public static function refreshStatus(int $debtId): void
    {
        Database::get()->prepare("UPDATE debts d
            LEFT JOIN " . self::OUT . " r ON r.debt_id = d.debt_id
            SET d.status = IF(d.amount - COALESCE(r.paid,0) <= 0, 'completed', 'active')
            WHERE d.debt_id = ?")->execute([$debtId]);
    }

    public static function setToken(int $id, int $uid, bool $on): ?string
    {
        $token = $on ? bin2hex(random_bytes(16)) : null;
        $s = Database::get()->prepare("UPDATE debts SET share_token=? WHERE debt_id=? AND user_id=?");
        $s->execute([$token, $id, $uid]);
        return $token;
    }

    // Dashboard numbers.
    public static function totals(int $uid): array
    {
        [$sc, $sp] = scope('d');
        $s = Database::get()->prepare("SELECT
          COALESCE(SUM(CASE WHEN d.debt_type='lent' AND d.status='active' THEN d.amount-COALESCE(r.paid,0) END),0) AS receivable,
          COALESCE(SUM(CASE WHEN d.debt_type='borrowed' AND d.status='active' THEN d.amount-COALESCE(r.paid,0) END),0) AS payable,
          COALESCE(SUM(CASE WHEN d.status='active' AND d.due_date < CURDATE() THEN d.amount-COALESCE(r.paid,0) END),0) AS overdue_amount,
          COALESCE(SUM(d.status='active'),0) AS active_count,
          COALESCE(SUM(d.status='completed'),0) AS completed_count,
          COALESCE(SUM(d.status='active' AND d.due_date < CURDATE()),0) AS overdue_count
          " . self::FROM . " WHERE d.user_id=? AND $sc");
        $s->execute([$uid, ...$sp]);
        return $s->fetch();
    }

    // Aging report: overdue money grouped by how late it is.
    public static function aging(int $uid): array
    {
        [$sc, $sp] = scope('d');
        $s = Database::get()->prepare("SELECT
          COALESCE(SUM(CASE WHEN DATEDIFF(CURDATE(),d.due_date) BETWEEN 1 AND 30 THEN d.amount-COALESCE(r.paid,0) END),0) AS b1,
          COALESCE(SUM(CASE WHEN DATEDIFF(CURDATE(),d.due_date) BETWEEN 31 AND 60 THEN d.amount-COALESCE(r.paid,0) END),0) AS b2,
          COALESCE(SUM(CASE WHEN DATEDIFF(CURDATE(),d.due_date) > 60 THEN d.amount-COALESCE(r.paid,0) END),0) AS b3
          " . self::FROM . " WHERE d.user_id=? AND $sc AND d.status='active' AND d.due_date < CURDATE()");
        $s->execute([$uid, ...$sp]);
        return $s->fetch();
    }

    // For Chart.js: total lent vs borrowed per month, last 6 months.
    public static function monthly(int $uid): array
    {
        [$sc, $sp] = scope('d');
        $s = Database::get()->prepare("SELECT DATE_FORMAT(d.loan_date,'%Y-%m') AS m, d.debt_type, SUM(d.amount) AS total
          FROM debts d WHERE d.user_id=? AND $sc AND d.loan_date >= (CURDATE() - INTERVAL 6 MONTH)
          GROUP BY m, d.debt_type ORDER BY m");
        $s->execute([$uid, ...$sp]);
        return $s->fetchAll();
    }

    // Everything in the current scope, for CSV export.
    public static function exportRows(int $uid): array
    {
        [$sc, $sp] = scope('d');
        $s = Database::get()->prepare("SELECT d.debt_id, c.name AS contact, d.debt_type, d.description, d.amount,
              COALESCE(r.paid,0) AS paid, d.amount-COALESCE(r.paid,0) AS outstanding, d.loan_date, d.due_date, d.status
              " . self::FROM . " WHERE d.user_id=? AND $sc ORDER BY d.loan_date DESC");
        $s->execute([$uid, ...$sp]);
        return $s->fetchAll();
    }
}