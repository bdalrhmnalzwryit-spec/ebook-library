/**
 * مكتبة الكتب الإلكترونية - ملف JavaScript الرئيسي
 */

// تهيئة عندما يتم تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    // تهيئة Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // تهيئة Popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // البحث في الوقت الحقيقي
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                performSearch(e.target.value);
            }, 500);
        });
    }

    // تحميل المزيد من الكتب
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', loadMoreBooks);
    }

    // تحميل التصنيفات
    loadCategories();

    // إضافة تأثيرات للبطاقات
    animateCards();
});

/**
 * البحث في الكتب
 */
function performSearch(query) {
    if (query.length < 2) {
        return;
    }

    fetch(`search.php?ajax=1&q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            updateSearchResults(data);
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

/**
 * تحديث نتائج البحث
 */
function updateSearchResults(books) {
    const resultsContainer = document.getElementById('searchResults');
    if (!resultsContainer) return;

    if (books.length === 0) {
        resultsContainer.innerHTML = `
            <div class="alert alert-info text-center">
                <i class="bi bi-search"></i> لا توجد نتائج مطابقة للبحث
            </div>
        `;
        return;
    }

    let html = '<div class="row">';
    books.forEach(book => {
        html += `
            <div class="col-md-4 mb-4">
                <div class="book-card fade-in-up">
                    <img src="uploads/covers/${book.cover_image}" class="book-cover" alt="${book.title}">
                    <div class="card-body">
                        <h5 class="book-title">${book.title}</h5>
                        <p class="book-author">
                            <i class="bi bi-person"></i> ${book.author}
                        </p>
                        <span class="book-category">${book.category_name}</span>
                        <div class="book-actions">
                            <a href="book.php?id=${book.id}" class="btn btn-read">
                                <i class="bi bi-eye"></i> قراءة
                            </a>
                            <span class="download-count">
                                <i class="bi bi-download"></i> ${book.downloads}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    html += '</div>';

    resultsContainer.innerHTML = html;
}

/**
 * تحميل المزيد من الكتب
 */
let currentPage = 1;
function loadMoreBooks() {
    currentPage++;
    
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    loadMoreBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جار التحميل...';
    loadMoreBtn.disabled = true;

    fetch(`load_books.php?page=${currentPage}`)
        .then(response => response.json())
        .then(data => {
            if (data.books.length === 0) {
                loadMoreBtn.style.display = 'none';
                return;
            }

            const booksContainer = document.getElementById('booksContainer');
            data.books.forEach(book => {
                const bookCard = createBookCard(book);
                booksContainer.appendChild(bookCard);
            });

            loadMoreBtn.innerHTML = '<i class="bi bi-plus-circle"></i> تحميل المزيد';
            loadMoreBtn.disabled = false;

            // إضافة تأثير للبطاقات الجديدة
            animateCards();
        })
        .catch(error => {
            console.error('Error:', error);
            loadMoreBtn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> حاول مرة أخرى';
            loadMoreBtn.disabled = false;
        });
}

/**
 * إنشاء بطاقة كتاب
 */
function createBookCard(book) {
    const col = document.createElement('div');
    col.className = 'col-md-4 mb-4';
    
    col.innerHTML = `
        <div class="book-card">
            <img src="uploads/covers/${book.cover_image}" class="book-cover" alt="${book.title}">
            <div class="card-body">
                <h5 class="book-title">${book.title}</h5>
                <p class="book-author">
                    <i class="bi bi-person"></i> ${book.author}
                </p>
                <span class="book-category">${book.category_name}</span>
                <div class="book-actions">
                    <a href="book.php?id=${book.id}" class="btn btn-read">
                        <i class="bi bi-eye"></i> قراءة
                    </a>
                    <span class="download-count">
                        <i class="bi bi-download"></i> ${book.downloads}
                    </span>
                </div>
            </div>
        </div>
    `;
    
    return col;
}

/**
 * تحميل التصنيفات
 */
function loadCategories() {
    const categoriesContainer = document.getElementById('categoriesContainer');
    if (!categoriesContainer) return;

    fetch('get_categories.php')
        .then(response => response.json())
        .then(categories => {
            let html = '';
            categories.forEach(category => {
                html += `
                    <div class="category-card" onclick="window.location.href='category.php?id=${category.id}'">
                        <div class="category-icon">
                            <i class="bi bi-grid"></i>
                        </div>
                        <h6 class="category-name">${category.name}</h6>
                        <span class="category-count">${category.book_count} كتاب</span>
                    </div>
                `;
            });
            categoriesContainer.innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading categories:', error);
        });
}

/**
 * إضافة تأثيرات للبطاقات
 */
function animateCards() {
    const cards = document.querySelectorAll('.book-card, .category-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in-up');
    });
}

/**
 * تأكيد الحذف
 */
function confirmDelete(message = 'هل أنت متأكد من الحذف؟') {
    return confirm(message);
}

/**
 * عرض/إخفاء كلمة المرور
 */
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById('togglePasswordIcon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

/**
 * رفع الملفات مع المعاينة
 */
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    const reader = new FileReader();

    reader.onloadend = function () {
        preview.src = reader.result;
        preview.style.display = 'block';
    }

    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}

/**
 * إضافة كتاب إلى المفضلة
 */
function toggleFavorite(bookId) {
    const favoriteBtn = document.getElementById(`favoriteBtn${bookId}`);
    const icon = favoriteBtn.querySelector('i');
    
    fetch(`toggle_favorite.php?book_id=${bookId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.is_favorite) {
                    icon.className = 'bi bi-heart-fill text-danger';
                    favoriteBtn.classList.add('active');
                    showToast('تمت إضافة الكتاب إلى المفضلة', 'success');
                } else {
                    icon.className = 'bi bi-heart';
                    favoriteBtn.classList.remove('active');
                    showToast('تمت إزالة الكتاب من المفضلة', 'info');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('حدث خطأ، يرجى المحاولة مرة أخرى', 'error');
        });
}

/**
 * عرض رسائل التطبيق
 */
function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    
    const toastId = 'toast-' + Date.now();
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.innerHTML += toastHtml;
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement);
    toast.show();
    
    // إزالة التطبيق بعد الاختفاء
    toastElement.addEventListener('hidden.bs.toast', function () {
        toastElement.remove();
    });
}

/**
 * إنشاء حاوية للرسائل
 */
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    document.body.appendChild(container);
    return container;
}

/**
 * عد تنازلي للكتب المضافة حديثاً
 */
function startNewBooksCountdown() {
    const countdownElement = document.getElementById('newBooksCountdown');
    if (!countdownElement) return;

    let timeLeft = 300; // 5 دقائق

    const countdown = setInterval(() => {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;

        countdownElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

        if (timeLeft <= 0) {
            clearInterval(countdown);
            location.reload(); // إعادة تحميل الصفحة لعرض الكتب الجديدة
        }

        timeLeft--;
    }, 1000);
}

/**
 * تحميل الإحصائيات
 */
function loadStats() {
    const statsElements = document.querySelectorAll('[data-stat]');
    statsElements.forEach(element => {
        const stat = element.getAttribute('data-stat');
        fetch(`get_stat.php?stat=${stat}`)
            .then(response => response.text())
            .then(value => {
                animateCounter(element, parseInt(value));
            });
    });
}

/**
 * عدادات متحركة
 */
function animateCounter(element, target) {
    let current = 0;
    const increment = target / 100;
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target.toLocaleString();
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current).toLocaleString();
        }
    }, 20);
}

/**
 * فلترة الكتب حسب التصنيف
 */
function filterBooks(categoryId) {
    const books = document.querySelectorAll('.book-card');
    books.forEach(book => {
        const bookCategory = book.getAttribute('data-category');
        if (categoryId === 'all' || bookCategory === categoryId) {
            book.style.display = 'block';
            setTimeout(() => {
                book.classList.add('fade-in');
            }, 10);
        } else {
            book.classList.remove('fade-in');
            setTimeout(() => {
                book.style.display = 'none';
            }, 300);
        }
    });
}