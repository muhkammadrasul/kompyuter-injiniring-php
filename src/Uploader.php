<?php
declare(strict_types=1);

namespace App;

/** Xavfsiz fayl yuklash: MIME (finfo), hajm va kengaytma tekshiriladi; fayl nomi tasodifiy. */
final class Uploader
{
    /**
     * @param array  $file   $_FILES elementi
     * @param string $kind   'image' | 'file'
     * @param string $subdir 'news' | 'resources'
     * @return array{path:string,name:string,size:int}|null  yuklanmagan bo'lsa null
     * @throws \RuntimeException foydalanuvchiga ko'rsatiladigan xato matni bilan
     */
    public static function save(array $file, string $kind, string $subdir): ?array
    {
        $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($err === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
            throw new \RuntimeException('Fayl hajmi server ruxsat etgan chegaradan katta.');
        }
        if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new \RuntimeException('Faylni yuklashda xatolik yuz berdi.');
        }

        $limit = (int)Config::get($kind === 'image' ? 'upload.max_image' : 'upload.max_file');
        if ($file['size'] > $limit) {
            throw new \RuntimeException('Fayl hajmi ' . fmt_bytes($limit) . ' dan oshmasligi kerak.');
        }

        $allowed = Config::get($kind === 'image' ? 'upload.image_types' : 'upload.file_types');
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            throw new \RuntimeException('Bu turdagi fayl ruxsat etilmagan.');
        }
        if ($kind === 'image' && @getimagesize($file['tmp_name']) === false) {
            throw new \RuntimeException('Rasm fayli yaroqsiz.');
        }

        $dir = Config::get('upload.dir') . DIRECTORY_SEPARATOR . $subdir;
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new \RuntimeException('Yuklash papkasini yaratib bo‘lmadi.');
        }
        $stored = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . DIRECTORY_SEPARATOR . $stored)) {
            throw new \RuntimeException('Faylni saqlab bo‘lmadi.');
        }

        $clean = preg_replace('/[^\p{L}\p{N}\s._-]/u', '', basename((string)$file['name'])) ?: 'fayl.' . $allowed[$mime];
        return ['path' => $subdir . '/' . $stored, 'name' => mb_substr($clean, 0, 160), 'size' => (int)$file['size']];
    }

    /** Yuklangan faylni o'chiradi (faqat uploads/ ichida). */
    public static function remove(?string $relative): void
    {
        if (!$relative || !preg_match('#^(news|resources)/[a-f0-9]{32}\.[a-z0-9]{2,4}$#', $relative)) {
            return;
        }
        $full = Config::get('upload.dir') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
