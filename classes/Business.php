<?php
class Business
{
    public static function forUser(int $uid): array
    {
        $s = Database::get()->prepare("SELECT * FROM businesses WHERE user_id=? ORDER BY business_name");
        $s->execute([$uid]);
        return $s->fetchAll();
    }

    public static function create(int $uid, string $name, ?string $phone): void
    {
        Database::get()->prepare("INSERT INTO businesses (user_id, business_name, phone) VALUES (?,?,?)")
            ->execute([$uid, $name, $phone ?: null]);
    }

    public static function owns(int $uid, int $bid): bool
    {
        $s = Database::get()->prepare("SELECT 1 FROM businesses WHERE business_id=? AND user_id=?");
        $s->execute([$bid, $uid]);
        return (bool)$s->fetchColumn();
    }
}