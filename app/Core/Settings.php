<?php

declare(strict_types=1);

namespace App\Core;

final class Settings
{
    public static function get(string $key, string $default = ''): string
    {
        $stmt = Database::connection()->prepare('SELECT `value` FROM settings WHERE `key` = :key');
        $stmt->execute(['key' => $key]);
        $row = $stmt->fetch();

        return $row ? (string) $row['value'] : $default;
    }

    public static function set(string $key, string $value): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO settings (`key`, `value`, updated_at) VALUES (:key, :value, :updated_at)
             ON DUPLICATE KEY UPDATE `value` = :value2, updated_at = :updated_at2'
        );
        $now = date('Y-m-d H:i:s');
        $stmt->execute([
            'key' => $key,
            'value' => $value,
            'updated_at' => $now,
            'value2' => $value,
            'updated_at2' => $now,
        ]);
    }

    public static function isWorkingHoursEnabled(): bool
    {
        return self::get('working_hours_enabled', '0') === '1';
    }

    public static function isWithinWorkingHours(): bool
    {
        if (!self::isWorkingHoursEnabled()) {
            return true;
        }

        $start = self::get('working_hours_start', '13:00');
        $end = self::get('working_hours_end', '23:59');
        $now = date('H:i');

        return $now >= $start && $now <= $end;
    }
}
