<?php
/**
 * ADMIN DASHBOARD - ADMIN PANEL
 * 
 * This page shows admin dashboard for managing products and categories.
 * Access Control: ADMIN and SUPERADMIN roles only
 */

// Start session and check authentication
session_start();

// Include required files
require_once __DIR__ . '/utils/helpers.php';
require_once __DIR__ . '/enums/RoleType.php';

// Check if user is logged in
if (!isLoggedIn()) {
    setFlashMessage('error', 'Please log in to access admin dashboard.');
    header('Location: login.php');
    exit;
}

// Check if user has ADMIN role
$userRole = $_SESSION['role_type'] ?? RoleType::USER;
if ($userRole > RoleType::ADMIN) {
    // Regular users should go to products page
    setFlashMessage('error', 'Access denied. Admin privileges required.');
    header('Location: products.php');
    exit;
}

// Get user info for display
$username = $_SESSION['username'] ?? 'Admin';
$userType = $_SESSION['user_type'] ?? 'ADMIN';
$roleName = RoleType::getName($userRole);

// Get flash messages
$flashMessage = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - UmBer Store</title>
    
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
            --sidebar-bg: linear-gradient(135deg, #3a86ff 0%, #2ec4b6 100%);
        }
        
        body {
            background: var(--bg);
        }
        
        .sidebar {
            min-height: 100vh;
            background: var(--sidebar-bg);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 1rem 1.5rem;
            transition: all 0.3s ease;
            border-radius: 0;
            border-left: 3px solid transparent;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
            border-left: 3px solid white;
            transform: translateX(5px);
        }
        
        .main-content {
            margin-left: 250px;
            padding: 2rem;
            transition: margin-left 0.3s ease;
        }
        
        .stats-card {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 24px rgba(58,134,255,0.08);
            transition: transform 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .admin-header {
            background: linear-gradient(90deg, var(--accent), #fff);
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 1rem;
        }
        
        .quick-action-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(58,134,255,0.08);
            transition: transform 0.3s ease;
        }
        
        .quick-action-card:hover {
            transform: translateY(-3px);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="p-4 border-bottom border-light border-opacity-25">
            <h4 class="mb-0">
                <i class="bi bi-shield-check me-2"></i>
                Admin Panel
            </h4>
            <small class="opacity-75">Welcome, <?php echo htmlspecialchars($username); ?></small>
        </div>
        
        <nav class="nav flex-column mt-3">
            <a class="nav-link active" href="#dashboard">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a class="nav-link" href="#categories">
                <i class="bi bi-grid-3x3-gap me-2"></i>Categories
            </a>
            <a class="nav-link" href="#products">
                <i class="bi bi-box me-2"></i>Products
            </a>
            <a class="nav-link" href="#add-product">
                <i class="bi bi-plus-circle me-2"></i>Add Product
            </a>
            <a class="nav-link" href="#users">
                <i class="bi bi-people me-2"></i>Users
            </a>
            <a class="nav-link" href="#orders">
                <i class="bi bi-receipt me-2"></i>Orders
            </a>
            <a class="nav-link" href="#settings">
                <i class="bi bi-gear me-2"></i>Settings
            </a>
            
            <hr class="border-light border-opacity-25 my-3">
            
            <a class="nav-link" href="products.php">
                <i class="bi bi-eye me-2"></i>View Store
            </a>
            <a class="nav-link" href="logout.php">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Mobile Menu Toggle -->
        <button class="btn btn-primary d-md-none mb-3" type="button" onclick="toggleSidebar()">
            <i class="bi bi-list"></i> Menu
        </button>
        
        <!-- Flash Messages -->
        <?php if ($flashMessage): ?>
            <div class="alert alert-<?php echo $flashMessage['type']; ?> alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                <?php echo htmlspecialchars($flashMessage['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Admin Header -->
        <div class="admin-header text-center">
            <h1 class="fw-bold mb-2" style="color: var(--secondary);">
                <i class="bi bi-speedometer2 me-2"></i>Admin Dashboard
            </h1>
            <p class="mb-0 text-muted">
                Logged in as: <strong><?php echo htmlspecialchars($roleName); ?></strong> | 
                User: <strong><?php echo htmlspecialchars($username); ?></strong>
            </p>
        </div>
        
        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-box display-4 mb-3"></i>
                    <h3 class="fw-bold">0</h3>
                    <p class="mb-0">Total Products</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-grid-3x3-gap display-4 mb-3"></i>
                    <h3 class="fw-bold">0</h3>
                    <p class="mb-0">Categories</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-people display-4 mb-3"></i>
                    <h3 class="fw-bold">1</h3>
                    <p class="mb-0">Total Users</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-receipt display-4 mb-3"></i>
                    <h3 class="fw-bold">0</h3>
                    <p class="mb-0">Orders</p>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card quick-action-card h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-grid-3x3-gap display-4 mb-3" style="color: var(--primary);"></i>
                        <h5 class="fw-bold mb-3">Manage Categories</h5>
                        <p class="text-muted mb-4">Create and organize product categories for better navigation.</p>
                        <button class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle me-2"></i>Add Category
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card quick-action-card h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-plus-circle display-4 mb-3" style="color: var(--secondary);"></i>
                        <h5 class="fw-bold mb-3">Add New Product</h5>
                        <p class="text-muted mb-4">Add products to your store with images, descriptions, and pricing.</p>
                        <button class="btn btn-outline-primary">
                            <i class="bi bi-box me-2"></i>Add Product
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card quick-action-card h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-people display-4 mb-3" style="color: var(--primary);"></i>
                        <h5 class="fw-bold mb-3">User Management</h5>
                        <p class="text-muted mb-4">View and manage registered users and their permissions.</p>
                        <button class="btn btn-outline-primary">
                            <i class="bi bi-person-gear me-2"></i>Manage Users
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card quick-action-card h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-graph-up display-4 mb-3" style="color: var(--secondary);"></i>
                        <h5 class="fw-bold mb-3">View Analytics</h5>
                        <p class="text-muted mb-4">Track sales, user activity, and store performance metrics.</p>
                        <button class="btn btn-outline-primary">
                            <i class="bi bi-bar-chart me-2"></i>View Reports
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="mt-5">
            <h4 class="fw-bold mb-4" style="color: var(--secondary);">
                <i class="bi bi-clock-history me-2"></i>Recent Activity
            </h4>
            <div class="card">
                <div class="card-body">
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox display-4 mb-3"></i>
                        <h5>No Recent Activity</h5>
                        <p>Start adding products and categories to see activity here.</p>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Toggle sidebar on mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
        
        // Sidebar navigation
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                // Only prevent default if it's a hash link
                if (this.getAttribute('href').startsWith('#')) {
                    e.preventDefault();
                    
                    // Remove active class from all links
                    document.querySelectorAll('.sidebar .nav-link').forEach(l => l.classList.remove('active'));
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                }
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
