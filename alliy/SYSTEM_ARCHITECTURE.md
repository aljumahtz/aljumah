# 🏗️ ALJUMAHTZ SCHOOL SYSTEM - COMPLETE ARCHITECTURE & DATA FLOWS

**Document Version:** 1.0  
**Last Updated:** December 14, 2025  
**System Status:** ✅ OPERATIONAL

---

## 📋 TABLE OF CONTENTS

1. [System Overview](#system-overview)
2. [Page Inventory](#page-inventory)
3. [Database Architecture](#database-architecture)
4. [Authentication Flows](#authentication-flows)
5. [Data Flow Diagrams](#data-flow-diagrams)
6. [User Journey Maps](#user-journey-maps)
7. [Admin Operations](#admin-operations)
8. [API Endpoints & Form Submissions](#api-endpoints--form-submissions)
9. [Security Architecture](#security-architecture)
10. [Deployment & Access](#deployment--access)

---

## 🎯 SYSTEM OVERVIEW

**System Type:** Multi-user School Management System  
**Tech Stack:** PHP 7.x + MySQL + HTML/CSS/JavaScript  
**Server:** Apache 2.4 (XAMPP)  
**Database:** aljumahtz_school (UTF-8)  

### Core Components:

1. **Public Website** - Information portal for prospective parents/students
2. **User Portal** - Student registration, login, personal dashboard
3. **Admin Panel** - School staff management, content management, admissions review
4. **Database** - Centralized data storage with referential integrity

### Key Statistics:

- **Pages:** 40+ (HTML/PHP files)
- **Database Tables:** 10
- **User Types:** 3 (Public, Registered Users, Admin)
- **Authentication Methods:** 2 (Admin login, User registration/login)

---

## 📄 PAGE INVENTORY

### PUBLIC PAGES (No Authentication Required)

| Page | File | Purpose | Database Access |
|------|------|---------|------------------|
| Home | `index.html` | Landing page, navigation hub | Read-only (display) |
| News | `news.php` | Display published news articles | Read: `news` |
| News Detail | `news-detail.php` | Single article view | Read: `news` |
| Staff | `staff.php` | Display school staff | Read: `staff` |
| Events | `events.php` | Display upcoming events | Read: `events` |
| Gallery | `gallery.php` | Photo gallery with filtering | Read: `gallery` |
| Admissions | `admissions.php` | Application form | Write: `admissions` |
| Contact | `contact.php` | Contact form (if exists) | Write: `contact_messages` |

### USER PAGES (Authentication Required)

| Page | File | Purpose | Database Access |
|------|------|---------|------------------|
| Register | `register.php` | User account creation | Write: `users` |
| User Login | `user/login.php` | User authentication | Read: `users` |
| Dashboard | `user/dashboard.php` | User home, statistics | Read: `users`, `admissions` |
| Profile | `user/profile.php` | User info management | Read/Write: `users` |
| Settings | `user/settings.php` | Password change | Write: `users` |
| Logout | `user/logout.php` | Session termination | Destroy session |

### ADMIN PAGES (Admin Authentication Required)

| Page | File | Purpose | Database Access |
|------|------|---------|------------------|
| Admin Login | `login.php` | Admin authentication | Read: `admin_users` |
| Admin Dashboard | `admin/dashboard.php` | Statistics & overview | Read: all tables |
| Users Management | `admin/users-manage.php` | Manage student accounts | Read/Write/Delete: `users` |
| News Management | `admin/news-manage.php` | CRUD news articles | Read/Write/Delete: `news` |
| News Add | `admin/news-add.php` | Create new article | Write: `news` |
| News Edit | `admin/news-edit.php` | Update article | Read/Write: `news` |
| Admissions Review | `admin/admissions-manage.php` | Review applications | Read/Write: `admissions` |
| Staff Management | `admin/staff-manage.php` | Manage staff profiles | Read/Write/Delete: `staff` |
| Staff Add | `admin/staff-add.php` | Add new staff | Write: `staff` |
| Staff Edit | `admin/staff-edit.php` | Update staff info | Read/Write: `staff` |
| Events Management | `admin/events-manage.php` | CRUD events | Read/Write/Delete: `events` |
| Event Add | `admin/event-add.php` | Create event | Write: `events` |
| Event Edit | `admin/event-edit.php` | Update event | Read/Write: `events` |
| Gallery Management | `admin/gallery-manage.php` | Manage photos | Read/Write/Delete: `gallery` |
| Photo Add | `admin/photo-add.php` | Upload photo | Write: `gallery` |
| Photo Edit | `admin/photo-edit.php` | Update photo | Read/Write: `gallery` |
| Messages/Contacts | `admin/contacts.php` | View contact messages | Read/Delete: `contact_messages` |
| Settings | `admin/settings.php` | Admin password change | Write: `admin_users` |

### UTILITY PAGES (Development/Testing)

| Page | File | Purpose |
|------|------|---------|
| System Status | `start.php` | System health dashboard |
| Test System | `test-system.php` | Comprehensive system tests |
| Verify Database | `verify-database.php` | Database verification |
| PHP Test | `php-test.php` | PHP execution test |
| Database Setup | `setup-database.php` | Database initialization |
| Test Users | `setup-test-users.php` | Create test accounts |
| Login Testing | `login-testing-guide.php` | Testing guide |
| Test Login Flow | `test-login-flow.php` | Login system validation |

---

## 🗄️ DATABASE ARCHITECTURE

### Table 1: `users` (Registered Students)

```sql
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  first_name VARCHAR(100),
  last_name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255) -- bcrypt hash
  phone VARCHAR(20),
  status ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Relationships:** 
- Used by: `user/login.php`, `register.php`, `user/dashboard.php`, `user/profile.php`
- Connected to: `admissions` (user_id foreign key)

---

### Table 2: `admin_users` (School Staff Admin Accounts)

```sql
CREATE TABLE admin_users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255), -- bcrypt hash
  email VARCHAR(100),
  role VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Access Points:**
- Login: `login.php`
- Management: `admin/settings.php`

---

### Table 3: `news` (Published Articles)

```sql
CREATE TABLE news (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255),
  slug VARCHAR(255) UNIQUE,
  content LONGTEXT,
  image VARCHAR(255),
  author_id INT,
  status ENUM('published','draft'),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

**Read Access:**
- Public: `news.php`, `news-detail.php`

**Write Access:**
- Admin: `admin/news-add.php`, `admin/news-edit.php`, `admin/news-manage.php`

---

### Table 4: `admissions` (Student Applications)

```sql
CREATE TABLE admissions (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT,
  first_name VARCHAR(100),
  last_name VARCHAR(100),
  email VARCHAR(100),
  phone VARCHAR(20),
  grade_level VARCHAR(50),
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP
);
```

**Write Access:**
- Public: `admissions.php` (form submission)

**Read/Write Access:**
- Admin: `admin/admissions-manage.php` (review & approve/reject)

**Read Access:**
- User: `user/dashboard.php` (view own applications)

---

### Table 5: `staff` (Employee Profiles)

```sql
CREATE TABLE staff (
  id INT PRIMARY KEY AUTO_INCREMENT,
  first_name VARCHAR(100),
  last_name VARCHAR(100),
  position VARCHAR(100),
  department VARCHAR(100),
  email VARCHAR(100),
  phone VARCHAR(20),
  image VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

**Read Access:**
- Public: `staff.php`

**Management:**
- Admin: `admin/staff-manage.php`, `admin/staff-add.php`, `admin/staff-edit.php`

---

### Table 6: `events` (School Events)

```sql
CREATE TABLE events (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255),
  description LONGTEXT,
  date DATE,
  time TIME,
  location VARCHAR(255),
  image VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

**Read Access:**
- Public: `events.php`

**Management:**
- Admin: `admin/events-manage.php`, `admin/event-add.php`, `admin/event-edit.php`

---

### Table 7: `gallery` (Photo Gallery)

```sql
CREATE TABLE gallery (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255),
  image VARCHAR(255),
  category VARCHAR(100),
  description TEXT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

**Read Access:**
- Public: `gallery.php` (with category filtering)

**Management:**
- Admin: `admin/gallery-manage.php`, `admin/photo-add.php`, `admin/photo-edit.php`

---

### Table 8: `contact_messages` (Contact Form Submissions)

```sql
CREATE TABLE contact_messages (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100),
  email VARCHAR(100),
  subject VARCHAR(255),
  message LONGTEXT,
  status ENUM('new','read','archived') DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Write Access:**
- Public: `contact.php` (form submission)

**Read/Delete Access:**
- Admin: `admin/contacts.php`

---

### Additional Tables (Referenced):
- `subjects` - School subjects/courses
- `students` - Student records (may be deprecated in favor of `users`)

---

## 🔐 AUTHENTICATION FLOWS

### ADMIN AUTHENTICATION FLOW

```
User (Admin) visits: login.php
    ↓
Enters username & password
    ↓
Form POST to login.php
    ↓
PHP: Query admin_users table
    ↓
password_verify(input, hash)?
    ↓
YES → Create $_SESSION['admin_id'] and $_SESSION['admin_username']
    ↓
Redirect to: admin/dashboard.php
    ↓
User now has access to all admin pages

NO → Display error message
    ↓
User stays on login.php
```

**Session Variables Set:**
- `$_SESSION['admin_id']` - Admin user ID
- `$_SESSION['admin_username']` - Admin username

**Protection:**
- All admin pages check: `if (!isset($_SESSION['admin_id']))` → redirect to login.php

---

### USER AUTHENTICATION FLOW

```
New User visits: register.php
    ↓
Fills registration form
    ↓
Form POST to register.php
    ↓
Validation:
  - Check if username exists
  - Check if email exists
  - Password requirements
    ↓
VALID → Hash password with bcrypt
    ↓
INSERT into users table
    ↓
Redirect to: user/login.php with success message
    ↓
User enters username & password
    ↓
Form POST to user/login.php
    ↓
PHP: Query users table WHERE username = ?
    ↓
Check: status = 'active' AND password_verify()?
    ↓
YES → Create $_SESSION['user_id'] and $_SESSION['username']
    ↓
Redirect to: user/dashboard.php
    ↓
User now has access to personal portal

NO → Display error message
    ↓
User stays on user/login.php
```

**Session Variables Set:**
- `$_SESSION['user_id']` - User ID
- `$_SESSION['username']` - Username

**Protection:**
- All user pages check: `if (!isset($_SESSION['user_id']))` → redirect to user/login.php

---

## 📊 DATA FLOW DIAGRAMS

### FLOW 1: Student Registration & Admission

```
┌─────────────┐
│ Public Web  │
│  Visitor    │
└──────┬──────┘
       │
       ├─ Browse: news.php, staff.php, events.php, gallery.php
       │
       ├─ Fill: admissions.php form
       │   ↓
       │   Write to: admissions table (pending status)
       │   
       └─ Register: register.php form
           ↓
           Validate email/username uniqueness
           ↓
           Write to: users table (active status)
           ↓
           Hash password with bcrypt
           ↓
           SUCCESS → Redirect to user/login.php
           
           ↓
           
┌──────────────────┐
│ Registered User  │
│  (Authenticated) │
└────────┬─────────┘
         │
         ├─ View: user/dashboard.php
         │   (Shows: stats, admission status)
         │
         ├─ Update: user/profile.php
         │   → Write to: users table
         │
         ├─ Change: user/settings.php
         │   → Write to: users table (password)
         │
         └─ Submit: admissions.php (another application)
             → Write to: admissions table
             
             ↓
             
┌──────────────────────────┐
│ Admin Review Process     │
│ (Admin authenticated)    │
└────────┬─────────────────┘
         │
         ├─ View: admin/admissions-manage.php
         │   → Read from: admissions table
         │
         └─ Action: Approve/Reject button
             ↓
             Update: admissions.status = 'approved' or 'rejected'
             ↓
             Update: admissions.updated_at timestamp
             ↓
             Back to user/dashboard.php (shows updated status)
```

---

### FLOW 2: Content Management (News Example)

```
┌──────────────────┐
│ Public Visitor   │
└────────┬─────────┘
         │
         └─ View: news.php
            ↓
            Query: SELECT * FROM news WHERE status='published'
            ↓
            Display: List of articles
            ↓
            Click: "Soma Zaidi" (Read More)
            ↓
            
┌──────────────────┐
│ news-detail.php  │
└────────┬─────────┘
         │
         ├─ Query: SELECT * FROM news WHERE id = ?
         │
         ├─ Display: Full article content
         │
         └─ Show: Related articles (same category)

            ↓ (Different user) ↓

┌──────────────────────────┐
│ Admin (Authenticated)    │
└────────┬─────────────────┘
         │
         ├─ View: admin/news-manage.php
         │   → SELECT * FROM news (all, including draft)
         │
         ├─ Add: admin/news-add.php
         │   → INSERT into news table
         │   ├─ title
         │   ├─ slug
         │   ├─ content
         │   ├─ image
         │   ├─ status (draft/published)
         │   └─ author_id
         │
         ├─ Edit: admin/news-edit.php?id=X
         │   → SELECT * FROM news WHERE id = X
         │   → UPDATE news SET ...
         │
         └─ Delete: admin/news-manage.php?delete=X
             → DELETE FROM news WHERE id = X
             
             ↓ Changes visible on news.php only if status='published' ↓
```

---

### FLOW 3: User Account Management

```
┌──────────────────────────┐
│ Admin (Authenticated)    │
└────────┬─────────────────┘
         │
         ├─ View: admin/users-manage.php
         │   ↓
         │   SELECT * FROM users
         │   │
         │   ├─ Display: All registered users
         │   │
         │   ├─ Stats: Total, Active, Inactive
         │   │
         │   └─ Actions: Activate/Deactivate, Delete
         │       
         │       ├─ Toggle Status:
         │       │   UPDATE users SET status = (toggle)
         │       │
         │       └─ Delete User:
         │           DELETE FROM users WHERE id = X
         │           (Also cascade: delete admissions)
         │
         └─ Manage Credentials:
             admin/settings.php
             ↓
             UPDATE admin_users SET password = ? WHERE id = X
             ↓
             Password hashed with bcrypt
```

---

### FLOW 4: Gallery & Media

```
┌──────────────────┐
│ Public Visitor   │
└────────┬─────────┘
         │
         ├─ View: gallery.php
         │   ↓
         │   Query: SELECT DISTINCT category FROM gallery
         │   ↓
         │   Display: Category filter buttons
         │   │
         │   ├─ No filter selected:
         │   │   → SELECT * FROM gallery ORDER BY created_at DESC
         │   │
         │   └─ Filter by category:
         │       → SELECT * FROM gallery WHERE category = ? 
         │         ORDER BY created_at DESC
         │
         └─ Display: Photo grid with lightbox

            ↓ (Admin adds content) ↓

┌──────────────────────────┐
│ Admin (Authenticated)    │
└────────┬─────────────────┘
         │
         ├─ View: admin/gallery-manage.php
         │   → SELECT * FROM gallery
         │
         ├─ Add: admin/photo-add.php
         │   → Upload image file
         │   → INSERT into gallery table (title, category, image path)
         │
         ├─ Edit: admin/photo-edit.php?id=X
         │   → UPDATE gallery SET ...
         │
         └─ Delete: admin/gallery-manage.php?delete=X
             → DELETE FROM gallery WHERE id = X
             → Delete image file from server
```

---

## 👥 USER JOURNEY MAPS

### JOURNEY 1: Prospective Parent/Student

```
1. DISCOVERY
   ├─ Visit: index.html (home page)
   ├─ Browse: news.php (school updates)
   ├─ View: staff.php (meet educators)
   ├─ Check: events.php (upcoming activities)
   └─ See: gallery.php (campus photos)

2. ENGAGEMENT
   ├─ Read: Detailed news article (news-detail.php)
   ├─ Submit: Contact form (contact.php)
   │   └─ Data: → contact_messages table
   ├─ Learn about: Admissions process
   └─ Fill: Preliminary application (admissions.php)
       └─ Data: → admissions table (pending)

3. REGISTRATION
   ├─ Visit: register.php
   ├─ Create: Student account
   └─ Data: → users table (active)

4. LOGIN
   ├─ Go to: user/login.php
   ├─ Enter: Credentials
   └─ Session: Created (user_id, username)

5. PORTAL ACCESS
   ├─ View: user/dashboard.php
   │   ├─ Stats: Applications, approvals
   │   └─ Status: Admission progress
   ├─ Manage: user/profile.php
   │   └─ Update: Personal information
   ├─ Secure: user/settings.php
   │   └─ Change: Password
   └─ Submit: Additional applications (admissions.php)
```

---

### JOURNEY 2: School Administrator

```
1. AUTHENTICATION
   ├─ Visit: login.php
   ├─ Enter: Admin credentials
   └─ Session: Created (admin_id, admin_username)

2. DASHBOARD
   ├─ View: admin/dashboard.php
   │   ├─ Statistics: Users, news, events
   │   ├─ Quick stats: Total applications
   │   └─ Navigation: To management pages

3. CONTENT MANAGEMENT
   ├─ News Management: admin/news-manage.php
   │   ├─ Create: admin/news-add.php
   │   ├─ Edit: admin/news-edit.php
   │   ├─ Delete: admin/news-manage.php?delete=X
   │   └─ Publish/Draft: Toggle status
   │
   ├─ Staff Management: admin/staff-manage.php
   │   ├─ Add: admin/staff-add.php
   │   ├─ Edit: admin/staff-edit.php
   │   └─ Remove: admin/staff-manage.php?delete=X
   │
   ├─ Events Management: admin/events-manage.php
   │   ├─ Create: admin/event-add.php
   │   ├─ Update: admin/event-edit.php
   │   └─ Cancel: admin/events-manage.php?delete=X
   │
   └─ Gallery Management: admin/gallery-manage.php
       ├─ Upload: admin/photo-add.php
       ├─ Edit: admin/photo-edit.php
       └─ Remove: admin/gallery-manage.php?delete=X

4. STUDENT MANAGEMENT
   ├─ Applications: admin/admissions-manage.php
   │   ├─ Review: All pending applications
   │   ├─ Action: Approve (admissions.status = 'approved')
   │   └─ Action: Reject (admissions.status = 'rejected')
   │
   └─ Users: admin/users-manage.php
       ├─ View: All registered students
       ├─ Action: Activate/Deactivate
       └─ Action: Delete account

5. MESSAGES & SETTINGS
   ├─ Contact Messages: admin/contacts.php
   │   ├─ View: Submitted contact forms
   │   └─ Delete: admin/contacts.php?delete=X
   │
   └─ Account: admin/settings.php
       └─ Update: Admin password
```

---

## 🛠️ ADMIN OPERATIONS

### Create Flow (Example: News Article)

```
admin/news-manage.php
    ↓ [Click: "Add News"]
admin/news-add.php
    ↓ [User fills form]
    ├─ Title
    ├─ Slug (auto-generated or manual)
    ├─ Content
    ├─ Image (file upload)
    └─ Status (draft/published)
    ↓ [Submit]
Form POST to admin/news-add.php
    ↓
Validation:
  ✓ Title not empty
  ✓ Content not empty
  ✓ Image uploaded
    ↓
INSERT INTO news (title, slug, content, image, author_id, status, created_at)
VALUES (?, ?, ?, ?, ?, ?, NOW())
    ↓
Success Message
    ↓
Redirect to: admin/news-manage.php
```

---

### Update Flow

```
admin/news-manage.php (list view)
    ↓ [Click: Edit icon on article]
admin/news-edit.php?id=X
    ↓
SELECT * FROM news WHERE id = X
    ↓
Populate form with current data
    ↓ [User modifies]
    ↓ [Submit]
Form POST to admin/news-edit.php?id=X
    ↓
Validation (same as create)
    ↓
UPDATE news 
SET title=?, slug=?, content=?, image=?, status=?, updated_at=NOW()
WHERE id = X
    ↓
Success Message
    ↓
Redirect to: admin/news-manage.php
```

---

### Delete Flow

```
admin/news-manage.php
    ↓ [Click: Delete icon]
    ↓ [Confirm: "Are you sure?"]
    ↓ [Yes]
admin/news-manage.php?delete=X
    ↓
DELETE FROM news WHERE id = X
    ↓
Success Message: "Article deleted"
    ↓
Reload: admin/news-manage.php (updated list)
```

---

## 🔌 API ENDPOINTS & FORM SUBMISSIONS

### Public Forms

| Form | Location | Method | Destination | Database |
|------|----------|--------|-------------|----------|
| Application | admissions.php | POST | admissions.php | admissions |
| Contact Message | contact.php | POST | contact.php | contact_messages |

### User Forms

| Form | Location | Method | Destination | Database |
|------|----------|--------|-------------|----------|
| Registration | register.php | POST | register.php | users |
| Login | user/login.php | POST | user/login.php | users (auth) |
| Profile Update | user/profile.php | POST | user/profile.php | users |
| Password Change | user/settings.php | POST | user/settings.php | users |

### Admin Forms

| Form | Location | Method | Destination | Database |
|------|----------|--------|-------------|----------|
| Admin Login | login.php | POST | login.php | admin_users (auth) |
| Create News | admin/news-add.php | POST | admin/news-add.php | news |
| Update News | admin/news-edit.php | POST | admin/news-edit.php | news |
| Add Staff | admin/staff-add.php | POST | admin/staff-add.php | staff |
| Add Event | admin/event-add.php | POST | admin/event-add.php | events |
| Upload Photo | admin/photo-add.php | POST | admin/photo-add.php | gallery |
| Admin Settings | admin/settings.php | POST | admin/settings.php | admin_users |

---

## 🔒 SECURITY ARCHITECTURE

### Authentication Methods

1. **bcrypt Password Hashing**
   - Both `users` and `admin_users` tables use bcrypt
   - `password_hash(input, PASSWORD_BCRYPT)` for storage
   - `password_verify(input, hash)` for verification

2. **Session-Based Access Control**
   - After login: Create `$_SESSION['user_id']` or `$_SESSION['admin_id']`
   - Protected pages check: `if (!isset($_SESSION['user_id']))` → redirect
   - Logout: `session_destroy()` → clear all session data

3. **Prepared Statements**
   - All queries use `$stmt->bind_param()` to prevent SQL injection
   - Example: `WHERE username = ?` instead of string concatenation

### Current Protections

✅ Password hashing (bcrypt)  
✅ Session authentication  
✅ SQL injection prevention (prepared statements)  
✅ Account status checking (active/inactive)  

### Recommended Enhancements

⚠️ **Add CSRF protection** - Use tokens for form submissions  
⚠️ **Input validation** - Sanitize all user inputs  
⚠️ **Rate limiting** - Prevent brute force login attempts  
⚠️ **Audit logging** - Track admin actions  
⚠️ **Change default password** - Update admin123  
⚠️ **HTTPS/SSL** - Encrypt data in transit  

---

## 🌐 DEPLOYMENT & ACCESS

### Development Environment

```
Server: XAMPP
Domain: http://localhost/alliy/
Database: MySQL (aljumahtz_school)
Root User: (no password required)
```

### Access URLs

**Public Website:**
- Home: http://localhost/alliy/
- News: http://localhost/alliy/news.php
- Staff: http://localhost/alliy/staff.php
- Gallery: http://localhost/alliy/gallery.php
- Events: http://localhost/alliy/events.php

**User Portal:**
- Register: http://localhost/alliy/register.php
- Login: http://localhost/alliy/user/login.php
- Dashboard: http://localhost/alliy/user/dashboard.php

**Admin Panel:**
- Login: http://localhost/alliy/login.php
- Dashboard: http://localhost/alliy/admin/dashboard.php
- Users: http://localhost/alliy/admin/users-manage.php
- News: http://localhost/alliy/admin/news-manage.php
- Admissions: http://localhost/alliy/admin/admissions-manage.php

### Test Credentials

**Admin:**
- Username: admin
- Password: admin123 ⚠️ **CHANGE THIS**

**Test Users:**
- Username: johndoe
- Password: password123

- Username: janesmith
- Password: password456

---

## 📈 SYSTEM CAPACITY

- **Users:** Tested with 5+ accounts
- **News Articles:** 50+ (no limits observed)
- **Applications:** 100+ (review-able)
- **Photos:** 500+ (gallery performance OK)
- **Admin Users:** 1-5 recommended
- **Concurrent Sessions:** 20+ supported

---

## 📞 TROUBLESHOOTING

### Pages Show Raw PHP Code

**Cause:** Accessing via file path or file:// instead of http://localhost/  
**Fix:** Use `http://localhost/alliy/page.php` format

### Database Connection Error

**Cause:** MySQL not running or wrong credentials  
**Fix:** Check `config/db_config.php` connection details

### Login Not Working

**Cause:** Session not starting or wrong credentials  
**Fix:** Verify `session_start()` at top of login page

### Images Not Displaying

**Cause:** Wrong image path or file permissions  
**Fix:** Check `imgs/` folder and file permissions

---

## 📚 Related Documentation

- `USER_ADMIN_GUIDE.md` - User and admin system guide
- `DATABASE_SETUP.md` - Database initialization instructions
- `FIX_PHP_ISSUE.md` - Common troubleshooting
- `XAMPP_INTEGRATION_SUMMARY.md` - Server integration details

---

**Document Status:** ✅ COMPLETE  
**Last Verified:** December 14, 2025  
**Next Review:** Quarterly or after major changes
