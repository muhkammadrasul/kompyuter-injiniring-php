-- Boshlang'ich ma'lumotlar (qayta import qilinsa dublikat qo'shilmaydi). schema.sql dan keyin ishga tushiring:
--   mysql -u root -p kompyuter_injiniring < database/seed.sql
--
-- DIQQAT: o'quv reja (fanlar, soat, kredit) va aloqa ma'lumotlari NAMUNAVIY.
-- Rasmiy o'quv reja va haqiqiy aloqa ma'lumotlarini admin paneldan kiriting/tahrirlang.

USE kompyuter_injiniring;
SET NAMES utf8mb4;

-- ---------- Sozlamalar (aloqa) ----------
INSERT INTO settings (`key`, `value`) VALUES
  ('address',    'Andijon viloyati, Andijon shahri'),
  ('phone',      '+998 (74) 000-00-00'),
  ('email',      'info@example.uz'),
  ('work_hours', 'Dushanba–Juma, 09:00–18:00')
ON DUPLICATE KEY UPDATE `key` = `key`; -- admin o‘zgartirgan qiymat saqlanadi

-- ---------- Yangiliklar ----------
INSERT INTO news (id, title, summary, body, category, published_at, is_published) VALUES
(1, 'Yo‘nalish veb-sayti yangilandi',
 'Saytda o‘quv reja, yangiliklar, murojaat formasi va resurslar bo‘limi to‘liq ishga tushirildi.',
 'Kompyuter injiniringi yo‘nalishi veb-sayti yangi imkoniyatlar bilan to‘ldirildi.\n\nEndi o‘quv rejani semestrlar bo‘yicha ko‘rish, jadvalni CSV ko‘rinishida yuklab olish yoki chop etish mumkin. Yangiliklar bo‘limida qidiruv va kategoriya bo‘yicha saralash ishlaydi.\n\nAloqa sahifasi orqali savol va takliflaringizni yuborishingiz mumkin — murojaatlar administratorga yetib boradi.',
 'yangilik', '2026-12-01', 1),
(2, 'Murojaatlar onlayn qabul qilinmoqda',
 'Abituriyentlar va talabalar savollarini aloqa sahifasidagi forma orqali yuborishi mumkin.',
 'Yo‘nalish bo‘yicha savollaringiz bormi? Aloqa sahifasidagi formani to‘ldiring: ismingiz, elektron pochtangiz va savolingizni yozing.\n\nMurojaatlar administrator panelida ko‘rib chiqiladi. Spamdan himoya qilish uchun bir qurilmadan soatiga cheklangan miqdorda murojaat yuborish mumkin.',
 'elon', '2026-12-10', 1),
(3, 'Foydali resurslar bo‘limi kengaytirildi',
 'Dasturlashni o‘rganish uchun ochiq kitoblar, amaliy platformalar va yuklab olinadigan materiallar qo‘shildi.',
 'Foydali resurslar sahifasida endi to‘rt xil bo‘lim mavjud: onlayn manbalar, o‘quv materiallari, qo‘shimcha adabiyotlar va amaliy platformalar.\n\nBa’zi materiallarni to‘g‘ridan-to‘g‘ri yuklab olish mumkin. Yangi resurslar admin panel orqali qo‘shib boriladi.',
 'yangilik', '2026-12-18', 1)
ON DUPLICATE KEY UPDATE id = id;

-- ---------- Resurslar ----------
INSERT INTO resources (id, type, title, description, url, sort_order) VALUES
(1, 'online',     'Python rasmiy hujjatlari',  'Python tilini o‘rganish uchun rasmiy qo‘llanma.',        'https://docs.python.org/3/', 1),
(2, 'online',     'MDN Web Docs',              'Veb-texnologiyalar bo‘yicha to‘liq ma’lumotnoma.',        'https://developer.mozilla.org/', 2),
(3, 'online',     'CS50',                      'Kompyuter fanlari asoslari bo‘yicha ochiq kurs.',         'https://cs50.harvard.edu/x/', 3),
(4, 'online',     'Git hujjatlari',            'Versiyalarni boshqarish bo‘yicha qo‘llanma.',             'https://git-scm.com/doc', 4),
(5, 'literature', 'Pro Git (kitob)',           'Git bo‘yicha bepul ochiq kitob (Scott Chacon, Ben Straub).', 'https://git-scm.com/book', 1),
(6, 'literature', 'Think Python',              'Python dasturlash asoslari — bepul o‘quv kitobi.',        'https://greenteapress.com/wp/think-python-2e/', 2),
(7, 'literature', 'Eloquent JavaScript',       'JavaScript tilini o‘rganish uchun ochiq kitob.',          'https://eloquentjavascript.net/', 3),
(8, 'platform',   'LeetCode',                  'Algoritmik masalalar bilan amaliy mashq qilish.',         'https://leetcode.com/', 1),
(9, 'platform',   'Codeforces',                'Dasturlash musobaqalari va masalalar to‘plami.',          'https://codeforces.com/', 2),
(10, 'platform',   'freeCodeCamp',              'Veb-dasturlash bo‘yicha bepul interaktiv kurslar.',       'https://www.freecodecamp.org/', 3),
(11, 'material',   'O‘quv reja (onlayn jadval)', 'Semestrlar bo‘yicha fanlar, soatlar va kreditlar — O‘quv jarayoni sahifasida.', 'oquv.php', 1)
ON DUPLICATE KEY UPDATE id = id;

-- ---------- O'quv reja (NAMUNAVIY) ----------
INSERT INTO subjects (id, semester, code, name, kind, lecture_hours, practice_hours, self_hours, credits, sort_order) VALUES
(1, 1,'KI-101','Oliy matematika I','majburiy',30,30,60,4,1),
(2, 1,'KI-102','Fizika','majburiy',30,30,60,4,2),
(3, 1,'KI-103','Dasturlash asoslari (C++)','majburiy',30,45,75,5,3),
(4, 1,'KI-104','Axborot texnologiyalari','majburiy',15,30,45,3,4),
(5, 1,'KI-105','Ingliz tili I','majburiy',0,60,60,4,5),
(6, 1,'KI-106','O‘zbekiston tarixi','majburiy',30,15,45,3,6),
(7, 2,'KI-201','Oliy matematika II','majburiy',30,30,60,4,1),
(8, 2,'KI-202','Diskret matematika','majburiy',30,30,60,4,2),
(9, 2,'KI-203','Obyektga yo‘naltirilgan dasturlash','majburiy',30,45,75,5,3),
(10, 2,'KI-204','Raqamli mantiq asoslari','majburiy',30,30,60,4,4),
(11, 2,'KI-205','Ingliz tili II','majburiy',0,60,60,4,5),
(12, 2,'KI-206','Falsafa','majburiy',30,15,45,3,6),
(13, 3,'KI-301','Ma’lumotlar tuzilmasi va algoritmlar','majburiy',30,45,75,5,1),
(14, 3,'KI-302','Kompyuter arxitekturasi','majburiy',30,30,60,4,2),
(15, 3,'KI-303','Ehtimollik va statistika','majburiy',30,30,60,4,3),
(16, 3,'KI-304','Veb dasturlashga kirish','majburiy',30,45,75,5,4),
(17, 3,'KI-305','Elektrotexnika asoslari','majburiy',30,30,60,4,5),
(18, 4,'KI-401','Operatsion tizimlar','majburiy',30,45,75,5,1),
(19, 4,'KI-402','Ma’lumotlar bazasi','majburiy',30,45,75,5,2),
(20, 4,'KI-403','Kompyuter tarmoqlari','majburiy',30,45,75,5,3),
(21, 4,'KI-404','Mikroprotsessor tizimlari','majburiy',30,30,60,4,4),
(22, 4,'KI-405','Chiziqli algebra','majburiy',30,30,60,4,5),
(23, 5,'KI-501','Dasturiy ta’minot injiniringi','majburiy',30,45,75,5,1),
(24, 5,'KI-502','Veb texnologiyalar (backend)','majburiy',30,45,75,5,2),
(25, 5,'KI-503','Tarmoq xavfsizligi','majburiy',30,30,60,4,3),
(26, 5,'KI-504','Sun’iy intellekt asoslari','majburiy',30,30,60,4,4),
(27, 5,'KI-505','Mobil dasturlash','tanlov',15,30,45,3,5),
(28, 6,'KI-601','Kiberxavfsizlik','majburiy',30,30,60,4,1),
(29, 6,'KI-602','Ma’lumotlarni tahlil qilish','majburiy',30,45,75,5,2),
(30, 6,'KI-603','O‘rnatilgan (embedded) tizimlar','majburiy',30,45,75,5,3),
(31, 6,'KI-604','Bulutli texnologiyalar','majburiy',30,30,60,4,4),
(32, 6,'KI-605','Python bilan ma’lumotlar tahlili','tanlov',15,30,45,3,5),
(33, 7,'KI-701','Mashinali o‘qitish','majburiy',30,45,75,5,1),
(34, 7,'KI-702','Loyihalash va loyiha boshqaruvi','majburiy',30,30,60,4,2),
(35, 7,'KI-703','Katta ma’lumotlar texnologiyalari','majburiy',30,30,60,4,3),
(36, 7,'KI-704','Malakaviy amaliyot','majburiy',0,90,60,5,4),
(37, 7,'KI-705','Internet narsalar (IoT)','tanlov',15,30,45,3,5),
(38, 8,'KI-801','Bitiruv malakaviy ishi','majburiy',0,120,120,8,1),
(39, 8,'KI-802','Kasbiy amaliyot','majburiy',0,90,60,5,2),
(40, 8,'KI-803','Innovatsion tadbirkorlik','tanlov',15,30,45,3,3),
(41, 8,'KI-804','Blokcheyn asoslari','tanlov',15,30,45,3,4)
ON DUPLICATE KEY UPDATE id = id;
