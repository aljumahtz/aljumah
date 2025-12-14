# 📊 ALJUMAHTZ SCHOOL - VISUAL DATA FLOW DIAGRAMS

**Document Version:** 1.0  
**Purpose:** Visual representation of all system data flows and interactions  
**Created:** December 14, 2025

---

## 🏗️ SYSTEM ARCHITECTURE DIAGRAM

```
┌────────────────────────────────────────────────────────────────┐
│                     ALJUMAHTZ SCHOOL SYSTEM                     │
└────────────────────────────────────────────────────────────────┘

┌──────────────────┐     ┌──────────────────┐     ┌──────────────────┐
│   PUBLIC USERS   │     │  REGISTERED      │     │  ADMIN USERS     │
│  (No Auth)       │     │  USERS (Auth)    │     │  (Admin Auth)    │
└────────┬─────────┘     └────────┬─────────┘     └────────┬─────────┘
         │                        │                        │
         │                        │                        │
    View Only                 Read/Write              Full Control
         │                        │                        │
         ├─────────────┬──────────┼──────────┬─────────────┤
         │             │          │          │             │
         ▼             ▼          ▼          ▼             ▼
┌──────────────┐ ┌──────────────┐ ┌──────────────┐ ┌──────────────────┐
│  Public      │ │  User        │ │  Admin       │ │  Utility Pages   │
│  Pages       │ │  Pages       │ │  Pages       │ │  (Dev/Test)      │
│              │ │              │ │              │ │                  │
│ news.php     │ │ login.php    │ │ dashboard    │ │ start.php        │
│ staff.php    │ │ register.php │ │ users-mgmt   │ │ test-system.php  │
│ events.php   │ │ dashboard    │ │ news-mgmt    │ │ verify-db.php    │
│ gallery.php  │ │ profile.php  │ │ admissions   │ │                  │
│ admissions   │ │ settings.php │ │ staff-mgmt   │ │                  │
│              │ │              │ │ gallery-mgmt │ │                  │
└──────┬───────┘ └───────┬──────┘ └───────┬──────┘ └────────┬─────────┘
       │                 │                │                │
       └─────────────────┴────────────────┴────────────────┘
                        │
                        │
                        ▼
        ┌───────────────────────────────────────┐
        │   APACHE WEB SERVER (Port 80)         │
        │   - Processes PHP code                │
        │   - Handles HTTP requests             │
        │   - Manages sessions                  │
        └─────────────────┬─────────────────────┘
                          │
                          ▼
        ┌───────────────────────────────────────┐
        │   MySQL DATABASE SERVER               │
        │   Database: aljumahtz_school          │
        │                                       │
        │   ┌─────────────────────────────────┐ │
        │   │  10 Tables:                     │ │
        │   │  • users                        │ │
        │   │  • admin_users                  │ │
        │   │  • news                         │ │
        │   │  • admissions                   │ │
        │   │  • staff                        │ │
        │   │  • events                       │ │
        │   │  • gallery                      │ │
        │   │  • contact_messages             │ │
        │   │  • subjects                     │ │
        │   │  • students                     │ │
        │   └─────────────────────────────────┘ │
        └───────────────────────────────────────┘
```

---

## 🔄 COMPLETE DATA FLOW: ADMISSION PROCESS

```
                           STUDENT ADMISSION FLOW
═══════════════════════════════════════════════════════════════════════════

┌──────────────────┐
│   Public Visitor │
│   (No Login)     │
└────────┬─────────┘
         │
         │ 1. DISCOVERY PHASE
         │
         ├──→ Browse: index.html
         │    └─→ news.php (READ: news table)
         │    └─→ staff.php (READ: staff table)
         │    └─→ gallery.php (READ: gallery table)
         │    └─→ events.php (READ: events table)
         │
         │ 2. INFORMATION GATHERING
         │
         ├──→ Read detailed article
         │    └─→ news-detail.php
         │        └─ REQUEST: article ID
         │        └─ QUERY: SELECT * FROM news WHERE id = ?
         │        └─ RESPONSE: Full article content
         │
         │ 3. CONTACT SCHOOL (Optional)
         │
         ├──→ Submit contact form
         │    └─→ contact.php
         │        ├─ REQUEST: Name, Email, Message
         │        ├─ WRITE: contact_messages table
         │        │   - name
         │        │   - email
         │        │   - subject
         │        │   - message
         │        │   - created_at (automatic)
         │        └─ RESPONSE: "Thank you, we'll contact you"
         │
         │ 4. SUBMIT PRELIMINARY APPLICATION
         │
         └──→ Fill admission form
             └─→ admissions.php
                 ├─ REQUEST: Student info form
                 │   - First/Last name
                 │   - Email, Phone
                 │   - Grade level
                 │   - Additional info
                 ├─ WRITE: admissions table
                 │   - first_name
                 │   - last_name
                 │   - email
                 │   - phone
                 │   - grade_level
                 │   - status = 'pending' (default)
                 │   - created_at (automatic)
                 └─ RESPONSE: "Application submitted"

                        ↓↓↓ USER REGISTRATION ↓↓↓

         ┌──────────────────────┐
         │ User (Still Visitor) │
         └────────┬─────────────┘
                  │
                  │ 5. CREATE ACCOUNT
                  │
                  └──→ register.php
                      ├─ REQUEST: Registration form
                      │   - First/Last name
                      │   - Email
                      │   - Username
                      │   - Password
                      │   - Confirm password
                      │
                      ├─ VALIDATION:
                      │   ✓ Email unique? Check: SELECT COUNT(*) FROM users WHERE email = ?
                      │   ✓ Username unique? Check: SELECT COUNT(*) FROM users WHERE username = ?
                      │   ✓ Password strong? Check: length, complexity
                      │   ✓ Terms accepted? Check: checkbox
                      │
                      ├─ IF VALID:
                      │   ├─ Hash password: password_hash(password, PASSWORD_BCRYPT)
                      │   ├─ WRITE: users table
                      │   │   - first_name
                      │   │   - last_name
                      │   │   - email
                      │   │   - username
                      │   │   - password (hashed)
                      │   │   - phone
                      │   │   - status = 'active'
                      │   │   - created_at (automatic)
                      │   └─ RESPONSE: "Account created. Login here."
                      │      └─ Redirect to: user/login.php
                      │
                      └─ IF INVALID:
                          └─ RESPONSE: Show error message, stay on form

                        ↓↓↓ USER LOGIN ↓↓↓

         ┌─────────────────────┐
         │ Registered User     │
         │ (Not Authenticated) │
         └────────┬────────────┘
                  │
                  │ 6. LOGIN
                  │
                  └──→ user/login.php
                      ├─ REQUEST: Login form
                      │   - Username
                      │   - Password
                      │
                      ├─ QUERY: SELECT * FROM users WHERE username = ?
                      │
                      ├─ VERIFY: password_verify(input, stored_hash)?
                      │
                      ├─ CHECK: status = 'active'?
                      │
                      ├─ IF VALID:
                      │   ├─ CREATE SESSION:
                      │   │   - $_SESSION['user_id'] = user.id
                      │   │   - $_SESSION['username'] = user.username
                      │   └─ Redirect to: user/dashboard.php
                      │
                      └─ IF INVALID:
                          └─ Show: "Invalid username/password"

                        ↓↓↓ USER DASHBOARD ↓↓↓

         ┌─────────────────────┐
         │ Authenticated User  │
         │ (Session Created)   │
         └────────┬────────────┘
                  │
                  │ 7. VIEW PERSONAL DASHBOARD
                  │
                  ├──→ user/dashboard.php
                  │    ├─ GUARD: Check if $_SESSION['user_id'] is set
                  │    │   If not → Redirect to: user/login.php
                  │    │
                  │    ├─ QUERY: SELECT * FROM users WHERE id = ?
                  │    │   └─ Display: User info, stats
                  │    │
                  │    ├─ QUERY: SELECT COUNT(*) FROM admissions WHERE user_id = ?
                  │    │   └─ Show: Total applications
                  │    │
                  │    ├─ QUERY: SELECT * FROM admissions WHERE user_id = ? ORDER BY created_at DESC
                  │    │   ├─ Show: List of applications
                  │    │   ├─ Each with status badge:
                  │    │   │   - 'pending' (yellow)
                  │    │   │   - 'approved' (green)
                  │    │   │   - 'rejected' (red)
                  │    │   └─ Statistics cards
                  │    │
                  │    └─ Navigation links:
                  │        - Wasifu (Profile): user/profile.php
                  │        - Mipango (Settings): user/settings.php
                  │        - Ombi Jipya (New Application): admissions.php
                  │        - Toka (Logout): user/logout.php
                  │
                  │ 8. MANAGE PROFILE (Optional)
                  │
                  ├──→ user/profile.php
                  │    ├─ GUARD: Check $_SESSION['user_id']
                  │    ├─ QUERY: SELECT * FROM users WHERE id = ?
                  │    ├─ REQUEST: Edit form
                  │    │   - First name
                  │    │   - Last name
                  │    │   - Phone
                  │    ├─ UPDATE: users table
                  │    │   - first_name
                  │    │   - last_name
                  │    │   - phone
                  │    │   - updated_at (automatic)
                  │    └─ RESPONSE: "Profile updated"
                  │
                  │ 9. CHANGE PASSWORD (Optional)
                  │
                  ├──→ user/settings.php
                  │    ├─ GUARD: Check $_SESSION['user_id']
                  │    ├─ REQUEST: Password form
                  │    │   - Current password
                  │    │   - New password
                  │    │   - Confirm password
                  │    ├─ VERIFY: password_verify(current, stored_hash)?
                  │    ├─ UPDATE: users table
                  │    │   - password = password_hash(new_password, PASSWORD_BCRYPT)
                  │    │   - updated_at (automatic)
                  │    └─ RESPONSE: "Password changed"
                  │
                  │ 10. SUBMIT ADDITIONAL APPLICATION (Optional)
                  │
                  └──→ admissions.php (as logged-in user)
                       ├─ REQUEST: Application form
                       ├─ WRITE: admissions table
                       │   - user_id (from session) ← NEW: Links to user!
                       │   - first_name
                       │   - last_name
                       │   - email
                       │   - phone
                       │   - grade_level
                       │   - status = 'pending'
                       │   - created_at (automatic)
                       └─ RESPONSE: "Application submitted"
                          └─ Back to user/dashboard.php (shows new app)

                        ↓↓↓ ADMIN REVIEW ↓↓↓

         ┌──────────────────┐
         │  Admin User      │
         │  (Not Logged In) │
         └────────┬─────────┘
                  │
                  │ 11. ADMIN LOGIN
                  │
                  └──→ login.php
                      ├─ REQUEST: Login form
                      │   - Username
                      │   - Password
                      ├─ QUERY: SELECT * FROM admin_users WHERE username = ?
                      ├─ VERIFY: password_verify(input, hash)?
                      ├─ IF VALID:
                      │   ├─ CREATE SESSION:
                      │   │   - $_SESSION['admin_id'] = admin_user.id
                      │   │   - $_SESSION['admin_username'] = admin_user.username
                      │   └─ Redirect to: admin/dashboard.php
                      └─ IF INVALID:
                          └─ Show: "Invalid credentials"

                        ↓↓↓ ADMIN OPERATIONS ↓↓↓

         ┌──────────────────┐
         │ Admin (Logged In)│
         │ (Session Active) │
         └────────┬─────────┘
                  │
                  │ 12. ADMIN DASHBOARD
                  │
                  └──→ admin/dashboard.php
                      ├─ GUARD: Check $_SESSION['admin_id']
                      ├─ QUERY: SELECT COUNT(*) FROM users
                      ├─ QUERY: SELECT COUNT(*) FROM admissions
                      ├─ QUERY: SELECT COUNT(*) FROM admissions WHERE status = 'pending'
                      ├─ QUERY: SELECT COUNT(*) FROM news
                      ├─ Display: Statistics cards
                      └─ Navigation to management pages
                         - Watumiaji (Users): admin/users-manage.php
                         - Habari (News): admin/news-manage.php
                         - Maombi (Admissions): admin/admissions-manage.php
                         - Walimu (Staff): admin/staff-manage.php
                         - Matukio (Events): admin/events-manage.php
                         - Picha (Gallery): admin/gallery-manage.php
                         - Ujumbe (Messages): admin/contacts.php

                  │ 13. REVIEW STUDENT APPLICATIONS
                  │
                  └──→ admin/admissions-manage.php
                      ├─ GUARD: Check $_SESSION['admin_id']
                      ├─ QUERY: SELECT * FROM admissions ORDER BY created_at DESC
                      ├─ Display: Table of all applications
                      │   - Student name
                      │   - Email, phone
                      │   - Grade level
                      │   - Application date
                      │   - Current status (badge)
                      │   - Action buttons
                      │
                      ├─ APPROVE APPLICATION:
                      │   └──→ admin/admissions-manage.php?approve=X
                      │       ├─ UPDATE: admissions table
                      │       │   - status = 'approved'
                      │       │   - updated_at = NOW()
                      │       ├─ Back to: user/dashboard.php
                      │       │   (Shows updated status: "Approved!")
                      │       └─ Email notification? (Optional)
                      │
                      └─ REJECT APPLICATION:
                          └──→ admin/admissions-manage.php?reject=X
                              ├─ UPDATE: admissions table
                              │   - status = 'rejected'
                              │   - updated_at = NOW()
                              ├─ Back to: user/dashboard.php
                              │   (Shows updated status: "Rejected")
                              └─ Email notification? (Optional)

                  │ 14. MANAGE USER ACCOUNTS
                  │
                  └──→ admin/users-manage.php
                      ├─ GUARD: Check $_SESSION['admin_id']
                      ├─ QUERY: SELECT * FROM users
                      ├─ Display: Table of all registered users
                      │   - Username, email
                      │   - Name, phone
                      │   - Status (active/inactive)
                      │   - Registration date
                      │   - Action buttons
                      │
                      ├─ TOGGLE USER STATUS:
                      │   └──→ admin/users-manage.php?toggle=X
                      │       ├─ UPDATE: users table
                      │       │   - status = (flip: active ↔ inactive)
                      │       └─ Reload: admin/users-manage.php (updated list)
                      │
                      └─ DELETE USER:
                          └──→ admin/users-manage.php?delete=X
                              ├─ DELETE: users table WHERE id = X
                              ├─ DELETE: admissions WHERE user_id = X (cascade)
                              └─ Reload: admin/users-manage.php (updated list)

═══════════════════════════════════════════════════════════════════════════
                               END OF FLOW
```

---

## 🔐 AUTHENTICATION FLOW

```
┌─────────────────────────────────────────────────────────────┐
│              DUAL AUTHENTICATION SYSTEM                      │
└─────────────────────────────────────────────────────────────┘

                    ADMIN AUTHENTICATION
                    
             ┌─────────────────────────────┐
             │  Admin visits: login.php    │
             │  (Admin panel entry point)  │
             └──────────┬──────────────────┘
                        │
                        ▼
             ┌─────────────────────────────┐
             │  Enter Credentials:         │
             │  • Username                 │
             │  • Password                 │
             └──────────┬──────────────────┘
                        │
                        ▼
             ┌─────────────────────────────┐
             │  Form POST to login.php     │
             └──────────┬──────────────────┘
                        │
                        ▼
             ┌─────────────────────────────┐
             │  Query Database:            │
             │  SELECT * FROM admin_users  │
             │  WHERE username = ?         │
             └──────────┬──────────────────┘
                        │
                        ▼
             ┌─────────────────────────────┐
             │  Verify Password:           │
             │  password_verify(           │
             │    input_password,          │
             │    stored_bcrypt_hash       │
             │  )                          │
             └──────────┬──────────────────┘
                        │
            ┌───────────┴───────────┐
            │                       │
           YES                      NO
            │                       │
            ▼                       ▼
    ┌─────────────────┐   ┌──────────────────┐
    │ VALID           │   │ INVALID          │
    │                 │   │                  │
    │ Create Session: │   │ Show error:      │
    │ $_SESSION[      │   │ "Wrong username  │
    │   'admin_id'    │   │  or password"    │
    │ ] = user.id     │   │                  │
    │                 │   │ Stay on form     │
    │ $_SESSION[      │   │ (retry)          │
    │   'admin_       │   │                  │
    │   username'     │   │                  │
    │ ] = user.name   │   └──────────────────┘
    │                 │
    │ Set cookie with │
    │ session id      │
    │                 │
    └────────┬────────┘
             │
             ▼
    ┌─────────────────────┐
    │ Redirect to:        │
    │ admin/dashboard.php │
    └─────────────────────┘
    
    Now has access to:
    ✓ admin/dashboard.php
    ✓ admin/*-manage.php
    ✓ admin/*-add.php
    ✓ admin/*-edit.php
    ✓ admin/settings.php


                  USER AUTHENTICATION

             ┌──────────────────────────┐
             │ NEW USER: register.php   │
             │ (Public registration)    │
             └──────────┬───────────────┘
                        │
                        ▼
             ┌──────────────────────────┐
             │  Enter Info:             │
             │  • First/Last name       │
             │  • Email                 │
             │  • Username              │
             │  • Password              │
             │  • Confirm password      │
             │  • Accept terms          │
             └──────────┬───────────────┘
                        │
                        ▼
             ┌──────────────────────────┐
             │  Form POST validation:   │
             │  ✓ Email unique?         │
             │  ✓ Username unique?      │
             │  ✓ Password strong?      │
             │  ✓ Passwords match?      │
             │  ✓ Terms accepted?       │
             └──────────┬───────────────┘
                        │
            ┌───────────┴───────────┐
            │                       │
          VALID                   INVALID
            │                       │
            ▼                       ▼
    ┌──────────────────┐  ┌──────────────────┐
    │ Hash password:   │  │ Show errors:     │
    │ password_hash(   │  │ • "Email taken"  │
    │   input,         │  │ • "Username      │
    │   PASSWORD_      │  │    taken"        │
    │   BCRYPT         │  │ • "Password too  │
    │ )                │  │    weak"         │
    │                  │  │ • "Passwords     │
    │ INSERT into      │  │    don't match"  │
    │ users table      │  │                  │
    │ (status='active')│  │ Stay on form     │
    │                  │  └──────────────────┘
    └────────┬─────────┘
             │
             ▼
    ┌──────────────────────┐
    │ Account Created!     │
    │                      │
    │ Redirect to:         │
    │ user/login.php       │
    │ with success msg     │
    └────────┬─────────────┘
             │
             ▼
    ┌──────────────────────┐
    │ USER LOGIN           │
    │ (user/login.php)     │
    │                      │
    │ Enter:               │
    │ • Username           │
    │ • Password           │
    └────────┬─────────────┘
             │
             ▼
    ┌──────────────────────┐
    │ Form POST to         │
    │ user/login.php       │
    └────────┬─────────────┘
             │
             ▼
    ┌──────────────────────┐
    │ Query Database:      │
    │ SELECT * FROM users  │
    │ WHERE username = ?   │
    └────────┬─────────────┘
             │
             ▼
    ┌──────────────────────┐
    │ Check: User found?   │
    │ Check: Status active?│
    │ Verify password?     │
    └────────┬─────────────┘
             │
    ┌────────┴────────┐
    │                 │
   ALL OK             ERROR
    │                 │
    ▼                 ▼
┌────────────┐   ┌──────────────┐
│ VALID      │   │ INVALID      │
│            │   │              │
│ Create     │   │ Show error:  │
│ Session:   │   │ "Invalid     │
│ $_SESSION[ │   │  username or │
│   'user_id'│   │  password"   │
│ ]          │   │              │
│            │   │ Stay on form │
│ $_SESSION[ │   │              │
│   'user    │   └──────────────┘
│   name'    │
│ ]          │
│            │
│ Set cookie │
└────┬───────┘
     │
     ▼
┌─────────────────────┐
│ Redirect to:        │
│ user/dashboard.php  │
└─────────────────────┘

Now has access to:
✓ user/dashboard.php
✓ user/profile.php
✓ user/settings.php
✓ admissions.php (as logged user)
```

---

## 📋 CONTENT MANAGEMENT CYCLE

```
                    NEWS ARTICLE LIFECYCLE
                    
┌─────────────────────────────────────────────────────┐
│           DRAFT → PUBLISHED → ARCHIVED              │
└─────────────────────────────────────────────────────┘

          CREATE (admin/news-add.php)
          │
          ├─ Admin fills form:
          │  ├─ Title
          │  ├─ Slug
          │  ├─ Content
          │  ├─ Image
          │  └─ Status: 'draft'
          │
          ├─ Validation
          ├─ INSERT into news table
          └─ Redirect: admin/news-manage.php
             (Shows new article)
             
             │
             ▼
          EDIT (admin/news-edit.php?id=X)
          │
          ├─ SELECT article by ID
          ├─ Populate form
          ├─ Admin modifies:
          │  ├─ Title
          │  ├─ Content
          │  ├─ Image
          │  └─ Status: 'draft' or 'published'
          │
          ├─ UPDATE news table
          └─ Redirect: admin/news-manage.php
             (Shows updated article)
             
             │
             ├─ If status = 'published':
             │  └─ Appears on: news.php (public)
             │
             └─ If status = 'draft':
                └─ Hidden from: news.php
                
             │
             ▼
          DELETE (admin/news-manage.php?delete=X)
          │
          ├─ DELETE from news table WHERE id = X
          ├─ Delete related images
          └─ Redirect: admin/news-manage.php
             (Removed from list)
             
             
          PUBLIC VIEW (news.php, news-detail.php)
          │
          ├─ Only shows articles where status = 'published'
          ├─ ORDER BY created_at DESC
          └─ Displays:
             ├─ Title
             ├─ Author
             ├─ Date
             ├─ Excerpt/Image
             └─ "Read More" link
```

---

## 👥 ROLE-BASED ACCESS CONTROL

```
┌─────────────────────────────────────────────────────┐
│         ROLE-BASED PAGE ACCESS MATRIX              │
└─────────────────────────────────────────────────────┘

PAGE                      PUBLIC  USER    ADMIN
════════════════════════════════════════════════════
index.html                  ✅      ✅      ✅
news.php                    ✅      ✅      ✅
news-detail.php             ✅      ✅      ✅
staff.php                   ✅      ✅      ✅
events.php                  ✅      ✅      ✅
gallery.php                 ✅      ✅      ✅
admissions.php              ✅      ✅      ✅
contact.php                 ✅      ✅      ✅
────────────────────────────────────────────────────
register.php                ✅      ❌      ❌
user/login.php              ✅      ❌      ❌
user/dashboard.php          ❌      ✅      ❌
user/profile.php            ❌      ✅      ❌
user/settings.php           ❌      ✅      ❌
user/logout.php             ❌      ✅      ❌
────────────────────────────────────────────────────
login.php                   ✅      ✅      ❌
admin/dashboard.php         ❌      ❌      ✅
admin/users-manage.php      ❌      ❌      ✅
admin/users-manage.php      ❌      ❌      ✅
admin/news-manage.php       ❌      ❌      ✅
admin/news-add.php          ❌      ❌      ✅
admin/news-edit.php         ❌      ❌      ✅
admin/admissions-manage.php ❌      ❌      ✅
admin/staff-manage.php      ❌      ❌      ✅
admin/events-manage.php     ❌      ❌      ✅
admin/gallery-manage.php    ❌      ❌      ✅
admin/contacts.php          ❌      ❌      ✅
admin/settings.php          ❌      ❌      ✅

════════════════════════════════════════════════════
KEY:  ✅ = Access Allowed
      ❌ = Redirected to appropriate login
```

---

## 📤 FORM SUBMISSION ROUTES

```
┌─────────────────────────────────────────────────────┐
│             FORM SUBMISSION MAPPING                │
└─────────────────────────────────────────────────────┘

PUBLIC FORMS
────────────────────────────────────────────────────

Contact Form
├─ Location: contact.php
├─ Method: POST
├─ Fields: name, email, subject, message
├─ Validation: Required fields, valid email
├─ Destination: contact_messages table
├─ Response: "Thank you, we'll contact you"
└─ Next: Stay on contact.php

Admission Form
├─ Location: admissions.php
├─ Method: POST
├─ Fields: first_name, last_name, email, phone, grade_level
├─ Validation: All fields required, valid email
├─ Destination: admissions table
│  └─ status = 'pending' (auto-set)
│  └─ user_id = null (if not logged in)
├─ Response: "Application received"
└─ Next: Redirect to register.php or login.php


USER FORMS
────────────────────────────────────────────────────

Registration
├─ Location: register.php
├─ Method: POST
├─ Fields: first_name, last_name, email, username, password
├─ Validation: 
│  ├─ Unique email
│  ├─ Unique username
│  ├─ Password strength
│  └─ Terms acceptance
├─ Destination: users table (status='active')
├─ Password: Hashed with bcrypt
├─ Response: "Account created"
└─ Next: Redirect to user/login.php

Login
├─ Location: user/login.php
├─ Method: POST
├─ Fields: username, password
├─ Validation: 
│  ├─ User exists
│  ├─ Password matches hash
│  └─ status='active'
├─ Destination: $_SESSION created
├─ Response: "Logged in successfully"
└─ Next: Redirect to user/dashboard.php

Profile Update
├─ Location: user/profile.php
├─ Method: POST
├─ Fields: first_name, last_name, phone
├─ Validation: Basic required check
├─ Destination: UPDATE users table
├─ Response: "Profile updated"
└─ Next: Stay on user/profile.php

Password Change
├─ Location: user/settings.php
├─ Method: POST
├─ Fields: current_password, new_password, confirm_password
├─ Validation:
│  ├─ Current password correct
│  └─ New passwords match
├─ Destination: UPDATE users table (password field)
├─ Password: Re-hashed with bcrypt
├─ Response: "Password changed"
└─ Next: Prompt re-login


ADMIN FORMS
────────────────────────────────────────────────────

Admin Login
├─ Location: login.php
├─ Method: POST
├─ Fields: username, password
├─ Validation: User exists, password matches
├─ Destination: $_SESSION created
├─ Response: "Admin logged in"
└─ Next: Redirect to admin/dashboard.php

Create News
├─ Location: admin/news-add.php
├─ Method: POST
├─ Fields: title, slug, content, image, status
├─ Validation: Title and content required
├─ Destination: INSERT into news table
├─ Response: "Article created"
└─ Next: Redirect to admin/news-manage.php

Edit News
├─ Location: admin/news-edit.php?id=X
├─ Method: POST
├─ Fields: title, slug, content, image, status
├─ Validation: Title and content required
├─ Destination: UPDATE news table WHERE id=X
├─ Response: "Article updated"
└─ Next: Redirect to admin/news-manage.php

Delete News
├─ Location: admin/news-manage.php?delete=X
├─ Method: GET/POST
├─ Confirmation: JavaScript confirm()
├─ Destination: DELETE FROM news WHERE id=X
├─ Response: "Article deleted"
└─ Next: Reload admin/news-manage.php

Create Staff
├─ Location: admin/staff-add.php
├─ Method: POST
├─ Fields: first_name, last_name, position, department, email, phone, image
├─ Destination: INSERT into staff table
├─ Response: "Staff member added"
└─ Next: Redirect to admin/staff-manage.php

Create Event
├─ Location: admin/event-add.php
├─ Method: POST
├─ Fields: title, description, date, time, location, image
├─ Destination: INSERT into events table
├─ Response: "Event created"
└─ Next: Redirect to admin/events-manage.php

Upload Photo
├─ Location: admin/photo-add.php
├─ Method: POST (multipart/form-data)
├─ Fields: title, image, category, description
├─ Destination: INSERT into gallery table
├─ File: Saved to imgs/ folder
├─ Response: "Photo uploaded"
└─ Next: Redirect to admin/gallery-manage.php

Approve Application
├─ Location: admin/admissions-manage.php?approve=X
├─ Method: GET
├─ Action: UPDATE admissions table
│  └─ status = 'approved'
│  └─ updated_at = NOW()
├─ Response: "Application approved"
└─ Next: Reload admin/admissions-manage.php

Reject Application
├─ Location: admin/admissions-manage.php?reject=X
├─ Method: GET
├─ Action: UPDATE admissions table
│  └─ status = 'rejected'
│  └─ updated_at = NOW()
├─ Response: "Application rejected"
└─ Next: Reload admin/admissions-manage.php

Toggle User Status
├─ Location: admin/users-manage.php?toggle=X
├─ Method: GET
├─ Action: UPDATE users table
│  └─ status = (flip: active ↔ inactive)
├─ Response: "Status updated"
└─ Next: Reload admin/users-manage.php

Admin Settings
├─ Location: admin/settings.php
├─ Method: POST
├─ Fields: current_password, new_password, confirm_password
├─ Validation:
│  ├─ Current password correct
│  └─ New passwords match
├─ Destination: UPDATE admin_users table
├─ Password: Re-hashed with bcrypt
├─ Response: "Password changed"
└─ Next: Stay on admin/settings.php
```

---

## 🔄 SESSION & SECURITY FLOW

```
┌──────────────────────────────────────────────────┐
│        SESSION LIFECYCLE & SECURITY              │
└──────────────────────────────────────────────────┘

USER AUTHENTICATION EXAMPLE
═══════════════════════════

1. INITIAL STATE (No Login)
   
   Browser                  Server
   ├─ No $_SESSION         ├─ No user context
   ├─ No cookies           └─ Request treated as public
   
2. LOGIN REQUEST
   
   Browser POST             Server
   └─ username, password    ├─ Query: SELECT user WHERE username=?
                            ├─ Verify: password_verify(input, hash)
                            ├─ Check: status='active'
                            └─ Create: $_SESSION['user_id'] = X
   
3. SESSION CREATED
   
   Browser                  Server
   ├─ Receives Set-Cookie   ├─ session_id = auto-generated
   ├─ Stores PHPSESSID      ├─ File: /sessions/sess_PHPSESSID
   └─ Cookie = session id   └─ Contents:
                               - user_id|i:123
                               - username|s:7:"johndoe"
   
4. SUBSEQUENT REQUEST (Authenticated)
   
   Browser POST             Server
   └─ Cookie: PHPSESSID    ├─ Receive: PHPSESSID
                            ├─ Load: /sessions/sess_PHPSESSID
                            ├─ $_SESSION populated
                            ├─ Check: if($_SESSION['user_id'])
                            └─ Grant: Access to protected content
   
5. PAGE ACCESS CHECK
   
   Code Example:
   ───────────
   <?php
   session_start();
   
   if (!isset($_SESSION['user_id'])) {
       // Not authenticated
       header('Location: user/login.php');
       exit();
   }
   
   // User authenticated, safe to proceed
   $user_id = $_SESSION['user_id'];
   $username = $_SESSION['username'];
   ?>
   
6. LOGOUT
   
   Browser POST             Server
   └─ Click: Logout link    ├─ Call: session_destroy()
                            ├─ Delete: session file
                            ├─ Clear: $_SESSION array
                            └─ Unset: $_COOKIE
   
   Result:
   ├─ $_SESSION emptied
   ├─ PHPSESSID cookie removed
   └─ Browser has no session reference


PASSWORD SECURITY FLOW
═════════════════════

REGISTRATION
────────────

User enters password: "mySecurePassword123"
         │
         ▼
Validation:
├─ Length > 8?  ✓
├─ Has uppercase? ✓
├─ Has number? ✓
├─ Has special char? (optional)
         │
         ▼
Hash with bcrypt:
password_hash("mySecurePassword123", PASSWORD_BCRYPT)
         │
         ▼
Result: $2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86AGR0Ks/zK
        (60 characters, salted, one-way hash)
         │
         ▼
Store in database: users.password = hash


LOGIN
─────

User enters password: "mySecurePassword123"
         │
         ▼
Query: SELECT password FROM users WHERE username='johndoe'
Result: password = $2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86AGR0Ks/zK
         │
         ▼
Verify: password_verify(input, hash)
         │
         ├── YES: Hash matches, password correct ✓
         │    └─ Create session, login successful
         │
         └── NO: Hash doesn't match, password wrong ✗
              └─ Show error, stay on login form
              
              
KEY SECURITY FEATURES
═════════════════════

✅ Bcrypt hashing:
   - One-way encryption
   - Unique salt per password
   - Adaptive cost (increases with time)
   - Resistant to rainbow table attacks

✅ Prepared statements:
   - Example: WHERE username = ? (not concatenated)
   - Prevents SQL injection attacks
   - Parameter binding: $stmt->bind_param("s", $username)

✅ Session-based auth:
   - Session ID stored in database file
   - Client only sees PHPSESSID cookie
   - Server validates session on each request

✅ Status checking:
   - Only 'active' users can login
   - Admin can disable accounts without deletion
   - Allows temporary account suspension
```

---

**Document Status:** ✅ COMPLETE  
**Created:** December 14, 2025  
**System:** Aljumahtz School Management System v1.0
