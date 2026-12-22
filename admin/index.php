<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'لوحة الإدارة';
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- الشريط الجانبي -->
        <div class="col-md-3 col-lg-2 sidebar p-0">
            <div class="d-flex flex-column flex-shrink-0 p-3 bg-light h-100">
                <a href="<?php echo BASE_URL; ?>admin/" class="d-flex align-items-center mb-3 link-dark text-decoration-none">
                    <i class="bi bi-shield-check fs-4 me-2"></i>
                    <span class="fs-5 fw-bold">لوحة الإدارة</span>
                </a>
                <hr>
                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="bi bi-speedometer2 me-2"></i>لوحة التحكم
                        </a>
                    </li>
                    <li>
                        <a href="users.php" class="nav-link">
                            <i class="bi bi-people me-2"></i>إدارة المستخدمين
                        </a>
                    </li>
                    <li>
                        <a href="books.php" class="nav-link">
                            <i class="bi bi-book me-2"></i>إدارة الكتب
                        </a>
                    </li>
                    <li>
                        <a href="categories.php" class="nav-link">
                            <i class="bi bi-grid me-2"></i>إدارة التصنيفات
                        </a>
                    </li>
                    <li>
                        <a href="add_book.php" class="nav-link">
                            <i class="bi bi-plus-circle me-2"></i>إضافة كتاب جديد
                        </a>
                    </li>
                    <li>
                        <a href="add_user.php" class="nav-link">
                            <i class="bi bi-person-plus me-2"></i>إضافة مستخدم
                        </a>
                    </li>
                </ul>
                <hr>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center link-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-2"></i>
                        <strong><?php echo $_SESSION['full_name']; ?></strong>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>profile.php"><i class="bi bi-person"></i> الملف الشخصي</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>dashboard.php"><i class="bi bi-speedometer2"></i> لوحة المستخدم</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>logout.php"><i class="bi bi-box-arrow-right"></i> تسجيل الخروج</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- المحتوى الرئيسي -->
        <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">مرحباً بك في لوحة الإدارة</h1>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-info">
                        <h4><i class="bi bi-info-circle"></i> تعليمات سريعة</h4>
                        <p>استخدم القائمة الجانبية للوصول إلى أقسام لوحة الإدارة المختلفة.</p>
                        <ul>
                            <li><strong>لوحة التحكم:</strong> عرض إحصائيات النظام</li>
                            <li><strong>إدارة المستخدمين:</strong> عرض، تعديل، وحذف المستخدمين</li>
                            <li><strong>إدارة الكتب:</strong> إدارة جميع الكتب في المكتبة</li>
                            <li><strong>إدارة التصنيفات:</strong> إدارة تصنيفات الكتب</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">إجمالي الكتب</h6>
                                    <?php
                                    $stmt = $pdo->query(query: "SELECT COUNT(*) FROM books");
                                    $totalBooks = $stmt->fetchColumn();
                                    ?>
                                    <h3><?php echo $totalBooks; ?></h3>
                                </div>
                                <i class="bi bi-book fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">إجمالي المستخدمين</h6>
                                    <?php
                                    $stmt = $pdo->query(query: "SELECT COUNT(*) FROM users");
                                    $totalUsers = $stmt->fetchColumn();
                                    ?>
                                    <h3><?php echo $totalUsers; ?></h3>
                                </div>
                                <i class="bi bi-people fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">إجمالي التحميلات</h6>
                                    <?php
                                    $stmt = $pdo->query(query: "SELECT SUM(downloads) FROM books");
                                    $totalDownloads = $stmt->fetchColumn() ?: 0;
                                    ?>
                                    <h3><?php echo $totalDownloads; ?></h3>
                                </div>
                                <i class="bi bi-download fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title">التصنيفات</h6>
                                    <?php
                                    $stmt = $pdo->query(query: "SELECT COUNT(*) FROM categories");
                                    $totalCategories = $stmt->fetchColumn();
                                    ?>
                                    <h3><?php echo $totalCategories; ?></h3>
                                </div>
                                <i class="bi bi-grid fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-clock-history"></i> أحدث الكتب المضافة</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>عنوان الكتاب</th>
                                            <th>المؤلف</th>
                                            <th>التاريخ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $stmt = $pdo->query(query: "SELECT * FROM books ORDER BY created_at DESC LIMIT 5");
                                        $recentBooks = $stmt->fetchAll();
                                        foreach ($recentBooks as $book): ?>
                                            <tr>
                                                <td>
                                                    <a href="<?php echo BASE_URL; ?>book.php?id=<?php echo $book['id']; ?>">
                                                        <?php echo htmlspecialchars(string: substr(string: $book['title'], offset: 0, length: 30)); ?>...
                                                    </a>
                                                </td>
                                                <td><?php echo htmlspecialchars(string: $book['author']); ?></td>
                                                <td><?php echo date(format: 'Y-m-d', timestamp: strtotime(datetime: $book['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-person-plus"></i> أحدث المستخدمين</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>اسم المستخدم</th>
                                            <th>البريد الإلكتروني</th>
                                            <th>الدور</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
                                        $recentUsers = $stmt->fetchAll();
                                        foreach ($recentUsers as $user): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars(string: $user['username']); ?></td>
                                                <td><?php echo htmlspecialchars(string: $user['email']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                                                        <?php echo $user['role'] == 'admin' ? 'مدير' : 'مستخدم'; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>