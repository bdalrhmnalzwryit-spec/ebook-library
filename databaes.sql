-- قاعدة بيانات مكتبة الكتب الإلكترونية
-- إصدار: 1.0.0

-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS ebook_library
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ebook_library;

-- جدول المستخدمين
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    profile_picture VARCHAR(255) DEFAULT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    is_active BOOLEAN DEFAULT TRUE,
    last_login DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_created_at (created_at)
);

-- جدول التصنيفات
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name)
);

-- جدول الكتب
CREATE TABLE books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    description TEXT,
    category_id INT,
    cover_image VARCHAR(255),
    file_path VARCHAR(255) NOT NULL,
    downloads INT DEFAULT 0,
    uploaded_by INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_title (title),
    INDEX idx_author (author),
    INDEX idx_category (category_id),
    INDEX idx_uploads (uploaded_by),
    INDEX idx_downloads (downloads),
    INDEX idx_created_at (created_at),
    FULLTEXT idx_search (title, author, description)
);

-- جدول المفضلة
CREATE TABLE favorites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, book_id),
    INDEX idx_user (user_id),
    INDEX idx_book (book_id)
);

-- جدول التقييمات
CREATE TABLE ratings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    rating TINYINT CHECK (rating >= 1 AND rating <= 5),
    review TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE KEY unique_rating (user_id, book_id),
    INDEX idx_user_book (user_id, book_id),
    INDEX idx_rating (rating)
);

-- جدول التعليقات
CREATE TABLE comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    comment TEXT NOT NULL,
    is_approved BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_book (book_id),
    INDEX idx_user (user_id),
    INDEX idx_created_at (created_at)
);

-- جدول التحميلات
CREATE TABLE downloads (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    downloaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    user_agent TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_user_downloads (user_id),
    INDEX idx_book_downloads (book_id),
    INDEX idx_download_date (downloaded_at)
);

-- جدول سجل الأنشطة
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    activity_type VARCHAR(50) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_activity (user_id),
    INDEX idx_activity_type (activity_type),
    INDEX idx_activity_date (created_at)
);

-- جدول الرسائل
CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    category VARCHAR(50),
    is_read BOOLEAN DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
);

-- جدول الإعدادات
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type VARCHAR(20) DEFAULT 'text',
    setting_group VARCHAR(30) DEFAULT 'general',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key),
    INDEX idx_setting_group (setting_group)
);

-- إدراج الإعدادات الافتراضية
INSERT INTO settings (setting_key, setting_value, setting_type, setting_group) VALUES
('site_name', 'مكتبة الكتب الإلكترونية', 'text', 'general'),
('site_description', 'منصة عربية مجانية للكتب الإلكترونية', 'text', 'general'),
('site_email', 'info@ebook-library.com', 'email', 'general'),
('site_phone', '+966 11 123 4567', 'text', 'general'),
('site_address', 'الرياض، المملكة العربية السعودية', 'text', 'general'),
('books_per_page', '12', 'number', 'display'),
('max_upload_size', '52428800', 'number', 'uploads'),
('allowed_file_types', 'pdf,epub,mobi,doc,docx', 'text', 'uploads'),
('maintenance_mode', '0', 'boolean', 'system'),
('registration_enabled', '1', 'boolean', 'users'),
('contact_email', 'contact@ebook-library.com', 'email', 'contact');

-- إدراج تصنيفات افتراضية
INSERT INTO categories (name, description) VALUES
('روايات', 'أفضل الروايات العربية والعالمية'),
('قصص', 'مجموعات قصصية متنوعة'),
('شعر', 'ديوان الشعر العربي والعالمي'),
('تاريخ', 'كتب التاريخ والحضارات'),
('فلسفة', 'كتب الفلسفة والتفكير النقدي'),
('علم نفس', 'كتب علم النفس والتنمية البشرية'),
('علوم', 'كتب العلوم المختلفة'),
('تقنية', 'كتب التقنية والبرمجة'),
('إدارة أعمال', 'كتب الإدارة والاقتصاد'),
('دين', 'كتب دينية متنوعة'),
('تربية', 'كتب التربية والتعليم'),
('طبخ', 'كتب الطبخ والأكلات'),
('سفر', 'كتب الرحلات والمغامرات'),
('فنون', 'كتب الفنون والتصميم'),
('رياضة', 'كتب الرياضة واللياقة البدنية');

-- إدراج مستخدم مدير افتراضي (كلمة المرور: admin123)
INSERT INTO users (username, email, password, full_name, role, is_active) VALUES
('admin', 'admin@ebook-library.com', '$2y$10$YourHashedPasswordHere', 'مدير النظام', 'admin', 1);

-- إنشاء الفهارس الإضافية
CREATE INDEX idx_books_fulltext ON books(title, author, description);
CREATE INDEX idx_users_search ON users(username, email, full_name);
CREATE INDEX idx_categories_search ON categories(name, description);

-- إنشاء محركات التخزين
ALTER TABLE books ENGINE=InnoDB;
ALTER TABLE users ENGINE=InnoDB;
ALTER TABLE categories ENGINE=InnoDB;

-- تعيين صلاحيات المستخدم
GRANT SELECT, INSERT, UPDATE, DELETE ON ebook_library.* TO 'app_user'@'localhost' IDENTIFIED BY 'your_password_here';

-- إجراءات محفوظة
DELIMITER //

-- إجراء لحساب متوسط تقييم الكتاب
CREATE PROCEDURE CalculateBookRating(IN book_id INT)
BEGIN
    SELECT 
        b.id,
        b.title,
        AVG(r.rating) as average_rating,
        COUNT(r.id) as total_ratings
    FROM books b
    LEFT JOIN ratings r ON b.id = r.book_id
    WHERE b.id = book_id
    GROUP BY b.id, b.title;
END //

-- إجراء للحصول على إحصائيات المستخدم
CREATE PROCEDURE GetUserStats(IN user_id INT)
BEGIN
    SELECT 
        u.id,
        u.username,
        u.full_name,
        COUNT(DISTINCT b.id) as uploaded_books,
        SUM(b.downloads) as total_downloads,
        COUNT(DISTINCT f.id) as favorite_books,
        COUNT(DISTINCT r.id) as total_ratings,
        COUNT(DISTINCT c.id) as total_comments
    FROM users u
    LEFT JOIN books b ON u.id = b.uploaded_by
    LEFT JOIN favorites f ON u.id = f.user_id
    LEFT JOIN ratings r ON u.id = r.user_id
    LEFT JOIN comments c ON u.id = c.user_id
    WHERE u.id = user_id
    GROUP BY u.id, u.username, u.full_name;
END //

-- إجراء لتحديث عدد التحميلات
CREATE PROCEDURE UpdateDownloadCount(IN book_id INT)
BEGIN
    UPDATE books 
    SET downloads = downloads + 1 
    WHERE id = book_id;
END //

-- إجراء للحصول على أحدث الكتب
CREATE PROCEDURE GetLatestBooks(IN limit_count INT)
BEGIN
    SELECT 
        b.*,
        c.name as category_name,
        u.username as uploader_name
    FROM books b
    LEFT JOIN categories c ON b.category_id = c.id
    LEFT JOIN users u ON b.uploaded_by = u.id
    ORDER BY b.created_at DESC
    LIMIT limit_count;
END //

-- إجراء للبحث في الكتب
CREATE PROCEDURE SearchBooks(IN search_query VARCHAR(255))
BEGIN
    SELECT 
        b.*,
        c.name as category_name,
        MATCH(b.title, b.author, b.description) AGAINST (search_query) as relevance
    FROM books b
    LEFT JOIN categories c ON b.category_id = c.id
    WHERE MATCH(b.title, b.author, b.description) AGAINST (search_query IN NATURAL LANGUAGE MODE)
    ORDER BY relevance DESC;
END //

DELIMITER ;

-- أحداث مجدولة
DELIMITER //

-- حدث لتنظيف سجل الأنشطة القديمة
CREATE EVENT CleanOldActivityLogs
ON SCHEDULE EVERY 1 MONTH
DO
BEGIN
    DELETE FROM activity_logs 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL 6 MONTH);
END //

-- حدث لحساب إحصائيات اليوم
CREATE EVENT CalculateDailyStats
ON SCHEDULE EVERY 1 DAY
DO
BEGIN
    INSERT INTO daily_stats (stat_date, total_books, total_users, total_downloads)
    SELECT 
        CURDATE(),
        COUNT(*) as total_books,
        (SELECT COUNT(*) FROM users) as total_users,
        (SELECT SUM(downloads) FROM books) as total_downloads
    FROM books;
END //

DELIMITER ;

-- تعليقات الجداول
ALTER TABLE users COMMENT = 'جدول المستخدمين';
ALTER TABLE books COMMENT = 'جدول الكتب';
ALTER TABLE categories COMMENT = 'جدول التصنيفات';
ALTER TABLE favorites COMMENT = 'جدول الكتب المفضلة';
ALTER TABLE ratings COMMENT = 'جدول تقييمات الكتب';
ALTER TABLE comments COMMENT = 'جدول تعليقات الكتب';
ALTER TABLE downloads COMMENT = 'جدول سجل التحميلات';
ALTER TABLE activity_logs COMMENT = 'جدول سجل الأنشطة';
ALTER TABLE messages COMMENT = 'جدول رسائل الاتصال';
ALTER TABLE settings COMMENT = 'جدول إعدادات النظام';

-- إنشاء جدول للإحصائيات اليومية (اختياري)
CREATE TABLE daily_stats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    stat_date DATE UNIQUE NOT NULL,
    total_books INT DEFAULT 0,
    total_users INT DEFAULT 0,
    total_downloads INT DEFAULT 0,
    new_books INT DEFAULT 0,
    new_users INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_stat_date (stat_date)
);

-- إنشاء عرض (View) للكتب مع التفاصيل
CREATE VIEW books_view AS
SELECT 
    b.*,
    c.name as category_name,
    c.description as category_description,
    u.username as uploader_username,
    u.full_name as uploader_full_name,
    COALESCE(AVG(r.rating), 0) as average_rating,
    COUNT(DISTINCT r.id) as total_ratings,
    COUNT(DISTINCT f.id) as total_favorites,
    COUNT(DISTINCT cm.id) as total_comments
FROM books b
LEFT JOIN categories c ON b.category_id = c.id
LEFT JOIN users u ON b.uploaded_by = u.id
LEFT JOIN ratings r ON b.id = r.book_id
LEFT JOIN favorites f ON b.id = f.book_id
LEFT JOIN comments cm ON b.id = cm.book_id
GROUP BY b.id, c.id, u.id;

-- إنشاء محفزات (Triggers)
DELIMITER //

-- محفز لتسجيل نشاط إضافة كتاب جديد
CREATE TRIGGER after_book_insert
AFTER INSERT ON books
FOR EACH ROW
BEGIN
    INSERT INTO activity_logs (user_id, activity_type, description)
    VALUES (NEW.uploaded_by, 'book_added', CONCAT('تم إضافة كتاب جديد: ', NEW.title));
END //

-- محفز لتسجيل نشاط التحميل
CREATE TRIGGER after_download_insert
AFTER INSERT ON downloads
FOR EACH ROW
BEGIN
    INSERT INTO activity_logs (user_id, activity_type, description, ip_address, user_agent)
    VALUES (NEW.user_id, 'book_downloaded', 'تم تحميل كتاب', NEW.ip_address, NEW.user_agent);
END //

-- محفز لتحديث وقت التعديل
CREATE TRIGGER before_book_update
BEFORE UPDATE ON books
FOR EACH ROW
BEGIN
    SET NEW.updated_at = NOW();
END //

DELIMITER ;

-- إنشاء صلاحيات للمستخدمين
CREATE USER 'library_user'@'localhost' IDENTIFIED BY 'secure_password_123';
GRANT SELECT, INSERT, UPDATE ON ebook_library.books TO 'library_user'@'localhost';
GRANT SELECT ON ebook_library.categories TO 'library_user'@'localhost';
GRANT SELECT, INSERT ON ebook_library.downloads TO 'library_user'@'localhost';
GRANT SELECT, INSERT, DELETE ON ebook_library.favorites TO 'library_user'@'localhost';
GRANT SELECT, INSERT ON ebook_library.ratings TO 'library_user'@'localhost';
GRANT SELECT, INSERT ON ebook_library.comments TO 'library_user'@'localhost';

-- إنشاء نسخة احتياطية يومية (مثال على الأوامر)
-- هذه الأوامر يجب تنفيذها من سطر الأوامر وليس في SQL
/*
mysqldump -u root -p ebook_library > /backup/ebook_library_$(date +%Y%m%d).sql
*/

-- إنهاء إنشاء قاعدة البيانات
COMMIT;

-- رسالة النجاح
SELECT '✅ تم إنشاء قاعدة بيانات مكتبة الكتب الإلكترونية بنجاح' AS message;