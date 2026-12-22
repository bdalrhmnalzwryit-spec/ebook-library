<?php
require_once '../includes/config.php';
$page_title = 'اتصل بنا';
?>
<?php include '../includes/header.php'; ?>

<div class="container py-5">
    <!-- العنوان الرئيسي -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary mb-3">اتصل بنا</h1>
        <p class="lead">نحن هنا للإجابة على استفساراتك ومساعدتك في أي وقت</p>
    </div>
    
    <div class="row">
        <!-- معلومات الاتصال -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-4"><i class="bi bi-info-circle text-primary"></i> معلومات الاتصال</h3>
                    
                    <div class="mb-4">
                        <h5><i class="bi bi-geo-alt text-primary"></i> العنوان</h5>
                        <p class="text-muted">شارع المعرفة، الرياض، المملكة العربية السعودية</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="bi bi-envelope text-primary"></i> البريد الإلكتروني</h5>
                        <p class="text-muted">info@ebook-library.com</p>
                        <p class="text-muted">support@ebook-library.com</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="bi bi-phone text-primary"></i> الهاتف</h5>
                        <p class="text-muted">+966 11 123 4567</p>
                        <p class="text-muted">+966 50 123 4567</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="bi bi-clock text-primary"></i> ساعات العمل</h5>
                        <p class="text-muted">الأحد - الخميس: 8 صباحاً - 5 مساءً</p>
                        <p class="text-muted">الجمعة - السبت: مغلق</p>
                    </div>
                    
                    <div>
                        <h5><i class="bi bi-share text-primary"></i> وسائل التواصل الاجتماعي</h5>
                        <div class="d-flex gap-3 mt-3">
                            <a href="#" class="btn btn-outline-primary">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="btn btn-outline-info">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="#" class="btn btn-outline-danger">
                                <i class="bi bi-telegram"></i>
                            </a>
                            <a href="#" class="btn btn-outline-success">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- نموذج الاتصال -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <h3 class="card-title mb-4"><i class="bi bi-send text-primary"></i> أرسل رسالتك</h3>
                    <p class="text-muted mb-4">سنرد على استفسارك في أقرب وقت ممكن</p>
                    
                    <form method="POST" action="process_contact.php">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">الموضوع <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-card-heading"></i></span>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="message" class="form-label">الرسالة <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-chat-text"></i></span>
                                <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="category" class="form-label">نوع الاستفسار</label>
                            <select class="form-select" id="category" name="category">
                                <option value="general">استفسار عام</option>
                                <option value="technical">مشكلة تقنية</option>
                                <option value="content">اقتراح محتوى</option>
                                <option value="copyright">حقوق النشر</option>
                                <option value="partnership">شراكة وتعاون</option>
                                <option value="other">أخرى</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter">
                                <label class="form-check-label" for="newsletter">
                                    أرغب في الاشتراك في النشرة البريدية لتلقي آخر التحديثات والعروض
                                </label>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-send"></i> إرسال الرسالة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- الأسئلة الشائعة -->
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-4"><i class="bi bi-question-circle text-primary"></i> الأسئلة الشائعة</h3>
                    
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    كيف يمكنني تحميل الكتب؟
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    يمكنك تحميل أي كتاب بعد تسجيل الدخول إلى حسابك. فقط ابحث عن الكتاب المطلوب، 
                                    اضغط على زر "عرض التفاصيل"، ثم اضغط على زر "تحميل الكتاب".
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    هل الكتب مجانية حقاً؟
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    نعم، جميع الكتب في مكتبتنا مجانية تماماً ولا توجد أي رسوم للتحميل أو الاشتراك.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    كيف أضيف كتاباً إلى المكتبة؟
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    لإضافة كتاب جديد، يجب أن يكون لديك حساب مع صلاحيات النشر. تواصل مع إدارة الموقع 
                                    إذا كنت ترغب في المساهمة بمحتوى جديد.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    ما هي صيغ الملفات المدعومة؟
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    ندعم الصيغ التالية: PDF، EPUB، MOBI، DOC، DOCX. نعمل على إضافة المزيد من الصيغ في المستقبل.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                    كيف يمكنني الإبلاغ عن مشكلة في الكتاب؟
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    يمكنك استخدام نموذج الاتصال أعلاه أو مراسلتنا على البريد الإلكتروني 
                                    <strong>support@ebook-library.com</strong> مع ذكر عنوان الكتاب والمشكلة التي واجهتها.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- الخريطة -->
    <div class="card mt-4 border-0 shadow-sm">
        <div class="card-body">
            <h3 class="card-title mb-4"><i class="bi bi-geo-alt text-primary"></i> موقعنا على الخريطة</h3>
            <div class="ratio ratio-16x9">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3621.072246826082!2d46.67241471500072!3d24.813567984078284!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2ee3b9b8b8b8b9%3A0x3e2ee3b9b8b8b8b9!2sRiyadh%2C%20Saudi%20Arabia!5e0!3m2!1sen!2ssa!4v1629999999999!5m2!1sen!2ssa" 
                    style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>