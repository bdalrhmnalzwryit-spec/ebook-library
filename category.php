<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// التحقق من وجود معرف التصنيف
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$category_id = $_GET['id'];

// الحصول على بيانات التصنيف
$category = $functions->getCategory($category_id);

if (!$category) {
    header('Location: index.php');
    exit();
}

$page_title = 'تصنيف: ' . htmlspecialchars($category['name']);

// الحصول على الكتب في هذا التصنيف
$books = $functions->getBooksByCategory($category_id);

// معالجة الترقيم الصفحي
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// الحصول على العدد الإجمالي للكتب
$stmt = $pdo->prepare("SELECT COUNT(*) FROM books WHERE category_id = ?");
$stmt->execute([$category_id]);
$total_books = $stmt->fetchColumn();

// حساب عدد الصفحات
$total_pages = ceil($total_books / $limit);

// الحصول على الكتب للصفحة الحالية
$stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM books b 
                      LEFT JOIN categories c ON b.category_id = c.id 
                      WHERE b.category_id = ? 
                      ORDER BY b.created_at DESC 
                      LIMIT $limit OFFSET $offset");
$stmt->execute([$category_id]);
$books = $stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <!-- معلومات التصنيف -->
    <div class="card bg-light mb-5">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <div class="display-1 text-primary">
                        <i class="bi bi-folder"></i>
                    </div>
                </div>
                <div class="col-md-10">
                    <h1 class="display-6 fw-bold">تصنيف: <?php echo htmlspecialchars($category['name']); ?></h1>
                    <p class="lead"><?php echo nl2br(htmlspecialchars($category['description'])); ?></p>
                    <div class="d-flex gap-3">
                        <span class="badge bg-primary fs-6"><?php echo $total_books; ?> كتاب</span>
                        <a href="search.php" class="btn btn-outline-primary">جميع التصنيفات</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- الكتب في التصنيف -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h3">الكتب في هذا التصنيف</h2>
                <div class="btn-group" role="group">
                    <a href="search.php?category=<?php echo $category_id; ?>&sort=newest" class="btn btn-outline-secondary">الأحدث</a>
                    <a href="search.php?category=<?php echo $category_id; ?>&sort=downloads" class="btn btn-outline-secondary">الأكثر تحميلاً</a>
                    <a href="search.php?category=<?php echo $category_id; ?>&sort=title" class="btn btn-outline-secondary">حسب العنوان</a>
                </div>
            </div>
        </div>
        
        <?php if (count($books) > 0): ?>
            <?php foreach ($books as $book): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card book-card h-100">
                        <div class="position-relative">
                            <?php if ($book['cover_image']): ?>
                                <img src="<?php echo BASE_URL; ?>uploads/covers/<?php echo $book['cover_image']; ?>" 
                                     class="card-img-top book-cover" alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x450?text=لا+توجد+صورة" 
                                     class="card-img-top book-cover" alt="لا توجد صورة">
                            <?php endif; ?>
                            <span class="position-absolute top-0 start-0 m-2 category-badge">
                                <?php echo htmlspecialchars($book['category_name']); ?>
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars(substr($book['title'], 0, 40)); ?></h5>
                            <p class="card-text text-muted">
                                <i class="bi bi-person"></i> <?php echo htmlspecialchars($book['author']); ?>
                            </p>
                            <p class="card-text flex-grow-1">
                                <?php echo htmlspecialchars(substr($book['description'], 0, 80)); ?>
                                <?php if (strlen($book['description']) > 80): ?>...<?php endif; ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <small class="text-muted">
                                    <i class="bi bi-download"></i> <?php echo $book['downloads']; ?>
                                </small>
                                <div class="btn-group" role="group">
                                    <a href="book.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="download.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-success">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <!-- الترقيم الصفحي -->
            <?php if ($total_pages > 1): ?>
            <div class="col-12">
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="category.php?id=<?php echo $category_id; ?>&page=<?php echo $page-1; ?>">
                                    السابق
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="page-item disabled">
                                <span class="page-link">السابق</span>
                            </li>
                        <?php endif; ?>
                        
                        <?php
                        // عرض صفحات الترقيم
                        $start_page = max(1, $page - 2);
                        $end_page = min($total_pages, $page + 2);
                        
                        for ($i = $start_page; $i <= $end_page; $i++):
                        ?>
                            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link" href="category.php?id=<?php echo $category_id; ?>&page=<?php echo $i; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="category.php?id=<?php echo $category_id; ?>&page=<?php echo $page+1; ?>">
                                    التالي
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="page-item disabled">
                                <span class="page-link">التالي</span>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="bi bi-folder-x display-1 text-muted"></i>
                        </div>
                        <h3 class="mb-3">لا توجد كتب في هذا التصنيف</h3>
                        <p class="text-muted mb-4">
                            لم يتم إضافة أي كتب إلى تصنيف "<?php echo htmlspecialchars($category['name']); ?>" بعد.
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="search.php" class="btn btn-primary">
                                <i class="bi bi-arrow-right"></i> تصفح جميع الكتب
                            </a>
                            <a href="index.php" class="btn btn-outline-primary">
                                <i class="bi bi-house"></i> العودة للرئيسية
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- تصنيفات مشابهة -->
    <?php
    // الحصول على تصنيفات مشابهة (تصنيفات أخرى)
    $stmt = $pdo->query("SELECT c.*, 
                        (SELECT COUNT(*) FROM books WHERE category_id = c.id) as book_count 
                        FROM categories c 
                        WHERE c.id != $category_id 
                        ORDER BY book_count DESC 
                        LIMIT 6");
    $similar_categories = $stmt->fetchAll();
    
    if (count($similar_categories) > 0):
    ?>
    <div class="mt-5">
        <h3 class="mb-4">تصنيفات مشابهة</h3>
        <div class="row">
            <?php foreach ($similar_categories as $similar): ?>
                <div class="col-md-4 col-lg-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($similar['name']); ?></h5>
                            <p class="card-text text-muted">
                                <?php echo htmlspecialchars(substr($similar['description'], 0, 80)); ?>
                                <?php if (strlen($similar['description']) > 80): ?>...<?php endif; ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-primary"><?php echo $similar['book_count']; ?> كتاب</span>
                                <a href="category.php?id=<?php echo $similar['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-arrow-left"></i> استعرض
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>