<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'إدارة المستخدمين';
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
                        <a href="users.php" class="nav-link active">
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
                <h1 class="h2"><i class="bi bi-people"></i> إدارة المستخدمين</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="add_user.php" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i> إضافة مستخدم جديد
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
                            <input type="text" name="search" class="form-control" placeholder="ابحث باسم المستخدم أو البريد الإلكتروني" 
                                   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="role" class="form-select">
                                <option value="">جميع الأدوار</option>
                                <option value="admin" <?php echo (isset($_GET['role']) && $_GET['role'] == 'admin') ? 'selected' : ''; ?>>مدير</option>
                                <option value="user" <?php echo (isset($_GET['role']) && $_GET['role'] == 'user') ? 'selected' : ''; ?>>مستخدم</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">جميع الحالات</option>
                                <option value="active" <?php echo (isset($_GET['status']) && $_GET['status'] == 'active') ? 'selected' : ''; ?>>نشط</option>
                                <option value="inactive" <?php echo (isset($_GET['status']) && $_GET['status'] == 'inactive') ? 'selected' : ''; ?>>غير نشط</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">بحث</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- جدول المستخدمين -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم المستخدم</th>
                                    <th>الاسم الكامل</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الدور</th>
                                    <th>الحالة</th>
                                    <th>تاريخ التسجيل</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // بناء استعلام البحث
                                $sql = "SELECT * FROM users WHERE 1=1";
                                $params = [];
                                
                                if (isset($_GET['search']) && !empty($_GET['search'])) {
                                    $sql .= " AND (username LIKE ? OR email LIKE ? OR full_name LIKE ?)";
                                    $searchTerm = "%" . $_GET['search'] . "%";
                                    $params[] = $searchTerm;
                                    $params[] = $searchTerm;
                                    $params[] = $searchTerm;
                                }
                                
                                if (isset($_GET['role']) && !empty($_GET['role'])) {
                                    $sql .= " AND role = ?";
                                    $params[] = $_GET['role'];
                                }
                                
                                if (isset($_GET['status']) && !empty($_GET['status'])) {
                                    if ($_GET['status'] == 'active') {
                                        $sql .= " AND is_active = 1";
                                    } else {
                                        $sql .= " AND is_active = 0";
                                    }
                                }
                                
                                $sql .= " ORDER BY created_at DESC";
                                
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute($params);
                                $users = $stmt->fetchAll();
                                
                                if (count($users) > 0):
                                    $counter = 1;
                                    foreach ($users as $user):
                                ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if ($user['profile_picture']): ?>
                                                    <img src="<?php echo BASE_URL; ?>uploads/profiles/<?php echo $user['profile_picture']; ?>" 
                                                         alt="صورة الملف الشخصي" class="rounded-circle me-2" width="40" height="40">
                                                <?php else: ?>
                                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-2" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="bi bi-person text-white"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <?php echo htmlspecialchars($user['username']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                                                <?php echo $user['role'] == 'admin' ? 'مدير' : 'مستخدم'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'warning'; ?>">
                                                <?php echo $user['is_active'] ? 'نشط' : 'غير نشط'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date(format: 'Y-m-d', timestamp: strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="#" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#viewUserModal<?php echo $user['id']; ?>">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editUserModal<?php echo $user['id']; ?>">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                    <a href="delete_user.php?id=<?php echo $user['id']; ?>" 
                                                       class="btn btn-danger" 
                                                       onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- Modal لعرض تفاصيل المستخدم -->
                                    <div class="modal fade" id="viewUserModal<?php echo $user['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">تفاصيل المستخدم</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="text-center mb-3">
                                                        <?php if ($user['profile_picture']): ?>
                                                            <img src="<?php echo BASE_URL; ?>uploads/profiles/<?php echo $user['profile_picture']; ?>" 
                                                                 alt="صورة الملف الشخصي" class="rounded-circle" width="100" height="100">
                                                        <?php else: ?>
                                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto" 
                                                                 style="width: 100px; height: 100px;">
                                                                <i class="bi bi-person text-white fs-1"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6 mb-2">
                                                            <strong>اسم المستخدم:</strong>
                                                            <p><?php echo htmlspecialchars($user['username']); ?></p>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>الاسم الكامل:</strong>
                                                            <p><?php echo htmlspecialchars($user['full_name']); ?></p>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>البريد الإلكتروني:</strong>
                                                            <p><?php echo htmlspecialchars($user['email']); ?></p>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>الدور:</strong>
                                                            <p>
                                                                <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                                                                    <?php echo $user['role'] == 'admin' ? 'مدير' : 'مستخدم'; ?>
                                                                </span>
                                                            </p>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>الحالة:</strong>
                                                            <p>
                                                                <span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'warning'; ?>">
                                                                    <?php echo $user['is_active'] ? 'نشط' : 'غير نشط'; ?>
                                                                </span>
                                                            </p>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>تاريخ التسجيل:</strong>
                                                            <p><?php echo date('Y-m-d H:i:s', strtotime($user['created_at'])); ?></p>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>آخر دخول:</strong>
                                                            <p><?php echo $user['last_login'] ? date('Y-m-d H:i:s', strtotime($user['last_login'])) : 'لم يسجل دخول بعد'; ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Modal لتعديل المستخدم -->
                                    <div class="modal fade" id="editUserModal<?php echo $user['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="update_user.php" method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">تعديل المستخدم</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        
                                                        <div class="mb-3">
                                                            <label for="full_name<?php echo $user['id']; ?>" class="form-label">الاسم الكامل</label>
                                                            <input type="text" class="form-control" id="full_name<?php echo $user['id']; ?>" 
                                                                   name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label for="email<?php echo $user['id']; ?>" class="form-label">البريد الإلكتروني</label>
                                                            <input type="email" class="form-control" id="email<?php echo $user['id']; ?>" 
                                                                   name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label for="role<?php echo $user['id']; ?>" class="form-label">الدور</label>
                                                            <select class="form-select" id="role<?php echo $user['id']; ?>" name="role" required>
                                                                <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>مستخدم</option>
                                                                <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>مدير</option>
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label for="is_active<?php echo $user['id']; ?>" class="form-label">الحالة</label>
                                                            <select class="form-select" id="is_active<?php echo $user['id']; ?>" name="is_active" required>
                                                                <option value="1" <?php echo $user['is_active'] ? 'selected' : ''; ?>>نشط</option>
                                                                <option value="0" <?php echo !$user['is_active'] ? 'selected' : ''; ?>>غير نشط</option>
                                                            </select>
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
                                        <td colspan="8" class="text-center">لا توجد مستخدمين</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- الترقيم الصفحي -->
                    <?php if (count($users) > 0): ?>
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