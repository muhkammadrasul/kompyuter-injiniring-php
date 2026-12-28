<?php
declare(strict_types=1);

namespace App;

/** O'quv reja: semestrlar bo'yicha fanlar, soat va kreditlar. */
final class Subject extends Model
{
    public const KINDS = ['majburiy' => 'Majburiy', 'tanlov' => 'Tanlov'];
    private const COLS = '*, (lecture_hours + practice_hours + self_hours) AS total_hours';

    /** @return array<int,array<int,array>> semestr => fanlar */
    public function bySemester(string $q = ''): array
    {
        $p = [];
        $w = '';
        if ($q !== '') {
            $w = 'WHERE name LIKE :q1 OR code LIKE :q2';
            $p[':q1'] = $p[':q2'] = self::like($q);
        }
        $out = [];
        foreach ($this->run('SELECT ' . self::COLS . " FROM subjects $w ORDER BY semester, sort_order, id", $p)->fetchAll() as $r) {
            $out[(int)$r['semester']][] = $r;
        }
        return $out;
    }

    public function all(int $semester = 0): array
    {
        $p = [];
        $w = '';
        if ($semester > 0) {
            $w = 'WHERE semester = :s';
            $p[':s'] = $semester;
        }
        return $this->run('SELECT ' . self::COLS . " FROM subjects $w ORDER BY semester, sort_order, id", $p)->fetchAll();
    }

    public function find(int $id): ?array
    {
        return $this->run('SELECT ' . self::COLS . ' FROM subjects WHERE id = :id', [':id' => $id])->fetch() ?: null;
    }

    public function create(array $d): int
    {
        $this->run(
            'INSERT INTO subjects (semester, code, name, kind, lecture_hours, practice_hours, self_hours, credits, sort_order)
             VALUES (:semester, :code, :name, :kind, :lecture_hours, :practice_hours, :self_hours, :credits, :sort_order)',
            $this->bind($d)
        );
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $p = $this->bind($d);
        $p[':id'] = $id;
        $this->run(
            'UPDATE subjects SET semester=:semester, code=:code, name=:name, kind=:kind,
                    lecture_hours=:lecture_hours, practice_hours=:practice_hours, self_hours=:self_hours,
                    credits=:credits, sort_order=:sort_order WHERE id=:id',
            $p
        );
    }

    /** @return bool false — bunday yozuv yo'q */
    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM subjects WHERE id = :id', [':id' => $id])->rowCount() > 0;
    }

    public function count(): int
    {
        return (int)$this->run('SELECT COUNT(*) FROM subjects')->fetchColumn();
    }

    private function bind(array $d): array
    {
        return [
            ':semester'       => (int)$d['semester'],
            ':code'           => $d['code'],
            ':name'           => $d['name'],
            ':kind'           => $d['kind'],
            ':lecture_hours'  => (int)$d['lecture_hours'],
            ':practice_hours' => (int)$d['practice_hours'],
            ':self_hours'     => (int)$d['self_hours'],
            ':credits'        => (int)$d['credits'],
            ':sort_order'     => (int)$d['sort_order'],
        ];
    }
}
