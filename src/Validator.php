<?php
declare(strict_types=1);

namespace App;

/** Server tomonidagi tekshiruv (validatsiya). Xabarlar o'zbek tilida. */
final class Validator
{
    private array $errors = [];

    public function __construct(private array $data)
    {
    }

    public function value(string $field): string
    {
        $v = $this->data[$field] ?? '';
        return is_string($v) ? trim($v) : '';
    }

    public function required(string $field, string $label): self
    {
        if ($this->value($field) === '') {
            $this->fail($field, "$label kiritilishi shart.");
        }
        return $this;
    }

    public function min(string $field, string $label, int $n): self
    {
        $v = $this->value($field);
        if ($v !== '' && mb_strlen($v) < $n) {
            $this->fail($field, "$label kamida $n ta belgidan iborat bo‘lsin.");
        }
        return $this;
    }

    public function max(string $field, string $label, int $n): self
    {
        if (mb_strlen($this->value($field)) > $n) {
            $this->fail($field, "$label $n ta belgidan oshmasin.");
        }
        return $this;
    }

    public function email(string $field, string $label): self
    {
        $v = $this->value($field);
        if ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
            $this->fail($field, "$label noto‘g‘ri formatda.");
        }
        return $this;
    }

    public function phone(string $field, string $label): self
    {
        $v = $this->value($field);
        // kamida 7, ko'pi bilan 15 ta raqam; qavslar juft, ichma-ich emas va ichida raqam bor
        $ok = preg_match('/^\+?[0-9\s\-()]{7,20}$/', $v)
            && preg_match('/^[^()]*(\([0-9]+\)[^()]*)*$/', $v)
            && ($digits = strlen(preg_replace('/\D/', '', $v))) >= 7 && $digits <= 15;
        if ($v !== '' && !$ok) {
            $this->fail($field, "$label noto‘g‘ri formatda (masalan: +998 90 123 45 67).");
        }
        return $this;
    }

    public function url(string $field, string $label): self
    {
        $v = $this->value($field);
        $external = filter_var($v, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $v);
        // ichki sahifa: faqat shu papkadagi *.php (sxema, "//" va "../" o'tmaydi)
        $internal = preg_match('/^[a-z0-9_-]+\.php(\?[a-z0-9_=&%.-]*)?(#[a-z0-9_-]*)?$/iD', $v);
        if ($v !== '' && !$external && !$internal) {
            $this->fail($field, "$label http(s):// bilan boshlanuvchi manzil yoki ichki sahifa (masalan: oquv.php) bo‘lsin.");
        }
        return $this;
    }

    public function in(string $field, string $label, array $allowed): self
    {
        if (!in_array($this->value($field), $allowed, true)) {
            $this->fail($field, "$label qiymati noto‘g‘ri.");
        }
        return $this;
    }

    public function intRange(string $field, string $label, int $min, int $max): self
    {
        $v = $this->value($field);
        if ($v === '' || !preg_match('/^-?\d+$/', $v) || (int)$v < $min || (int)$v > $max) {
            $this->fail($field, "$label $min dan $max gacha butun son bo‘lsin.");
        }
        return $this;
    }

    public function date(string $field, string $label): self
    {
        $v = $this->value($field);
        $d = \DateTime::createFromFormat('Y-m-d', $v);
        if (!$d || $d->format('Y-m-d') !== $v) {
            $this->fail($field, "$label sanasi noto‘g‘ri (YYYY-OO-KK).");
        }
        return $this;
    }

    public function fail(string $field, string $message): void
    {
        $this->errors[$field] ??= $message; // har maydon uchun birinchi xato saqlanadi
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
