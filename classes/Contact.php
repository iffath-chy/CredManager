<?php
class Contact
{
    private const OUT = "(SELECT debt_id, SUM(amount) paid FROM repayments WHERE status='valid' GROUP BY debt_id)";

    // List with search, pagination and NET balance (positive = they owe you).
    public static function paginate(int $uid, string $q, int $page, int $per = PER_PAGE): array
    {
        [$sc, $sp] = scope('c');
        $where = "c.user_id = ? AND $sc"; $p = [$uid, ...$sp];
        if ($q !== '') { $where .= " AND (c.name LIKE ? OR c.phone LIKE ?)"; $p[] = "%$q%"; $p[] = "%$q%"; }
        $db = Database::get();
        $cnt = $db->prepare("SELECT COUNT(*) FROM contacts c WHERE $where"); $cnt->execute($p);
        $total = (int)$cnt->fetchColumn();
        $off = ($page - 1) * $per;
        $st = $db->prepare("SELECT c.*,
              COALESCE(SUM(CASE d.debt_type
                  WHEN 'lent' THEN d.amount - COALESCE(r.paid,0)
                  WHEN 'borrowed' THEN -(d.amount - COALESCE(r.paid,0)) END),0) AS net
            FROM contacts c
            LEFT JOIN debts d ON d.contact_id = c.contact_id AND d.status = 'active'
            LEFT JOIN " . self::OUT . " r ON r.debt_id = d.debt_id
            WHERE $where GROUP BY c.contact_id ORDER BY c.name LIMIT " . (int)$per . " OFFSET " . (int)$off);
        $st->execute($p);
        return [$st->fetchAll(), $total];
    }

    public static function options(int $uid): array
    {
        [$sc, $sp] = scope('c');
        $s = Database::get()->prepare("SELECT contact_id, name FROM contacts c WHERE c.user_id=? AND $sc ORDER BY name");
        $s->execute([$uid, ...$sp]);
        return $s->fetchAll();
    }

    public static function find(int $id, int $uid): ?array
    {
        $s = Database::get()->prepare("SELECT * FROM contacts WHERE contact_id=? AND user_id=?"); // ownership check
        $s->execute([$id, $uid]);
        return $s->fetch() ?: null;
    }

    public static function save(int $uid, ?int $id, array $d): void
    {
        $db = Database::get();
        if ($id) {
            $db->prepare("UPDATE contacts SET name=?, contact_type=?, phone=?, email=?, address=?, notes=? WHERE contact_id=? AND user_id=?")
               ->execute([$d['name'], $d['contact_type'], $d['phone'] ?: null, $d['email'] ?: null, $d['address'] ?: null, $d['notes'] ?: null, $id, $uid]);
        } else {
            $db->prepare("INSERT INTO contacts (user_id, business_id, name, contact_type, phone, email, address, notes) VALUES (?,?,?,?,?,?,?,?)")
               ->execute([$uid, $_SESSION['business_id'] ?? null, $d['name'], $d['contact_type'], $d['phone'] ?: null, $d['email'] ?: null, $d['address'] ?: null, $d['notes'] ?: null]);
        }
    }

    // Returns false if the contact still has debts (FK RESTRICT).
    public static function delete(int $id, int $uid): bool
    {
        try {
            $s = Database::get()->prepare("DELETE FROM contacts WHERE contact_id=? AND user_id=?");
            $s->execute([$id, $uid]);
            return $s->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}