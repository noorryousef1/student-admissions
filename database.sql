-- ============================================================
--  Student Admissions Inquiry System
--  نظام استفسارات القبول للطلاب
--  Web Programming II - Al-Aqsa University, Gaza
-- ============================================================
--  ملف قاعدة البيانات الكامل (الجداول الثلاثة + بيانات تجريبية)
--  الاستيراد: افتح phpMyAdmin > Import > اختر هذا الملف
--  أو من الطرفية: mysql -u root -p < database.sql
-- ============================================================

-- 1) إنشاء قاعدة البيانات (utf8mb4 لدعم العربية بالكامل)
CREATE DATABASE IF NOT EXISTS admissions_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE admissions_db;

-- حذف الجداول القديمة إن وُجدت (بترتيب عكسي للعلاقات)
DROP TABLE IF EXISTS ticket_replies;
DROP TABLE IF EXISTS tickets;
DROP TABLE IF EXISTS users;

-- ============================================================
--  جدول المستخدمين: users
--  يخزّن الطلاب وموظف القبول (admin)
-- ============================================================
CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    first_name  VARCHAR(50)  NOT NULL,
    last_name   VARCHAR(50)  NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,                       -- كلمة المرور مشفّرة (hash)
    role        ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  جدول التذاكر: tickets
--  كل تذكرة تخصّ طالباً واحداً وتحمل السؤال الأصلي
-- ============================================================
CREATE TABLE tickets (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    student_id  INT NOT NULL,                                -- صاحب التذكرة (مفتاح أجنبي)
    subject     VARCHAR(150) NOT NULL,
    category    ENUM('registration', 'documents', 'general') NOT NULL,
    question    TEXT NOT NULL,                               -- السؤال الأصلي
    status      ENUM('Open', 'In Progress', 'Closed') NOT NULL DEFAULT 'Open',
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_ticket_student
        FOREIGN KEY (student_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  جدول الردود: ticket_replies
--  كل رد يرتبط بتذكرة واحدة وبكاتب واحد (طالب أو admin)
-- ============================================================
CREATE TABLE ticket_replies (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id   INT NOT NULL,                                -- التذكرة التي يتبعها الرد
    author_id   INT NOT NULL,                                -- كاتب الرد
    body        TEXT NOT NULL,                               -- نص الرد
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_reply_ticket
        FOREIGN KEY (ticket_id) REFERENCES tickets(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_reply_author
        FOREIGN KEY (author_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  بيانات تجريبية (Sample data)
-- ============================================================
-- كلمات المرور مشفّرة بـ password_hash (bcrypt).
-- حسابات الدخول للعرض:
--   admin:   admin@aqsa.edu     / Admin@123
--   طالب 1:  ahmad@students.edu / Student@123
--   طالب 2:  sara@students.edu  / Student@123
-- ============================================================

INSERT INTO users (first_name, last_name, email, password, role) VALUES
('Admissions', 'Office', 'admin@aqsa.edu',     '$2y$10$Ktzmw8SzHWuW4T9y5xoDq.jkg0JVnIMSDIhoJwRNnJYuq5e.mrNQu', 'admin'),
('Ahmad',      'Mohammed', 'ahmad@students.edu', '$2y$10$/zL/7xRe8EBIbFDPTtDSmu5CmSi51vvED1yjKLPU/PE3tWkILHTV6', 'student'),
('Sara',       'Khaled',   'sara@students.edu',  '$2y$10$3/2PLxxHhF5iGajns8dYAeY/yffuAEXWaWUTAJwOLo/2DkEh5IqYu', 'student');

-- تذكرة تجريبية من الطالب أحمد (id = 2) للعرض من الفتح حتى الرد
INSERT INTO tickets (student_id, subject, category, question, status) VALUES
(2, 'كشف العلامات مسجّل كناقص', 'documents',
 'لماذا يظهر كشف علاماتي على أنه ناقص؟ لقد سلّمته في بداية الفصل.', 'In Progress');

-- الردود على التذكرة رقم 1 بالترتيب الزمني
INSERT INTO ticket_replies (ticket_id, author_id, body) VALUES
(1, 1, 'يرجى تزويدنا بتاريخ تسليم كشف العلامات حتى نتحقق من الأمر.'),
(1, 2, 'سلّمته بتاريخ 2026-11-20 في مكتب القبول.');
