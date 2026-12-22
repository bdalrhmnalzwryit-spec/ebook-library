<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'إدارة الكتب';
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
                        <a href="books.php" class="nav-link active">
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
                <h1 class="h2"><i class="bi bi-book"></i> إدارة الكتب</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="add_book.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> إضافة كتاب جديد
                    </a>
                </div>
            </div>
            
            <!-- رسائل النجاح/الخطأ -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $_GET['success']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $_GET['error']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <!-- فلترة وبحث -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="ابحث بعنوان الكتاب أو المؤلف" 
                                   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-select">
                                <option value="">جميع التصنيفات</option>
                                <?php
                                $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
                                $categories = $stmt->fetchAll();
                                foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                        <?php echo (isset($_GET['category']) && $_GET['category'] == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="sort" class="form-select">
                                <option value="newest" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : ''; ?>>الأحدث</option>
                                <option value="oldest" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'oldest') ? 'selected' : ''; ?>>الأقدم</option>
                                <option value="downloads" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'downloads') ? 'selected' : ''; ?>>الأكثر تحميلاً</option>
                                <option value="title" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'title') ? 'selected' : ''; ?>>حسب العنوان</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">بحث</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- جدول الكتب -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الغلاف</th>
                                    <th>عنوان الكتاب</th>
                                    <th>المؤلف</th>
                                    <th>التصنيف</th>
                                    <th>التاريخ</th>
                                    <th>التحميلات</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // بناء استعلام البحث
                                $sql = "SELECT b.*, c.name as category_name, u.username as uploader_name 
                                        FROM books b 
                                        LEFT JOIN categories c ON b.category_id = c.id 
                                        LEFT JOIN users u ON b.uploaded_by = u.id 
                                        WHERE 1=1";
                                $params = [];
                                
                                if (isset($_GET['search']) && !empty($_GET['search'])) {
                                    $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ?)";
                                    $searchTerm = "%" . $_GET['search'] . "%";
                                    $params[] = $searchTerm;
                                    $params[] = $searchTerm;
                                    $params[] = $searchTerm;
                                }
                                
                                if (isset($_GET['category']) && !empty($_GET['category'])) {
                                    $sql .= " AND b.category_id = ?";
                                    $params[] = $_GET['category'];
                                }
                                
                                // ترتيب النتائج
                                $orderBy = "b.created_at DESC";
                                if (isset($_GET['sort'])) {
                                    switch ($_GET['sort']) {
                                        case 'oldest':
                                            $orderBy = "b.created_at ASC";
                                            break;
                                        case 'downloads':
                                            $orderBy = "b.downloads DESC";
                                            break;
                                        case 'title':
                                            $orderBy = "b.title ASC";
                                            break;
                                    }
                                }
                                $sql .= " ORDER BY $orderBy";
                                
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute($params);
                                $books = $stmt->fetchAll();
                                
                                if (count($books) > 0):
                                    $counter = 1;
                                    foreach ($books as $book):
                                ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td>
                                            <?php if ($book['cover_image']): ?>
                                                <img src="<?php echo BASE_URL; ?>uploads/covers/<?php echo $book['cover_image']; ?>" 
                                                     alt="غلاف الكتاب" class="rounded" width="50" height="70" style="object-fit: cover;">
                                            <?php else: ?>
                                                <div class="rounded bg-secondary d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 70px;">
                                                    <i class="bi bi-book text-white"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo BASE_URL; ?>book.php?id=<?php echo $book['id']; ?>" class="text-decoration-none">
                                                <?php echo htmlspecialchars(substr($book['title'], 0, 30)); ?>
                                                <?php if (strlen($book['title']) > 30): ?>...<?php endif; ?>
                                            </a>
                                        </td>
                                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo htmlspecialchars($book['category_name']); ?></span>
                                        </td>
                                        <td><?php echo date('Y-m-d', strtotime($book['created_at'])); ?></td>
                                        <td>
                                            <span class="badge bg-success"><?php echo $book['downloads']; ?></span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?php echo BASE_URL; ?>book.php?id=<?php echo $book['id']; ?>" 
                                                   class="btn btn-info" target="_blank">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="edit_book.php?id=<?php echo $book['id']; ?>" 
                                                   class="btn btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="delete_book.php?id=<?php echo $book['id']; ?>" 
                                                   class="btn btn-danger" 
                                                   onclick="return confirm('هل أنت متأكد من حذف هذا الكتاب؟')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php 
                                    endforeach;
                                else: 
                                ?>
                                    <tr>
                                        <td colspan="8" class="text-center">لا توجد كتب</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- الترقيم الصفحي -->
                    <?php if (count($books) > 0): ?>
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1">السابق</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">التالي</a>
                            </li>
                        </ul>
                    </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>