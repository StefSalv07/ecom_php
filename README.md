# UmBer Store - PHP Authentication System

A comprehensive PHP authentication system built with core PHP and MySQL, featuring user registration, role-based access control, and a clean MVC-style architecture.

## 🚀 Features

- **User Registration System** with validation
- **Role-Based Access Control** (SUPERADMIN, ADMIN, USER, VENDOR)
- **Secure Password Hashing** using PHP's password_hash()
- **Database Abstraction Layer** with PDO
- **Clean Architecture** with services and utilities
- **Bootstrap 5** responsive UI
- **Input Validation** and sanitization
- **Session Management** ready
- **Extensible Design** for future features

## 📁 Project Structure

```
/uminber_php_basics/
├── common/
│   └── db.php              # Database connection handler
├── auth/
│   └── signup.php          # User registration page
├── enums/
│   ├── roleType.php        # Role enumeration (1-4)
│   └── userType.php        # User type enumeration
├── services/
│   └── UserService.php     # User business logic
├── utils/
│   └── helpers.php         # Utility functions
├── css/
│   └── custom.css          # Custom styles
├── js/
│   └── main.js             # JavaScript functionality
├── database_schema.sql     # SQL schema and tables
├── seed_database.php       # Database seeder
├── setup.php              # Installation script
└── README.md              # This file
```

## 🔧 Installation

### Prerequisites
- XAMPP/WAMP/LAMP with PHP 7.4+ and MySQL 5.7+
- Web browser
- Text editor/IDE

### Setup Steps

1. **Clone/Download** the project to your web server directory:
   ```
   C:\xampp\htdocs\uminber_php_basics\
   ```

2. **Start XAMPP** services (Apache + MySQL)

3. **Run the setup script** by visiting:
   ```
   http://localhost/uminber_php_basics/setup.php
   ```

4. **Follow the setup wizard** - it will:
   - Create the database
   - Set up all tables
   - Create the SuperAdmin user
   - Test connections

### Manual Setup (Alternative)

1. **Create Database:**
   ```sql
   CREATE DATABASE umber_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Import Schema:**
   ```bash
   mysql -u root -p umber_store < database_schema.sql
   ```

3. **Seed Data:**
   ```
   http://localhost/uminber_php_basics/seed_database.php?seed=true
   ```

## 🗄️ Database Schema

### Users Table
| Field | Type | Description |
|-------|------|-------------|
| id | INT PK AUTO_INCREMENT | Unique user identifier |
| username | VARCHAR(50) UNIQUE | Username for login |
| email | VARCHAR(255) UNIQUE | Email address |
| password | VARCHAR(255) | Hashed password |
| roleType | INT | Role level (1-4) |
| userType | ENUM | User category |
| created_at | TIMESTAMP | Account creation time |
| updated_at | TIMESTAMP | Last update time |

### Role Types (Hierarchy)
- **1 = SUPERADMIN** - Highest privileges
- **2 = ADMIN** - Administrative access
- **3 = USER** - Regular customer (default)
- **4 = VENDOR** - Vendor/seller access

### User Types
- **ADMIN** - Administrative users
- **USER** - Regular customers (default)
- **VENDOR** - Product vendors/sellers

## 🔐 Default Credentials

After setup, use these credentials to access the SuperAdmin account:

```
Username: rootadmin
Email: root@admin.com
Password: root@123
Role: SUPERADMIN
Type: ADMIN
```

## 🎯 Usage

### User Registration

1. Visit: `http://localhost/uminber_php_basics/auth/signup.php`
2. Fill in the registration form:
   - Username (3-50 characters)
   - Email address
   - Password (minimum 6 characters)
   - Confirm password
3. Accept terms and conditions
4. Submit form

**Default for new registrations:**
- roleType: USER (3)
- userType: USER

### API-Style Usage

```php
// Include required files
require_once 'services/UserService.php';

// Create user service instance
$userService = new UserService();

// Register new user
try {
    $newUser = $userService->createUser(
        'john_doe',           // username
        'john@example.com',   // email
        'securepassword123'   // password
    );
    echo "User created with ID: " . $newUser['id'];
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

// Authenticate user
try {
    $user = $userService->authenticateUser('john@example.com', 'securepassword123');
    echo "Login successful for: " . $user['username'];
} catch (Exception $e) {
    echo "Login failed: " . $e->getMessage();
}
```

## 🔧 Configuration

### Database Configuration
Edit `common/db.php` to change database settings:

```php
private $host = 'localhost';
private $dbname = 'umber_store';
private $username = 'root';
private $password = '';
```

### Validation Rules
Modify `utils/helpers.php` for custom validation:

```php
function isValidPassword($password) {
    // Change minimum length or add complexity rules
    return strlen($password) >= 6;
}
```

## 📚 Available Classes & Methods

### UserService
- `createUser($username, $email, $password, $userType, $roleType)`
- `authenticateUser($email, $password)`
- `getUserById($userId)`
- `getUserByEmail($email)`
- `isUsernameExists($username)`
- `isEmailExists($email)`
- `updateUser($userId, $data)`
- `changePassword($userId, $currentPassword, $newPassword)`

### Database
- `query($sql, $params)` - Execute query
- `fetch($sql, $params)` - Get single record
- `fetchAll($sql, $params)` - Get multiple records
- `insert($sql, $params)` - Insert and return ID
- `execute($sql, $params)` - Update/Delete

### Helpers
- `sanitizeInput($data)` - Clean input
- `isValidEmail($email)` - Email validation
- `hashPassword($password)` - Secure hashing
- `verifyPassword($password, $hash)` - Password verification
- `setFlashMessage($type, $message)` - Session messages

## 🛡️ Security Features

- **Password Hashing** with PHP's `password_hash()`
- **SQL Injection Protection** with prepared statements
- **Input Sanitization** for all user inputs
- **Email Validation** with filter_var()
- **CSRF Protection** ready (can be added)
- **Session Security** foundations in place

## 🔮 Future Enhancements

- Login page and authentication flow
- Password reset functionality
- Email verification system
- Admin dashboard for user management
- Role-based route protection
- API endpoints for mobile apps
- OAuth integration (Google, Facebook)
- Two-factor authentication

## 🐛 Troubleshooting

### Database Connection Issues
1. Check XAMPP MySQL service is running
2. Verify database credentials in `common/db.php`
3. Ensure database exists

### Permission Errors
1. Check file permissions on web server
2. Ensure PHP has write access to session directory

### Registration Not Working
1. Check error messages in browser console
2. Verify all required fields are filled
3. Check database connection

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📞 Support

For issues and questions:
- Check the troubleshooting section
- Review error logs in browser console
- Verify database and file permissions

---

**UmBer Store** - Building the future of e-commerce with PHP! 🛒
