<?php
class User
{
    public static function create(string $name, string $email, string $pass, string $type): int
    {
        $db = Database::get();
        $db->prepare("INSERT INTO users (full_name, email, password, account_type) VALUES (?,?,?,?)")
           ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $type]);
        return (int)$db->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $s = Database::get()->prepare("SELECT * FROM users WHERE user_id = ?");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $s = Database::get()->prepare("SELECT * FROM users WHERE email = ?");
        $s->execute([$email]);
        return $s->fetch() ?: null;
    }

    // Login attempt limit: 5 failures per email in 15 minutes.
    public static function isLocked(string $email): bool
    {
        $s = Database::get()->prepare(
            "SELECT COUNT(*) FROM login_attempts WHERE email = ? AND attempted_at > (NOW() - INTERVAL 15 MINUTE)");
        $s->execute([$email]);
        return (int)$s->fetchColumn() >= 5;
    }

    public static function authenticate(string $email, string $pass): array
    {
        if (self::isLocked($email)) {
            return ['user' => null, 'error' => 'Too many failed attempts. Try again in 15 minutes.'];
        }
        $u = self::findByEmail($email);
        if ($u && !empty($u['password']) && password_verify($pass, $u['password'])) {
            Database::get()->prepare("DELETE FROM login_attempts WHERE email = ?")->execute([$email]);
            return ['user' => $u, 'error' => null];
        }
        Database::get()->prepare("INSERT INTO login_attempts (email, ip_address) VALUES (?,?)")
            ->execute([$email, $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0']);
        return ['user' => null, 'error' => 'Wrong email or password.'];
    }

    public static function updateProfile(int $id, string $name, string $email, string $type): void
    {
        Database::get()->prepare("UPDATE users SET full_name=?, email=?, account_type=? WHERE user_id=?")
            ->execute([$name, $email, $type, $id]);
    }

    public static function changePassword(int $id, string $current, string $new): bool
    {
        $u = self::find($id);
        if (!$u || empty($u['password']) || !password_verify($current, $u['password'])) return false;
        Database::get()->prepare("UPDATE users SET password=? WHERE user_id=?")
            ->execute([password_hash($new, PASSWORD_DEFAULT), $id]);
        return true;
    }

    public static function setTheme(int $id, string $theme): void
    {
        Database::get()->prepare("UPDATE users SET theme=? WHERE user_id=?")->execute([$theme, $id]);
    }

    public static function findByGoogleId(string $sub): ?array
    {
        $s = Database::get()->prepare("SELECT * FROM users WHERE google_id = ?");
        $s->execute([$sub]);
        return $s->fetch() ?: null;
    }

    public static function createFromGoogle(string $sub, string $name, string $email): int
    {
        $db = Database::get();
        $db->prepare("INSERT INTO users (full_name, email, google_id) VALUES (?,?,?)")
           ->execute([mb_substr($name, 0, 100), $email, $sub]);
        return (int)$db->lastInsertId();
    }

    // Links Google to an existing email account and removes its old password (see the note below).
    public static function linkGoogle(int $id, string $sub): void
    {
        Database::get()->prepare("UPDATE users SET google_id = ?, password = NULL WHERE user_id = ?")->execute([$sub, $id]);
    }
}