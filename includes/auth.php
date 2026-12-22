<?php
require_once 'config.php';

class Auth {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // تسجيل مستخدم جديد
    public function register($username, $email, $password, $full_name) {
        // التحقق من وجود المستخدم مسبقاً
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'البريد الإلكتروني أو اسم المستخدم موجود مسبقاً'];
        }
        
        // تشفير كلمة المرور
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // إدخال المستخدم في قاعدة البيانات
        $stmt = $this->pdo->prepare("INSERT INTO users (username, email, password, full_name, role, created_at) VALUES (?, ?, ?, ?, 'user', NOW())");
        
        if ($stmt->execute([$username, $email, $hashedPassword, $full_name])) {
            return ['success' => true, 'message' => 'تم التسجيل بنجاح'];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء التسجيل'];
    }
    
    // تسجيل الدخول
    public function login($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // تحديث وقت آخر دخول
            $stmt = $this->pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            // تخزين بيانات المستخدم في الجلسة
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['profile_picture'] = $user['profile_picture'];
            
            return ['success' => true, 'message' => 'تم تسجيل الدخول بنجاح'];
        }
        
        return ['success' => false, 'message' => 'اسم المستخدم أو كلمة المرور غير صحيحة'];
    }
    
    // التحقق من تسجيل الدخول
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    // الحصول على بيانات المستخدم الحالي
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) return null;
        
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
    
    // تسجيل الخروج
    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'تم تسجيل الخروج بنجاح'];
    }
    
    // تحديث كلمة المرور
    public function updatePassword($userId, $currentPassword, $newPassword) {
        $stmt = $this->pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        
        if (!password_verify($currentPassword, $user['password'])) {
            return ['success' => false, 'message' => 'كلمة المرور الحالية غير صحيحة'];
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        
        if ($stmt->execute([$hashedPassword, $userId])) {
            return ['success' => true, 'message' => 'تم تحديث كلمة المرور بنجاح'];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء تحديث كلمة المرور'];
    }
    
    // تحديث الملف الشخصي
    public function updateProfile($userId, $fullName, $email, $profilePicture = null) {
        $sql = "UPDATE users SET full_name = ?, email = ?";
        $params = [$fullName, $email];
        
        if ($profilePicture) {
            $sql .= ", profile_picture = ?";
            $params[] = $profilePicture;
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $userId;
        
        $stmt = $this->pdo->prepare($sql);
        
        if ($stmt->execute($params)) {
            // تحديث الجلسة
            $_SESSION['full_name'] = $fullName;
            $_SESSION['email'] = $email;
            if ($profilePicture) {
                $_SESSION['profile_picture'] = $profilePicture;
            }
            
            return ['success' => true, 'message' => 'تم تحديث الملف الشخصي بنجاح'];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء تحديث الملف الشخصي'];
    }
}

// إنشاء كائن المصادقة
$auth = new Auth($pdo);
?>