<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// تسجيل الخروج
$result = $auth->logout();

// توجيه المستخدم إلى صفحة تسجيل الدخول
header('Location: login.php?logout=1');
exit();
?>