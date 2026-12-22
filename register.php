<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// إذا كان المستخدم مسجلاً بالفعل، توجيهه إلى الصفحة الرئيسية
if ($auth->isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$page_title = 'تسجيل جديد';

// معالجة نموذج التسجيل
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = $_POST['full_name'];
    
    // التحقق من تطابق كلمتي المرور
    if ($password !== $confirm_password) {
        $error = 'كلمتا المرور غير متطابقتين';
    } else {
        // التحقق من قوة كلمة المرور
        if (strlen($password) < 6) {
            $error = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
        } else {
            $result = $auth->register($username, $email, $password, $full_name);
            
            if ($result['success']) {
                $_SESSION['message'] = $result['message'];
                header('Location: login.php?registered=1');
                exit();
            } else {
                $error = $result['message'];
            }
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
                    <h2 class="text-center mb-4"><i class="bi bi-person-plus"></i> تسجيل حساب جديد</h2>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">اسم المستخدم <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?php echo isset($_POST['username']) ? htmlspecialchars(string: $_POST['username']) : ''; ?>" 
                                           required>
                                </div>
                                <div class="form-text">يجب أن يكون اسم المستخدم فريداً</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="full_name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                                    <input type="text" class="form-control" id="full_name" name="full_name" 
                                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" 
                                           required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                       required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">كلمة المرور <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">يجب أن تكون 6 أحرف على الأقل</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">تأكيد كلمة المرور <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    أوافق على <a href="pages/terms.php" class="text-decoration-none">الشروط والأحكام</a> 
                                    و <a href="pages/privacy.php" class="text-decoration-none">سياسة الخصوصية</a>
                                </label>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-person-plus"></i> إنشاء حساب
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-4 text-center">
                        <p class="mb-0">
                            لديك حساب بالفعل؟ <a href="login.php" class="text-decoration-none fw-bold">سجل الدخول</a>
                        </p>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="text-muted mb-3">أو سجل باستخدام</p>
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
            
            <!-- فوائد التسجيل -->
            <div class="mt-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-success h-100">
                            <div class="card-body">
                                <h5 class="card-title text-success">
                                    <i class="bi bi-book"></i> كتب مجانية
                                </h5>
                                <p class="card-text">احصل على آلاف الكتب الإلكترونية مجاناً في مختلف المجالات.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-primary h-100">
                            <div class="card-body">
                                <h5 class="card-title text-primary">
                                    <i class="bi bi-download"></i> تحميل غير محدود
                                </h5>
                                <p class="card-text">قم بتحميل ما تشاء من الكتب بدون أي قيود أو حدود.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-warning h-100">
                            <div class="card-body">
                                <h5 class="card-title text-warning">
                                    <i class="bi bi-heart"></i> مفضلة
                                </h5>
                                <p class="card-text">احفظ الكتب المفضلة لديك لتصل إليها بسهولة لاحقاً.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-info h-100">
                            <div class="card-body">
                                <h5 class="card-title text-info">
                                    <i class="bi bi-bell"></i> متابعة
                                </h5>
                                <p class="card-text">تابع آخر الكتب المضافة وتحديثات المكتبة.</p>
                            </div>
                        </div>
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

setupPasswordToggle('password', 'togglePassword');
setupPasswordToggle('confirm_password', 'toggleConfirmPassword');
</script>

<?php include 'includes/footer.php'; ?>