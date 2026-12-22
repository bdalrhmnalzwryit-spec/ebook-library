<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// التحقق من تسجيل الدخول
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$page_title = 'الملف الشخصي';

// الحصول على بيانات المستخدم الحالي
$user = $auth->getCurrentUser();

// معالجة تحديث الملف الشخصي
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $profile_picture = null;
    
    // رفع صورة الملف الشخصي إذا تم اختيارها
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $uploadResult = $functions->uploadFile(
            $_FILES['profile_picture'], 
            PROFILES_DIR, 
            ['jpg', 'jpeg', 'png', 'gif'],
            2097152 // 2MB
        );
        
        if ($uploadResult['success']) {
            $profile_picture = $uploadResult['file_name'];
            
            // حذف الصورة القديمة إذا كانت موجودة
            if ($user['profile_picture']) {
                @unlink(PROFILES_DIR . $user['profile_picture']);
            }
        } else {
            $profile_error = $uploadResult['message'];
        }
    }
    
    if (!isset($profile_error)) {
        $result = $auth->updateProfile($user['id'], $full_name, $email, $profile_picture);
        
        if ($result['success']) {
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = 'success';
            
            // تحديث بيانات المستخدم
            $user = $auth->getCurrentUser();
        } else {
            $profile_error = $result['message'];
        }
    }
}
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
                    <p class="text-muted">
                        <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($user['email']); ?>
                    </p>
                    <p class="mb-3">
                        <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                            <?php echo $user['role'] == 'admin' ? 'مدير' : 'مستخدم'; ?>
                        </span>
                    </p>
                    
                    <div class="list-group list-group-flush">
                        <a href="dashboard.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-speedometer2"></i> لوحة التحكم
                        </a>
                        <a href="profile.php" class="list-group-item list-group-item-action active">
                            <i class="bi bi-person"></i> الملف الشخصي
                        </a>
                        <a href="change_password.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-key"></i> تغيير كلمة المرور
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
            <!-- رسائل النجاح/الخطأ -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
            <?php endif; ?>
            
            <?php if (isset($profile_error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $profile_error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person"></i> معلومات الملف الشخصي</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="full_name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" 
                                           value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="username" class="form-label">اسم المستخدم</label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?php echo htmlspecialchars($user['username']); ?>" readonly disabled>
                                    <div class="form-text">لا يمكن تغيير اسم المستخدم</div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="profile_picture" class="form-label">صورة الملف الشخصي</label>
                                    <div class="border rounded p-3 text-center mb-2">
                                        <?php if ($user['profile_picture']): ?>
                                            <img id="profilePreview" src="<?php echo BASE_URL; ?>uploads/profiles/<?php echo $user['profile_picture']; ?>" 
                                                 alt="صورة الملف الشخصي" class="img-fluid rounded" style="max-height: 200px;">
                                        <?php else: ?>
                                            <img id="profilePreview" src="https://via.placeholder.com/200x200?text=صورة+الملف+الشخصي" 
                                                 alt="صورة الملف الشخصي" class="img-fluid rounded" style="max-height: 200px;">
                                        <?php endif; ?>
                                    </div>
                                    <input type="file" class="form-control" id="profile_picture" name="profile_picture" 
                                           accept="image/*" onchange="previewImage(this, 'profilePreview')">
                                    <div class="form-text">الصيغ المسموحة: JPG, PNG, GIF. الحد الأقصى: 2MB</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" name="update_profile" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> حفظ التغييرات
                            </button>
                            <a href="profile.php" class="btn btn-secondary btn-lg">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- معلومات إضافية -->
            <div class="row mt-4">
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="bi bi-info-circle"></i> معلومات الحساب</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong><i class="bi bi-person-badge"></i> اسم المستخدم:</strong>
                                    <span class="float-start"><?php echo htmlspecialchars($user['username']); ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong><i class="bi bi-calendar"></i> تاريخ التسجيل:</strong>
                                    <span class="float-start"><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong><i class="bi bi-clock"></i> آخر دخول:</strong>
                                    <span class="float-start">
                                        <?php echo $user['last_login'] ? date('Y-m-d H:i:s', strtotime($user['last_login'])) : 'لم يسجل دخول بعد'; ?>
                                    </span>
                                </li>
                                <li class="mb-2">
                                    <strong><i class="bi bi-shield"></i> دور الحساب:</strong>
                                    <span class="float-start">
                                        <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                                            <?php echo $user['role'] == 'admin' ? 'مدير' : 'مستخدم'; ?>
                                        </span>
                                    </span>
                                </li>
                                <li class="mb-2">
                                    <strong><i class="bi bi-toggle-on"></i> حالة الحساب:</strong>
                                    <span class="float-start">
                                        <span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'warning'; ?>">
                                            <?php echo $user['is_active'] ? 'نشط' : 'غير نشط'; ?>
                                        </span>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="bi bi-graph-up"></i> إحصائيات المستخدم</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <?php
                                // عدد الكتب المرفوعة
                                $stmt = $pdo->prepare("SELECT COUNT(*) FROM books WHERE uploaded_by = ?");
                                $stmt->execute([$user['id']]);
                                $uploaded_books = $stmt->fetchColumn();
                                ?>
                                <li class="mb-2">
                                    <strong><i class="bi bi-book"></i> الكتب المرفوعة:</strong>
                                    <span class="float-start badge bg-primary"><?php echo $uploaded_books; ?></span>
                                </li>
                                
                                <?php
                                // عدد التحميلات
                                $stmt = $pdo->prepare("SELECT SUM(downloads) FROM books WHERE uploaded_by = ?");
                                $stmt->execute([$user['id']]);
                                $total_downloads = $stmt->fetchColumn() ?: 0;
                                ?>
                                <li class="mb-2">
                                    <strong><i class="bi bi-download"></i> إجمالي التحميلات:</strong>
                                    <span class="float-start badge bg-success"><?php echo $total_downloads; ?></span>
                                </li>
                                
                                <?php
                                // عدد الكتب المفضلة
                                $stmt = $pdo->prepare("SELECT COUNT(*) FROM favorites WHERE user_id = ?");
                                $stmt->execute([$user['id']]);
                                $favorite_books = $stmt->fetchColumn();
                                ?>
                                <li class="mb-2">
                                    <strong><i class="bi bi-heart"></i> الكتب المفضلة:</strong>
                                    <span class="float-start badge bg-danger"><?php echo $favorite_books; ?></span>
                                </li>
                                
                                <?php
                                // عدد التقييمات
                                $stmt = $pdo->prepare("SELECT COUNT(*) FROM ratings WHERE user_id = ?");
                                $stmt->execute([$user['id']]);
                                $total_ratings = $stmt->fetchColumn();
                                ?>
                                <li class="mb-2">
                                    <strong><i class="bi bi-star"></i> التقييمات:</strong>
                                    <span class="float-start badge bg-warning"><?php echo $total_ratings; ?></span>
                                </li>
                                
                                <?php
                                // عدد التعليقات
                                $stmt = $pdo->prepare("SELECT COUNT(*) FROM comments WHERE user_id = ?");
                                $stmt->execute([$user['id']]);
                                $total_comments = $stmt->fetchColumn();
                                ?>
                                <li class="mb-2">
                                    <strong><i class="bi bi-chat"></i> التعليقات:</strong>
                                    <span class="float-start badge bg-info"><?php echo $total_comments; ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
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
    } else {
        // إعادة تعيين إلى الصورة الأصلية إذا لم يتم اختيار ملف
        <?php if ($user['profile_picture']): ?>
            preview.src = "<?php echo BASE_URL; ?>uploads/profiles/<?php echo $user['profile_picture']; ?>";
        <?php else: ?>
            preview.src = "https://via.placeholder.com/200x200?text=صورة+الملف+الشخصي";
        <?php endif; ?>
    }
}
</script>

<?php include 'includes/footer.php'; ?>