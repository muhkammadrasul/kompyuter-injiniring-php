<?php
declare(strict_types=1);

namespace App;

/** Foydali resurslar: tashqi havolalar va yuklab olinadigan fayllar. */
final class Resource extends Model
{
    public const TYPES = [
        'online'     => 'Onlayn manbalar',
        'material'   => 'O‘quv materiallari',
        'literature' => 'Qo‘shimcha adabiyotlar',
        'platform'   => 'Amaliy platformalar',
    ];

    /** @return array<string,array<int,array>> tur bo'yicha guruhlangan */
    public function grouped(string $q = ''): array
    {
        $out = array_fill_keys(array_keys(self::TYPES), []);
        $p = [];
        $w = 'WHERE is_active = 1';
        if ($q !== '') {
            $w .= ' AND (title LIKE :q1 OR description LIKE :q2)';
            $p[':q1'] = $p[':q2'] = self::like($q);
        }
        foreach ($this->run("SELECT * FROM resources $w ORDER BY sort_order, id", $p)->fetchAll() as $r) {
            $out[$r['type']][] = $r;
        }
        return $out;
    }

    public function all(string $type = ''): array
    {
        $p = [];
        $w = '';
        if (isset(self::TYPES[$type])) {
            $w = 'WHERE type = :t';
            $p[':t'] = $type;
        }
        return $this->run("SELECT * FROM resources $w ORDER BY type, sort_order, id", $p)->fetchAll();
    }

    public function find(int $id, bool $onlyActive = false): ?array
    {
        $extra = $onlyActive ? ' AND is_active = 1' : '';
        return $this->run("SELECT * FROM resources WHERE id = :id$extra", [':id' => $id])->fetch() ?: null;
    }

    public function create(array $d): int
    {
        $this->run(
            'INSERT INTO resources (type, title, description, url, file_path, file_name, file_size, sort_order, is_active)
             VALUES (:type, :title, :description, :url, :file_path, :file_name, :file_size, :sort_order, :is_active)',
            $this->bind($d)
        );
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $p = $this->bind($d);
        $p[':id'] = $id;
        $this->run(
            'UPDATE resources SET type=:type, title=:title, description=:description, url=:url,
                    file_path=:file_path, file_name=:file_name, file_size=:file_size,
                    sort_order=:sort_order, is_active=:is_active WHERE id=:id',
            $p
        );
    }

    /** @return bool false — bunday yozuv yo'q */
    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM resources WHERE id = :id', [':id' => $id])->rowCount() > 0;
    }

    public function incrementDownloads(int $id): void
    {
        $this->run('UPDATE resources SET downloads = downloads + 1 WHERE id = :id', [':id' => $id]);
    }

    public function count(): int
    {
        return (int)$this->run('SELECT COUNT(*) FROM resources')->fetchColumn();
    }

    private function bind(array $d): array
    {
        return [
            ':type'        => $d['type'],
            ':title'       => $d['title'],
            ':description' => $d['description'],
            ':url'         => $d['url'] ?: null,
            ':file_path'   => $d['file_path'] ?: null,
            ':file_name'   => $d['file_name'] ?: null,
            ':file_size'   => $d['file_size'] ?: null,
            ':sort_order'  => (int)$d['sort_order'],
            ':is_active'   => (int)$d['is_active'],
        ];
    }
}
