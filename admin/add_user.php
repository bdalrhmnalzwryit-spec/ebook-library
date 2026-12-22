<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'إضافة مستخدم جديد';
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
                        <a href="add_user.php" class="nav-link active">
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
                <h1 class="h2"><i class="bi bi-person-plus"></i> إضافة مستخدم جديد</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="users.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-right"></i> العودة إلى قائمة المستخدمين
                    </a>
                </div>
            </div>
            
            <!-- رسائل النجاح/الخطأ -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
            <?php endif; ?>
            
            <!-- نموذج إضافة مستخدم -->
            <div class="card">
                <div class="card-body">
                    <form action="process_add_user.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="username" class="form-label">اسم المستخدم <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                    <div class="form-text">يجب أن يكون اسم المستخدم فريداً</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="full_name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">كلمة المرور <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <div class="form-text">يجب أن تكون كلمة المرور至少 6 أحرف</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">تأكيد كلمة المرور <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <!-- صورة الملف الشخصي -->
                                <div class="mb-3">
                                    <label for="profile_picture" class="form-label">صورة الملف الشخصي</label>
                                    <div class="border rounded p-3 text-center mb-2">
                                        <img id="profilePreview" src="https://via.placeholder.com/150x150?text=صورة+الملف+الشخصي" 
                                             alt="معاينة صورة الملف الشخصي" class="rounded-circle" width="150" height="150" style="object-fit: cover;">
                                    </div>
                                    <input type="file" class="form-control" id="profile_picture" name="profile_picture" 
                                           accept="image/*" onchange="previewImage(this, 'profilePreview')">
                                    <div class="form-text">الصيغ المسموحة: JPG, PNG, GIF. الحد الأقصى: 2MB</div>
                                </div>
                                
                                <!-- إعدادات المستخدم -->
                                <div class="mb-3">
                                    <label for="role" class="form-label">الدور <span class="text-danger">*</span></label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="user">مستخدم</option>
                                        <option value="admin">مدير</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="is_active" class="form-label">الحالة <span class="text-danger">*</span></label>
                                    <select class="form-select" id="is_active" name="is_active" required>
                                        <option value="1">نشط</option>
                                        <option value="0">غير نشط</option>
                                    </select>
                                </div>
                                
                                <!-- معلومات إضافية -->
                                <div class="alert alert-info">
                                    <h6><i class="bi bi-info-circle"></i> ملاحظات:</h6>
                                    <ul class="mb-0">
                                        <li>الحقول التي تحمل علامة * إلزامية</li>
                                        <li>يمكن للمستخدم تغيير كلمة المرور لاحقاً</li>
                                        <li>المستخدمون غير النشطين لا يمكنهم تسجيل الدخول</li>
                                        <li>يمكن تغيير الدور لاحقاً</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-person-plus"></i> إضافة المستخدم
                            </button>
                            <button type="reset" class="btn btn-secondary btn-lg">مسح النموذج</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
        }
        
        reader.readAsDataURL(file);
    }
}
</script>

<?php include '../includes/footer.php'; ?>