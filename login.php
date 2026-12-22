<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// إذا كان المستخدم مسجلاً بالفعل، توجيهه إلى الصفحة الرئيسية
if ($auth->isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$page_title = 'تسجيل الدخول';

// معالجة نموذج تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $result = $auth->login(username: $username, password: $password);
    
    if ($result['success']) {
        $_SESSION['message'] = $result['message'];
        header(header: 'Location: index.php');
        exit();
    } else {
        $error = $result['message'];
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4"><i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول</h2>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['registered'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            تم تسجيل حسابك بنجاح! يمكنك الآن تسجيل الدخول.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['logout'])): ?>
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            تم تسجيل الخروج بنجاح.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label">اسم المستخدم أو البريد الإلكتروني</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?php echo isset($_POST['username']) ? htmlspecialchars(string: $_POST['username']) : ''; ?>" 
                                       required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">كلمة المرور</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">تذكرني</label>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-4 text-center">
                        <p class="mb-2">
                            <a href="forgot_password.php" class="text-decoration-none">نسيت كلمة المرور؟</a>
                        </p>
                        <p class="mb-0">
                            ليس لديك حساب؟ <a href="register.php" class="text-decoration-none fw-bold">سجل الآن</a>
                        </p>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="text-muted mb-3">أو سجل الدخول باستخدام</p>
                        <div class="d-flex justify-content-center gap-3">
                            <button type="button" class="btn btn-outline-primary">
                                <i class="bi bi-google"></i> جوجل
                            </button>
                            <button type="button" class="btn btn-outline-info">
                                <i class="bi bi-twitter"></i> تويتر
                            </button>
                            <button type="button" class="btn btn-outline-dark">
                                <i class="bi bi-github"></i> جيت هاب
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- معلومات إضافية -->
            <div class="mt-4 text-center">
                <div class="alert alert-info">
                    <h5><i class="bi bi-info-circle"></i> لماذا يجب أن تسجل دخولك؟</h5>
                    <ul class="mb-0 text-start">
                        <li>تحميل الكتب الإلكترونية مجاناً</li>
                        <li>حفظ الكتب المفضلة</li>
                        <li>متابعة آخر الكتب المضافة</li>
                        <li>المشاركة في التقييمات والتعليقات</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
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
</script>

<?php include 'includes/footer.php'; ?>