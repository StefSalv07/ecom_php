<?php
/**
 * LOGIN PAGE - COMPLETE IMPLEMENTATION
 * 
 * This page handles:
 * 1. User authentication with email/password
 * 2. Role-based routing after successful login
 * 3. Session management
 * 4. Security features (password verification, input validation)
 * 
 * ROUTING LOGIC:
 * - USER role → products.php (product browsing with categories)
 * - ADMIN/SUPERADMIN role → admin-dashboard.php (admin panel)
 */

// Start session for user state management
session_start();

// Include required files
require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/utils/helpers.php';
require_once __DIR__ . '/enums/UserType.php';
require_once __DIR__ . '/enums/RoleType.php';

// Check if user is already logged in
if (isLoggedIn()) {
    // Redirect based on user role
    $userRole = $_SESSION['role_type'] ?? RoleType::USER;
    
    if ($userRole <= RoleType::ADMIN) {
        // ADMIN or SUPERADMIN → Admin Dashboard
        header('Location: admin-dashboard.php');
    } else {
        // USER → Products Page
        header('Location: products.php');
    }
    exit;
}

// Get flash messages (from signup redirect)
$flashMessage = getFlashMessage();

// Initialize variables
$errors = [];
$formData = [];

// STEP 1: Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // STEP 2: Get and validate form data
    $formData = [
        'email'    => getPost('email'),
        'password' => $_POST['password'] ?? '',  // Don't sanitize password
        'remember' => isset($_POST['remember']) ? 1 : 0
    ];
    
    // STEP 3: Validate input
    if (empty($formData['email'])) {
        $errors[] = "Email is required";
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }
    
    if (empty($formData['password'])) {
        $errors[] = "Password is required";
    }
    
    // STEP 4: Authenticate user if no validation errors
    if (empty($errors)) {
        try {
            $userService = new UserService();
            
            // STEP 5: Attempt to authenticate user
            $user = $userService->authenticateUser($formData['email'], $formData['password']);
            
            // STEP 6: Start user session
            startUserSession(
                $user['id'],
                $user['username'],
                $user['email'],
                $user['roleType'],
                $user['userType']
            );
            
            // STEP 7: Set remember me cookie if requested
            if ($formData['remember']) {
                // Set remember me cookie for 30 days
                setcookie('remember_token', generateToken(), time() + (30 * 24 * 60 * 60), '/');
            }
            
            // STEP 8: Role-based routing
            if ($user['roleType'] <= RoleType::ADMIN) {
                // ADMIN or SUPERADMIN → Admin Dashboard
                setFlashMessage('success', 'Welcome back, ' . htmlspecialchars($user['username']) . '! Admin Dashboard loaded.');
                header('Location: admin-dashboard.php');
            } else {
                // USER → Products Page  
                setFlashMessage('success', 'Welcome back, ' . htmlspecialchars($user['username']) . '! Happy shopping!');
                header('Location: products.php');
            }
            exit;
            
        } catch (Exception $e) {
            // STEP 9: Handle authentication errors
            $errors[] = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Uminber Store</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2ec4b6;
            --secondary: #3a86ff;
            --accent: #d0f4de;
            --bg: #f8fafd;
        }
        
        body {
            background: var(--bg);
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(90deg, var(--secondary) 60%, var(--primary) 100%);
        }
        
        .navbar .nav-link, .navbar-brand {
            color: #fff !important;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">
                <i class="bi bi-shop me-2"></i>Uminber Store
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">
                    <i class="bi bi-house me-1"></i>Home
                </a>
                <a class="nav-link" href="signup.php">
                    <i class="bi bi-person-plus me-1"></i>Sign Up
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card shadow-lg border-0" style="border-radius: 1.5rem;">
                    <div class="card-body p-5">
                        
                        <!-- Page Header -->
                        <div class="text-center mb-4">
                            <h2 class="fw-bold mb-2" style="color: var(--secondary);">Welcome Back!</h2>
                            <p class="text-muted">Sign in to your account to continue</p>
                        </div>
                        
                        <!-- Flash Messages (from signup redirect) -->
                        <?php if ($flashMessage): ?>
                            <div class="alert alert-<?php echo $flashMessage['type']; ?> alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>
                                <?php echo htmlspecialchars($flashMessage['message']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Error Messages -->
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Login failed:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Login Form -->
                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" novalidate>
                            
                            <!-- Email Field -->
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope me-1"></i>Email Address
                                </label>
                                <input type="email" 
                                       class="form-control" 
                                       id="email" 
                                       name="email" 
                                       value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>" 
                                       placeholder="Enter your email"
                                       required
                                       autocomplete="email">
                            </div>
                            
                            <!-- Password Field -->
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock me-1"></i>Password
                                </label>
                                <div class="input-group">
                                    <input type="password" 
                                           class="form-control" 
                                           id="password" 
                                           name="password" 
                                           placeholder="Enter your password"
                                           required
                                           autocomplete="current-password">
                                    <button class="btn btn-outline-secondary" 
                                            type="button" 
                                            onclick="togglePassword('password')">
                                        <i class="bi bi-eye" id="password-icon"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Remember Me & Forgot Password -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="remember" 
                                           name="remember" 
                                           value="1"
                                           <?php echo !empty($formData['remember']) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="remember">
                                        Remember me
                                    </label>
                                </div>
                                <a href="#" class="text-decoration-none small" style="color: var(--primary);">
                                    Forgot Password?
                                </a>
                            </div>
                            
                            <!-- Login Button -->
                            <button type="submit" class="btn btn-gradient w-100 py-3 mb-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                            </button>
                            
                            <!-- Test Accounts Info -->
                            <div class="alert alert-info" role="alert">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Test Accounts:</strong><br>
                                <small>
                                    <strong>Admin:</strong> root@admin.com / root@123<br>
                                    <strong>User:</strong> Create new account via signup
                                </small>
                            </div>
                            
                            <!-- Divider -->
                            <hr class="my-4">
                            
                            <!-- Signup Link -->
                            <div class="text-center">
                                <p class="mb-0">
                                    Don't have an account? 
                                    <a href="signup.php" class="text-decoration-none fw-bold" style="color: var(--primary);">
                                        Sign Up <i class="bi bi-arrow-right"></i>
                                    </a>
                                </p>
                            </div>
                            
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
