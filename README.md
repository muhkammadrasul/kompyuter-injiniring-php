# Kompyuter injiniringi yo‘nalishi veb-sayti

Qo‘qon universiteti Andijon filiali **Kompyuter injiniringi** yo‘nalishi uchun dinamik veb-sayt.
**Texnologiyalar:** PHP 8 (OOP, PDO), MySQL/MariaDB, HTML, CSS, JavaScript (AJAX).

> **Muhim:** sayt endi PHP va MySQL talab qiladi. GitHub Pages faqat statik (HTML/CSS/JS) fayllarni
> ko‘rsatadi, shuning uchun saytni PHP qo‘llab-quvvatlaydigan hostingda yoki lokal serverda (XAMPP/Laragon) ishga tushiring.

## Imkoniyatlar

| Bo‘lim | Nima qiladi |
| --- | --- |
| **O‘quv jarayoni** (`oquv.php`) | Semestrlar bo‘yicha fanlar, soat (ma’ruza/amaliy/mustaqil), kredit; semestr tablari, qidiruv, **CSV yuklab olish**, **PDF/chop etish** |
| **Aloqa** (`aloqa.php`) | Aloqa ma’lumotlari bazadan; **murojaat formasi** (klient + server validatsiyasi, AJAX, spamdan himoya) |
| **Yangiliklar** (`yangiliklar.php`, `yangilik.php`) | Bazadan yuklanadi, jonli qidiruv, kategoriya filtri, sahifalash, **batafsil sahifa** |
| **Foydali resurslar** (`resurslar.php`) | Tashqi havolalar va **yuklab olinadigan fayllar** (yuklashlar hisoblanadi) |
| **Admin panel** (`admin/`) | Yangiliklar, o‘quv reja, resurslar uchun to‘liq **CRUD**; murojaatlarni ko‘rish/holat/o‘chirish; aloqa sozlamalari |

## Papka tuzilmasi

```
├── index.php, yonalish.php, oquv.php, texnologiyalar.php, kasb.php,
│   yangiliklar.php, yangilik.php, resurslar.php, aloqa.php, download.php
├── api/            news.php (JSON qidiruv), contact.php (forma AJAX)
├── admin/          login, logout, index, news, subjects, resources, messages, settings
├── src/            OOP klasslar: Database, Model, News, Inquiry, Resource, Subject, Setting,
│                   Auth, Csrf, Validator, Uploader, ContactForm, Config
├── inc/            bootstrap.php, header.php, footer.php, admin_header/footer.php
├── config/         config.php (+ config.local.example.php)
├── database/       schema.sql, seed.sql, create_admin.php
├── uploads/        yuklangan rasmlar (kod bajarilishi taqiqlangan)
└── style.css, script.js
```

## Ishga tushirish

### 1. Bazani yaratish
```bash
mysql -u root -p < database/schema.sql
mysql -u root -p kompyuter_injiniring < database/seed.sql
```
(phpMyAdmin orqali ham `schema.sql`, so‘ng `seed.sql` ni import qilish mumkin.)

### 2. Ulanish sozlamalari
`config/config.local.example.php` faylini `config/config.local.php` deb nusxalang va baza login/parolini yozing.
Bu fayl `.gitignore` da — GitHub'ga **yuklanmaydi**.

### 3. Administrator yaratish
Parol kodda saqlanmaydi, buyruq satrida so‘raladi (kamida 10 belgi, `password_hash` bilan saqlanadi):
```bash
php database/create_admin.php admin "To'liq Ism" admin
php database/create_admin.php muharrir "Muharrir Ismi" editor   # ixtiyoriy
```

### 4. Serverni ishga tushirish
```bash
php -S localhost:8000
```
Sayt: <http://localhost:8000> · Admin panel: <http://localhost:8000/admin/login.php>

> Fayl yuklash uchun `php.ini` da `upload_max_filesize` va `post_max_size` kamida 20M bo‘lsin;
> `uploads/` papkasi serverga yozish uchun ruxsatli bo‘lsin.
>
> Resurs fayllari veb-ildizdan tashqaridagi `kompyuter_storage/` papkasida saqlanadi (XAMPP da `C:\xampp\kompyuter_storage`)
> va faqat `download.php` orqali beriladi. Boshqa joy kerak bo‘lsa, `STORAGE_DIR` muhit o‘zgaruvchisini bering.

## Rollar va ruxsatlar

| Rol | Yangiliklar / O‘quv reja / Resurslar | Murojaatlar va Sozlamalar |
| --- | :---: | :---: |
| `admin` | ✅ | ✅ |
| `editor` | ✅ | ❌ (403) |

## Xavfsizlik

- **SQL in’ektsiya:** barcha so‘rovlar PDO tayyorlangan (prepared) so‘rovlar, `LIKE` belgilari ekranlangan.
- **XSS:** barcha chiqishlar `htmlspecialchars` (`e()`) orqali; JS da `textContent` ishlatiladi.
- **CSRF:** har bir POST (shu jumladan chiqish va AJAX) tokenni tekshiradi.
- **Parollar:** `password_hash` / `password_verify`; kirishda sessiya almashtiriladi; 15 daqiqada 5 xato urinishdan so‘ng bloklanadi.
- **Spam:** honeypot maydoni va bitta IP uchun soatiga 5 murojaat limiti.
- **Fayl yuklash:** MIME `finfo` bilan tekshiriladi, nomi tasodifiy, `uploads/` da PHP bajarilishi taqiqlangan, hajm cheklangan.
- **Server validatsiyasi:** `Validator` klassi (klient tomondagi tekshiruv faqat qulaylik uchun).

## Ma’lumotlar haqida eslatma

`seed.sql` dagi **o‘quv reja (fanlar, soat, kredit)** va **aloqa ma’lumotlari (telefon, pochta)** — *namunaviy*.
Rasmiy o‘quv reja va haqiqiy aloqa ma’lumotlarini admin paneldan (“O‘quv reja”, “Sozlamalar”) kiriting.
