// Custom JavaScript for eCommerce App

document.addEventListener('DOMContentLoaded', function () {
    // Initialize AOS (Animate On Scroll) effects
    initScrollAnimations();

    // Initialize navbar scroll effect
    initNavbarScroll();

    // Initialize product interactions
    initProductInteractions();

    // Initialize form validations
    initFormValidations();

    // Initialize newsletter subscription
    initNewsletterSubscription();

    // Initialize statistics counter
    initStatsCounter();

    // Initialize carousel auto-play
    initCarouselAutoPlay();
});

// Scroll animations
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    // Observe all elements with fade-in class
    document.querySelectorAll('.fade-in').forEach(el => {
        observer.observe(el);
    });
}

// Navbar scroll effect
function initNavbarScroll() {
    let lastScrollTop = 0;
    const navbar = document.querySelector('.navbar');

    window.addEventListener('scroll', function () {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > lastScrollTop && scrollTop > 100) {
            // Scrolling down
            navbar.style.transform = 'translateY(-100%)';
        } else {
            // Scrolling up
            navbar.style.transform = 'translateY(0)';
        }

        // Add shadow when scrolled
        if (scrollTop > 10) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        lastScrollTop = scrollTop;
    });
}

// Product interactions
function initProductInteractions() {
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');

            // Add loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="loading"></span> Adding...';
            this.disabled = true;

            // Simulate API call
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-check"></i> Added!';
                this.classList.remove('btn-primary-custom');
                this.classList.add('btn-success');

                // Show success message
                showToast(`${productName} added to cart!`, 'success');

                // Reset button after 2 seconds
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.classList.remove('btn-success');
                    this.classList.add('btn-primary-custom');
                    this.disabled = false;
                }, 2000);
            }, 1000);
        });
    });

    // Wishlist functionality
    document.querySelectorAll('.add-to-wishlist').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const icon = this.querySelector('i');

            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                this.style.color = '#FF6B6B';
                showToast('Added to wishlist!', 'success');
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                this.style.color = '#718096';
                showToast('Removed from wishlist!', 'info');
            }
        });
    });
}

// Form validations
function initFormValidations() {
    const forms = document.querySelectorAll('.needs-validation');

    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            e.stopPropagation();

            if (form.checkValidity()) {
                // Form is valid, show success message
                showToast('Form submitted successfully!', 'success');
                form.reset();
                form.classList.remove('was-validated');
            } else {
                showToast('Please fill in all required fields correctly.', 'error');
            }

            form.classList.add('was-validated');
        });
    });
}

// Newsletter subscription
function initNewsletterSubscription() {
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const email = this.querySelector('input[type="email"]').value;
            const button = this.querySelector('button');
            const originalText = button.innerHTML;

            // Add loading state
            button.innerHTML = '<span class="loading"></span> Subscribing...';
            button.disabled = true;

            // Simulate API call
            setTimeout(() => {
                showToast('Successfully subscribed to newsletter!', 'success');
                this.reset();
                button.innerHTML = originalText;
                button.disabled = false;
            }, 1500);
        });
    }
}

// Statistics counter animation
function initStatsCounter() {
    const stats = document.querySelectorAll('.stat-number');

    const countUp = (element, target) => {
        let current = 0;
        const increment = target / 100;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current).toLocaleString();
        }, 20);
    };

    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.getAttribute('data-target'));
                countUp(entry.target, target);
                statsObserver.unobserve(entry.target);
            }
        });
    });

    stats.forEach(stat => {
        statsObserver.observe(stat);
    });
}

// Carousel auto-play
function initCarouselAutoPlay() {
    const carousel = document.querySelector('#heroCarousel');
    if (carousel) {
        // Pause on hover
        carousel.addEventListener('mouseenter', function () {
            const carouselInstance = bootstrap.Carousel.getInstance(carousel);
            carouselInstance.pause();
        });

        carousel.addEventListener('mouseleave', function () {
            const carouselInstance = bootstrap.Carousel.getInstance(carousel);
            carouselInstance.cycle();
        });
    }
}

// Toast notification system
function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();

    const toastId = 'toast-' + Date.now();
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'primary'} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    toastContainer.insertAdjacentHTML('beforeend', toastHTML);

    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: 4000
    });

    toast.show();

    // Remove toast element after it's hidden
    toastElement.addEventListener('hidden.bs.toast', function () {
        this.remove();
    });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Back to top button
function createBackToTopButton() {
    const button = document.createElement('button');
    button.innerHTML = '<i class="fas fa-arrow-up"></i>';
    button.className = 'btn btn-primary-custom position-fixed bottom-0 end-0 m-4 rounded-circle';
    button.style.cssText = `
        width: 50px;
        height: 50px;
        display: none;
        z-index: 1000;
        transition: all 0.3s ease;
    `;

    button.addEventListener('click', function () {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    window.addEventListener('scroll', function () {
        if (window.pageYOffset > 300) {
            button.style.display = 'block';
        } else {
            button.style.display = 'none';
        }
    });

    document.body.appendChild(button);
}

// Initialize back to top button
createBackToTopButton();

// Search functionality
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase();
            const products = document.querySelectorAll('.product-card');

            products.forEach(product => {
                const title = product.querySelector('.card-title').textContent.toLowerCase();
                const description = product.querySelector('.card-text')?.textContent.toLowerCase() || '';

                if (title.includes(query) || description.includes(query)) {
                    product.closest('.col-md-4, .col-lg-3').style.display = 'block';
                } else {
                    product.closest('.col-md-4, .col-lg-3').style.display = 'none';
                }
            });
        });
    }
}

// Initialize search
initSearch();

// Price range filter (for future use)
function initPriceFilter() {
    const priceRange = document.getElementById('priceRange');
    if (priceRange) {
        priceRange.addEventListener('input', function () {
            const maxPrice = parseFloat(this.value);
            const products = document.querySelectorAll('.product-card');

            products.forEach(product => {
                const price = parseFloat(product.querySelector('.price').textContent.replace(/[^0-9.]/g, ''));

                if (price <= maxPrice) {
                    product.closest('.col-md-4, .col-lg-3').style.display = 'block';
                } else {
                    product.closest('.col-md-4, .col-lg-3').style.display = 'none';
                }
            });
        });
    }
}

// Cookie consent (GDPR compliance)
function initCookieConsent() {
    if (!localStorage.getItem('cookieConsent')) {
        const consentHTML = `
            <div id="cookieConsent" class="position-fixed bottom-0 start-0 end-0 bg-dark text-white p-3" style="z-index: 9999;">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <p class="mb-0">We use cookies to enhance your experience. By continuing to visit this site you agree to our use of cookies.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-primary-custom me-2" onclick="acceptCookies()">Accept</button>
                            <button class="btn btn-outline-light" onclick="declineCookies()">Decline</button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', consentHTML);
    }
}

function acceptCookies() {
    localStorage.setItem('cookieConsent', 'accepted');
    document.getElementById('cookieConsent').remove();
}

function declineCookies() {
    localStorage.setItem('cookieConsent', 'declined');
    document.getElementById('cookieConsent').remove();
}

// Initialize cookie consent
initCookieConsent();
