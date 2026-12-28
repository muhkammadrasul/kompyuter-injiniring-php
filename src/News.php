<?php
declare(strict_types=1);

namespace App;

final class News extends Model
{
    public const CATEGORIES = ['yangilik' => 'Yangilik', 'tadbir' => 'Tadbir', 'elon' => 'E’lon'];

    /** Qidiruv + kategoriya + sahifalash. Ommaviy qismda faqat e'lon qilinganlar. */
    public function paginate(string $q = '', string $cat = '', int $page = 1, int $per = 6, bool $onlyPublished = true): array
    {
        $where = [];
        $p = [];
        if ($onlyPublished) {
            $where[] = 'is_published = 1 AND published_at <= CURDATE()';
        }
        if ($q !== '') {
            $where[] = '(title LIKE :q1 OR summary LIKE :q2 OR body LIKE :q3)';
            $like = self::like($q);
            $p[':q1'] = $like;
            $p[':q2'] = $like;
            $p[':q3'] = $like;
        }
        if ($cat !== '' && isset(self::CATEGORIES[$cat])) {
            $where[] = 'category = :cat';
            $p[':cat'] = $cat;
        }
        $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $per = min(max(1, $per), 100);

        $total = (int)$this->run("SELECT COUNT(*) FROM news $w", $p)->fetchColumn();
        $page = min(max(1, $page), max(1, (int)ceil($total / $per))); // oxirgidan katta sahifa bo‘sh qaytmasin
        $p[':lim'] = $per;
        $p[':off'] = ($page - 1) * $per;
        $items = $this->run(
            "SELECT id, title, summary, category, image, published_at, is_published
               FROM news $w ORDER BY published_at DESC, id DESC LIMIT :lim OFFSET :off",
            $p
        )->fetchAll();

        return self::pageMeta($items, $total, $page, $per);
    }

    public function find(int $id, bool $onlyPublished = true): ?array
    {
        $extra = $onlyPublished ? ' AND is_published = 1 AND published_at <= CURDATE()' : '';
        $row = $this->run("SELECT * FROM news WHERE id = :id$extra", [':id' => $id])->fetch();
        return $row ?: null;
    }

    public function latest(int $limit = 3, int $exceptId = 0): array
    {
        return $this->run(
            'SELECT id, title, summary, category, image, published_at FROM news
              WHERE is_published = 1 AND published_at <= CURDATE() AND id <> :ex
              ORDER BY published_at DESC, id DESC LIMIT :lim',
            [':ex' => $exceptId, ':lim' => $limit]
        )->fetchAll();
    }

    public function create(array $d): int
    {
        $this->run(
            'INSERT INTO news (title, summary, body, category, image, published_at, is_published)
             VALUES (:title, :summary, :body, :category, :image, :published_at, :is_published)',
            $this->bind($d)
        );
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $p = $this->bind($d);
        $p[':id'] = $id;
        $this->run(
            'UPDATE news SET title=:title, summary=:summary, body=:body, category=:category,
                    image=:image, published_at=:published_at, is_published=:is_published WHERE id=:id',
            $p
        );
    }

    /** @return bool false — bunday yozuv yo'q */
    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM news WHERE id = :id', [':id' => $id])->rowCount() > 0;
    }

    public function count(): int
    {
        return (int)$this->run('SELECT COUNT(*) FROM news')->fetchColumn();
    }

    private function bind(array $d): array
    {
        return [
            ':title'        => $d['title'],
            ':summary'      => $d['summary'],
            ':body'         => $d['body'],
            ':category'     => $d['category'],
            ':image'        => $d['image'] ?: null,
            ':published_at' => $d['published_at'],
            ':is_published' => (int)$d['is_published'],
        ];
    }
}
