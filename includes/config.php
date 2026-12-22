<?php
session_start();
ob_start();

// إعدادات قاعدة البيانات
define(constant_name: 'DB_HOST', value: 'localhost');
define(constant_name: 'DB_USER', value: 'root');
define(constant_name: 'DB_PASS', value: '');
define(constant_name: 'DB_NAME', value: 'ebook_library');

// مسارات النظام
define(constant_name: 'BASE_URL', value: 'http://localhost/ebook-library/');
define(constant_name: 'UPLOAD_DIR', value: dirname(__DIR__) . '/uploads/');
define(constant_name: 'COVERS_DIR', value: UPLOAD_DIR . 'covers/');
define(constant_name: 'BOOKS_DIR', value: UPLOAD_DIR . 'books/');
define(constant_name: 'PROFILES_DIR', value: UPLOAD_DIR . 'profiles/');

// إنشاء مجلدات التحميل إذا لم تكن موجودة
if (!file_exists(filename: COVERS_DIR)) mkdir(directory: COVERS_DIR, permissions: 0777, recursive: true);
if (!file_exists(filename: BOOKS_DIR)) mkdir(directory: BOOKS_DIR, permissions: 0777, recursive: true);
if (!file_exists(filename: PROFILES_DIR)) mkdir(directory: PROFILES_DIR, permissions: 0777, recursive: true);

// الاتصال بقاعدة البيانات
try {
    $pdo = new PDO(
        dsn: "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        username: DB_USER,
        password: DB_PASS,
        options: [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// دالة التحقق من تسجيل الدخول
function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        header(header: 'Location: ../login.php');
        exit();
    }
}

// دالة التحقق من صلاحية الأدمن
function requireAdmin(): void {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header(header: 'Location: ../index.php');
        exit();
    }
}

// دالة لمنع التخزين المؤقت
header(header: "Cache-Control: no-cache, must-revalidate");
header(header: "Expires: Sat, 26 Jul 1997 05:00:00 GMT");
?>