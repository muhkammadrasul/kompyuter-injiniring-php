-- Kompyuter injiniringi veb-sayti: MySQL / MariaDB sxemasi
-- Ishga tushirish:  mysql -u root -p < database/schema.sql   (so'ng: database/seed.sql)

CREATE DATABASE IF NOT EXISTS kompyuter_injiniring
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kompyuter_injiniring;

-- Administratorlar (parol password_hash() bilan saqlanadi; yaratish: php database/create_admin.php)
CREATE TABLE IF NOT EXISTS admins (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  full_name     VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','editor') NOT NULL DEFAULT 'editor',
  last_login    DATETIME NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Kirish urinishlari (brute-force himoyasi)
CREATE TABLE IF NOT EXISTS login_attempts (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip           VARCHAR(45) NOT NULL,
  username     VARCHAR(50) NOT NULL,
  attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ip_time (ip, attempted_at)
) ENGINE=InnoDB;

-- Yangiliklar
CREATE TABLE IF NOT EXISTS news (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(200) NOT NULL,
  summary      VARCHAR(300) NOT NULL,
  body         TEXT NOT NULL,
  category     ENUM('yangilik','tadbir','elon') NOT NULL DEFAULT 'yangilik',
  image        VARCHAR(255) NULL,
  published_at DATE NOT NULL,
  is_published TINYINT(1) NOT NULL DEFAULT 1,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_pub (is_published, published_at),
  FULLTEXT KEY ft_news (title, summary, body)
) ENGINE=InnoDB;

-- Foydalanuvchi murojaatlari (aloqa formasi)
CREATE TABLE IF NOT EXISTS inquiries (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(120) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  phone      VARCHAR(25)  NULL,
  subject    VARCHAR(150) NOT NULL,
  message    TEXT NOT NULL,
  status     ENUM('new','read','answered') NOT NULL DEFAULT 'new',
  ip         VARCHAR(45) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status, created_at),
  INDEX idx_ip_time (ip, created_at)
) ENGINE=InnoDB;

-- Foydali resurslar: tashqi havola va/yoki yuklab olinadigan fayl
CREATE TABLE IF NOT EXISTS resources (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type        ENUM('online','material','literature','platform') NOT NULL,
  title       VARCHAR(160) NOT NULL,
  description VARCHAR(300) NOT NULL DEFAULT '',
  url         VARCHAR(500) NULL,
  file_path   VARCHAR(255) NULL,
  file_name   VARCHAR(160) NULL,
  file_size   INT UNSIGNED NULL,
  downloads   INT UNSIGNED NOT NULL DEFAULT 0,
  sort_order  INT NOT NULL DEFAULT 0,
  is_active   TINYINT(1) NOT NULL DEFAULT 1,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_type (type, is_active, sort_order)
) ENGINE=InnoDB;

-- O'quv reja: semestrlar bo'yicha fanlar, soat va kreditlar
CREATE TABLE IF NOT EXISTS subjects (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  semester       TINYINT UNSIGNED NOT NULL,
  code           VARCHAR(20)  NOT NULL,
  name           VARCHAR(160) NOT NULL,
  kind           ENUM('majburiy','tanlov') NOT NULL DEFAULT 'majburiy',
  lecture_hours  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  practice_hours SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  self_hours     SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  credits        TINYINT UNSIGNED NOT NULL DEFAULT 0,
  sort_order     INT NOT NULL DEFAULT 0,
  INDEX idx_sem (semester, sort_order)
) ENGINE=InnoDB;

-- Sayt sozlamalari (aloqa ma'lumotlari va h.k.) — admin paneldan tahrirlanadi
CREATE TABLE IF NOT EXISTS settings (
  `key`  VARCHAR(50) PRIMARY KEY,
  `value` VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB;
