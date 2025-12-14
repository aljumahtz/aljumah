# Complete Page Inventory with Technical Details

## 📄 ALL PAGES (40+)

---

## 🌐 PUBLIC PAGES (8 pages)

### 1. **index.html**
- **Path:** `/`
- **Type:** Static HTML with embedded navigation
- **Purpose:** Home page with hero slider
- **Contains:** School branding, hero slider (3 slides), navigation menu
- **Links To:**
  - news.php
  - admissions.php
  - staff.php
  - gallery.php
  - events.php
  - register.php
  - user/login.php
  - login.php (admin)
- **Database Access:** None
- **Authentication:** Not required

---

### 2. **news.php**
- **Path:** `/news.php`
- **Type:** Dynamic PHP (READ)
- **Purpose:** Display published news articles with pagination
- **Features:**
  - Pagination (6 articles per page)
  - Sorting by date_posted DESC
  - Status filter: only 'published'
- **Parameters:** `page` (for pagination)
- **Database Reads:**
  - COUNT(*) FROM news WHERE status = 'published'
  - SELECT * FROM news WHERE status = 'published' ORDER BY date_posted DESC LIMIT 6 OFFSET {offset}
- **Displays:**
  - News grid (3 columns)
  - Article cards with image, title, excerpt, date
  - "Read More" link to news-detail.php
  - Pagination controls
- **Links To:** news-detail.php?id={id}
- **Database Access:** news table only

---

### 3. **news-detail.php**
- **Path:** `/news-detail.php`
- **Type:** Dynamic PHP (READ)
- **Purpose:** Display single news article in full
- **Parameters:** `id` (news article ID) - REQUIRED
- **Validation:** Dies if id not provided or article not found
- **Database Reads:**
  - SELECT * FROM news WHERE id = ? AND status = 'published'
- **Displays:**
  - Full article content
  - Article title, date, author
  - Featured image (if exists)
  - Article metadata
- **Database Access:** news table only

---

### 4. **admissions.php**
- **Path:** `/admissions.php`
- **Type:** Dynamic PHP (READ/WRITE)
- **Purpose:** Display student admission form and process submissions
- **Form Type:** POST form
- **Form Fields (13):**
  - first_name (required)
  - middle_name (optional)
  - last_name (required)
  - email (optional)
  - phone (optional)
  - parent_name (required)
  - parent_email (optional)
  - parent_phone (required)
  - date_of_birth (optional)
  - grade (required) - ENUM: pre-primary, primary, secondary
  - class_level (integer)
  - previous_school (optional)
  - address (optional)
- **Validation:** Basic server-side validation
- **Database Writes:**
  - INSERT into admissions table with all fields
  - Defaults: status = 'pending', created_at = NOW()
- **Success:** Displays success message (no redirect)
- **Error:** Shows error message, form remains for retry
- **Database Access:** admissions table (INSERT)
- **Authentication:** Not required

---

### 5. **staff.php**
- **Path:** `/staff.php`
- **Type:** Dynamic PHP (READ)
- **Purpose:** Display school staff directory
- **Features:**
  - Sorted by position, then last_name
  - Only active staff (status = 'active')
- **Database Reads:**
  - SELECT * FROM staff WHERE status = 'active' ORDER BY position, last_name
- **Displays:**
  - Staff grid (cards)
  - Staff photo, name, position, department
  - Bio/description
  - Contact info (email, phone)
- **Database Access:** staff table only

---

### 6. **gallery.php**
- **Path:** `/gallery.php`
- **Type:** Dynamic PHP (READ)
- **Purpose:** Display school photo gallery with category filtering
- **Features:**
  - Category filtering
  - Lightbox modal viewer
  - Dynamic category buttons
- **Parameters:** `category` (optional filter)
- **Database Reads (2 queries):**
  - SELECT * FROM gallery WHERE category = ? (if category selected)
  - OR SELECT * FROM gallery (if no filter)
  - SELECT DISTINCT category FROM gallery WHERE category IS NOT NULL
- **Displays:**
  - Filter buttons (dynamic from categories)
  - Gallery grid (responsive)
  - Photo cards with hover overlay
  - Modal lightbox for full image
- **Database Access:** gallery table only

---

### 7. **events.php**
- **Path:** `/events.php`
- **Type:** Dynamic PHP (READ)
- **Purpose:** Display upcoming school events calendar
- **Features:**
  - Chronological sorting
  - Event cards with date prominently displayed
- **Database Reads:**
  - SELECT * FROM events ORDER BY event_date ASC
- **Displays:**
  - Event cards (list style)
  - Event date (large), month
  - Title, description, location, organizer
  - Event status (upcoming, ongoing, completed)
- **Database Access:** events table only

---

### 8. **register.php**
- **Path:** `/register.php`
- **Type:** Dynamic PHP (READ/WRITE)
- **Purpose:** Public user registration form
- **Form Type:** POST form
- **Form Fields (7):**
  - first_name (required)
  - last_name (required)
  - email (required)
  - username (required)
  - password (required, min 6 chars)
  - confirm_password (required, must match)
  - phone (optional)
- **Validation:**
  - All required fields
  - Password length >= 6 characters
  - Passwords match
  - Username uniqueness check
  - Email uniqueness check
- **Password Hashing:** PASSWORD_BCRYPT
- **Database Writes:**
  - Check: SELECT id FROM users WHERE username = ?
  - Check: SELECT id FROM users WHERE email = ?
  - Insert: INSERT into users (first_name, last_name, email, username, password, phone, status)
  - Defaults: status = 'active', created_at = NOW()
- **Success:**
  - Message: "Akaunti imeundwa! Sasa ingia na akaunti yako."
  - Auto-refresh: 2 seconds
  - Redirect: user/login.php
- **Error:** Shows error message, form available for retry
- **Database Access:** users table (CHECK + INSERT)
- **Authentication:** Not required

---

### 9. **login.php**
- **Path:** `/login.php`
- **Type:** Dynamic PHP (Authentication)
- **Purpose:** Admin login page
- **Form Type:** POST form
- **Form Fields (2):**
  - username (required)
  - password (required)
- **Authentication Process:**
  - Query: SELECT id, username, password, first_name, role FROM admin_users WHERE username = ? AND status = 'active'
  - Password verification: password_verify($password, $stored_hash)
  - Success: Set session variables
  - Failure: Display error message
- **Session Variables Set:**
  - $_SESSION['admin_id'] = user ID
  - $_SESSION['admin_username'] = username
  - $_SESSION['admin_name'] = first_name
  - $_SESSION['admin_role'] = role
- **Database Updates:**
  - UPDATE admin_users SET last_login = NOW() WHERE id = ?
- **Success:** header('Location: admin/dashboard.php')
- **Error:** Message: "Jina la mtumiaji au neno la siri silioko sahihi."
- **Database Access:** admin_users table (SELECT + UPDATE)
- **Authentication:** Not required (public login page)

---

### 10. **logout.php**
- **Path:** `/logout.php`
- **Type:** Utility - Session Destruction
- **Purpose:** Admin logout
- **Action:** session_destroy()
- **Redirect:** header('Location: login.php')
- **Database Access:** None
- **Authentication:** Admin only

---

## 👤 USER PORTAL PAGES (5 pages)

### 11. **user/login.php**
- **Path:** `/user/login.php`
- **Type:** Dynamic PHP (Authentication)
- **Purpose:** User/Parent login for student portal
- **Form Type:** POST form
- **Pre-check:** If already logged in, redirect to dashboard.php
- **Form Fields (2):**
  - username (required)
  - password (required)
- **Validation:**
  - Check both fields present
  - Query: SELECT id, username, password, status FROM users WHERE username = ?
  - Verify: password_verify() AND status = 'active'
- **Session Variables Set:**
  - $_SESSION['user_id'] = user ID
  - $_SESSION['username'] = username
- **Success:** header('Location: dashboard.php')
- **Failure Messages:**
  - "Tafadhali jaza mahitaji yote." (empty fields)
  - "Akaunti hii haijawezesha." (inactive account)
  - "Jina la mtumiaji au neno la siri silioko sahihi." (wrong credentials)
- **Database Access:** users table (SELECT only)
- **Authentication:** Not required (public login page)

---

### 12. **user/dashboard.php**
- **Path:** `/user/dashboard.php`
- **Type:** Dynamic PHP (READ)
- **Purpose:** User dashboard showing profile and applications
- **Protection:** Requires $_SESSION['user_id'], redirects to login.php if missing
- **Database Reads (4 queries):**
  - SELECT * FROM users WHERE id = {$_SESSION['user_id']}
  - SELECT * FROM admissions WHERE email = '{user.email}' ORDER BY created_at DESC LIMIT 5
  - SELECT COUNT(*) as total FROM admissions WHERE email = '{user.email}'
  - SELECT COUNT(*) as total FROM admissions WHERE email = '{user.email}' AND status = 'approved'
  - SELECT COUNT(*) as total FROM admissions WHERE email = '{user.email}' AND status = 'pending'
- **Displays:**
  - User header with welcome message
  - Statistics cards:
    - Total applications
    - Approved count
    - Pending count
  - Recent applications table (limit 5)
  - Links to: profile.php, settings.php, logout.php
- **Database Access:** users, admissions tables (SELECT only)
- **Authentication:** **YES** - session required

---

### 13. **user/profile.php**
- **Path:** `/user/profile.php`
- **Type:** Dynamic PHP (READ/WRITE)
- **Purpose:** Edit user profile information
- **Protection:** Requires $_SESSION['user_id']
- **GET Request:** Displays current user data
- **Database Reads:**
  - SELECT * FROM users WHERE id = {$_SESSION['user_id']}
- **POST Request:** Updates user information
- **Form Fields (4):**
  - first_name (editable)
  - last_name (editable)
  - email (editable)
  - phone (editable)
- **Database Writes:**
  - UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE id = ?
- **Success Message:** "Wasifu umebadilishwa!"
- **Error Handling:** Catches and displays SQL errors
- **Database Access:** users table (SELECT + UPDATE)
- **Authentication:** **YES** - session required

---

### 14. **user/settings.php**
- **Path:** `/user/settings.php`
- **Type:** Dynamic PHP (Utility)
- **Purpose:** User settings (placeholder for future use)
- **Status:** File exists but not fully implemented
- **Protection:** Requires $_SESSION['user_id']
- **Database Access:** Unknown (not analyzed - incomplete)
- **Authentication:** **YES** - session required

---

### 15. **user/logout.php**
- **Path:** `/user/logout.php`
- **Type:** Utility - Session Destruction
- **Purpose:** User logout
- **Action:** session_destroy()
- **Redirect:** header('Location: login.php')
- **Database Access:** None
- **Authentication:** User only (session required)

---

## 🔐 ADMIN PANEL PAGES (17 pages)

### 16. **admin/dashboard.php**
- **Path:** `/admin/dashboard.php`
- **Type:** Dynamic PHP (READ)
- **Purpose:** Admin home page with statistics
- **Protection:** Requires $_SESSION['admin_id']
- **Database Reads (5 queries):**
  - SELECT COUNT(*) as count FROM news
  - SELECT COUNT(*) as count FROM admissions
  - SELECT COUNT(*) as count FROM staff
  - SELECT COUNT(*) as count FROM events
  - SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'
  - SELECT * FROM admissions ORDER BY application_date DESC LIMIT 5
- **Displays:**
  - Sidebar navigation menu
  - Statistics cards (news, admissions, staff, events, new messages)
  - Recent applications table
  - User info in header
  - Logout button
- **Links To:**
  - admin/news-manage.php
  - admin/admissions-manage.php
  - admin/staff-manage.php
  - admin/events-manage.php
  - admin/gallery-manage.php
  - admin/contacts.php
  - admin/users-manage.php
  - admin/settings.php
  - logout.php
- **Database Access:** news, admissions, staff, events, contact_messages (SELECT only)
- **Authentication:** **YES** - admin session required

---

### 17. **admin/news-manage.php**
- **Path:** `/admin/news-manage.php`
- **Type:** Dynamic PHP (READ + DELETE)
- **Purpose:** List all news articles and provide management actions
- **Protection:** Requires $_SESSION['admin_id']
- **Database Reads:**
  - SELECT * FROM news ORDER BY date_posted DESC
- **Database Writes:** DELETE FROM news WHERE id = ? (via GET parameter)
- **GET Parameters:** `delete={id}` triggers delete and redirect
- **Displays:**
  - News table with columns:
    - Title
    - Author
    - Date posted
    - Status (published/draft/archived)
    - Actions: [Edit], [Delete]
  - "Add News" button
- **Links To:**
  - admin/news-add.php (for adding)
  - admin/news-add.php?id={id} (for editing)
- **Database Access:** news table (SELECT + DELETE)
- **Authentication:** **YES** - admin session required

---

### 18. **admin/news-add.php**
- **Path:** `/admin/news-add.php`
- **Type:** Dynamic PHP (READ/WRITE)
- **Purpose:** Create or edit news articles
- **Protection:** Requires $_SESSION['admin_id']
- **Parameters:** `id` (optional) for editing existing news
- **GET Request:** Displays form (empty for new, populated for edit)
- **Database Reads (if editing):**
  - SELECT * FROM news WHERE id = {$_GET['id']}
- **POST Request:** Saves article (INSERT or UPDATE)
- **Form Fields (6):**
  - title (text input)
  - content (textarea)
  - excerpt (textarea)
  - image_path (text input - URL)
  - status (dropdown: published, draft, archived)
  - (author auto-set from session)
- **Database Writes:**
  - INSERT: INSERT INTO news (title, content, excerpt, author, status, image_path) VALUES (?, ?, ?, ?, ?, ?)
  - UPDATE: UPDATE news SET title = ?, content = ?, excerpt = ?, author = ?, status = ?, image_path = ? WHERE id = ?
- **Auto-fields:**
  - author = $_SESSION['admin_name']
  - date_posted = NOW() (on insert)
  - date_modified = NOW() (on insert or update)
- **Success Messages:**
  - Insert: "Matangazo yameongezwa!"
  - Update: "Matangazo yasoma!"
- **Database Access:** news table (SELECT + INSERT/UPDATE)
- **Authentication:** **YES** - admin session required

---

### 19. **admin/news-edit.php**
- **Path:** `/admin/news-edit.php`
- **Type:** Redirect/Alias
- **Purpose:** Alternate entry point for editing news
- **Action:** Likely redirects to news-add.php with id parameter
- **Database Access:** None directly

---

### 20. **admin/admissions-manage.php**
- **Path:** `/admin/admissions-manage.php`
- **Type:** Dynamic PHP (READ + UPDATE)
- **Purpose:** Review and manage student admission applications
- **Protection:** Requires $_SESSION['admin_id']
- **Database Reads:**
  - SELECT * FROM admissions ORDER BY application_date DESC
- **Database Writes:** UPDATE admissions SET status = ... (via GET parameters)
- **GET Parameters:**
  - `approve={id}` → UPDATE status = 'approved'
  - `reject={id}` → UPDATE status = 'rejected'
- **Displays:**
  - Table of all admissions with:
    - Student name, email, phone
    - Parent name, contact
    - Grade, class level
    - Status badge (pending/approved/rejected)
    - Application date
    - Actions: [Approve], [Reject] buttons
- **Database Access:** admissions table (SELECT + UPDATE)
- **Authentication:** **YES** - admin session required

---

### 21. **admin/staff-manage.php**
- **Path:** `/admin/staff-manage.php`
- **Type:** Dynamic PHP (READ + DELETE)
- **Purpose:** List staff members with management options
- **Protection:** Requires $_SESSION['admin_id']
- **Database Reads:**
  - SELECT * FROM staff ORDER BY position, last_name
- **Database Writes:** DELETE FROM staff WHERE id = ? (via GET parameter)
- **GET Parameters:** `delete={id}` triggers delete
- **Displays:**
  - Staff table with:
    - Photo, name, position, department
    - Email, phone
    - Hire date, status
    - Actions: [Edit], [Delete]
  - "Add Staff" button
- **Links To:**
  - admin/staff-add.php (for adding)
  - admin/staff-add.php?id={id} (for editing)
- **Database Access:** staff table (SELECT + DELETE)
- **Authentication:** **YES** - admin session required

---

### 22. **admin/staff-add.php**
- **Path:** `/admin/staff-add.php`
- **Type:** Dynamic PHP (READ/WRITE)
- **Purpose:** Create or edit staff member records
- **Protection:** Requires $_SESSION['admin_id']
- **Parameters:** `id` (optional) for editing
- **Form Fields (10):**
  - first_name (text)
  - last_name (text)
  - position (text)
  - department (text)
  - email (email)
  - phone (text)
  - qualification (text)
  - bio (textarea)
  - image_path (text - URL)
  - status (dropdown: active, inactive)
- **Database Writes:**
  - INSERT: INSERT INTO staff (first_name, last_name, position, department, email, phone, qualification, bio, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
  - UPDATE: UPDATE staff SET ... WHERE id = ?
- **Success Messages:**
  - Insert: "Mwalimu yameongezwa!"
  - Update: "Mwalimu yasoma!"
- **Database Access:** staff table (SELECT + INSERT/UPDATE)
- **Authentication:** **YES** - admin session required

---

### 23. **admin/staff-edit.php**
- **Path:** `/admin/staff-edit.php`
- **Type:** Redirect/Alias
- **Purpose:** Alternate entry for staff editing
- **Action:** Redirects to staff-add.php?id={id}

---

### 24. **admin/events-manage.php**
- **Path:** `/admin/events-manage.php`
- **Type:** Dynamic PHP (READ + DELETE)
- **Purpose:** List and manage events
- **Protection:** Requires $_SESSION['admin_id']
- **Database Reads:**
  - SELECT * FROM events ORDER BY event_date DESC
- **Database Writes:** DELETE FROM events WHERE id = ?
- **GET Parameters:** `delete={id}`
- **Displays:**
  - Events table with:
    - Title, date, time, location
    - Organizer, status
    - Actions: [Edit], [Delete]
  - "Add Event" button
- **Links To:** admin/event-add.php, admin/event-add.php?id={id}
- **Database Access:** events table (SELECT + DELETE)
- **Authentication:** **YES** - admin session required

---

### 25. **admin/event-add.php**
- **Path:** `/admin/event-add.php`
- **Type:** Dynamic PHP (READ/WRITE)
- **Purpose:** Create or edit events
- **Protection:** Requires $_SESSION['admin_id']
- **Parameters:** `id` (optional)
- **Form Fields (8):**
  - title (text)
  - description (textarea)
  - event_date (date)
  - event_time (time)
  - location (text)
  - organizer (text)
  - image_path (text)
  - status (dropdown: upcoming, ongoing, completed)
- **Database Writes:**
  - INSERT: INSERT INTO events (title, description, event_date, event_time, location, organizer, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
  - UPDATE: UPDATE events SET ... WHERE id = ?
- **Success Messages:**
  - Insert: "Tukio limeongezwa!"
  - Update: "Tukio yasoma!"
- **Database Access:** events table (SELECT + INSERT/UPDATE)
- **Authentication:** **YES** - admin session required

---

### 26. **admin/event-edit.php**
- **Path:** `/admin/event-edit.php`
- **Type:** Redirect/Alias
- **Purpose:** Alternate event edit entry

---

### 27. **admin/gallery-manage.php**
- **Path:** `/admin/gallery-manage.php`
- **Type:** Dynamic PHP (READ + DELETE)
- **Purpose:** List and manage gallery photos
- **Protection:** Requires $_SESSION['admin_id']
- **Database Reads:**
  - SELECT * FROM gallery ORDER BY upload_date DESC
- **Database Writes:** DELETE FROM gallery WHERE id = ?
- **GET Parameters:** `delete={id}`
- **Displays:**
  - Gallery grid with:
    - Photo preview (thumbnail)
    - Title, description
    - Category, upload date
    - Actions: [Edit], [Delete]
  - "Add Photo" button
- **Links To:** admin/photo-add.php, admin/photo-add.php?id={id}
- **Database Access:** gallery table (SELECT + DELETE)
- **Authentication:** **YES** - admin session required

---

### 28. **admin/photo-add.php**
- **Path:** `/admin/photo-add.php`
- **Type:** Dynamic PHP (READ/WRITE)
- **Purpose:** Add or edit gallery photos
- **Protection:** Requires $_SESSION['admin_id']
- **Parameters:** `id` (optional)
- **Form Fields (5):**
  - title (text)
  - image_path (text - URL)
  - description (textarea)
  - category (text)
  - event_date (date)
- **Database Writes:**
  - INSERT: INSERT INTO gallery (title, image_path, description, category, event_date) VALUES (?, ?, ?, ?, ?)
  - UPDATE: UPDATE gallery SET ... WHERE id = ?
- **Success Messages:**
  - Insert: "Picha limeongezwa!"
  - Update: "Picha yasoma!"
- **Database Access:** gallery table (SELECT + INSERT/UPDATE)
- **Authentication:** **YES** - admin session required

---

### 29. **admin/photo-edit.php**
- **Path:** `/admin/photo-edit.php`
- **Type:** Redirect/Alias
- **Purpose:** Alternate photo edit entry

---

### 30. **admin/contacts.php**
- **Path:** `/admin/contacts.php`
- **Type:** Dynamic PHP (READ + UPDATE + DELETE)
- **Purpose:** View and manage contact form messages
- **Protection:** Requires $_SESSION['admin_id']
- **Database Reads:**
  - SELECT * FROM contact_messages ORDER BY message_date DESC
- **Database Writes:**
  - UPDATE contact_messages SET status = 'read' WHERE id = ?
  - DELETE FROM contact_messages WHERE id = ?
- **GET Parameters:**
  - `mark_read={id}` → UPDATE status = 'read'
  - `delete={id}` → DELETE message
- **Displays:**
  - Messages table with:
    - Sender name, email
    - Subject, message preview
    - Date sent
    - Status badge (new/read/responded)
    - Actions: [Mark as Read], [Delete]
- **Database Access:** contact_messages table (SELECT + UPDATE + DELETE)
- **Authentication:** **YES** - admin session required

---

### 31. **admin/users-manage.php**
- **Path:** `/admin/users-manage.php`
- **Type:** Dynamic PHP (READ + UPDATE + DELETE)
- **Purpose:** Manage user accounts (toggle status, delete users)
- **Protection:** Requires $_SESSION['admin_id']
- **Database Reads (3 queries):**
  - SELECT * FROM users ORDER BY created_at DESC
  - SELECT COUNT(*) as total FROM users
  - SELECT COUNT(*) as total FROM users WHERE status = 'active'
  - SELECT COUNT(*) as total FROM users WHERE status = 'inactive'
- **Database Writes:**
  - UPDATE users SET status = ? WHERE id = ? (POST: action=toggle_status)
  - DELETE FROM users WHERE id = ? (POST: action=delete_user)
- **POST Actions:**
  - action=toggle_status → Toggle between active/inactive
  - action=delete_user → Remove user completely
- **Displays:**
  - Statistics cards: Total, Active, Inactive users
  - Users table with:
    - Name, email, username
    - Phone, registration date
    - Status badge
    - Actions: [Toggle Status], [Delete]
- **Database Access:** users table (SELECT + UPDATE + DELETE)
- **Authentication:** **YES** - admin session required

---

### 32. **admin/settings.php**
- **Path:** `/admin/settings.php`
- **Type:** Dynamic PHP (READ/WRITE)
- **Purpose:** Admin settings and password management
- **Protection:** Requires $_SESSION['admin_id']
- **Database Reads:**
  - SELECT password FROM admin_users WHERE id = {$_SESSION['admin_id']}
- **POST Request:** Process password change
- **Form Fields (3):**
  - current_password (password)
  - new_password (password, min 6 chars)
  - confirm_password (password, must match new)
- **POST Action:** action=change_password
- **Validation:**
  - Verify current password matches stored bcrypt hash
  - New password length >= 6
  - New password and confirm match
- **Database Writes:**
  - UPDATE admin_users SET password = ? WHERE id = ?
  - Password hashed with PASSWORD_BCRYPT before storing
- **Success Message:** "Neno la siri limebadilishwa!"
- **Error Messages:** Various validation error messages
- **Database Access:** admin_users table (SELECT + UPDATE)
- **Authentication:** **YES** - admin session required

---

## 🛠️ UTILITY PAGES (7 pages)

### 33. **php-test.php**
- **Purpose:** Test PHP installation and configuration
- **Type:** Diagnostic page
- **Shows:** PHP version, extensions, configuration

### 34. **setup-database.php**
- **Purpose:** Database initialization script
- **Type:** Setup utility
- **Action:** Creates tables and imports schema

### 35. **setup-test-users.php**
- **Purpose:** Create test user accounts
- **Type:** Setup utility
- **Action:** Inserts sample users for testing

### 36. **test-system.php**
- **Purpose:** System functionality testing
- **Type:** Test utility
- **Checks:** Database connection, key functionality

### 37. **test-login-flow.php**
- **Purpose:** Test authentication flows
- **Type:** Test utility
- **Tests:** Login, session, redirects

### 38. **verify-database.php**
- **Purpose:** Verify database connection and tables
- **Type:** Diagnostic page
- **Checks:** Connection, tables, structure

### 39. **login-testing-guide.php**
- **Purpose:** Documentation and testing guide
- **Type:** Documentation
- **Contains:** Testing instructions and examples

### 40. **start.php**
- **Purpose:** Application startup/initialization
- **Type:** Initialization script
- **Action:** Sets up environment

---

## 📑 COMPONENT FILES

### **includes/header.php**
- **Purpose:** Shared header component
- **Used By:** All public and user pages
- **Contains:** Navigation menu, logo, styling
- **Outputs:** HTML header with navigation links

### **includes/footer.php**
- **Purpose:** Shared footer component
- **Used By:** All public and user pages
- **Contains:** Footer content, copyright, links

### **config/db_config.php**
- **Purpose:** Database configuration
- **Used By:** All PHP pages
- **Contains:** Database credentials, connection setup
- **Creates:** $conn (MySQLi connection object)

---

## 🗂️ STATIC FILES

### **index.html**
- Home page (also listed under public pages)

### **admission.html**
- Alternate admission page (static version)

### **students.html**
- Student information page (static version)

### **css/style.css**
- Main stylesheet
- Used by all pages

### **js/main.js**
- Main JavaScript file
- Contains navigation, slider, and interaction logic

### **imgs/** folder
- Images and media files
- School logo, hero images, etc.

---

## 📊 PAGE SUMMARY TABLE

| Category | Count | Pages |
|----------|-------|-------|
| Public Pages | 8 | index.html, news.php, news-detail.php, admissions.php, staff.php, gallery.php, events.php, register.php |
| Authentication | 2 | login.php, logout.php |
| User Portal | 5 | user/login.php, user/dashboard.php, user/profile.php, user/settings.php, user/logout.php |
| Admin Dashboard | 1 | admin/dashboard.php |
| News Management | 3 | admin/news-manage.php, admin/news-add.php, admin/news-edit.php |
| Staff Management | 3 | admin/staff-manage.php, admin/staff-add.php, admin/staff-edit.php |
| Event Management | 3 | admin/events-manage.php, admin/event-add.php, admin/event-edit.php |
| Gallery Management | 3 | admin/gallery-manage.php, admin/photo-add.php, admin/photo-edit.php |
| Admissions Management | 1 | admin/admissions-manage.php |
| User Management | 1 | admin/users-manage.php |
| Contact Management | 1 | admin/contacts.php |
| Settings | 1 | admin/settings.php |
| Utilities | 7 | php-test.php, setup-*.php, test-*.php, verify-*, start.php |
| **TOTAL** | **40+** | **See above** |

---

**Complete Page Inventory Documentation**  
**Generated:** December 14, 2025
