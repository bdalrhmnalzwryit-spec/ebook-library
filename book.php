<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// التحقق من وجود معرف الكتاب
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$book_id = $_GET['id'];

// الحصول على بيانات الكتاب
$book = $functions->getBook($book_id);

if (!$book) {
    header('Location: index.php');
    exit();
}

$page_title = htmlspecialchars($book['title']);

// زيادة عدد مرات التحميل عند زيارة الصفحة
$functions->incrementDownloads($book_id);
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <!-- معلومات الكتاب -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <?php if ($book['cover_image']): ?>
                        <img src="<?php echo BASE_URL; ?>uploads/covers/<?php echo $book['cover_image']; ?>" 
                             alt="<?php echo htmlspecialchars($book['title']); ?>" 
                             class="img-fluid rounded mb-3" style="max-height: 400px;">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/300x450?text=لا+توجد+صورة" 
                             alt="لا توجد صورة" class="img-fluid rounded mb-3">
                    <?php endif; ?>
                    
                    <div class="d-grid gap-2">
                        <a href="download.php?id=<?php echo $book['id']; ?>" class="btn btn-primary btn-lg">
                            <i class="bi bi-download"></i> تحميل الكتاب
                        </a>
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#shareModal">
                            <i class="bi bi-share"></i> مشاركة
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- معلومات سريعة -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> معلومات سريعة</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong><i class="bi bi-book"></i> التصنيف:</strong>
                            <span class="float-start"><?php echo htmlspecialchars($book['category_name']); ?></span>
                        </li>
                        <li class="mb-2">
                            <strong><i class="bi bi-person"></i> المؤلف:</strong>
                            <span class="float-start"><?php echo htmlspecialchars($book['author']); ?></span>
                        </li>
                        <li class="mb-2">
                            <strong><i class="bi bi-calendar"></i> تاريخ الإضافة:</strong>
                            <span class="float-start"><?php echo date('Y-m-d', strtotime($book['created_at'])); ?></span>
                        </li>
                        <li class="mb-2">
                            <strong><i class="bi bi-download"></i> عدد التحميلات:</strong>
                            <span class="float-start badge bg-success"><?php echo $book['downloads']; ?></span>
                        </li>
                        <li class="mb-2">
                            <strong><i class="bi bi-upload"></i> تم رفعه بواسطة:</strong>
                            <span class="float-start"><?php echo htmlspecialchars($book['uploader_name']); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- تفاصيل الكتاب -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title"><?php echo htmlspecialchars($book['title']); ?></h1>
                    
                    <div class="mb-4">
                        <span class="badge bg-primary"><?php echo htmlspecialchars($book['category_name']); ?></span>
                        <span class="badge bg-secondary"><?php echo htmlspecialchars($book['author']); ?></span>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="bi bi-file-text"></i> وصف الكتاب</h5>
                        <p class="lead"><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="bi bi-download"></i> تحميل الكتاب</h5>
                        <div class="alert alert-success">
                            <h6><i class="bi bi-check-circle"></i> متاح للتحميل مجاناً</h6>
                            <p class="mb-2">حجم الملف: <strong>غير معروف</strong></p>
                            <p class="mb-0">صيغة الملف: <strong><?php echo strtoupper(pathinfo($book['file_path'], PATHINFO_EXTENSION)); ?></strong></p>
                        </div>
                        
                        <div class="d-flex gap-3">
                            <a href="download.php?id=<?php echo $book['id']; ?>" class="btn btn-primary btn-lg">
                                <i class="bi bi-download"></i> تحميل الآن
                            </a>
                            <button type="button" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-heart"></i> إضافة إلى المفضلة
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- معلومات تقنية -->
            <div class="row mt-4">
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="bi bi-tags"></i> معلومات تقنية</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tbody>
                                    <tr>
                                        <td><strong>صيغة الملف:</strong></td>
                                        <td><?php echo strtoupper(pathinfo($book['file_path'], PATHINFO_EXTENSION)); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>حجم الملف:</strong></td>
                                        <td>غير معروف</td>
                                    </tr>
                                    <tr>
                                        <td><strong>عدد الصفحات:</strong></td>
                                        <td>غير معروف</td>
                                    </tr>
                                    <tr>
                                        <td><strong>اللغة:</strong></td>
                                        <td>العربية</td>
                                    </tr>
                                    <tr>
                                        <td><strong>الحقوق:</strong></td>
                                        <td>مجاني للاستخدام الشخصي</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="bi bi-share"></i> مشاركة الكتاب</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-center gap-3">
                                <a href="#" class="btn btn-outline-primary">
                                    <i class="bi bi-facebook"></i> فيسبوك
                                </a>
                                <a href="#" class="btn btn-outline-info">
                                    <i class="bi bi-twitter"></i> تويتر
                                </a>
                                <a href="#" class="btn btn-outline-danger">
                                    <i class="bi bi-telegram"></i> تليجرام
                                </a>
                                <a href="#" class="btn btn-outline-success">
                                    <i class="bi bi-whatsapp"></i> واتساب
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- كتب مشابهة -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-bookmark"></i> كتب مشابهة</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php
                        // الحصول على كتب من نفس التصنيف
                        $stmt = $pdo->prepare("SELECT * FROM books WHERE category_id = ? AND id != ? ORDER BY created_at DESC LIMIT 3");
                        $stmt->execute([$book['category_id'], $book['id']]);
                        $similarBooks = $stmt->fetchAll();
                        
                        if (count($similarBooks) > 0):
                            foreach ($similarBooks as $similarBook):
                        ?>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="card-title"><?php echo htmlspecialchars(substr($similarBook['title'], 0, 30)); ?>...</h6>
                                        <p class="card-text text-muted small">
                                            <?php echo htmlspecialchars(substr($similarBook['description'], 0, 60)); ?>...
                                        </p>
                                        <a href="book.php?id=<?php echo $similarBook['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> عرض
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            endforeach;
                        else: 
                        ?>
                            <div class="col-12">
                                <p class="text-center text-muted">لا توجد كتب مشابهة</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal للمشاركة -->
<div class="modal fade" id="shareModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-share"></i> مشاركة الكتاب</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="shareUrl" class="form-label">رابط المشاركة</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="shareUrl" 
                               value="<?php echo BASE_URL; ?>book.php?id=<?php echo $book['id']; ?>" readonly>
                        <button class="btn btn-outline-secondary" type="button" onclick="copyShareUrl()">
                            <i class="bi bi-clipboard"></i> نسخ
                        </button>
                    </div>
                </div>
                
                <div class="text-center">
                    <p class="text-muted mb-3">مشاركة عبر:</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="btn btn-outline-info btn-lg">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-danger btn-lg">
                            <i class="bi bi-telegram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-success btn-lg">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="#" class="btn btn-outline-dark btn-lg">
                            <i class="bi bi-link-45deg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyShareUrl() {
    const shareUrl = document.getElementById('shareUrl');
    shareUrl.select();
    shareUrl.setSelectionRange(0, 99999);
    
    navigator.clipboard.writeText(shareUrl.value).then(() => {
        alert('تم نسخ الرابط إلى الحافظة');
    });
}
</script>

<?php include 'includes/footer.php'; ?>