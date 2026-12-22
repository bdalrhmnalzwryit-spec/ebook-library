<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'بحث عن الكتب';

// الحصول على معايير البحث
$search_query = isset($_GET['q']) ? $_GET['q'] : '';
$category_id = isset($_GET['category']) ? $_GET['category'] : '';
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// بناء استعلام البحث
$sql = "SELECT b.*, c.name as category_name FROM books b 
        LEFT JOIN categories c ON b.category_id = c.id 
        WHERE 1=1";
$params = [];

if (!empty($search_query)) {
    $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ?)";
    $search_term = "%$search_query%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if (!empty($category_id)) {
    $sql .= " AND b.category_id = ?";
    $params[] = $category_id;
}

// إضافة الترتيب
switch ($sort_by) {
    case 'oldest':
        $sql .= " ORDER BY b.created_at ASC";
        break;
    case 'downloads':
        $sql .= " ORDER BY b.downloads DESC";
        break;
    case 'title':
        $sql .= " ORDER BY b.title ASC";
        break;
    default:
        $sql .= " ORDER BY b.created_at DESC";
        break;
}

// استعلام الحصول على العدد الإجمالي
$count_sql = str_replace("b.*, c.name as category_name", "COUNT(*) as total", $sql);
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_books = $count_stmt->fetchColumn();

// إضافة الترقيم الصفحي
$sql .= " LIMIT $limit OFFSET $offset";

// تنفيذ الاستعلام
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

// حساب عدد الصفحات
$total_pages = ceil($total_books / $limit);
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <!-- شريط البحث والتقنيات -->
        <div class="col-md-3 mb-4">
            <div class="card sidebar">
                <div class="card-body">
                    <h5 class="card-title mb-4"><i class="bi bi-search"></i> بحث متقدم</h5>
                    
                    <form method="GET" action="">
                        <div class="mb-3">
                            <label for="q" class="form-label">كلمة البحث</label>
                            <input type="text" class="form-control" id="q" name="q" 
                                   value="<?php echo htmlspecialchars($search_query); ?>"
                                   placeholder="ابحث عن كتاب...">
                        </div>
                        
                        <div class="mb-3">
                            <label for="category" class="form-label">التصنيف</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">جميع التصنيفات</option>
                                <?php
                                $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
                                $categories = $stmt->fetchAll();
                                foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                        <?php echo ($category_id == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="sort" class="form-label">ترتيب حسب</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="newest" <?php echo ($sort_by == 'newest') ? 'selected' : ''; ?>>الأحدث</option>
                                <option value="oldest" <?php echo ($sort_by == 'oldest') ? 'selected' : ''; ?>>الأقدم</option>
                                <option value="downloads" <?php echo ($sort_by == 'downloads') ? 'selected' : ''; ?>>الأكثر تحميلاً</option>
                                <option value="title" <?php echo ($sort_by == 'title') ? 'selected' : ''; ?>>حسب العنوان</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> بحث
                            </button>
                            <a href="search.php" class="btn btn-outline-secondary">إعادة تعيين</a>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <!-- التصنيفات -->
                    <h6 class="mb-3"><i class="bi bi-grid"></i> التصنيفات</h6>
                    <div class="list-group list-group-flush">
                        <a href="search.php" class="list-group-item list-group-item-action <?php echo empty($category_id) ? 'active' : ''; ?>">
                            جميع التصنيفات
                            <span class="badge bg-primary float-start">
                                <?php
                                $stmt = $pdo->query("SELECT COUNT(*) FROM books");
                                echo $stmt->fetchColumn();
                                ?>
                            </span>
                        </a>
                        <?php
                        $stmt = $pdo->query("SELECT c.*, 
                                            (SELECT COUNT(*) FROM books WHERE category_id = c.id) as book_count 
                                            FROM categories c 
                                            ORDER BY book_count DESC LIMIT 10");
                        $popular_categories = $stmt->fetchAll();
                        
                        foreach ($popular_categories as $cat): ?>
                            <a href="search.php?category=<?php echo $cat['id']; ?>" 
                               class="list-group-item list-group-item-action <?php echo ($category_id == $cat['id']) ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($cat['name']); ?>
                                <span class="badge bg-primary float-start"><?php echo $cat['book_count']; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- الكتب الأكثر تحميلاً -->
                    <hr class="my-4">
                    <h6 class="mb-3"><i class="bi bi-trophy"></i> الأكثر تحميلاً</h6>
                    <div class="list-group list-group-flush">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM books ORDER BY downloads DESC LIMIT 5");
                        $top_books = $stmt->fetchAll();
                        
                        foreach ($top_books as $top_book): ?>
                            <a href="book.php?id=<?php echo $top_book['id']; ?>" class="list-group-item list-group-item-action">
                                <?php echo htmlspecialchars(substr($top_book['title'], 0, 25)); ?>...
                                <span class="badge bg-success float-start"><?php echo $top_book['downloads']; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- نتائج البحث -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3">
                        <i class="bi bi-search"></i> 
                        <?php if (!empty($search_query)): ?>
                            نتائج البحث عن: "<?php echo htmlspecialchars($search_query); ?>"
                        <?php else: ?>
                            جميع الكتب
                        <?php endif; ?>
                    </h2>
                    <p class="text-muted mb-0">
                        عُثر على <strong><?php echo $total_books; ?></strong> كتاب
                    </p>
                </div>
                
                <?php if ($total_books > 0): ?>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-sort-down"></i> ترتيب حسب
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="?q=<?php echo urlencode($search_query); ?>&category=<?php echo $category_id; ?>&sort=newest">الأحدث</a></li>
                        <li><a class="dropdown-item" href="?q=<?php echo urlencode($search_query); ?>&category=<?php echo $category_id; ?>&sort=oldest">الأقدم</a></li>
                        <li><a class="dropdown-item" href="?q=<?php echo urlencode($search_query); ?>&category=<?php echo $category_id; ?>&sort=downloads">الأكثر تحميلاً</a></li>
                        <li><a class="dropdown-item" href="?q=<?php echo urlencode($search_query); ?>&category=<?php echo $category_id; ?>&sort=title">حسب العنوان</a></li>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if ($total_books > 0): ?>
                <!-- الكتب -->
                <div class="row g-4">
                    <?php foreach ($books as $book): ?>
                        <div class="col-md-6 col-lg-4">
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
                </div>
                
                <!-- الترقيم الصفحي -->
                <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" 
                                   href="?q=<?php echo urlencode($search_query); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort_by; ?>&page=<?php echo $page-1; ?>">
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
                                <a class="page-link" 
                                   href="?q=<?php echo urlencode($search_query); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort_by; ?>&page=<?php echo $i; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" 
                                   href="?q=<?php echo urlencode($search_query); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort_by; ?>&page=<?php echo $page+1; ?>">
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
                <?php endif; ?>
                
            <?php else: ?>
                <!-- لا توجد نتائج -->
                <div class="card">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="bi bi-search display-1 text-muted"></i>
                        </div>
                        <h3 class="mb-3">لا توجد نتائج</h3>
                        <p class="text-muted mb-4">
                            <?php if (!empty($search_query)): ?>
                                لم يتم العثور على كتب تطابق "<?php echo htmlspecialchars($search_query); ?>"
                            <?php else: ?>
                                لا توجد كتب متاحة حالياً
                            <?php endif; ?>
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="search.php" class="btn btn-primary">
                                <i class="bi bi-arrow-right"></i> عرض جميع الكتب
                            </a>
                            <a href="index.php" class="btn btn-outline-primary">
                                <i class="bi bi-house"></i> العودة للرئيسية
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>