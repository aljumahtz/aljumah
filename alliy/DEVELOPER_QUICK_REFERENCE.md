# Aljumahtz School System - Developer Quick Reference

## 🗂️ File Structure at a Glance

```
alliy/
├── index.html                          # Home page
├── register.php                        # User registration
├── login.php                           # Admin login
├── logout.php                          # Admin logout
│
├── PUBLIC PAGES:
├── news.php                            # News list (paginated)
├── news-detail.php                     # Single news article
├── admissions.php                      # Admission application form
├── staff.php                           # Staff directory
├── gallery.php                         # Photo gallery with filters
├── events.php                          # Event calendar
│
├── USER PORTAL (/user/):
├── user/login.php                      # User login
├── user/dashboard.php                  # User profile & applications
├── user/profile.php                    # Edit profile
├── user/settings.php                   # Settings (placeholder)
├── user/logout.php                     # User logout
│
├── ADMIN PANEL (/admin/):
├── admin/dashboard.php                 # Admin home
├── admin/news-manage.php               # List/delete news
├── admin/news-add.php                  # Add/edit news
├── admin/news-edit.php                 # Alias
├── admin/admissions-manage.php         # Review applications
├── admin/staff-manage.php              # List/delete staff
├── admin/staff-add.php                 # Add/edit staff
├── admin/staff-edit.php                # Alias
├── admin/events-manage.php             # List/delete events
├── admin/event-add.php                 # Add/edit events
├── admin/event-edit.php                # Alias
├── admin/gallery-manage.php            # List/delete photos
├── admin/photo-add.php                 # Add/edit photos
├── admin/photo-edit.php                # Alias
├── admin/contacts.php                  # View messages
├── admin/users-manage.php              # Manage user accounts
├── admin/settings.php                  # Admin settings
│
├── CONFIG & INCLUDES:
├── config/db_config.php                # Database connection
├── includes/header.php                 # Header component
├── includes/footer.php                 # Footer component
│
├── DATABASE:
├── database.sql                        # Full schema
├── database/create_users_table.sql     # Users table
├── database/add_users_table.sql        # Users table (alt)
│
├── RESOURCES:
├── css/style.css                       # Styles
├── js/main.js                          # JavaScript
├── imgs/                               # Images
│
└── DOCUMENTATION:
    ├── DATABASE_SETUP.md
    ├── COMPLETE_SETUP.md
    ├── QUICK_REFERENCE.md
    ├── FIX_PHP_ISSUE.md
    ├── USER_ADMIN_GUIDE.md
    └── XAMPP_INTEGRATION_SUMMARY.md
```

---

## 🗄️ Database Tables Quick Reference

### Authentication Tables
| Table | Key Fields | Purpose |
|-------|-----------|---------|
| `admin_users` | id, username, password, role, status | Admin account management |
| `users` | id, username, email, password, status | Public user accounts |

### Content Tables
| Table | Key Fields | Purpose |
|-------|-----------|---------|
| `news` | id, title, content, status, author | News/announcements |
| `staff` | id, first_name, last_name, position | Staff directory |
| `events` | id, title, event_date, event_time | School events |
| `gallery` | id, title, image_path, category | Photos |
| `subjects` | id, name, code, grade_level | Courses offered |

### Data Tables
| Table | Key Fields | Purpose |
|-------|-----------|---------|
| `admissions` | id, first_name, email, status, grade | Student applications |
| `students` | id, first_name, enrollment_number, admission_id | Enrolled students |
| `contact_messages` | id, name, email, subject, status | Contact form submissions |

---

## 🔑 Key Session Variables

### Admin Session (`$_SESSION`)
```php
$_SESSION['admin_id']       // User ID in admin_users table
$_SESSION['admin_username'] // Username
$_SESSION['admin_name']     // First name
$_SESSION['admin_role']     // admin, editor, or moderator
```

### User Session (`$_SESSION`)
```php
$_SESSION['user_id']  // User ID in users table
$_SESSION['username'] // Username
```

---

## 🔐 Authentication Flows

### Admin Login Flow
```php
// login.php
POST username + password
  ↓
SELECT from admin_users WHERE username = ? AND status = 'active'
  ↓
password_verify($password, hash)
  ↓
Set session variables
  ↓
header('Location: admin/dashboard.php')
```

### User Registration Flow
```php
// register.php
POST form data
  ↓
Validate (required fields, password match, min 6 chars)
  ↓
Check for duplicate username/email
  ↓
Hash password: password_hash($password, PASSWORD_BCRYPT)
  ↓
INSERT into users table
  ↓
Display success message
  ↓
Refresh 2 seconds → Redirect to user/login.php
```

### User Login Flow
```php
// user/login.php
POST username + password
  ↓
SELECT from users WHERE username = ?
  ↓
Verify password_verify() AND status = 'active'
  ↓
Set session: user_id, username
  ↓
header('Location: dashboard.php')
```

---

## 📝 Common Code Patterns

### Database Connection
```php
include 'config/db_config.php';  // Creates $conn (MySQLi object)
```

### Prepared Statement (SELECT)
```php
$stmt = $conn->prepare("SELECT * FROM table WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
```

### Prepared Statement (INSERT)
```php
$stmt = $conn->prepare("INSERT INTO table (col1, col2) VALUES (?, ?)");
$stmt->bind_param("ss", $var1, $var2);
$stmt->execute();
$insert_id = $conn->insert_id;
```

### Prepared Statement (UPDATE)
```php
$stmt = $conn->prepare("UPDATE table SET col1 = ? WHERE id = ?");
$stmt->bind_param("si", $var1, $id);
$stmt->execute();
```

### Session Protection (Admin Pages)
```php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}
```

### Session Protection (User Pages)
```php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
```

### Password Hashing
```php
$hashed = password_hash($password, PASSWORD_BCRYPT);
INSERT INTO users (password) VALUES (hashed_password)
```

### Password Verification
```php
if (password_verify($user_input, $stored_hash)) {
    // Password is correct
}
```

---

## 📊 Common Queries

### Get Admin Count
```php
$count = $conn->query("SELECT COUNT(*) as total FROM admin_users WHERE status = 'active'")->fetch_assoc()['total'];
```

### Get Active News
```php
$result = $conn->query("SELECT * FROM news WHERE status = 'published' ORDER BY date_posted DESC LIMIT 5");
```

### Get User Applications
```php
$result = $conn->query("SELECT * FROM admissions WHERE email = '$user_email' ORDER BY application_date DESC");
```

### Get Paginated Results
```php
$per_page = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

$stmt = $conn->prepare("SELECT * FROM table ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $per_page, $offset);
$stmt->execute();
$result = $stmt->get_result();
```

---

## 🔄 Common Redirects

| Trigger | From | To |
|---------|------|-----|
| Successful admin login | login.php | admin/dashboard.php |
| User already logged in | user/login.php | user/dashboard.php |
| Successful user registration | register.php | user/login.php (2 sec delay) |
| Admin logout | logout.php | login.php |
| User logout | user/logout.php | user/login.php |
| Unauthenticated admin access | any admin page | ../login.php |
| Unauthenticated user access | any user page | login.php |

---

## 🎯 Common Tasks

### Add a New Admin User Directly
```sql
INSERT INTO admin_users (username, email, password, first_name, role, status)
VALUES ('newadmin', 'admin@school.local', 
        '$2y$10$[bcrypt_hash_here]', 'Admin Name', 'admin', 'active');
```

### Reset Admin Password
```sql
UPDATE admin_users SET password = '$2y$10$[new_bcrypt_hash]' WHERE username = 'admin';
```

### Approve an Admission Application
```sql
UPDATE admissions SET status = 'approved' WHERE id = 5;
```

### Deactivate a User Account
```sql
UPDATE users SET status = 'inactive' WHERE id = 10;
```

### Publish a News Article
```sql
UPDATE news SET status = 'published' WHERE id = 3;
```

### Get All Pending Admissions
```sql
SELECT * FROM admissions WHERE status = 'pending' ORDER BY application_date DESC;
```

### Count Users by Status
```sql
SELECT status, COUNT(*) as count FROM users GROUP BY status;
```

### Get Recent Contact Messages
```sql
SELECT * FROM contact_messages WHERE status = 'new' ORDER BY message_date DESC LIMIT 10;
```

---

## 🐛 Debugging Tips

### Check if User is Logged In
```php
// Admin
var_dump($_SESSION['admin_id']); // Should show a number

// User
var_dump($_SESSION['user_id']); // Should show a number
```

### Check Database Connection
```php
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
```

### See Last Insert ID
```php
echo $conn->insert_id; // ID of last inserted row
```

### Check Query Errors
```php
if (!$stmt->execute()) {
    echo "Error: " . $stmt->error;
}
```

### View All Session Data
```php
session_start();
var_dump($_SESSION);
```

### Check Current User Info
```php
$user = $conn->query("SELECT * FROM users WHERE id = {$_SESSION['user_id']}")->fetch_assoc();
var_dump($user);
```

---

## 📋 Default Credentials

| User Type | Username | Password | Email |
|-----------|----------|----------|-------|
| Admin | admin | admin123 | admin@aljumahtz.school |

⚠️ **CHANGE ADMIN PASSWORD IMMEDIATELY AFTER FIRST LOGIN!**

---

## 🔗 Important Links in Code

```php
// Database config
include 'config/db_config.php';

// Load header
<?php include 'includes/header.php'; ?>

// Load footer
<?php include 'includes/footer.php'; ?>
```

---

## ⚙️ Form Encoding

All forms use `multipart/form-data` for file uploads:
```html
<form method="POST" action="" enctype="multipart/form-data">
```

Simple forms use default encoding:
```html
<form method="POST" action="">
```

---

## 📱 Responsive Design

All pages use:
- CSS Grid and Flexbox for layouts
- Mobile-first design approach
- Bootstrap-style grid system
- Font Awesome 6.0 for icons
- Responsive viewport meta tag

---

## 🎨 Color Scheme

- Primary: #667eea (Purple/Blue)
- Secondary: #764ba2 (Dark Purple)
- Accent: #FF6B6B (Red/Coral)
- Dark: #2c3e50 (Dark Gray)
- Light: #f5f5f5 (Light Gray)
- White: #FFFFFF

---

## 📦 Dependencies

- PHP 7+
- MySQL/MariaDB
- Font Awesome 6.0.0-beta3 (CDN)
- No JavaScript frameworks (vanilla JS)
- No external PHP libraries (pure PHP)

---

## 🚀 Quick Start

1. **Extract to:** `c:\xampp\htdocs\alliy\`
2. **Start XAMPP:** Apache + MySQL
3. **Import database:** `database.sql` to phpMyAdmin
4. **Access admin:** `localhost/alliy/login.php` (admin/admin123)
5. **Access user portal:** `localhost/alliy/register.php` then `localhost/alliy/user/login.php`
6. **View public site:** `localhost/alliy/index.html`

---

## 🐛 Troubleshooting

### "Connection failed" Error
- Check MySQL is running
- Verify DB_HOST, DB_USER, DB_PASSWORD in config/db_config.php
- Check aljumahtz_school database exists

### "Header already sent" Error
- Check for spaces/newlines before `<?php` in included files
- Check `config/db_config.php` ends without extra lines

### Session Not Working
- Check `session_start()` is at the top of file
- Check cookies are enabled in browser
- Check files are included correctly

### Password Won't Hash
- Verify `PASSWORD_BCRYPT` constant is available (PHP 5.5+)
- Check password string is not empty

### Images Not Displaying
- Verify image_path is correct in database
- Check image files exist in imgs/ folder
- Check htmlspecialchars() is used in img src

---

**Last Updated:** December 14, 2025
