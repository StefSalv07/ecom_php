<?php
/**
 * User Registration Page
 * Processes user signup with validation and database storage
 */

// Start session for flash messages
session_start();

// Include required files
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/utils/helpers.php';

// Initialize variables
$error = '';
$success = '';
$formData = [];

// Check if form was submitted
if (isPost()) {
    try {
        // Get and sanitize form data
        $formData = [
            'firstName' => getPost('firstName'),
            'lastName' => getPost('lastName'),
            'email' => getPost('email'),
            'phone' => getPost('phone'),
            'password' => getPost('password'),
            'confirmPassword' => getPost('confirmPassword'),
            'dateOfBirth' => getPost('dateOfBirth'),
            'gender' => getPost('gender'),
            'newsletter' => isset($_POST['newsletter']) ? 1 : 0
        ];

        // Basic validation
        if (empty($formData['firstName']) || empty($formData['lastName']) || 
            empty($formData['email']) || empty($formData['password'])) {
            throw new Exception("Please fill in all required fields");
        }

        if ($formData['password'] !== $formData['confirmPassword']) {
            throw new Exception("Passwords do not match");
        }

        // Create username from first and last name
        $username = strtolower($formData['firstName'] . '_' . $formData['lastName']);
        
        // Create user service instance
        $userService = new UserService();
        
        // Create new user (using only required fields for now)
        $newUser = $userService->createUser(
            $username,
            $formData['email'],
            $formData['password']
        );
        
        // Success message
        $success = "Account created successfully! Welcome to UmBer Store!";
        
        // Clear form data on success
        $formData = [];
        
        // Optional: Redirect to login page
        // setFlashMessage('success', 'Account created successfully! Please login.');
        // redirect('login.html');
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - UmBer Store</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/custom.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <i class="fas fa-shopping-bag me-2"></i>UmBer Store
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">Back to Home</a>
            </div>
        </div>
    </nav>

    <!-- Signup Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <h2 class="fw-bold text-primary mb-2">Create Account</h2>
                                <p class="text-muted">Join UmBer Store for amazing deals and exclusive offers</p>
                            </div>
                            
                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($success)): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form class="needs-validation" method="POST" action="" novalidate>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="firstName" name="firstName" 
                                               value="<?php echo htmlspecialchars($formData['firstName'] ?? ''); ?>" required>
                                        <div class="invalid-feedback">Please provide your first name.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" name="lastName" 
                                               value="<?php echo htmlspecialchars($formData['lastName'] ?? ''); ?>" required>
                                        <div class="invalid-feedback">Please provide your last name.</div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>" required>
                                    <div class="invalid-feedback">Please provide a valid email address.</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo htmlspecialchars($formData['phone'] ?? ''); ?>" required>
                                    <div class="invalid-feedback">Please provide your phone number.</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password" name="password" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback">Please provide a password.</div>
                                    <small class="form-text text-muted">Password must be at least 6 characters long.</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirmPassword')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback">Please confirm your password.</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="dateOfBirth" class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="dateOfBirth" name="dateOfBirth" 
                                           value="<?php echo htmlspecialchars($formData['dateOfBirth'] ?? ''); ?>" required>
                                    <div class="invalid-feedback">Please provide your date of birth.</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="">Choose...</option>
                                        <option value="male" <?php echo (($formData['gender'] ?? '') === 'male') ? 'selected' : ''; ?>>Male</option>
                                        <option value="female" <?php echo (($formData['gender'] ?? '') === 'female') ? 'selected' : ''; ?>>Female</option>
                                        <option value="other" <?php echo (($formData['gender'] ?? '') === 'other') ? 'selected' : ''; ?>>Other</option>
                                        <option value="prefer-not-to-say" <?php echo (($formData['gender'] ?? '') === 'prefer-not-to-say') ? 'selected' : ''; ?>>Prefer not to say</option>
                                    </select>
                                    <div class="invalid-feedback">Please select your gender.</div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                        <label class="form-check-label" for="terms">
                                            I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                        </label>
                                        <div class="invalid-feedback">You must agree to the terms and conditions.</div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter" 
                                               <?php echo !empty($formData['newsletter']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="newsletter">
                                            Subscribe to our newsletter for exclusive deals and updates
                                        </label>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary-custom w-100 py-2 mb-3">
                                    <i class="fas fa-user-plus me-2"></i>Create Account
                                </button>
                                
                                <div class="text-center">
                                    <p class="mb-3">Or sign up with:</p>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                        <button type="button" class="btn btn-outline-danger me-md-2">
                                            <i class="fab fa-google me-2"></i>Google
                                        </button>
                                        <button type="button" class="btn btn-outline-primary">
                                            <i class="fab fa-facebook-f me-2"></i>Facebook
                                        </button>
                                    </div>
                                </div>
                                
                                <hr class="my-4">
                                
                                <div class="text-center">
                                    <p>Already have an account? <a href="login.html" class="text-decoration-none fw-bold">Sign In</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="js/main.js"></script>
    
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const button = field.nextElementSibling.querySelector('i');
            
            if (field.type === 'password') {
                field.type = 'text';
                button.classList.remove('fa-eye');
                button.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                button.classList.remove('fa-eye-slash');
                button.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>
