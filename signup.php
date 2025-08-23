<?php
/**
 * SIGNUP PAGE - EDUCATIONAL PHP EXAMPLE
 * 
 * This file demonstrates how to create a PHP page that:
 * 1. Displays an HTML form (GET request)
 * 2. Processes form submission (POST request)
 * 3. Validates user input
 * 4. Interacts with database using PDO
 * 5. Handles errors gracefully
 * 6. Provides user feedback
 * 
 * LEARNING OBJECTIVES:
 * - Understanding PHP superglobals ($_POST, $_SERVER)
 * - Form validation techniques
 * - Password hashing for security
 * - Database operations with PDO
 * - Error handling with try-catch
 * - Session management for flash messages
 * - HTML/PHP integration
 */

// STEP 1: Start session for flash messages and user state
// Sessions allow us to store data across multiple page requests
session_start();

// STEP 2: Include required files for our application
// This follows the principle of modularity - separating concerns into different files
require_once __DIR__ . '/common/db.php';           // Database connection class
require_once __DIR__ . '/services/UserService.php'; // User business logic
require_once __DIR__ . '/utils/helpers.php';        // Utility functions
require_once __DIR__ . '/enums/UserType.php';       // User type constants
require_once __DIR__ . '/enums/RoleType.php';       // Role type constants

// STEP 3: Initialize variables for form handling
// These will store our form data, error messages, and success messages
$formData = [];  // Array to store submitted form data (for re-populating form on error)
$errors = [];    // Array to store validation error messages
$success = '';   // String to store success message

// STEP 4: Check if form was submitted
// $_SERVER['REQUEST_METHOD'] tells us how the page was accessed (GET or POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // STEP 5: Get and sanitize form data
    // We use the helper function getPost() which sanitizes input to prevent XSS attacks
    $formData = [
        'username'        => getPost('username'),
        'email'          => getPost('email'),
        'password'       => $_POST['password'] ?? '',  // Don't sanitize password (might remove valid chars)
        'confirmPassword' => $_POST['confirmPassword'] ?? '',
        'firstName'      => getPost('firstName'),
        'lastName'       => getPost('lastName'),
        'terms'          => isset($_POST['terms']) ? 1 : 0  // Checkbox handling
    ];
    
    // STEP 6: Validate form data
    // We perform validation before attempting database operations
    
    // Required field validation
    if (empty($formData['username'])) {
        $errors[] = "Username is required";
    } elseif (strlen($formData['username']) < 3) {
        $errors[] = "Username must be at least 3 characters long";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $formData['username'])) {
        $errors[] = "Username can only contain letters, numbers, and underscores";
    }
    
    if (empty($formData['email'])) {
        $errors[] = "Email is required";
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }
    
    if (empty($formData['firstName'])) {
        $errors[] = "First name is required";
    }
    
    if (empty($formData['lastName'])) {
        $errors[] = "Last name is required";
    }
    
    // Password validation
    if (empty($formData['password'])) {
        $errors[] = "Password is required";
    } elseif (strlen($formData['password']) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }
    
    // Confirm password validation
    if ($formData['password'] !== $formData['confirmPassword']) {
        $errors[] = "Passwords do not match";
    }
    
    // Terms and conditions validation
    if (!$formData['terms']) {
        $errors[] = "You must agree to the terms and conditions";
    }
    
    // STEP 7: Process registration if no validation errors
    if (empty($errors)) {
        try {
            // Create UserService instance to handle database operations
            $userService = new UserService();
            
            // STEP 8: Attempt to create the user
            // The UserService handles:
            // - Checking for duplicate usernames/emails
            // - Password hashing
            // - Database insertion
            // - Setting default user type and role
            $newUser = $userService->createUser(
                $formData['username'],
                $formData['email'],
                $formData['password'],
                UserType::USER,      // Default user type
                RoleType::USER       // Default role type
            );
            
            // STEP 9: Success - user created successfully
            // Store success message in session and redirect to login page
            setFlashMessage('success', 'Account created successfully! Welcome to Uminber Store, ' . 
                          htmlspecialchars($formData['firstName']) . '! Please log in to continue.');
            header('Location: login.php');
            exit;
            
        } catch (Exception $e) {
            // STEP 10: Handle any errors during user creation
            // The UserService might throw exceptions for:
            // - Duplicate username/email
            // - Database connection errors
            // - Invalid user types
            $errors[] = $e->getMessage();
        }
    }
}

// STEP 11: Get any flash messages from previous requests
$flashMessage = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Uminber Store</title>
    
    <!-- Bootstrap 5.3 CSS for styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons for UI icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/custom.css">
    
    <style>
        /* Light blue & green theme matching your index.html */
        :root {
            --primary: #2ec4b6;
            --secondary: #3a86ff;
            --accent: #d0f4de;
            --bg: #f8fafd;
            --card-shadow: 0 4px 24px rgba(58,134,255,0.08);
        }
        
        body {
            background: var(--bg);
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(90deg, var(--secondary) 60%, var(--primary) 100%);
            box-shadow: 0 2px 8px rgba(46,196,182,0.08);
        }
        
        .navbar .nav-link, .navbar-brand {
            color: #fff !important;
            font-weight: 500;
        }
        
        .btn-gradient {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: #fff;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            background: linear-gradient(90deg, var(--secondary), var(--primary));
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(58,134,255,0.15);
        }
        
        .signup-card {
            border: none;
            border-radius: 1.5rem;
            box-shadow: var(--card-shadow);
            background: #fff;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(46, 196, 182, 0.25);
        }
        
        .alert {
            border-radius: 0.8rem;
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">
                <i class="bi bi-shop me-2"></i>Uminber Store
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">
                    <i class="bi bi-house me-1"></i>Back to Home
                </a>
                <a class="nav-link" href="login.php">
                    <i class="bi bi-person me-1"></i>Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card signup-card">
                    <div class="card-body p-5">
                        
                        <!-- Page Header -->
                        <div class="text-center mb-4">
                            <h2 class="fw-bold mb-2" style="color: var(--secondary);">Create Your Account</h2>
                            <p class="text-muted">Join Uminber Store for amazing deals and exclusive offers</p>
                        </div>
                        
                        <!-- Flash Messages (from redirects) -->
                        <?php if ($flashMessage): ?>
                            <div class="alert alert-<?php echo $flashMessage['type']; ?> alert-dismissible fade show" role="alert">
                                <i class="bi bi-info-circle me-2"></i>
                                <?php echo htmlspecialchars($flashMessage['message']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Error Messages -->
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Success Message -->
                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>
                                <?php echo htmlspecialchars($success); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                <div class="mt-3">
                                    <a href="login.php" class="btn btn-outline-success">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Go to Login
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Signup Form -->
                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" novalidate>
                            
                            <!-- First Name and Last Name Row -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">
                                        <i class="bi bi-person me-1"></i>First Name *
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="firstName" 
                                           name="firstName" 
                                           value="<?php echo htmlspecialchars($formData['firstName'] ?? ''); ?>" 
                                           required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">
                                        <i class="bi bi-person me-1"></i>Last Name *
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="lastName" 
                                           name="lastName" 
                                           value="<?php echo htmlspecialchars($formData['lastName'] ?? ''); ?>" 
                                           required>
                                </div>
                            </div>
                            
                            <!-- Username -->
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="bi bi-at me-1"></i>Username *
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="username" 
                                       name="username" 
                                       value="<?php echo htmlspecialchars($formData['username'] ?? ''); ?>" 
                                       placeholder="Choose a unique username"
                                       required>
                                <div class="form-text">Username must be at least 3 characters (letters, numbers, underscores only)</div>
                            </div>
                            
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope me-1"></i>Email Address *
                                </label>
                                <input type="email" 
                                       class="form-control" 
                                       id="email" 
                                       name="email" 
                                       value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>" 
                                       placeholder="your.email@example.com"
                                       required>
                            </div>
                            
                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock me-1"></i>Password *
                                </label>
                                <div class="input-group">
                                    <input type="password" 
                                           class="form-control" 
                                           id="password" 
                                           name="password" 
                                           placeholder="Create a secure password"
                                           required>
                                    <button class="btn btn-outline-secondary" 
                                            type="button" 
                                            onclick="togglePassword('password')">
                                        <i class="bi bi-eye" id="password-icon"></i>
                                    </button>
                                </div>
                                <div class="form-text">Password must be at least 6 characters long</div>
                            </div>
                            
                            <!-- Confirm Password -->
                            <div class="mb-3">
                                <label for="confirmPassword" class="form-label">
                                    <i class="bi bi-lock-fill me-1"></i>Confirm Password *
                                </label>
                                <div class="input-group">
                                    <input type="password" 
                                           class="form-control" 
                                           id="confirmPassword" 
                                           name="confirmPassword" 
                                           placeholder="Re-enter your password"
                                           required>
                                    <button class="btn btn-outline-secondary" 
                                            type="button" 
                                            onclick="togglePassword('confirmPassword')">
                                        <i class="bi bi-eye" id="confirmPassword-icon"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Terms and Conditions -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="terms" 
                                           name="terms" 
                                           value="1"
                                           <?php echo !empty($formData['terms']) ? 'checked' : ''; ?>
                                           required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> 
                                        and <a href="#" class="text-decoration-none">Privacy Policy</a> *
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-gradient w-100 py-3 mb-3">
                                <i class="bi bi-person-plus me-2"></i>Create Account
                            </button>
                            
                            <!-- Divider -->
                            <hr class="my-4">
                            
                            <!-- Login Link -->
                            <div class="text-center">
                                <p class="mb-0">
                                    Already have an account? 
                                    <a href="login.php" class="text-decoration-none fw-bold" style="color: var(--primary);">
                                        Sign In <i class="bi bi-arrow-right"></i>
                                    </a>
                                </p>
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        /**
         * Toggle password visibility
         * Educational note: This is a client-side enhancement for better UX
         */
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
        
        /**
         * Auto-dismiss alerts after 5 seconds
         */
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
        
        /**
         * Form validation enhancement
         * Educational note: Client-side validation for better UX, but server-side is still required
         */
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                const forms = document.getElementsByTagName('form');
                Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>

</body>
</html>
