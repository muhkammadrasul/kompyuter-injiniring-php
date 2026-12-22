<?php
declare(strict_types=1);

namespace App;

/** Sayt sozlamalari (aloqa ma'lumotlari): kalit => qiymat. */
final class Setting extends Model
{
    /** Admin panelda tahrirlanadigan kalitlar va ularning nomlari. */
    public const FIELDS = [
        'address'    => 'Manzil',
        'phone'      => 'Telefon',
        'email'      => 'Elektron pochta',
        'work_hours' => 'Ish vaqti',
    ];

    public function all(): array
    {
        $out = array_fill_keys(array_keys(self::FIELDS), '');
        foreach ($this->run('SELECT `key`, `value` FROM settings')->fetchAll() as $r) {
            $out[$r['key']] = $r['value'];
        }
        return $out;
    }

    public function save(array $values): void
    {
        foreach (self::FIELDS as $key => $_) {
            $this->run(
                'INSERT INTO settings (`key`, `value`) VALUES (:k, :v)
                 ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)',
                [':k' => $key, ':v' => (string)($values[$key] ?? '')]
            );
        }
    }
}
