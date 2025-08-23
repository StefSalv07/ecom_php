<?php
/**
 * PRODUCTS PAGE - USER DASHBOARD
 * 
 * This page shows products with categories sidebar for logged-in users.
 * Access Control: USER role only
 */

// Start session and check authentication
session_start();

// Include required files
require_once __DIR__ . '/utils/helpers.php';
require_once __DIR__ . '/enums/RoleType.php';

// Check if user is logged in
if (!isLoggedIn()) {
    setFlashMessage('error', 'Please log in to view products.');
    header('Location: login.php');
    exit;
}

// Check if user has USER role (not admin)
$userRole = $_SESSION['role_type'] ?? RoleType::USER;
if ($userRole <= RoleType::ADMIN) {
    // Admin users should go to admin dashboard
    header('Location: admin-dashboard.php');
    exit;
}

// Get user info for display
$username = $_SESSION['username'] ?? 'User';
$userType = $_SESSION['user_type'] ?? 'USER';

// Get flash messages
$flashMessage = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - UmBer Store</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/custom.css">
    
    <style>
        :root {
            --primary: #2ec4b6;
            --secondary: #3a86ff;
            --accent: #d0f4de;
            --bg: #f8fafd;
        }
        
        body {
            background: var(--bg);
            padding-top: 80px;
        }
        
        .navbar {
            background: linear-gradient(90deg, var(--secondary) 60%, var(--primary) 100%);
        }
        
        .navbar .nav-link, .navbar-brand {
            color: #fff !important;
            font-weight: 500;
        }
        
        .sidebar {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(58,134,255,0.08);
            min-height: 500px;
        }
        
        .category-item {
            padding: 0.8rem 1.2rem;
            border-radius: 0.5rem;
            margin: 0.2rem 0;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .category-item:hover {
            background: var(--accent);
            transform: translateX(5px);
        }
        
        .category-item.active {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: white;
        }
        
        .product-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(58,134,255,0.08);
            transition: transform 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 32px rgba(58,134,255,0.15);
        }
        
        .btn-gradient {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: #fff;
            border: none;
        }
        
        .btn-gradient:hover {
            background: linear-gradient(90deg, var(--secondary), var(--primary));
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">
                <i class="bi bi-shop me-2"></i>UmBer Store
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">
                            <i class="bi bi-house me-1"></i>Home
                        </a>
                    </li>
                </ul>
                
                <!-- User Info & Logout -->
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>
                            Welcome, <?php echo htmlspecialchars($username); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-bag me-2"></i>My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-4">
        
        <!-- Flash Messages -->
        <?php if ($flashMessage): ?>
            <div class="alert alert-<?php echo $flashMessage['type']; ?> alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                <?php echo htmlspecialchars($flashMessage['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row">
            
            <!-- Sidebar - Categories -->
            <div class="col-md-3 mb-4">
                <div class="sidebar p-4">
                    <h5 class="fw-bold mb-4" style="color: var(--secondary);">
                        <i class="bi bi-grid me-2"></i>Categories
                    </h5>
                    
                    <div class="category-item active">
                        <i class="bi bi-grid-3x3-gap me-2"></i>All Products
                    </div>
                    <div class="category-item">
                        <i class="bi bi-laptop me-2"></i>Electronics
                    </div>
                    <div class="category-item">
                        <i class="bi bi-phone me-2"></i>Mobile & Accessories
                    </div>
                    <div class="category-item">
                        <i class="bi bi-headphones me-2"></i>Audio & Music
                    </div>
                    <div class="category-item">
                        <i class="bi bi-house me-2"></i>Home & Garden
                    </div>
                    <div class="category-item">
                        <i class="bi bi-palette me-2"></i>Fashion & Beauty
                    </div>
                    <div class="category-item">
                        <i class="bi bi-controller me-2"></i>Gaming
                    </div>
                    <div class="category-item">
                        <i class="bi bi-book me-2"></i>Books & Education
                    </div>
                    
                    <hr class="my-4">
                    
                    <h6 class="fw-bold mb-3" style="color: var(--secondary);">Price Range</h6>
                    <div class="mb-3">
                        <input type="range" class="form-range" id="priceRange" min="0" max="1000" value="500">
                        <div class="d-flex justify-content-between">
                            <small>$0</small>
                            <small>$1000+</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Product Area -->
            <div class="col-md-9">
                
                <!-- Products Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold" style="color: var(--secondary);">
                        <i class="bi bi-box me-2"></i>All Products
                    </h3>
                    <div class="d-flex align-items-center">
                        <span class="me-3 text-muted">Sort by:</span>
                        <select class="form-select" style="width: auto;">
                            <option>Newest</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Most Popular</option>
                        </select>
                    </div>
                </div>
                
                <!-- Products Grid -->
                <div class="row g-4">
                    
                    <!-- Sample Product 1 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card h-100">
                            <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=400&q=80" 
                                 class="card-img-top" alt="Headphones" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title">Wireless Headphones</h6>
                                <p class="card-text text-muted small">Premium noise-cancelling wireless headphones with 30-hour battery life.</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold h5 mb-0" style="color: var(--primary);">$89.99</span>
                                        <div class="text-warning">
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star"></i>
                                            <small class="text-muted">(124)</small>
                                        </div>
                                    </div>
                                    <button class="btn btn-gradient w-100">
                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sample Product 2 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card h-100">
                            <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=400&q=80" 
                                 class="card-img-top" alt="Smart Watch" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title">Smart Fitness Watch</h6>
                                <p class="card-text text-muted small">Advanced fitness tracking with heart rate monitor and GPS.</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold h5 mb-0" style="color: var(--primary);">$199.99</span>
                                        <div class="text-warning">
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <small class="text-muted">(89)</small>
                                        </div>
                                    </div>
                                    <button class="btn btn-gradient w-100">
                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sample Product 3 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card h-100">
                            <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=400&q=80" 
                                 class="card-img-top" alt="Laptop" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title">Gaming Laptop</h6>
                                <p class="card-text text-muted small">High-performance gaming laptop with RTX graphics and RGB keyboard.</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold h5 mb-0" style="color: var(--primary);">$1,299.99</span>
                                        <div class="text-warning">
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-half"></i>
                                            <small class="text-muted">(67)</small>
                                        </div>
                                    </div>
                                    <button class="btn btn-gradient w-100">
                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sample Product 4 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card h-100">
                            <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=400&q=80" 
                                 class="card-img-top" alt="Sunglasses" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title">Designer Sunglasses</h6>
                                <p class="card-text text-muted small">UV protection designer sunglasses with premium frame.</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold h5 mb-0" style="color: var(--primary);">$149.99</span>
                                        <div class="text-warning">
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star"></i>
                                            <i class="bi bi-star"></i>
                                            <small class="text-muted">(43)</small>
                                        </div>
                                    </div>
                                    <button class="btn btn-gradient w-100">
                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sample Product 5 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card h-100">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=400&q=80" 
                                 class="card-img-top" alt="Headphones" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title">Bluetooth Speaker</h6>
                                <p class="card-text text-muted small">Portable waterproof speaker with 360° sound and 12-hour battery.</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold h5 mb-0" style="color: var(--primary);">$79.99</span>
                                        <div class="text-warning">
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star"></i>
                                            <small class="text-muted">(156)</small>
                                        </div>
                                    </div>
                                    <button class="btn btn-gradient w-100">
                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sample Product 6 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card h-100">
                            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=400&q=80" 
                                 class="card-img-top" alt="Shoes" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title">Running Shoes</h6>
                                <p class="card-text text-muted small">Lightweight running shoes with advanced cushioning technology.</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold h5 mb-0" style="color: var(--primary);">$119.99</span>
                                        <div class="text-warning">
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-half"></i>
                                            <small class="text-muted">(201)</small>
                                        </div>
                                    </div>
                                    <button class="btn btn-gradient w-100">
                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <!-- Pagination -->
                <nav class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
                
            </div>
        </div>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Category selection
        document.querySelectorAll('.category-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.category-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });
        
        // Auto-dismiss alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>

</body>
</html>
