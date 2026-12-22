<?php
require_once '../includes/config.php';
$page_title = 'حولنا';
?>
<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <!-- العنوان الرئيسي -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary mb-3">حول مكتبة الكتب الإلكترونية</h1>
        <p class="lead">منصة عربية مجانية تهدف إلى نشر المعرفة والثقافة العربية</p>
    </div>
    
    <!-- مهمتنا -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-bold mb-4"><i class="bi bi-bullseye text-primary"></i> مهمتنا</h2>
            <p class="fs-5">
                نسعى في مكتبة الكتب الإلكترونية إلى توفير مكتبة عربية شاملة تحتوي على آلاف الكتب الإلكترونية 
                في مختلف المجالات العلمية والأدبية والثقافية، بهدف نشر المعرفة والثقافة العربية بشكل مجاني 
                وسهل الوصول للجميع.
            </p>
            <p class="fs-5">
                نؤمن بأن المعرفة يجب أن تكون متاحة للجميع بدون قيود، ونسعى جاهدين لتوفير محتوى عربي 
                متنوع وعالي الجودة يلبي احتياجات القراء والباحثين على حد سواء.
            </p>
        </div>
        <div class="col-md-6 text-center">
            <img src="https://via.placeholder.com/500x350?text=مهمتنا+ونظرة" 
                 alt="مهمتنا" class="img-fluid rounded shadow">
        </div>
    </div>
    
    <!-- رؤيتنا -->
    <div class="row align-items-center mb-5 flex-md-row-reverse">
        <div class="col-md-6">
            <h2 class="fw-bold mb-4"><i class="bi bi-eye text-primary"></i> رؤيتنا</h2>
            <p class="fs-5">
                نطمح لأن نكون المنصة العربية الرائدة في مجال الكتب الإلكترونية، وأن نكون الوجهة الأولى 
                للقارئ العربي الباحث عن المعرفة والمحتوى الثقافي الرصين.
            </p>
            <p class="fs-5">
                نسعى لبناء مجتمع قراء عربي نشط يتفاعل ويتشارك المعرفة، ونساهم في إثراء المحتوى العربي 
                الرقمي ودفع عجلة النشر الإلكتروني في العالم العربي.
            </p>
        </div>
        <div class="col-md-6 text-center">
            <img src="https://via.placeholder.com/500x350?text=رؤيتنا+وإنجازاتنا" 
                 alt="رؤيتنا" class="img-fluid rounded shadow">
        </div>
    </div>
    
    <!-- قيمنا -->
    <div class="mb-5">
        <h2 class="text-center fw-bold mb-4"><i class="bi bi-heart text-primary"></i> قيمنا</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card h-100 border-primary">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-shield-check display-4 text-primary"></i>
                        </div>
                        <h5>المصداقية</h5>
                        <p class="text-muted">نحرص على دقة المعلومات وجودة المحتوى المقدم</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-success">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-globe display-4 text-success"></i>
                        </div>
                        <h5>الانفتاح</h5>
                        <p class="text-muted">المعرفة للجميع بدون قيود أو حواجز</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-warning">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-lightning-charge display-4 text-warning"></i>
                        </div>
                        <h5>التطوير</h5>
                        <p class="text-muted">نعمل باستمرار على تحسين وتطوير المنصة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-info">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-people display-4 text-info"></i>
                        </div>
                        <h5>المشاركة</h5>
                        <p class="text-muted">نؤمن بمشاركة المعرفة والتعاون المجتمعي</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- إحصائيات -->
    <div class="mb-5">
        <h2 class="text-center fw-bold mb-4"><i class="bi bi-graph-up text-primary"></i> أرقامنا</h2>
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
    
    <!-- فريق العمل -->
    <div class="mb-5">
        <h2 class="text-center fw-bold mb-4"><i class="bi bi-people-fill text-primary"></i> فريق العمل</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <img src="https://via.placeholder.com/150x150?text=عضو+الفريق" 
                             alt="عضو الفريق" class="rounded-circle mb-3" width="150" height="150">
                        <h5 class="card-title">محمد أحمد</h5>
                        <p class="text-muted">مؤسس ورئيس الفريق</p>
                        <p class="card-text">مهندس برمجيات وخبير في تقنيات الويب</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <img src="https://via.placeholder.com/150x150?text=عضو+الفريق" 
                             alt="عضو الفريق" class="rounded-circle mb-3" width="150" height="150">
                        <h5 class="card-title">فاطمة علي</h5>
                        <p class="text-muted">مديرة المحتوى</p>
                        <p class="card-text">متخصصة في الأدب العربي والترجمة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <img src="https://via.placeholder.com/150x150?text=عضو+الفريق" 
                             alt="عضو الفريق" class="rounded-circle mb-3" width="150" height="150">
                        <h5 class="card-title">خالد سعيد</h5>
                        <p class="text-muted">مطور النظام</p>
                        <p class="card-text">متخصص في تطبيقات PHP وقواعد البيانات</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- دعوة للانضمام -->
    <div class="card bg-primary text-white">
        <div class="card-body text-center py-5">
            <h2 class="display-6 fw-bold mb-3">انضم إلى رحلتنا</h2>
            <p class="lead mb-4">ساهم معنا في نشر المعرفة والثقافة العربية</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="register.php" class="btn btn-light btn-lg">
                    <i class="bi bi-person-plus"></i> انضم إلينا
                </a>
                <a href="../pages/contact.php" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-envelope"></i> تواصل معنا
                </a>
                <a href="search.php" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-book"></i> ابدأ القراءة
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>