# 📚 PHP Signup System - Educational Guide

## 🎯 Learning Objectives

This signup system demonstrates fundamental PHP concepts:

### ✅ What You've Learned

1. **PHP File Structure**
   - How to combine PHP logic with HTML
   - When to use PHP opening/closing tags (`<?php ?>`)
   - File organization and includes

2. **Form Handling**
   - GET vs POST requests
   - `$_POST` superglobal
   - Form data validation
   - CSRF protection concepts

3. **Security Best Practices**
   - Input sanitization with `htmlspecialchars()`
   - Password hashing with `password_hash()`
   - SQL injection prevention with PDO prepared statements
   - XSS protection

4. **Database Operations**
   - PDO (PHP Data Objects) usage
   - Prepared statements
   - Database connections
   - Error handling

5. **User Experience**
   - Form validation (client and server-side)
   - Error message display
   - Success feedback
   - Form data persistence on errors

## 🏗️ File Structure

```
signup.php              # Main signup page (HTML + PHP logic)
common/db.php          # Database connection class
services/UserService.php # User business logic
utils/helpers.php      # Utility functions
enums/UserType.php     # User type constants
enums/RoleType.php     # Role type constants
```

## 🔍 Code Breakdown

### 1. Session Management
```php
session_start();
```
- Enables session storage for flash messages
- Allows data persistence across page requests

### 2. File Includes
```php
require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/services/UserService.php';
// ... other includes
```
- **Why `require_once`?** Prevents multiple inclusions
- **Why `__DIR__`?** Makes paths relative to current file location

### 3. Form Processing Logic
```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process form submission
}
```
- **`$_SERVER['REQUEST_METHOD']`** - Checks how page was accessed
- Only processes forms when submitted via POST

### 4. Input Validation
```php
if (empty($formData['username'])) {
    $errors[] = "Username is required";
} elseif (strlen($formData['username']) < 3) {
    $errors[] = "Username must be at least 3 characters long";
}
```
- **Multiple validation layers** - Required fields, length, format
- **Error collection** - All errors shown at once for better UX

### 5. Password Security
```php
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
```
- **Never store plain text passwords**
- `PASSWORD_DEFAULT` uses best current algorithm (bcrypt)
- Includes salt automatically

### 6. Database Operations
```php
$userService = new UserService();
$newUser = $userService->createUser($username, $email, $password);
```
- **Service layer pattern** - Separates business logic
- **Encapsulation** - Database details hidden from main page

## 🛡️ Security Features

### 1. Input Sanitization
```php
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
```
- **`trim()`** - Removes whitespace
- **`strip_tags()`** - Removes HTML/PHP tags
- **`htmlspecialchars()`** - Converts special characters to HTML entities

### 2. SQL Injection Prevention
```php
$sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
$stmt = $this->db->prepare($sql);
$stmt->execute([$username, $email, $hashedPassword]);
```
- **Prepared statements** - Separate SQL from data
- **Parameter binding** - Values can't be interpreted as SQL

### 3. CSRF Protection (Future Enhancement)
```php
// Generate CSRF token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Validate CSRF token
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die('CSRF token mismatch');
}
```

## 🗄️ Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    roleType INT NOT NULL DEFAULT 3,
    userType ENUM('ADMIN', 'USER', 'VENDOR') DEFAULT 'USER',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Key Features:
- **AUTO_INCREMENT** - Automatic ID generation
- **UNIQUE constraints** - Prevent duplicate usernames/emails
- **Default values** - Sensible defaults for new users
- **Timestamps** - Track creation and modification times

## 🎨 Frontend Features

### 1. Responsive Design
- Bootstrap 5.3 framework
- Mobile-first approach
- Professional light blue/green theme

### 2. User Experience
- Real-time password visibility toggle
- Form validation feedback
- Auto-dismissing alerts
- Form data persistence on errors

### 3. Accessibility
- Proper labels and ARIA attributes
- Keyboard navigation support
- Screen reader friendly

## 🔄 Form Flow

1. **GET Request** → Display empty form
2. **POST Request** → Process form data
3. **Validation Error** → Show errors, keep form data
4. **Success** → Show success message, clear form
5. **Database Error** → Show user-friendly error

## 🧪 Testing the System

### 1. Valid Signup Test
- Fill all required fields
- Use unique username/email
- Password ≥ 6 characters
- Check terms checkbox
- Submit → Should create user

### 2. Validation Tests
- Empty required fields → Should show errors
- Short username → Should show error
- Invalid email → Should show error
- Password mismatch → Should show error
- Duplicate username/email → Should show error

### 3. Security Tests
- Try submitting HTML in fields
- Test with SQL injection attempts
- Verify password is hashed in database

## 🚀 Next Steps

### Phase 2 - Login System
```php
// login.php structure
if ($_POST) {
    $user = $userService->authenticateUser($email, $password);
    if ($user) {
        startUserSession($user);
        redirect('dashboard.php');
    }
}
```

### Phase 3 - Session Management
```php
// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}
```

### Phase 4 - Admin Dashboard
```php
// Admin-only pages
if ($_SESSION['roleType'] !== RoleType::ADMIN) {
    die('Access denied');
}
```

## 🛠️ Debugging Tips

### 1. Enable Error Reporting
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### 2. Database Connection Test
```php
try {
    $db = getDB();
    echo "Database connected successfully!";
} catch (Exception $e) {
    echo "Database error: " . $e->getMessage();
}
```

### 3. Variable Debugging
```php
var_dump($_POST);  // See all form data
print_r($errors);  // See validation errors
```

## 📝 Best Practices Applied

1. **Separation of Concerns** - Logic, presentation, and data separated
2. **DRY Principle** - Helper functions prevent code repetition
3. **Error Handling** - Graceful error handling with user feedback
4. **Security First** - Input validation, output escaping, secure passwords
5. **User Experience** - Clear feedback, form persistence, responsive design

## 🔗 File Dependencies

```
signup.php
├── common/db.php (Database connection)
├── services/UserService.php (Business logic)
│   ├── common/db.php
│   ├── enums/UserType.php
│   ├── enums/RoleType.php
│   └── utils/helpers.php
└── utils/helpers.php (Utility functions)
```

This modular approach makes the code:
- **Maintainable** - Easy to update individual components
- **Testable** - Each component can be tested separately
- **Reusable** - Services can be used in other pages
- **Scalable** - New features can be added easily

---

🎉 **Congratulations!** You now have a production-ready signup system that demonstrates modern PHP development practices!
