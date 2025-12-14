# Aljumahtz School System - Visual Data Flow Diagrams

## 📊 SYSTEM ARCHITECTURE OVERVIEW

```
┌─────────────────────────────────────────────────────────────────┐
│                    ALJUMAHTZ SCHOOL SYSTEM                      │
└─────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                                                                  │
│  ┌──────────────────────┐  ┌──────────────────────┐             │
│  │   PUBLIC WEBSITE     │  │   USER PORTAL        │             │
│  │   (Everyone)         │  │   (Registered Users) │             │
│  │                      │  │                      │             │
│  │ • Home               │  │ • Register           │             │
│  │ • News               │  │ • Login              │             │
│  │ • Staff              │  │ • Dashboard          │             │
│  │ • Gallery            │  │ • Profile            │             │
│  │ • Events             │  │ • View Applications  │             │
│  │ • Admissions         │  │                      │             │
│  └──────────────────────┘  └──────────────────────┘             │
│                                                                  │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │         ADMIN PANEL (Authenticated Admin Users)          │  │
│  │                                                          │  │
│  │  • Dashboard (Stats)                                    │  │
│  │  • Manage News (CRUD)                                  │  │
│  │  • Manage Staff (CRUD)                                 │  │
│  │  • Manage Events (CRUD)                                │  │
│  │  • Manage Gallery (CRUD)                               │  │
│  │  • Review Admissions (Update Status)                   │  │
│  │  • Manage Users (Toggle Status, Delete)                │  │
│  │  • View Contact Messages                               │  │
│  │  • Settings (Change Password)                          │  │
│  └──────────────────────────────────────────────────────────┘  │
│                           ▼                                      │
│                    ┌────────────────┐                            │
│                    │  MySQL Database │                            │
│                    │ (aljumahtz_    │                            │
│                    │  school)       │                            │
│                    └────────────────┘                            │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘
```

---

## 🔐 AUTHENTICATION & SESSION FLOW

### Admin Authentication Flow
```
┌──────────────┐
│ login.php    │ (GET)
│              │
│ Admin visits │
└──────┬───────┘
       │
       ▼
┌──────────────────────────────────┐
│  HTML Form                       │
│  • Input: username               │
│  • Input: password               │
└──────┬───────────────────────────┘
       │
       ▼ (POST)
┌──────────────────────────────────┐
│  login.php (POST)                │
│  • Validate inputs               │
│  • Query admin_users table       │
│  • Check status = 'active'       │
│  • Verify bcrypt password        │
└──────┬───────────────────────────┘
       │
       ├─── Password Wrong ──────────────┐
       │                                 │
       │                      ┌──────────▼──────┐
       │                      │ Error message   │
       │                      │ Show form again │
       │                      └─────────────────┘
       │
       └─── Password OK ─────────────┐
                                    │
                         ┌──────────▼──────┐
                         │ Set Session:    │
                         │ • admin_id      │
                         │ • admin_name    │
                         │ • admin_role    │
                         └──────┬──────────┘
                                │
                         ┌──────▼──────────┐
                         │ Update table:   │
                         │ last_login =    │
                         │ NOW()           │
                         └──────┬──────────┘
                                │
                    ┌───────────▼───────────┐
                    │ Redirect to:          │
                    │ /admin/dashboard.php  │
                    └───────────────────────┘
```

### User Authentication Flow
```
┌────────────────┐
│ register.php   │ (GET)
│                │
│ Public visits  │
└────────┬───────┘
         │
         ▼
   ┌──────────────┐
   │ Registration │
   │ Form         │
   └────────┬─────┘
            │ (POST)
            ▼
   ┌──────────────────────┐
   │ Validate:            │
   │ • All fields present  │
   │ • Passwords match     │
   │ • Min 6 chars        │
   └────────┬─────────────┘
            │
            ├─ Validation fails ─────────────┐
            │                               │
            │                    ┌──────────▼──┐
            │                    │ Error msg   │
            │                    │ Retry form  │
            │                    └─────────────┘
            │
            ├─ Username taken ───────────────┐
            │                               │
            │                    ┌──────────▼──┐
            │                    │ Error: User  │
            │                    │ exists       │
            │                    └─────────────┘
            │
            └─ Valid ────────────────────────┐
                                            │
                         ┌──────────────────▼──┐
                         │ Hash password with   │
                         │ PASSWORD_BCRYPT      │
                         └──────────────┬───────┘
                                       │
                         ┌─────────────▼──────┐
                         │ INSERT into users:  │
                         │ • name, email, etc  │
                         │ • hashed password   │
                         │ • status = 'active' │
                         └──────────────┬──────┘
                                       │
                         ┌─────────────▼──────────┐
                         │ Success message       │
                         │ "Account created!"    │
                         └──────────────┬────────┘
                                       │
                         ┌─────────────▼──────────┐
                         │ Refresh 2 seconds     │
                         │ Redirect to:          │
                         │ /user/login.php       │
                         └───────────────────────┘
```

---

## 📝 DATA SUBMISSION FLOWS

### Student Admission Application Flow
```
PUBLIC VISITOR
     │
     ▼
┌──────────────────┐
│ admissions.php   │ (GET)
│ (View form)      │
└────────┬─────────┘
         │
         ▼
   ┌──────────────────────────┐
   │ Admission Form HTML      │
   │ • Student info           │
   │ • Parent info            │
   │ • Grade selection        │
   └────────┬─────────────────┘
            │ (POST)
            ▼
   ┌──────────────────────────┐
   │ admissions.php (POST)    │
   │ • Server validation      │
   │ • Prepare statement      │
   └────────┬─────────────────┘
            │
   ┌────────▼──────────────────┐
   │ INSERT into admissions:   │
   │ • first_name              │
   │ • last_name               │
   │ • email                   │
   │ • phone                   │
   │ • parent_name             │
   │ • parent_email            │
   │ • date_of_birth           │
   │ • grade                   │
   │ • class_level             │
   │ • address                 │
   │ • status = 'pending'      │
   │ • created_at = NOW()      │
   └────────┬──────────────────┘
            │
   ┌────────▼──────────────────┐
   │ Success message:          │
   │ "Application received!"   │
   └───────────────────────────┘
            │
   ┌────────▼──────────────────┐
   │ User can check status at: │
   │ /user/dashboard.php       │
   │ (after login)             │
   └────────┬──────────────────┘
            │
   ┌────────▼──────────────────┐
   │ Admin reviews at:         │
   │ /admin/admissions-       │
   │ manage.php                │
   └───────────────────────────┘
```

### News Content Publishing Flow
```
ADMIN USER
     │
     ▼
┌─────────────────────┐
│ admin/dashboard.php │
└────────┬────────────┘
         │
         ▼
    [Sidebar Menu]
    "Manage News" link
         │
         ▼
┌──────────────────────────┐
│ admin/news-manage.php    │
│ (List all news)          │
│                          │
│ Actions:                 │
│ • [Edit] → news-add.php  │
│ • [Delete] → ?delete=id  │
│ • [+Add New]             │
└────────┬─────────────────┘
         │
         ▼ [+Add New]
┌────────────────────────────┐
│ admin/news-add.php (GET)   │
│ (Empty form)               │
└────────┬───────────────────┘
         │
         ▼
   ┌──────────────────┐
   │ News Form:       │
   │ • Title          │
   │ • Content        │
   │ • Excerpt        │
   │ • Image URL      │
   │ • Status         │
   └────────┬─────────┘
            │ (POST)
            ▼
   ┌──────────────────────────┐
   │ admin/news-add.php (POST)│
   │ • Validate inputs        │
   │ • Hash author from       │
   │   $_SESSION['admin_name']│
   │ • Set timestamp          │
   └────────┬─────────────────┘
            │
   ┌────────▼──────────────────────┐
   │ INSERT into news:              │
   │ • title, content, excerpt      │
   │ • image_path                   │
   │ • author, date_posted          │
   │ • status (published/draft)     │
   │ • created_at, updated_at       │
   └────────┬───────────────────────┘
            │
   ┌────────▼────────────────────┐
   │ Success: "News added!"       │
   └────────┬────────────────────┘
            │
   ┌────────▼──────────────────────┐
   │ Display on public site:       │
   │ /news.php (all published)     │
   │ /news-detail.php?id={id}      │
   └───────────────────────────────┘
```

---

## 🔄 USER APPLICATION TRACKING FLOW

```
┌──────────────────────────────────────────────────────────────┐
│              USER APPLICATION JOURNEY                        │
└──────────────────────────────────────────────────────────────┘

STEP 1: USER REGISTRATION
┌──────────────┐
│ register.php │
└──────┬───────┘
       │
       ▼
       Create account in users table
       ├─ username, email (UNIQUE)
       ├─ password (BCRYPT)
       └─ status = 'active'
       │
       ▼
       Redirect to user/login.php

STEP 2: USER LOGIN
┌────────────────────┐
│ user/login.php     │
└──────┬─────────────┘
       │
       ▼
       Verify credentials against users table
       Set $_SESSION['user_id'], $_SESSION['username']
       │
       ▼
       Redirect to user/dashboard.php

STEP 3: VIEW DASHBOARD
┌──────────────────────┐
│ user/dashboard.php   │
└──────┬───────────────┘
       │
       ▼
       SELECT * FROM users WHERE id = $_SESSION['user_id']
       │
       ▼
       SELECT * FROM admissions WHERE email = user.email
       ORDER BY created_at DESC LIMIT 5
       │
       ▼
       Display:
       ├─ Total applications
       ├─ Approved count
       ├─ Pending count
       └─ Recent applications list
       │
       ▼
       User can see status:
       ├─ pending (waiting for review)
       ├─ approved (accepted!)
       └─ rejected (not accepted)

STEP 4: SUBMIT APPLICATION
┌──────────────────┐
│ admissions.php   │
└──────┬───────────┘
       │
       ▼
       POST student info + parent info + grade
       │
       ▼
       INSERT into admissions:
       ├─ first_name, last_name
       ├─ email (MATCHES user email!)
       ├─ parent info
       ├─ grade, class_level
       ├─ status = 'pending'
       └─ created_at = NOW()
       │
       ▼
       Success message
       │
       ▼
       User sees updated dashboard:
       └─ New application appears in list

STEP 5: ADMIN REVIEW
┌─────────────────────────────┐
│ admin/admissions-manage.php │
└──────┬──────────────────────┘
       │
       ▼
       Admin sees all applications
       ├─ ?approve={id} → status = 'approved'
       ├─ ?reject={id} → status = 'rejected'
       └─ No redirect (page refreshes)
       │
       ▼
       UPDATE admissions SET status = 'approved' WHERE id = ?

STEP 6: USER SEES UPDATE
       On next login → user/dashboard.php
       │
       ▼
       Shows updated status
       ├─ "Approved" → User enrolled!
       ├─ "Rejected" → Not accepted
       └─ "Pending" → Still under review
```

---

## 🗄️ DATABASE RELATIONSHIP DIAGRAM

```
┌────────────────────────────────────────────────────────────┐
│                   DATABASE TABLES                          │
└────────────────────────────────────────────────────────────┘

                    AUTHENTICATION
                    ──────────────
          ┌──────────────┐  ┌──────────────┐
          │ admin_users  │  │    users     │
          ├──────────────┤  ├──────────────┤
          │ id (PK)      │  │ id (PK)      │
          │ username     │  │ username     │
          │ email        │  │ email        │
          │ password     │  │ password     │
          │ role         │  │ phone        │
          │ status       │  │ status       │
          │ last_login   │  │ created_at   │
          └──────────────┘  └──────────────┘
                │                  │
                │                  │
                └─ No relationship ┘


                    CONTENT
                    ───────
┌──────────────┐  ┌──────────┐  ┌────────┐
│    news      │  │  staff   │  │ events │
├──────────────┤  ├──────────┤  ├────────┤
│ id (PK)      │  │ id (PK)  │  │ id(PK) │
│ title        │  │ name     │  │ title  │
│ content      │  │ position │  │ date   │
│ status       │  │ image    │  │ time   │
│ author       │  │ status   │  │ status │
│ image_path   │  │ bio      │  │ image  │
│ date_posted  │  └──────────┘  └────────┘
└──────────────┘

┌──────────────┐
│   gallery    │
├──────────────┤
│ id (PK)      │
│ title        │
│ image_path   │
│ category     │
│ description  │
└──────────────┘


                    DATA/RELATIONSHIPS
                    ──────────────────
       ┌──────────────┐         ┌──────────┐
       │ admissions   │────FK───│ students │
       ├──────────────┤         ├──────────┤
       │ id (PK)      │         │ id (PK)  │
       │ first_name   │         │ first    │
       │ last_name    │         │ name     │
       │ email        │         │ admit_id │
       │ parent_info  │         │ grade    │
       │ grade        │         │ enroll_# │
       │ status       │         │ status   │
       │ created_at   │         └──────────┘
       └──────────────┘

┌──────────────────┐
│ contact_messages │
├──────────────────┤
│ id (PK)          │
│ name             │
│ email            │
│ subject          │
│ message          │
│ status           │
│ message_date     │
└──────────────────┘

┌──────────────┐
│   subjects   │
├──────────────┤
│ id (PK)      │
│ name         │
│ code         │
│ grade_level  │
└──────────────┘
```

---

## 📊 ADMIN PANEL WORKFLOW

```
┌─────────────┐
│ login.php   │
│ (Admin)     │
└──────┬──────┘
       │
       ▼
┌──────────────────────────┐
│ /admin/dashboard.php     │
│ (Home & Statistics)      │
└──────┬───────────────────┘
       │
       ├─────────────────────────────────┐
       │                                 │
       ▼                                 ▼
  [Content Menu]                   [User Management]
       │                                 │
       ├──► news-manage.php              └──► users-manage.php
       │         ↓                              (Toggle status)
       │      news-add.php                     (Delete users)
       │         ↑
       │    (Create/Edit)
       │
       ├──► staff-manage.php
       │         ↓
       │      staff-add.php
       │
       ├──► events-manage.php
       │         ↓
       │      event-add.php
       │
       ├──► gallery-manage.php
       │         ↓
       │      photo-add.php
       │
       ├──► admissions-manage.php
       │         ├──► ?approve={id}
       │         └──► ?reject={id}
       │
       ├──► contacts.php
       │         ├──► ?mark_read={id}
       │         └──► ?delete={id}
       │
       └──► settings.php
              (Change password)
```

---

## 🔄 REDIRECT FLOW CHART

```
                    AUTHENTICATION FLOWS
                    ───────────────────

ADMIN LOGIN:
┌─────────────┐                    ┌──────────────────────┐
│ login.php   │ ──(success)──────► │ admin/dashboard.php  │
│ (form)      │                    └──────────────────────┘
└─────────────┘

USER REGISTRATION:
┌──────────────┐                ┌──────────────┐
│ register.php │ ──(success)──► │ user/login   │ (2 sec delay)
│ (form)       │                └──────────────┘
└──────────────┘

USER LOGIN:
┌──────────────────┐              ┌──────────────────────┐
│ user/login.php   │ ──(success)─► │ user/dashboard.php   │
│ (form)           │              └──────────────────────┘
└──────────────────┘

ADMIN LOGOUT:
┌───────────────┐                ┌──────────┐
│ logout.php    │ ──(destroy)──► │ login.php│
│ (session)     │                └──────────┘
└───────────────┘

PROTECT ROUTES:
┌──────────────────────┐         ┌───────────────┐
│ Any Admin Page       │         │ ../login.php  │
│ (no session)         │ ────►   │ (redirect)    │
└──────────────────────┘         └───────────────┘

┌──────────────────────┐         ┌───────────────┐
│ Any User Page        │         │ login.php     │
│ (no session)         │ ────►   │ (redirect)    │
└──────────────────────┘         └───────────────┘
```

---

## 🎬 FORM SUBMISSION LIFECYCLE

```
USER SUBMITS FORM
        │
        ▼
   ┌─────────┐
   │ POST    │
   │ Request │
   └────┬────┘
        │
        ▼
   ┌──────────────────┐
   │ PHP Processes:   │
   │ • $_POST array   │
   │ • Validation     │
   │ • Prepared stmt  │
   └────┬─────────────┘
        │
        ├─ Validation Fails ──────────────┐
        │                                 │
        │                      ┌──────────▼──┐
        │                      │ Re-display  │
        │                      │ form w/     │
        │                      │ error msg   │
        │                      └─────────────┘
        │
        └─ Validation OK ───────────────┐
                                       │
                         ┌─────────────▼──┐
                         │ Database Query  │
                         │ (INSERT/UPDATE)│
                         └─────────────────┘
                              │
                     ┌────────▼────────┐
                     │ Query Success?  │
                     └────────┬────────┘
                              │
                    ┌─────────┴─────────┐
                    │                   │
              Success                 Error
                    │                   │
         ┌──────────▼──┐       ┌────────▼────┐
         │ Show success│       │ Show error  │
         │ message     │       │ message     │
         └──────┬──────┘       └─────────────┘
                │
         ┌──────▼──────────┐
         │ Redirect OR     │
         │ Reload page     │
         │ OR Display data │
         └─────────────────┘
```

---

## 📈 PAGE DEPENDENCY TREE

```
index.html (Home)
    ├── news.php
    │   └── news-detail.php
    ├── admissions.php
    ├── staff.php
    ├── gallery.php
    ├── events.php
    ├── register.php
    │   └── user/login.php
    │       └── user/dashboard.php
    │           ├── user/profile.php
    │           ├── user/settings.php
    │           └── user/logout.php
    └── login.php
        └── admin/dashboard.php
            ├── admin/news-manage.php
            │   └── admin/news-add.php
            ├── admin/staff-manage.php
            │   └── admin/staff-add.php
            ├── admin/events-manage.php
            │   └── admin/event-add.php
            ├── admin/gallery-manage.php
            │   └── admin/photo-add.php
            ├── admin/admissions-manage.php
            ├── admin/contacts.php
            ├── admin/users-manage.php
            ├── admin/settings.php
            └── logout.php
```

---

**Diagram Generated:** December 14, 2025
