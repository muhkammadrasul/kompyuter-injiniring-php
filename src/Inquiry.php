<?php
declare(strict_types=1);

namespace App;

/** Aloqa formasi orqali kelgan murojaatlar. */
final class Inquiry extends Model
{
    public const STATUSES = ['new' => 'Yangi', 'read' => 'O‘qilgan', 'answered' => 'Javob berilgan'];

    public function create(array $d, string $ip): int
    {
        $this->run(
            'INSERT INTO inquiries (full_name, email, phone, subject, message, ip)
             VALUES (:n, :e, :p, :s, :m, :ip)',
            [
                ':n' => $d['full_name'], ':e' => $d['email'], ':p' => $d['phone'] ?: null,
                ':s' => $d['subject'], ':m' => $d['message'], ':ip' => $ip,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    /** Spamdan himoya: bitta IP soatiga qancha murojaat yuborgan. */
    public function recentFromIp(string $ip): int
    {
        return (int)$this->run(
            'SELECT COUNT(*) FROM inquiries WHERE ip = :ip AND created_at > (NOW() - INTERVAL 1 HOUR)',
            [':ip' => $ip]
        )->fetchColumn();
    }

    public function paginate(string $q = '', string $status = '', int $page = 1, int $per = 15): array
    {
        $where = [];
        $p = [];
        if ($q !== '') {
            $where[] = '(full_name LIKE :q1 OR email LIKE :q2 OR subject LIKE :q3 OR message LIKE :q4)';
            $like = self::like($q);
            $p[':q1'] = $p[':q2'] = $p[':q3'] = $p[':q4'] = $like;
        }
        if (isset(self::STATUSES[$status])) {
            $where[] = 'status = :st';
            $p[':st'] = $status;
        }
        $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $page = max(1, $page);
        $total = (int)$this->run("SELECT COUNT(*) FROM inquiries $w", $p)->fetchColumn();
        $p[':lim'] = $per;
        $p[':off'] = ($page - 1) * $per;
        $items = $this->run(
            "SELECT id, full_name, email, subject, status, created_at FROM inquiries $w
              ORDER BY created_at DESC, id DESC LIMIT :lim OFFSET :off",
            $p
        )->fetchAll();
        return self::pageMeta($items, $total, $page, $per);
    }

    public function find(int $id): ?array
    {
        return $this->run('SELECT * FROM inquiries WHERE id = :id', [':id' => $id])->fetch() ?: null;
    }

    public function setStatus(int $id, string $status): void
    {
        if (!isset(self::STATUSES[$status])) {
            throw new \InvalidArgumentException('Noto‘g‘ri holat');
        }
        $this->run('UPDATE inquiries SET status = :s WHERE id = :id', [':s' => $status, ':id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM inquiries WHERE id = :id', [':id' => $id]);
    }

    public function countByStatus(): array
    {
        $out = ['new' => 0, 'read' => 0, 'answered' => 0];
        foreach ($this->run('SELECT status, COUNT(*) c FROM inquiries GROUP BY status')->fetchAll() as $r) {
            $out[$r['status']] = (int)$r['c'];
        }
        return $out;
    }
}
