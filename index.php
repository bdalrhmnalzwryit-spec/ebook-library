<?php
require_once 'includes/config.php';
$page_title = 'الرئيسية';
?>
<?php include 'includes/header.php'; ?>

<!-- قسم البطل -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-4 fw-bold mb-3">مكتبة الكتب الإلكترونية</h1>
                <p class="lead mb-4">منصة عربية شاملة للكتب الإلكترونية في مختلف المجالات العلمية والأدبية والثقافية. اكتشف آلاف الكتب مجاناً.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="search.php" class="btn btn-light btn-lg">
                        <i class="bi bi-search"></i> ابحث عن كتاب
                    </a>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="register.php" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-person-plus"></i> انضم إلينا
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://via.placeholder.com/500x350?text=مكتبة+الكتب+الإلكترونية" 
                     alt="مكتبة الكتب" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</div>

<!-- أحدث الكتب -->
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3"><i class="bi bi-clock-history"></i> أحدث الكتب المضافة</h2>
        <a href="search.php" class="btn btn-outline-primary">عرض جميع الكتب</a>
    </div>
    
    <div class="row g-4">
        <?php
        $stmt = $pdo->query("SELECT b.*, c.name as category_name FROM books b 
                            LEFT JOIN categories c ON b.category_id = c.id 
                            ORDER BY b.created_at DESC LIMIT 6");
        $latestBooks = $stmt->fetchAll();
        
        if (count($latestBooks) > 0):
            foreach ($latestBooks as $book):
        ?>
            <div class="col-md-4 col-lg-4">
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
                        <h5 class="card-title"><?php echo htmlspecialchars(substr($book['title'], 0, 50)); ?></h5>
                        <p class="card-text text-muted">
                            <i class="bi bi-person"></i> <?php echo htmlspecialchars($book['author']); ?>
                        </p>
                        <p class="card-text flex-grow-1">
                            <?php echo htmlspecialchars(substr($book['description'], 0, 100)); ?>
                            <?php if (strlen($book['description']) > 100): ?>...<?php endif; ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <small class="text-muted">
                                <i class="bi bi-download"></i> <?php echo $book['downloads']; ?> تحميل
                            </small>
                            <a href="book.php?id=<?php echo $book['id']; ?>" class="btn btn-primary">
                                <i class="bi bi-eye"></i> عرض التفاصيل
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
            endforeach;
        else: 
        ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <h4><i class="bi bi-info-circle"></i> لا توجد كتب متاحة حالياً</h4>
                    <p>سيتم إضافة الكتب قريباً.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- التصنيفات -->
<div class="container mt-5">
    <h2 class="h3 mb-4"><i class="bi bi-grid"></i> التصنيفات</h2>
    
    <div class="row g-3">
        <?php
        $stmt = $pdo->query("SELECT c.*, 
                            (SELECT COUNT(*) FROM books WHERE category_id = c.id) as book_count 
                            FROM categories c 
                            ORDER BY book_count DESC LIMIT 6");
        $categories = $stmt->fetchAll();
        
        foreach ($categories as $category):
        ?>
            <div class="col-md-4 col-lg-4">
                <div class="card category-card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-folder fs-1 text-primary"></i>
                        </div>
                        <h5 class="card-title"><?php echo htmlspecialchars($category['name']); ?></h5>
                        <p class="card-text text-muted">
                            <?php echo htmlspecialchars(substr($category['description'], 0, 80)); ?>
                            <?php if (strlen($category['description']) > 80): ?>...<?php endif; ?>
                        </p>
                        <div class="mt-3">
                            <span class="badge bg-primary"><?php echo $category['book_count']; ?> كتاب</span>
                        </div>
                        <a href="category.php?id=<?php echo $category['id']; ?>" class="btn btn-outline-primary mt-3">
                            <i class="bi bi-arrow-left"></i> استعرض الكتب
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- إحصائيات -->
<div class="container mt-5">
    <div class="row text-center">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-book fs-1 text-primary mb-3"></i>
                    <h3>
                        <?php
                        $stmt = $pdo->query("SELECT COUNT(*) FROM books");
                        echo $stmt->fetchColumn();
                        ?>
                    </h3>
                    <p class="text-muted">كتاب إلكتروني</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-people fs-1 text-success mb-3"></i>
                    <h3>
                        <?php
                        $stmt = $pdo->query("SELECT COUNT(*) FROM users");
                        echo $stmt->fetchColumn();
                        ?>
                    </h3>
                    <p class="text-muted">مستخدم نشط</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-download fs-1 text-warning mb-3"></i>
                    <h3>
                        <?php
                        $stmt = $pdo->query("SELECT SUM(downloads) FROM books");
                        echo $stmt->fetchColumn() ?: 0;
                        ?>
                    </h3>
                    <p class="text-muted">تحميل</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-grid fs-1 text-info mb-3"></i>
                    <h3>
                        <?php
                        $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
                        echo $stmt->fetchColumn();
                        ?>
                    </h3>
                    <p class="text-muted">تصنيف</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- دعوة للتسجيل -->
<?php if (!isset($_SESSION['user_id'])): ?>
<div class="container mt-5">
    <div class="card bg-primary text-white">
        <div class="card-body text-center py-5">
            <h2 class="display-6 fw-bold mb-3">انضم إلى مجتمع القراء</h2>
            <p class="lead mb-4">سجل الآن للوصول إلى آلاف الكتب الإلكترونية مجاناً وتحميل ما تريد!</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="register.php" class="btn btn-light btn-lg">
                    <i class="bi bi-person-plus"></i> سجل الآن
                </a>
                <a href="login.php" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>