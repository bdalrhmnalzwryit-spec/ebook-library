<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// التحقق من تسجيل الدخول
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$page_title = 'لوحة التحكم';

// الحصول على بيانات المستخدم الحالي
$user = $auth->getCurrentUser();

// إحصائيات المستخدم
$stmt = $pdo->prepare("SELECT COUNT(*) FROM books WHERE uploaded_by = ?");
$stmt->execute([$user['id']]);
$uploaded_books = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT SUM(downloads) FROM books WHERE uploaded_by = ?");
$stmt->execute([$user['id']]);
$total_downloads = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = ?");
$stmt->execute([$user['id']]);
$favorite_books = $stmt->fetchColumn();

// الكتب المفضلة
$stmt = $pdo->prepare("SELECT b.* FROM books b 
                      INNER JOIN favorites f ON b.id = f.book_id 
                      WHERE f.user_id = ? 
                      ORDER BY f.created_at DESC 
                      LIMIT 4");
$stmt->execute([$user['id']]);
$favorites = $stmt->fetchAll();

// الكتب المرفوعة حديثاً
$stmt = $pdo->prepare("SELECT * FROM books WHERE uploaded_by = ? ORDER BY created_at DESC LIMIT 4");
$stmt->execute([$user['id']]);
$user_books = $stmt->fetchAll();

// آخر الكتب التي تم تحميلها
$stmt = $pdo->prepare("SELECT b.*, d.downloaded_at FROM books b 
                      INNER JOIN downloads d ON b.id = d.book_id 
                      WHERE d.user_id = ? 
                      ORDER BY d.downloaded_at DESC 
                      LIMIT 4");
$stmt->execute([$user['id']]);
$recent_downloads = $stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <!-- الشريط الجانبي -->
        <div class="col-md-3 mb-4">
            <div class="card sidebar">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <?php if ($user['profile_picture']): ?>
                            <img src="<?php echo BASE_URL; ?>uploads/profiles/<?php echo $user['profile_picture']; ?>" 
                                 alt="صورة الملف الشخصي" class="profile-picture">
                        <?php else: ?>
                            <div class="profile-picture bg-secondary d-flex align-items-center justify-content-center mx-auto">
                                <i class="bi bi-person fs-1 text-white"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h5 class="card-title"><?php echo htmlspecialchars($user['full_name']); ?></h5>
                    <p class="text-muted">
                        <i class="bi bi-person-badge"></i> <?php echo htmlspecialchars($user['username']); ?>
                    </p>
                    <p class="mb-3">
                        <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                            <?php echo $user['role'] == 'admin' ? 'مدير' : 'مستخدم'; ?>
                        </span>
                    </p>
                    
                    <div class="list-group list-group-flush">
                        <a href="dashboard.php" class="list-group-item list-group-item-action active">
                            <i class="bi bi-speedometer2"></i> لوحة التحكم
                        </a>
                        <a href="profile.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-person"></i> الملف الشخصي
                        </a>
                        <a href="change_password.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-key"></i> تغيير كلمة المرور
                        </a>
                        <a href="search.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-search"></i> البحث عن كتب
                        </a>
                        <?php if ($user['role'] == 'admin'): ?>
                            <a href="admin/" class="list-group-item list-group-item-action">
                                <i class="bi bi-shield-check"></i> لوحة الإدارة
                            </a>
                        <?php endif; ?>
                        <a href="logout.php" class="list-group-item list-group-item-action text-danger">
                            <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- المحتوى الرئيسي -->
        <div class="col-md-9">
            <!-- رسائل الترحيب -->
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="card-title mb-2"><i class="bi bi-speedometer2"></i> مرحباً <?php echo htmlspecialchars($user['full_name']); ?>!</h2>
                            <p class="card-text mb-0">هذه هي لوحة التحكم الخاصة بك حيث يمكنك إدارة حسابك ومتابعة نشاطك.</p>
                        </div>
                        <i class="bi bi-person-circle display-4"></i>
                    </div>
                </div>
            </div>
            
            <!-- إحصائيات سريعة -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">الكتب المرفوعة</h6>
                                    <h3><?php echo $uploaded_books; ?></h3>
                                </div>
                                <i class="bi bi-upload fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">إجمالي التحميلات</h6>
                                    <h3><?php echo $total_downloads; ?></h3>
                                </div>
                                <i class="bi bi-download fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">الكتب المفضلة</h6>
                                    <h3><?php echo $favorite_books; ?></h3>
                                </div>
                                <i class="bi bi-heart fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">آخر دخول</h6>
                                    <h6><?php echo $user['last_login'] ? date('Y-m-d', strtotime($user['last_login'])) : 'جديد'; ?></h6>
                                </div>
                                <i class="bi bi-clock-history fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- الكتب المفضلة -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-heart"></i> الكتب المفضلة</h5>
                            <a href="favorites.php" class="btn btn-sm btn-outline-primary">عرض الكل</a>
                        </div>
                        <div class="card-body">
                            <?php if (count($favorites) > 0): ?>
                                <div class="row">
                                    <?php foreach ($favorites as $book): ?>
                                        <div class="col-md-3 mb-3">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <h6 class="card-title"><?php echo htmlspecialchars(substr($book['title'], 0, 20)); ?>...</h6>
                                                    <p class="card-text text-muted small"><?php echo htmlspecialchars($book['author']); ?></p>
                                                    <a href="book.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-primary">عرض</a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-center text-muted">لا توجد كتب مفضلة</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- الكتب المرفوعة -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-upload"></i> كتبي المرفوعة</h5>
                        </div>
                        <div class="card-body">
                            <?php if (count($user_books) > 0): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($user_books as $book): ?>
                                        <a href="book.php?id=<?php echo $book['id']; ?>" class="list-group-item list-group-item-action">
                                            <?php echo htmlspecialchars(substr($book['title'], 0, 30)); ?>...
                                            <span class="badge bg-primary float-start"><?php echo $book['downloads']; ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                                <?php if ($uploaded_books > 4): ?>
                                    <div class="mt-3 text-center">
                                        <a href="my_books.php" class="btn btn-outline-primary btn-sm">عرض جميع كتبي</a>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <p class="text-center text-muted">لم ترفع أي كتب بعد</p>
                                <?php if ($user['role'] == 'admin'): ?>
                                    <div class="text-center mt-3">
                                        <a href="admin/add_book.php" class="btn btn-primary">إضافة كتاب جديد</a>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- آخر التحميلات -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-download"></i> آخر التحميلات</h5>
                        </div>
                        <div class="card-body">
                            <?php if (count($recent_downloads) > 0): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($recent_downloads as $book): ?>
                                        <a href="book.php?id=<?php echo $book['id']; ?>" class="list-group-item list-group-item-action">
                                            <?php echo htmlspecialchars(substr($book['title'], 0, 30)); ?>...
                                            <small class="text-muted float-start">
                                                <?php echo date('Y-m-d', strtotime($book['downloaded_at'])); ?>
                                            </small>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-center text-muted">لم تقم بتحميل أي كتب بعد</p>
                                <div class="text-center mt-3">
                                    <a href="search.php" class="btn btn-primary">تصفح الكتب</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- إجراءات سريعة -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-lightning"></i> إجراءات سريعة</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3 mb-3">
                                    <a href="search.php" class="btn btn-outline-primary w-100">
                                        <i class="bi bi-search fs-4 d-block mb-2"></i>
                                        البحث عن كتب
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="profile.php" class="btn btn-outline-success w-100">
                                        <i class="bi bi-person fs-4 d-block mb-2"></i>
                                        تعديل الملف الشخصي
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="change_password.php" class="btn btn-outline-warning w-100">
                                        <i class="bi bi-key fs-4 d-block mb-2"></i>
                                        تغيير كلمة المرور
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="logout.php" class="btn btn-outline-danger w-100">
                                        <i class="bi bi-box-arrow-right fs-4 d-block mb-2"></i>
                                        تسجيل الخروج
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>