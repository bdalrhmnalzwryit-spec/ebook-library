<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// التحقق من وجود معرف الكتاب
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$book_id = $_GET['id'];

// الحصول على بيانات الكتاب
$book = $functions->getBook($book_id);

if (!$book) {
    header('Location: index.php');
    exit();
}

// التحقق من تسجيل الدخول للتحميل
if (!$auth->isLoggedIn()) {
    $_SESSION['redirect_to'] = 'download.php?id=' . $book_id;
    header('Location: login.php');
    exit();
}

// زيادة عدد مرات التحميل
$functions->incrementDownloads($book_id);

// مسار ملف الكتاب
$file_path = BOOKS_DIR . $book['file_path'];

// التحقق من وجود الملف
if (!file_exists($file_path)) {
    die('الملف غير موجود');
}

// تسجيل عملية التحميل في قاعدة البيانات
$stmt = $pdo->prepare("INSERT INTO downloads (user_id, book_id, downloaded_at) VALUES (?, ?, NOW())");
$stmt->execute([$_SESSION['user_id'], $book_id]);

// إعدادات التحميل
$file_name = $book['title'] . '.' . pathinfo($book['file_path'], PATHINFO_EXTENSION);
$file_size = filesize($file_path);

// إرسال الملف للتحميل
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $file_name . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . $file_size);

readfile($file_path);
exit();
?>