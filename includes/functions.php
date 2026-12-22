<?php
require_once 'config.php';

class Functions {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // رفع ملف مع التحقق من النوع والحجم
    public function uploadFile($file, $targetDir, $allowedTypes, $maxSize = 5242880) {
        $fileName = basename($file['name']);
        $targetFile = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        
        // إنشاء اسم فريد للملف
        $uniqueName = uniqid() . '_' . time() . '.' . $fileType;
        $targetFile = $targetDir . $uniqueName;
        
        // التحقق من حجم الملف
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'حجم الملف كبير جداً'];
        }
        
        // التحقق من نوع الملف
        if (!in_array($fileType, $allowedTypes)) {
            return ['success' => false, 'message' => 'نوع الملف غير مسموح به'];
        }
        
        // رفع الملف
        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return ['success' => true, 'file_name' => $uniqueName];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء رفع الملف'];
    }
    
    // إضافة كتاب جديد
    public function addBook($title, $author, $description, $categoryId, $coverFile, $bookFile, $userId) {
        // رفع صورة الغلاف
        $coverResult = $this->uploadFile($coverFile, COVERS_DIR, ['jpg', 'jpeg', 'png', 'gif']);
        if (!$coverResult['success']) {
            return $coverResult;
        }
        
        // رفع ملف الكتاب
        $bookResult = $this->uploadFile($bookFile, BOOKS_DIR, ['pdf', 'epub', 'mobi', 'doc', 'docx']);
        if (!$bookResult['success']) {
            // حذف صورة الغلاف المرفوعة
            @unlink(COVERS_DIR . $coverResult['file_name']);
            return $bookResult;
        }
        
        // إدخال بيانات الكتاب في قاعدة البيانات
        $stmt = $this->pdo->prepare("INSERT INTO books (title, author, description, category_id, cover_image, file_path, uploaded_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        
        if ($stmt->execute([$title, $author, $description, $categoryId, $coverResult['file_name'], $bookResult['file_name'], $userId])) {
            return ['success' => true, 'message' => 'تم إضافة الكتاب بنجاح'];
        }
        
        // في حالة فشل الإدخال، حذف الملفات المرفوعة
        @unlink(COVERS_DIR . $coverResult['file_name']);
        @unlink(BOOKS_DIR . $bookResult['file_name']);
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء إضافة الكتاب'];
    }
    
    // تحديث كتاب
    public function updateBook($bookId, $title, $author, $description, $categoryId, $coverFile = null, $bookFile = null) {
        $sql = "UPDATE books SET title = ?, author = ?, description = ?, category_id = ?";
        $params = [$title, $author, $description, $categoryId];
        
        // تحديث صورة الغلاف إذا تم رفع واحدة جديدة
        if ($coverFile && $coverFile['error'] == 0) {
            // الحصول على اسم صورة الغلاف القديمة
            $stmt = $this->pdo->prepare("SELECT cover_image FROM books WHERE id = ?");
            $stmt->execute([$bookId]);
            $oldCover = $stmt->fetchColumn();
            
            // رفع الصورة الجديدة
            $coverResult = $this->uploadFile($coverFile, COVERS_DIR, ['jpg', 'jpeg', 'png', 'gif']);
            if (!$coverResult['success']) {
                return $coverResult;
            }
            
            $sql .= ", cover_image = ?";
            $params[] = $coverResult['file_name'];
            
            // حذف الصورة القديمة
            if ($oldCover) {
                @unlink(COVERS_DIR . $oldCover);
            }
        }
        
        // تحديث ملف الكتاب إذا تم رفع واحد جديد
        if ($bookFile && $bookFile['error'] == 0) {
            // الحصول على اسم ملف الكتاب القديم
            $stmt = $this->pdo->prepare("SELECT file_path FROM books WHERE id = ?");
            $stmt->execute([$bookId]);
            $oldBookFile = $stmt->fetchColumn();
            
            // رفع الملف الجديد
            $bookResult = $this->uploadFile($bookFile, BOOKS_DIR, ['pdf', 'epub', 'mobi', 'doc', 'docx']);
            if (!$bookResult['success']) {
                return $bookResult;
            }
            
            $sql .= ", file_path = ?";
            $params[] = $bookResult['file_name'];
            
            // حذف الملف القديم
            if ($oldBookFile) {
                @unlink(BOOKS_DIR . $oldBookFile);
            }
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $bookId;
        
        $stmt = $this->pdo->prepare($sql);
        
        if ($stmt->execute($params)) {
            return ['success' => true, 'message' => 'تم تحديث الكتاب بنجاح'];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء تحديث الكتاب'];
    }
    
    // حذف كتاب
    public function deleteBook($bookId) {
        // الحصول على معلومات الكتاب لحذف الملفات
        $stmt = $this->pdo->prepare("SELECT cover_image, file_path FROM books WHERE id = ?");
        $stmt->execute([$bookId]);
        $book = $stmt->fetch();
        
        if ($book) {
            // حذف الملفات
            if ($book['cover_image']) {
                @unlink(COVERS_DIR . $book['cover_image']);
            }
            if ($book['file_path']) {
                @unlink(BOOKS_DIR . $book['file_path']);
            }
        }
        
        // حذف الكتاب من قاعدة البيانات
        $stmt = $this->pdo->prepare("DELETE FROM books WHERE id = ?");
        
        if ($stmt->execute([$bookId])) {
            return ['success' => true, 'message' => 'تم حذف الكتاب بنجاح'];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء حذف الكتاب'];
    }
    
    // الحصول على جميع الكتب
    public function getAllBooks($limit = null, $offset = null) {
        $sql = "SELECT b.*, c.name as category_name, u.username as uploader_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                LEFT JOIN users u ON b.uploaded_by = u.id 
                ORDER BY b.created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT " . ($offset !== null ? "$offset, $limit" : "$limit");
        }
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
    
    // الحصول على كتاب محدد
    public function getBook($bookId) {
        $stmt = $this->pdo->prepare("SELECT b.*, c.name as category_name, u.username as uploader_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                LEFT JOIN users u ON b.uploaded_by = u.id 
                WHERE b.id = ?");
        $stmt->execute([$bookId]);
        return $stmt->fetch();
    }
    
    // الحصول على الكتب حسب التصنيف
    public function getBooksByCategory($categoryId) {
        $stmt = $this->pdo->prepare("SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.category_id = ? 
                ORDER BY b.created_at DESC");
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }
    
    // البحث في الكتب
    public function searchBooks($query) {
        $searchQuery = "%$query%";
        $stmt = $this->pdo->prepare("SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ? 
                ORDER BY b.created_at DESC");
        $stmt->execute([$searchQuery, $searchQuery, $searchQuery]);
        return $stmt->fetchAll();
    }
    
    // الحصول على أحدث الكتب
    public function getLatestBooks($limit = 5) {
        $stmt = $this->pdo->prepare("SELECT * FROM books ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    // إضافة تصنيف جديد
    public function addCategory($name, $description) {
        $stmt = $this->pdo->prepare("INSERT INTO categories (name, description, created_at) VALUES (?, ?, NOW())");
        
        if ($stmt->execute([$name, $description])) {
            return ['success' => true, 'message' => 'تم إضافة التصنيف بنجاح'];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء إضافة التصنيف'];
    }
    
    // تحديث تصنيف
    public function updateCategory($categoryId, $name, $description) {
        $stmt = $this->pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        
        if ($stmt->execute([$name, $description, $categoryId])) {
            return ['success' => true, 'message' => 'تم تحديث التصنيف بنجاح'];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء تحديث التصنيف'];
    }
    
    // حذف تصنيف
    public function deleteCategory($categoryId) {
        // التحقق من وجود كتب في هذا التصنيف
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM books WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        $bookCount = $stmt->fetchColumn();
        
        if ($bookCount > 0) {
            return ['success' => false, 'message' => 'لا يمكن حذف التصنيف لأنه يحتوي على كتب'];
        }
        
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE id = ?");
        
        if ($stmt->execute([$categoryId])) {
            return ['success' => true, 'message' => 'تم حذف التصنيف بنجاح'];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء حذف التصنيف'];
    }
    
    // الحصول على جميع التصنيفات
    public function getAllCategories() {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll();
    }
    
    // الحصول على تصنيف محدد
    public function getCategory($categoryId) {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$categoryId]);
        return $stmt->fetch();
    }
    
    // الحصول على جميع المستخدمين
    public function getAllUsers() {
        $stmt = $this->pdo->query("SELECT * FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    // تحديث دور المستخدم
    public function updateUserRole($userId, $role) {
        $stmt = $this->pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        
        if ($stmt->execute([$role, $userId])) {
            return ['success' => true, 'message' => 'تم تحديث دور المستخدم بنجاح'];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء تحديث دور المستخدم'];
    }
    
    // حذف مستخدم
    public function deleteUser($userId) {
        // منع حذف المستخدم الحالي
        if ($userId == $_SESSION['user_id']) {
            return ['success' => false, 'message' => 'لا يمكن حذف حسابك الشخصي'];
        }
        
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        
        if ($stmt->execute([$userId])) {
            return ['success' => true, 'message' => 'تم حذف المستخدم بنجاح'];
        }
        
        return ['success' => false, 'message' => 'حدث خطأ أثناء حذف المستخدم'];
    }
    
    // زيادة عدد مرات التحميل
    public function incrementDownloads($bookId) {
        $stmt = $this->pdo->prepare("UPDATE books SET downloads = downloads + 1 WHERE id = ?");
        $stmt->execute([$bookId]);
    }
    
    // الحصول على إحصائيات النظام
    public function getStats() {
        $stats = [];
        
        // عدد الكتب
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM books");
        $stats['total_books'] = $stmt->fetchColumn();
        
        // عدد المستخدمين
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM users");
        $stats['total_users'] = $stmt->fetchColumn();
        
        // عدد التصنيفات
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM categories");
        $stats['total_categories'] = $stmt->fetchColumn();
        
        // إجمالي التحميلات
        $stmt = $this->pdo->query("SELECT SUM(downloads) FROM books");
        $stats['total_downloads'] = $stmt->fetchColumn() ?: 0;
        
        return $stats;
    }
}

// إنشاء كائن الدوال المساعدة
$functions = new Functions($pdo);
?>