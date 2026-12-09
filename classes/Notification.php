<?php
class Notification
{
    // No cron job on XAMPP, so we generate reminders when the user opens the dashboard.
    public static function generate(int $uid): void
    {
        $db = Database::get();
        $s = $db->prepare("SELECT d.debt_id, d.debt_type, d.due_date, c.name, d.amount - COALESCE(r.paid,0) AS outstanding,
              DATEDIFF(d.due_date, CURDATE()) AS days_left
            FROM debts d JOIN contacts c ON c.contact_id = d.contact_id
            LEFT JOIN (SELECT debt_id, SUM(amount) paid FROM repayments WHERE status='valid' GROUP BY debt_id) r ON r.debt_id = d.debt_id
            WHERE d.user_id=? AND d.status='active' AND d.due_date IS NOT NULL AND d.due_date <= CURDATE() + INTERVAL 3 DAY");
        $s->execute([$uid]);
        foreach ($s->fetchAll() as $d) {
            $type = $d['days_left'] < 0 ? 'overdue' : 'upcoming';
            $dup = $db->prepare("SELECT 1 FROM notifications WHERE debt_id=? AND notification_type=? AND DATE(created_at)=CURDATE()");
            $dup->execute([$d['debt_id'], $type]);
            if ($dup->fetchColumn()) continue; // already told them today
            $who = $d['debt_type'] === 'lent' ? "{$d['name']} owes you" : "You owe {$d['name']}";
            $title = $type === 'overdue' ? 'Overdue payment' : 'Payment due soon';
            $msg = "$who " . money($d['outstanding']) . " (due {$d['due_date']}).";
            $db->prepare("INSERT INTO notifications (user_id, debt_id, title, message, notification_type) VALUES (?,?,?,?,?)")
               ->execute([$uid, $d['debt_id'], $title, $msg, $type]);
        }
    }

    public static function paginate(int $uid, int $page, int $per = PER_PAGE): array
    {
        $db = Database::get();
        $c = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=?"); $c->execute([$uid]);
        $off = ($page - 1) * $per;
        $s = $db->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT " . (int)$per . " OFFSET " . (int)$off);
        $s->execute([$uid]);
        return [$s->fetchAll(), (int)$c->fetchColumn()];
    }

    public static function markAllRead(int $uid): void
    {
        Database::get()->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$uid]);
    }
}