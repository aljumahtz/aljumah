# Aljumahtz School Website - System Architecture Report

**Generated:** December 14, 2025  
**System:** School Management & Content Platform  
**Language:** PHP 7+ | **Database:** MySQL/MariaDB  
**Primary Language:** Swahili

---

## Executive Summary

Aljumahtz is a comprehensive school management system featuring:
- **Public website** for announcements, admissions, staff directory, events, and gallery
- **Student/Parent portal** for registration, login, and application tracking
- **Admin panel** for managing all content, admissions, staff, and user accounts
- **9 database tables** with structured relationships
- **40+ PHP pages** organized into public, user, and admin sections

---

## Database Schema Overview

### Core Tables (10 total)

| Table | Purpose | Records | Key Fields |
|-------|---------|---------|-----------|
| **admin_users** | Admin account management | Auth | username, password (bcrypt), role |
| **users** | Public user accounts | Auth | username, email, password (bcrypt) |
| **admissions** | Student applications | Data | student info, parent info, status, grade |
| **students** | Enrolled students | Data | admission_id (FK), grade, enrollment_number |
| **news** | News articles | Content | title, content, status (published/draft/archived) |
| **staff** | Teachers/staff | Content | position, department, bio, image_path |
| **events** | School calendar | Content | event_date, event_time, location |
| **gallery** | Photos | Content | image_path, category, event_date |
| **contact_messages** | Contact submissions | Data | name, email, subject, message, status |
| **subjects** | Courses offered | Content | name, code, grade_level |

### Table Relationships
```
admissions ──→ students (via admission_id)
        └─── One-to-One (when approved)

users (regular portal)
admin_users (admin panel)
    └─── Separate authentication systems

news, staff, events, gallery, contact_messages
    └─── Standalone, no foreign keys
```

---

## Page Inventory & Architecture

### 🌐 PUBLIC PAGES (8 pages)

#### Information/Display Pages
| Page | Purpose | Data Source | Actions |
|------|---------|------------|---------|
| `index.html` | Home page with hero slider | Static HTML | Navigation hub |
| `news.php` | News list (paginated) | news table | View articles, pagination |
| `news-detail.php` | Single article view | news table | Display full content |
| `staff.php` | Staff directory | staff table | View staff info/photos |
| `gallery.php` | Photo gallery with filters | gallery table | View/filter by category |
| `events.php` | Event calendar | events table | View upcoming events |

#### Application Forms
| Page | Purpose | Form Type | Destination | Validation |
|------|---------|-----------|------------|-----------|
| `admissions.php` | Student admission form | POST | admissions table | Basic server-side |
| `register.php` | User registration | POST | users table | Username/email uniqueness, password strength |

#### Authentication
| Page | Purpose | Process | Redirect |
|------|---------|---------|----------|
| `login.php` | Admin login | Authenticate vs admin_users | admin/dashboard.php |
| `logout.php` | Admin logout | Destroy session | login.php |

---

### 👤 USER PORTAL PAGES (5 pages)

| Page | Purpose | Protected | Function |
|------|---------|-----------|----------|
| `user/login.php` | User/Parent login | No | Authenticate vs users table |
| `user/dashboard.php` | User profile & applications | **YES** | Show user info + their admission applications |
| `user/profile.php` | Edit profile | **YES** | Update first_name, last_name, email, phone |
| `user/settings.php` | Settings (placeholder) | **YES** | Reserved for future use |
| `user/logout.php` | User logout | Yes | Destroy session → login.php |

**Authentication Flow:**
```
register.php → users table (INSERT)
     ↓
user/login.php → Verify credentials → $_SESSION['user_id']
     ↓
user/dashboard.php → Show applications WHERE email = user.email
```

---

### 🔐 ADMIN PANEL PAGES (17 pages)

#### Dashboard & Management
| Page | Purpose | Data Operations |
|------|---------|-----------------|
| `admin/dashboard.php` | Admin home | READ: stats from all tables |
| `admin/news-manage.php` | List all news | READ news, DELETE via ?delete={id} |
| `admin/news-add.php` | Create/edit news | INSERT/UPDATE news |
| `admin/admissions-manage.php` | Review applications | UPDATE status via ?approve/reject={id} |
| `admin/staff-manage.php` | List staff | READ staff, DELETE via ?delete={id} |
| `admin/staff-add.php` | Create/edit staff | INSERT/UPDATE staff |
| `admin/events-manage.php` | List events | READ events, DELETE via ?delete={id} |
| `admin/event-add.php` | Create/edit events | INSERT/UPDATE events |
| `admin/gallery-manage.php` | List photos | READ gallery, DELETE via ?delete={id} |
| `admin/photo-add.php` | Add/edit photos | INSERT/UPDATE gallery |
| `admin/contacts.php` | Contact messages | READ contact_messages, UPDATE status, DELETE |
| `admin/users-manage.php` | Manage user accounts | UPDATE status (toggle active/inactive), DELETE |
| `admin/settings.php` | Admin settings | UPDATE admin_users password |

**All admin pages protected:** Check `if (!isset($_SESSION['admin_id']))` else redirect to login.php

---

## Authentication & Session Management

### Admin Authentication
```
Flow: login.php → admin_users table → bcrypt verification
Session: admin_id, admin_username, admin_name, admin_role
Updates: admin_users.last_login = NOW()
Logout: logout.php → session_destroy() → login.php
Protection: All admin/* pages require session check
```

### User Authentication
```
Flow: register.php → users table → user/login.php → user/dashboard.php
Session: user_id, username
Password: bcrypt PASSWORD_BCRYPT
Default Status: 'active' (can login immediately)
Logout: user/logout.php → session_destroy() → user/login.php
Protection: All user/* pages require session check
```

---

## Data Flow Architecture

### Public Submission Paths
```
1. ADMISSION FORM:
   admissions.php (POST) → admissions table (INSERT)
   └─ Data: student info, parent info, grade, class level
   └─ Status: defaults to 'pending'
   └─ Can be viewed by: admin (admissions-manage.php), user (dashboard.php by email match)

2. REGISTRATION FORM:
   register.php (POST) → users table (INSERT)
   └─ Data: name, email, username, password (bcrypt), phone
   └─ Validation: Email/username uniqueness, password length (min 6)
   └─ Auto-redirect: 2 sec → user/login.php

3. NEWS SUBMISSION (ADMIN ONLY):
   admin/news-add.php (POST) → news table (INSERT/UPDATE)
   └─ Fields: title, content, excerpt, image_path, status
   └─ Auto: author (from session), timestamps
   └─ Statuses: published, draft, archived
   └─ Display: news.php, news-detail.php (only published)

4. STAFF MANAGEMENT (ADMIN ONLY):
   admin/staff-add.php (POST) → staff table (INSERT/UPDATE)
   └─ Fields: name, position, department, qualification, bio, photo
   └─ Status: active, inactive
   └─ Display: staff.php (only active)

5. EVENT MANAGEMENT (ADMIN ONLY):
   admin/event-add.php (POST) → events table (INSERT/UPDATE)
   └─ Fields: title, description, date, time, location, organizer
   └─ Status: upcoming, ongoing, completed
   └─ Display: events.php (sorted by date)

6. GALLERY MANAGEMENT (ADMIN ONLY):
   admin/photo-add.php (POST) → gallery table (INSERT/UPDATE)
   └─ Fields: title, image_path, description, category, event_date
   └─ Display: gallery.php (with category filtering)
```

### Admin Status Update Paths
```
1. ADMISSION APPROVAL:
   admin/admissions-manage.php?approve={id}
   → UPDATE admissions SET status = 'approved' WHERE id = ?
   └─ Can then be added to students table

2. ADMISSION REJECTION:
   admin/admissions-manage.php?reject={id}
   → UPDATE admissions SET status = 'rejected' WHERE id = ?

3. USER STATUS TOGGLE:
   admin/users-manage.php (POST) action=toggle_status
   → UPDATE users SET status = (active|inactive) WHERE id = ?
   └─ Inactive users cannot login

4. CONTACT MESSAGE STATUS:
   admin/contacts.php?mark_read={id}
   → UPDATE contact_messages SET status = 'read' WHERE id = ?
```

### Deletion Paths
```
admin/news-manage.php?delete={id} → DELETE FROM news
admin/staff-manage.php?delete={id} → DELETE FROM staff
admin/events-manage.php?delete={id} → DELETE FROM events
admin/gallery-manage.php?delete={id} → DELETE FROM gallery
admin/contacts.php?delete={id} → DELETE FROM contact_messages
admin/users-manage.php (POST) action=delete_user → DELETE FROM users
```

---

## Critical Data Flows

### User Application Tracking Flow
```
1. User registers at register.php
   → INSERT into users table
   → Redirected to user/login.php

2. User logs in and accesses user/dashboard.php
   → SELECT from users WHERE id = $_SESSION['user_id']
   → SELECT from admissions WHERE email = user.email
   → Shows recent applications (limit 5)
   → Shows statistics (total, approved, pending)

3. User submits admission at admissions.php
   → INSERT into admissions with student + parent info
   → Status defaults to 'pending'
   → Email stored for user lookup

4. Admin reviews at admin/admissions-manage.php
   → Can approve/reject applications
   → User sees updated status on next login
```

### Content Publishing Flow
```
ADMIN CREATES → ADMIN CONTENT MANAGEMENT PAGE → DATABASE INSERT/UPDATE
                ↓
            DATABASE (news, staff, events, gallery tables)
                ↓
            PUBLIC PAGES QUERY DATABASE
                ↓
            DISPLAYS TO PUBLIC (only published/active items)
```

---

## URL Patterns & Navigation

### Public Navigation Links (from index.html)
```
/ → index.html (home)
/news.php → News listing
/news-detail.php?id={id} → News article detail
/admissions.php → Admission form
/staff.php → Staff directory
/gallery.php → Photo gallery
/events.php → Event calendar
/register.php → User registration
/user/login.php → User login
/login.php → Admin login
/admin/dashboard.php → Admin home
```

### Admin Sub-navigation (sidebar in admin pages)
```
/admin/dashboard.php
/admin/news-manage.php → /admin/news-add.php?id={id}
/admin/admissions-manage.php
/admin/staff-manage.php → /admin/staff-add.php?id={id}
/admin/events-manage.php → /admin/event-add.php?id={id}
/admin/gallery-manage.php → /admin/photo-add.php?id={id}
/admin/contacts.php
/admin/users-manage.php
/admin/settings.php
```

### User Portal Navigation (sidebar in user pages)
```
/user/dashboard.php
/user/profile.php
/user/settings.php
/user/logout.php
```

---

## Form Submission Summary

### POST Forms (Server-side processing)
```
admissions.php               → INSERT admissions
register.php                 → INSERT users
user/profile.php             → UPDATE users
admin/news-add.php           → INSERT/UPDATE news
admin/staff-add.php          → INSERT/UPDATE staff
admin/event-add.php          → INSERT/UPDATE events
admin/photo-add.php          → INSERT/UPDATE gallery
admin/users-manage.php       → UPDATE/DELETE users
admin/settings.php           → UPDATE admin_users (password)
```

### GET Parameters (Action triggers)
```
admin/news-manage.php?delete={id}              → DELETE news
admin/admissions-manage.php?approve={id}       → UPDATE admissions status
admin/admissions-manage.php?reject={id}        → UPDATE admissions status
admin/staff-manage.php?delete={id}             → DELETE staff
admin/events-manage.php?delete={id}            → DELETE events
admin/gallery-manage.php?delete={id}           → DELETE gallery
admin/contacts.php?mark_read={id}              → UPDATE contact_messages
admin/contacts.php?delete={id}                 → DELETE contact_messages
news.php?page={number}                         → Pagination
gallery.php?category={name}                    → Category filtering
```

---

## Security Observations

### ✅ Security Measures in Place
- bcrypt password hashing (PASSWORD_BCRYPT)
- Session-based authentication
- Prepared statements (in most places)
- Output escaping with htmlspecialchars()
- Status-based access control (active/inactive users)

### ⚠️ Security Concerns to Address
- Some queries use direct string interpolation (SQL injection risk)
- Default admin credentials documented in code
- No CSRF token protection
- Missing input sanitization in some forms
- No rate limiting on login attempts
- Loose coupling: User dashboard matches admissions by email, not ID

---

## Data Gaps & Unused Features

| Table | Status | Issue | Recommendation |
|-------|--------|-------|-----------------|
| **contact_messages** | Not Implemented | No public contact form exists | Create contact.php form page |
| **students** | Underutilized | No admin interface to create from admissions | Add conversion function |
| **subjects** | Unused | No admin pages or public display | Implement full subject management |
| **User-Admission Link** | Loose | Matched by email, not ID | Add user_id FK to admissions |

---

## Configuration

**Database Connection File:** `config/db_config.php`

```php
DB_HOST:     localhost
DB_USER:     root
DB_PASSWORD: (empty for XAMPP)
DB_NAME:     aljumahtz_school
DB_CHARSET:  utf8mb4

Connection:  MySQLi (prepared statements)
Backup:      PDO commented out
```

---

## System Statistics

| Metric | Count |
|--------|-------|
| Total PHP Files | 40+ |
| Total HTML Files | 2 |
| Public Pages | 8 |
| User Portal Pages | 5 |
| Admin Pages | 17 |
| Utility Pages | 7 |
| Database Tables | 10 |
| Indexed Columns | 10 |
| Foreign Keys | 1 |

---

## Key Features by Category

### Content Management
✅ News/Announcements (CRUD)  
✅ Staff Directory (CRUD)  
✅ Event Calendar (CRUD)  
✅ Photo Gallery (CRUD)  
⚠️ Subjects (Create only, no admin UI)  

### User Management
✅ Admin accounts (CRUD)  
✅ Regular user accounts (Create, Read, Update, Limited Delete)  
✅ User authentication and portal  

### Admissions
✅ Application submission  
✅ Application status tracking (pending, approved, rejected)  
✅ Admin review and approval interface  
⚠️ Student enrollment (incomplete - not fully integrated)  

### Communication
⚠️ Contact messages (table exists, no form)  

---

## Deployment Checklist

- [ ] Change default admin password (current: admin123)
- [ ] Implement contact form for contact_messages table
- [ ] Add foreign key from admissions to users table
- [ ] Implement subject management admin pages
- [ ] Add CSRF token protection to forms
- [ ] Sanitize all user inputs
- [ ] Add rate limiting to login pages
- [ ] Review all SQL queries for injection vulnerabilities
- [ ] Enable HTTPS in production
- [ ] Set up proper error logging (not displaying to users)
- [ ] Create database backup strategy
- [ ] Test all authentication flows
- [ ] Test all CRUD operations in admin panel

---

**End of Report**
