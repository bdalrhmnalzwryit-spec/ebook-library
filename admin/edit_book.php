<?php
require_once '../includes/config.php';
requireAdmin();

// التحقق من وجود معرف الكتاب
if (!isset($_GET['id'])) {
    header('Location: books.php');
    exit();
}

$book_id = $_GET['id'];

// الحصول على بيانات الكتاب
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

if (!$book) {
    header('Location: books.php');
    exit();
}

$page_title = 'تعديل كتاب: ' . htmlspecialchars($book['title']);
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
                <h1 class="h2"><i class="bi bi-pencil"></i> تعديل كتاب: <?php echo htmlspecialchars($book['title']); ?></h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="books.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-right"></i> العودة إلى قائمة الكتب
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
            
            <!-- نموذج تعديل الكتاب -->
            <div class="card">
                <div class="card-body">
                    <form action="process_edit_book.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label">عنوان الكتاب <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="<?php echo htmlspecialchars($book['title']); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="author" class="form-label">المؤلف <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="author" name="author" 
                                           value="<?php echo htmlspecialchars($book['author']); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">وصف الكتاب</label>
                                    <textarea class="form-control" id="description" name="description" rows="5"><?php echo htmlspecialchars($book['description']); ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">التصنيف <span class="text-danger">*</span></label>
                                    <select class="form-select" id="category_id" name="category_id" required>
                                        <option value="">اختر تصنيفاً</option>
                                        <?php
                                        $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
                                        $categories = $stmt->fetchAll();
                                        foreach ($categories as $category): ?>
                                            <option value="<?php echo $category['id']; ?>" 
                                                <?php echo $book['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($category['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <!-- معاينة صورة الغلاف الحالية -->
                                <div class="mb-3">
                                    <label class="form-label">صورة الغلاف الحالية</label>
                                    <div class="border rounded p-3 text-center mb-2">
                                        <?php if ($book['cover_image']): ?>
                                            <img id="coverPreview" src="<?php echo BASE_URL; ?>uploads/covers/<?php echo $book['cover_image']; ?>" 
                                                 alt="صورة الغلاف الحالية" class="img-fluid rounded" style="max-height: 300px;">
                                        <?php else: ?>
                                            <img id="coverPreview" src="https://via.placeholder.com/200x300?text=لا+توجد+صورة" 
                                                 alt="لا توجد صورة" class="img-fluid rounded" style="max-height: 300px;">
                                        <?php endif; ?>
                                    </div>
                                    
                                    <label for="cover_image" class="form-label">تغيير صورة الغلاف</label>
                                    <input type="file" class="form-control" id="cover_image" name="cover_image" 
                                           accept="image/*" onchange="previewImage(this, 'coverPreview')">
                                    <div class="form-text">اتركه فارغاً للحفاظ على الصورة الحالية. الصيغ المسموحة: JPG, PNG, GIF. الحد الأقصى: 5MB</div>
                                </div>
                                
                                <!-- معلومات ملف الكتاب الحالي -->
                                <div class="mb-3">
                                    <label class="form-label">ملف الكتاب الحالي</label>
                                    <?php if ($book['file_path']): ?>
                                        <div class="alert alert-success">
                                            <i class="bi bi-file-earmark-text"></i> 
                                            الملف الحالي: <?php echo htmlspecialchars($book['file_path']); ?>
                                            <br>
                                            <small>عدد مرات التحميل: <?php echo $book['downloads']; ?></small>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-warning">
                                            <i class="bi bi-exclamation-triangle"></i> لا يوجد ملف كتاب
                                        </div>
                                    <?php endif; ?>
                                    
                                    <label for="book_file" class="form-label">تغيير ملف الكتاب</label>
                                    <input type="file" class="form-control" id="book_file" name="book_file" 
                                           accept=".pdf,.epub,.mobi,.doc,.docx">
                                    <div class="form-text">اتركه فارغاً للحفاظ على الملف الحالي. الصيغ المسموحة: PDF, EPUB, MOBI, DOC, DOCX. الحد الأقصى: 50MB</div>
                                </div>
                                
                                <!-- معلومات إضافية -->
                                <div class="alert alert-info">
                                    <h6><i class="bi bi-info-circle"></i> معلومات الكتاب:</h6>
                                    <ul class="mb-0">
                                        <li>تاريخ الإضافة: <?php echo date('Y-m-d', strtotime($book['created_at'])); ?></li>
                                        <li>آخر تحديث: <?php echo $book['updated_at'] ? date('Y-m-d', strtotime($book['updated_at'])) : 'لم يتم التحديث'; ?></li>
                                        <li>عدد مرات التحميل: <?php echo $book['downloads']; ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> حفظ التغييرات
                            </button>
                            <a href="books.php" class="btn btn-secondary btn-lg">إلغاء</a>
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
    } else {
        // إعادة تعيين إلى الصورة الأصلية إذا لم يتم اختيار ملف
        <?php if ($book['cover_image']): ?>
            preview.src = "<?php echo BASE_URL; ?>uploads/covers/<?php echo $book['cover_image']; ?>";
        <?php else: ?>
            preview.src = "https://via.placeholder.com/200x300?text=لا+توجد+صورة";
        <?php endif; ?>
    }
}
</script>

<?php include '../includes/footer.php'; ?>