<?php
declare(strict_types=1);

namespace App;

use PDO;
use PDOStatement;

/** Barcha modellar uchun umumiy asos: faqat tayyorlangan so'rovlar (prepared statements). */
abstract class Model
{
    protected PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::pdo();
    }

    protected function run(string $sql, array $params = []): PDOStatement
    {
        $st = $this->db->prepare($sql);
        foreach ($params as $name => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : (is_null($value) ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $st->bindValue($name, $value, $type);
        }
        $st->execute();
        return $st;
    }

    /** LIKE uchun maxsus belgilarni (% _ \) ekranlaydi. */
    protected static function like(string $q): string
    {
        return '%' . addcslashes($q, '%_\\') . '%';
    }

    protected static function pageMeta(array $items, int $total, int $page, int $per): array
    {
        return [
            'items' => $items,
            'total' => $total,
            'pages' => max(1, (int)ceil($total / $per)),
            'page'  => $page,
            'per'   => $per,
        ];
    }
}
