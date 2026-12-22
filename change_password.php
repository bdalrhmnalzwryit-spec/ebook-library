<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// التحقق من تسجيل الدخول
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$page_title = 'تغيير كلمة المرور';
$user = $auth->getCurrentUser();

// معالجة نموذج تغيير كلمة المرور
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // التحقق من تطابق كلمتي المرور الجديدتين
    if ($new_password !== $confirm_password) {
        $error = 'كلمتا المرور الجديدتان غير متطابقتين';
    } elseif (strlen($new_password) < 6) {
        $error = 'كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل';
    } else {
        $result = $auth->updatePassword($user['id'], $current_password, $new_password);
        
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4"><i class="bi bi-key"></i> تغيير كلمة المرور</h2>
                    
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="current_password" class="form-label">كلمة المرور الحالية</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleCurrentPassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="new_password" class="form-label">كلمة المرور الجديدة</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleNewPassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">يجب أن تكون 6 أحرف على الأقل</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">تأكيد كلمة المرور الجديدة</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> تغيير كلمة المرور
                            </button>
                            <a href="dashboard.php" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <!-- نصائح أمنية -->
                    <div class="alert alert-info">
                        <h6><i class="bi bi-shield-check"></i> نصائح أمنية لكلمة المرور:</h6>
                        <ul class="mb-0">
                            <li>استخدم مزيجاً من الأحرف والأرقام والرموز</li>
                            <li>تجنب استخدام المعلومات الشخصية</li>
                            <li>استخدم كلمة مرور مختلفة لكل موقع</li>
                            <li>غير كلمة المرور بانتظام</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// إظهار/إخفاء كلمة المرور
function setupPasswordToggle(inputId, buttonId) {
    const passwordInput = document.getElementById(inputId);
    const toggleButton = document.getElementById(buttonId);
    
    if (toggleButton) {
        toggleButton.addEventListener('click', function() {
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    }
}

setupPasswordToggle('current_password', 'toggleCurrentPassword');
setupPasswordToggle('new_password', 'toggleNewPassword');
setupPasswordToggle('confirm_password', 'toggleConfirmPassword');
</script>

<?php include 'includes/footer.php'; ?>