    </main>
    
    <!-- تذييل الصفحة -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3"><i class="bi bi-book-half"></i> مكتبة الكتب الإلكترونية</h5>
                    <p>منصة عربية مجانية للكتب الإلكترونية في مختلف المجالات العلمية والثقافية.</p>
                    <div class="social-icons">
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-telegram"></i></a>
                    </div>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h5 class="mb-3">روابط سريعة</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo BASE_URL; ?>" class="text-white text-decoration-none">الرئيسية</a></li>
                        <li><a href="<?php echo BASE_URL; ?>search.php" class="text-white text-decoration-none">البحث</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/about.php" class="text-white text-decoration-none">حولنا</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/contact.php" class="text-white text-decoration-none">اتصل بنا</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h5 class="mb-3">التصنيفات</h5>
                    <ul class="list-unstyled">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM categories ORDER BY name LIMIT 5");
                        $categories = $stmt->fetchAll();
                        foreach ($categories as $category): ?>
                            <li>
                                <a href="<?php echo BASE_URL; ?>category.php?id=<?php echo $category['id']; ?>" class="text-white text-decoration-none">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h5 class="mb-3">اتصل بنا</h5>
                    <p><i class="bi bi-envelope me-2"></i> info@ebook-library.com</p>
                    <p><i class="bi bi-phone me-2"></i> 776229861</p>
                </div>
            </div>
            
            <hr class="bg-white">
            
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">
                        &copy; <?php echo date('Y'); ?> مكتبة الكتب الإلكترونية. جميع الحقوق محفوظة.
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>
    
    <script>
        // عرض رسائل التنبيه
        <?php if (isset($_SESSION['message'])): ?>
            alert("<?php echo $_SESSION['message']; ?>");
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        // تأكيد الحذف
        function confirmDelete(message = 'هل أنت متأكد من الحذف؟') {
            return confirm(message);
        }
        
        // تحميل المزيد من الكتب (للتجديد اللاحق)
        function loadMoreBooks() {
            // يمكن إضافة وظيفة التحميل هنا
        }
    </script>
</body>
</html>