<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'إدارة التصنيفات';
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
                        <a href="categories.php" class="nav-link active">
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
                <h1 class="h2"><i class="bi bi-grid"></i> إدارة التصنيفات</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="bi bi-plus-circle"></i> إضافة تصنيف جديد
                    </button>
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
            
            <!-- جدول التصنيفات -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم التصنيف</th>
                                    <th>الوصف</th>
                                    <th>عدد الكتب</th>
                                    <th>تاريخ الإضافة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->query("SELECT c.*, 
                                                    (SELECT COUNT(*) FROM books WHERE category_id = c.id) as book_count 
                                                    FROM categories c 
                                                    ORDER BY c.name");
                                $categories = $stmt->fetchAll();
                                
                                if (count($categories) > 0):
                                    $counter = 1;
                                    foreach ($categories as $category):
                                ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($category['name']); ?></strong>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars(substr($category['description'], 0, 50)); ?>
                                            <?php if (strlen($category['description']) > 50): ?>...<?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $category['book_count']; ?></span>
                                        </td>
                                        <td><?php echo date('Y-m-d', strtotime($category['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" class="btn btn-warning" 
                                                        data-bs-toggle="modal" data-bs-target="#editCategoryModal<?php echo $category['id']; ?>">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <a href="delete_category.php?id=<?php echo $category['id']; ?>" 
                                                   class="btn btn-danger" 
                                                   onclick="return confirm('هل أنت متأكد من حذف هذا التصنيف؟')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- Modal لتعديل التصنيف -->
                                    <div class="modal fade" id="editCategoryModal<?php echo $category['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="update_category.php" method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">تعديل التصنيف</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                                        
                                                        <div class="mb-3">
                                                            <label for="name<?php echo $category['id']; ?>" class="form-label">اسم التصنيف</label>
                                                            <input type="text" class="form-control" id="name<?php echo $category['id']; ?>" 
                                                                   name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label for="description<?php echo $category['id']; ?>" class="form-label">الوصف</label>
                                                            <textarea class="form-control" id="description<?php echo $category['id']; ?>" 
                                                                      name="description" rows="3"><?php echo htmlspecialchars($category['description']); ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php 
                                    endforeach;
                                else: 
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center">لا توجد تصنيفات</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal لإضافة تصنيف جديد -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="add_category.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">إضافة تصنيف جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">اسم التصنيف</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">الوصف</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary">إضافة التصنيف</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>